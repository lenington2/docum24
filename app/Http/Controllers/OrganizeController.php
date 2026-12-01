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
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class OrganizeController extends Controller
{
    private ClaudeService $claude;

    public function __construct(ClaudeService $claude)
    {
        $this->claude = $claude;
    }

    public function organize(Request $request, Proyecto $proyecto)
    {
        $user = Auth::user();
        if ($proyecto->user_id !== $user->id) {
            return response()->json(['message' => 'Non autorizzato'], 403);
        }

        $senzaCategoria = Categoria::where('proyecto_id', $proyecto->id)
            ->where('nombre', 'Senza Categoria')
            ->first();

        if (!$senzaCategoria) {
            return response()->json([
                'success' => true,
                'message' => 'Non esiste "Senza Categoria" in questo progetto. Tutti i file sono già organizzati!',
                'organized' => 0,
            ]);
        }

        $documentos = Documento::where('categoria_id', $senzaCategoria->id)
            ->where('proyecto_id', $proyecto->id)
            ->get();

        if ($documentos->isEmpty()) {
            return response()->json([
                'success' => true,
                'message' => '"Senza Categoria" è vuota. Tutto organizzato!',
                'organized' => 0,
            ]);
        }

        $results = [];
        $organized = 0;
        $errors = 0;

        foreach ($documentos as $doc) {
            try {
                // Re-analizar con Claude (mismo método que al subir)
                $analisis = $this->claude->analizarDocumento($doc->archivo, $doc->mime_type);

                if (!$analisis || empty($analisis['categoria']) || $analisis['categoria'] === 'Senza Categoria' || $analisis['categoria'] === 'Altro') {
                    // Si Claude no puede clasificar, intentar por nombre de archivo
                    $analisis['categoria'] = $this->guessFromFilename($doc->nombre);
                    $analisis['tipologia'] = $analisis['tipologia'] ?? 'Generale';
                }

                if ($analisis['categoria'] === 'Senza Categoria') {
                    $results[] = ['nombre' => $doc->nombre, 'status' => 'skipped', 'message' => 'Non classificabile'];
                    continue;
                }

                // Resolver categoría (usa existente o crea nueva)
                $categoria = $this->resolverCategoria($analisis['categoria'], $proyecto->id);
                $tipologia = $this->resolverTipologia($analisis['tipologia'] ?? 'Generale', $categoria->id);

                // Mover documento
                $doc->update([
                    'categoria_id' => $categoria->id,
                    'tipologia_id' => $tipologia->id,
                    'categoria_ia' => $analisis['categoria'],
                    'tipologia_ia' => $analisis['tipologia'] ?? null,
                    'descripcion' => $analisis['descrizione'] ?? $doc->descripcion,
                ]);

                $organized++;
                $results[] = [
                    'nombre' => $doc->nombre,
                    'status' => 'organized',
                    'categoria' => $categoria->nombre,
                    'tipologia' => $tipologia->nombre,
                ];
            } catch (\Exception $e) {
                Log::error('Organize error', ['doc' => $doc->id, 'error' => $e->getMessage()]);
                $errors++;
                $results[] = ['nombre' => $doc->nombre, 'status' => 'error'];
            }
        }

        // Si Senza Categoria quedó vacía, eliminarla
        $remaining = Documento::where('categoria_id', $senzaCategoria->id)->count();
        if ($remaining === 0) {
            $senzaCategoria->delete();
        }

        Actividad::registrar(Auth::id(), 'organizzazione_automatica',
            "Organizzati {$organized} documenti nel progetto {$proyecto->nombre}", $proyecto->id);

        return response()->json([
            'success' => true,
            'organized' => $organized,
            'errors' => $errors,
            'total' => $documentos->count(),
            'results' => $results,
        ]);
    }

    private function guessFromFilename(string $nombre): string
    {
        $lower = strtolower($nombre);
        if (preg_match('/cv|curriculum|resume/i', $lower)) return 'Risorse Umane';
        if (preg_match('/fattura|invoice|ricevuta/i', $lower)) return 'Fatture e Documenti Commerciali';
        if (preg_match('/contratto|accordo|nda/i', $lower)) return 'Contratti';
        if (preg_match('/polizza|assicuraz/i', $lower)) return 'Assicurazioni';
        if (preg_match('/screenshot|pantalla|screen|immagine|foto|\.png$|\.jpg$/i', $lower)) return 'Risorse Grafiche';
        if (preg_match('/modello|bilancio|finanzi/i', $lower)) return 'Contabilità e Bilanci';
        if (preg_match('/proposta|offerta|preventivo/i', $lower)) return 'Clienti';
        if (preg_match('/doc\d|frontend|backend|review|plan|manual/i', $lower)) return 'Documentazione Tecnica';
        if (preg_match('/dichiaraz|fiscale|tribut|unico|redditi/i', $lower)) return 'Dichiarazioni Fiscali';
        if (preg_match('/viaj|viaggio|travel|vacanz/i', $lower)) return 'Generale';
        return 'Senza Categoria';
    }

    private function resolverCategoria(string $nombre, int $proyectoId): Categoria
    {
        // Match exacto
        $cat = Categoria::where('proyecto_id', $proyectoId)->where('nombre', $nombre)->first();
        if ($cat) return $cat;

        // Match case-insensitive
        $cat = Categoria::where('proyecto_id', $proyectoId)
            ->whereRaw('LOWER(nombre) = ?', [strtolower($nombre)])->first();
        if ($cat) return $cat;

        // Match parcial
        $existing = Categoria::where('proyecto_id', $proyectoId)
            ->where('nombre', '!=', 'Senza Categoria')->get();
        foreach ($existing as $ex) {
            if (str_contains(strtolower($ex->nombre), strtolower($nombre)) ||
                str_contains(strtolower($nombre), strtolower($ex->nombre))) {
                return $ex;
            }
        }

        // Crear nueva
        return Categoria::create(['proyecto_id' => $proyectoId, 'nombre' => $nombre]);
    }

    private function resolverTipologia(string $nombre, int $categoriaId): Tipologia
    {
        return Tipologia::firstOrCreate(
            ['categoria_id' => $categoriaId, 'nombre' => $nombre],
            ['categoria_id' => $categoriaId, 'nombre' => $nombre]
        );
    }
}
