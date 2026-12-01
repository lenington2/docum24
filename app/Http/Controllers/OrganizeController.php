<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\Categoria;
use App\Models\Tipologia;
use App\Models\Documento;
use App\Models\Actividad;
use App\Services\ClaudeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class OrganizeController extends Controller
{
    private ClaudeService $claude;

    public function __construct(ClaudeService $claude)
    {
        $this->claude = $claude;
    }

    /**
     * Organiza automáticamente los documentos sin categoría de un proyecto.
     * Analiza cada documento, busca la categoría existente más adecuada
     * o crea una nueva si es necesario.
     */
    public function organize(Request $request, Proyecto $proyecto)
    {
        $user = Auth::user();
        if ($proyecto->user_id !== $user->id) {
            return response()->json(['message' => 'Non autorizzato'], 403);
        }

        // Buscar la categoría "Senza Categoria"
        $senzaCategoria = Categoria::where('proyecto_id', $proyecto->id)
            ->where('nombre', 'Senza Categoria')
            ->first();

        if (!$senzaCategoria) {
            return response()->json([
                'success' => true,
                'message' => 'Nessun documento da organizzare — non esiste "Senza Categoria".',
                'organized' => 0,
            ]);
        }

        // Obtener documentos sin categoría
        $documentos = Documento::where('categoria_id', $senzaCategoria->id)
            ->where('proyecto_id', $proyecto->id)
            ->get();

        if ($documentos->isEmpty()) {
            return response()->json([
                'success' => true,
                'message' => 'Nessun documento da organizzare in "Senza Categoria".',
                'organized' => 0,
            ]);
        }

        // Obtener categorías existentes del proyecto (excepto Senza Categoria)
        $categoriasExistentes = Categoria::where('proyecto_id', $proyecto->id)
            ->where('nombre', '!=', 'Senza Categoria')
            ->with('tipologias')
            ->get()
            ->map(fn($c) => [
                'id' => $c->id,
                'nombre' => $c->nombre,
                'tipologias' => $c->tipologias->pluck('nombre')->toArray(),
            ])
            ->toArray();

        $results = [];
        $organized = 0;
        $errors = 0;

        foreach ($documentos as $doc) {
            try {
                // Preparar info del documento para Claude
                $docInfo = $this->getDocumentInfo($doc);

                // Pedir a Claude que clasifique
                $clasificacion = $this->clasificarConClaude($docInfo, $categoriasExistentes);

                if (!$clasificacion) {
                    $errors++;
                    $results[] = ['nombre' => $doc->nombre, 'status' => 'error', 'message' => 'Analisi fallita'];
                    continue;
                }

                // Resolver categoría
                $catNombre = $clasificacion['categoria'];
                $tipNombre = $clasificacion['tipologia'];

                // Buscar categoría existente (fuzzy match)
                $categoria = $this->findBestCategory($catNombre, $proyecto->id, $categoriasExistentes);

                if (!$categoria) {
                    // Crear nueva categoría
                    $categoria = Categoria::create([
                        'proyecto_id' => $proyecto->id,
                        'nombre' => $catNombre,
                    ]);
                    // Actualizar la lista de categorías existentes para los siguientes docs
                    $categoriasExistentes[] = [
                        'id' => $categoria->id,
                        'nombre' => $categoria->nombre,
                        'tipologias' => [],
                    ];
                }

                // Resolver tipología
                $tipologia = Tipologia::firstOrCreate(
                    ['categoria_id' => $categoria->id, 'nombre' => $tipNombre],
                    ['categoria_id' => $categoria->id, 'nombre' => $tipNombre]
                );

                // Mover el documento
                $doc->update([
                    'categoria_id' => $categoria->id,
                    'tipologia_id' => $tipologia->id,
                    'categoria_ia' => $catNombre,
                    'tipologia_ia' => $tipNombre,
                ]);

                $organized++;
                $results[] = [
                    'nombre' => $doc->nombre,
                    'status' => 'organized',
                    'categoria' => $categoria->nombre,
                    'tipologia' => $tipologia->nombre,
                    'nueva_categoria' => !collect($categoriasExistentes)->contains('nombre', $categoria->nombre),
                ];

            } catch (\Exception $e) {
                Log::error('Organize error', ['doc' => $doc->id, 'error' => $e->getMessage()]);
                $errors++;
                $results[] = ['nombre' => $doc->nombre, 'status' => 'error', 'message' => $e->getMessage()];
            }
        }

        // Si "Senza Categoria" quedó vacía, eliminarla
        $remaining = Documento::where('categoria_id', $senzaCategoria->id)->count();
        if ($remaining === 0) {
            $senzaCategoria->delete();
        }

        Actividad::registrar(
            Auth::id(),
            'organizzazione_automatica',
            "Organizzati {$organized} documenti automaticamente nel progetto {$proyecto->nombre}",
            $proyecto->id
        );

        return response()->json([
            'success' => true,
            'message' => "{$organized} documenti organizzati con successo" . ($errors ? ", {$errors} errori" : ''),
            'organized' => $organized,
            'errors' => $errors,
            'total' => $documentos->count(),
            'results' => $results,
        ]);
    }

    /**
     * Obtener info del documento para clasificar
     */
    private function getDocumentInfo(Documento $doc): array
    {
        $info = [
            'nombre' => $doc->nombre,
            'mime_type' => $doc->mime_type,
            'descripcion' => $doc->descripcion,
            'resumen_ia' => $doc->resumen_ia,
            'categoria_ia' => $doc->categoria_ia,
            'tipologia_ia' => $doc->tipologia_ia,
        ];

        // Si tiene contenido texto, usar un fragmento
        if ($doc->contenido_texto) {
            $info['contenido'] = mb_substr($doc->contenido_texto, 0, 500);
        }

        return $info;
    }

    /**
     * Pedir a Claude que clasifique el documento
     */
    private function clasificarConClaude(array $docInfo, array $categoriasExistentes): ?array
    {
        $categoriasText = '';
        foreach ($categoriasExistentes as $cat) {
            $tips = !empty($cat['tipologias']) ? ' (tipologie: ' . implode(', ', $cat['tipologias']) . ')' : '';
            $categoriasText .= "- {$cat['nombre']}{$tips}\n";
        }

        $prompt = "Sei un esperto di organizzazione documentale. Devi classificare un documento nella categoria più appropriata.

CATEGORIE ESISTENTI NEL PROGETTO:
{$categoriasText}

DOCUMENTO DA CLASSIFICARE:
- Nome file: {$docInfo['nombre']}
- Tipo: {$docInfo['mime_type']}
" . ($docInfo['descripcion'] ? "- Descrizione: {$docInfo['descripcion']}\n" : '')
  . ($docInfo['resumen_ia'] ? "- Riassunto AI: {$docInfo['resumen_ia']}\n" : '')
  . ($docInfo['categoria_ia'] ? "- Categoria suggerita prima: {$docInfo['categoria_ia']}\n" : '')
  . ($docInfo['contenido'] ? "- Contenuto (estratto): {$docInfo['contenido']}\n" : '') . "

ISTRUZIONI:
1. Se il documento corrisponde a una delle CATEGORIE ESISTENTI, usa quella categoria (con il nome esatto).
2. Se NON corrisponde a nessuna categoria esistente, suggerisci una NUOVA categoria appropriata.
3. Suggerisci anche la tipologia più specifica.

Rispondi SOLO con un JSON valido:
{\"categoria\": \"nome categoria\", \"tipologia\": \"nome tipologia\", \"ragione\": \"breve spiegazione\"}";

        try {
            $response = Http::withHeaders([
                'x-api-key' => config('services.claude.key'),
                'anthropic-version' => '2023-06-01',
                'content-type' => 'application/json',
            ])->timeout(30)->post('https://api.anthropic.com/v1/messages', [
                'model' => 'claude-sonnet-4-20250514',
                'max_tokens' => 200,
                'messages' => [['role' => 'user', 'content' => $prompt]],
            ]);

            if (!$response->successful()) {
                Log::error('Claude classify error', ['status' => $response->status()]);
                return null;
            }

            $text = $response->json('content.0.text');
            $text = trim(preg_replace('/```json|```/i', '', $text));
            return json_decode($text, true);
        } catch (\Exception $e) {
            Log::error('Claude classify exception', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Buscar la mejor categoría existente (match exacto o similar)
     */
    private function findBestCategory(string $nombre, int $proyectoId, array $existentes): ?Categoria
    {
        // Match exacto
        $cat = Categoria::where('proyecto_id', $proyectoId)
            ->where('nombre', $nombre)
            ->first();
        if ($cat) return $cat;

        // Match case-insensitive
        $cat = Categoria::where('proyecto_id', $proyectoId)
            ->whereRaw('LOWER(nombre) = ?', [strtolower($nombre)])
            ->first();
        if ($cat) return $cat;

        // Match parcial (si el nombre de Claude contiene el nombre existente o viceversa)
        foreach ($existentes as $ex) {
            $exLower = strtolower($ex['nombre']);
            $nomLower = strtolower($nombre);
            if (str_contains($exLower, $nomLower) || str_contains($nomLower, $exLower)) {
                return Categoria::find($ex['id']);
            }
        }

        return null;
    }
}
