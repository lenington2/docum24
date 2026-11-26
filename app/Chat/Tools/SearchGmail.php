<?php

namespace App\Chat\Tools;

use App\Chat\ChatTool;
use App\Models\UserConnection;
use App\Models\ImportRule;
use App\Models\Documento;
use App\Models\Categoria;
use App\Models\Tipologia;
use App\Services\GmailService;
use App\Services\ClaudeService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class SearchGmail implements ChatTool
{
    public function definition(): array
    {
        return [
            'name' => 'search_gmail',
            'description' => "Cerca email nella Gmail dell'utente e importa gli allegati in Docum24. Usa questo tool quando l'utente chiede di cercare email, importare allegati da Gmail, o creare regole automatiche di importazione. Richiede che l'utente abbia collegato Gmail nelle impostazioni.",
            'input_schema' => [
                'type' => 'object',
                'properties' => [
                    'action' => [
                        'type' => 'string',
                        'enum' => ['search', 'import', 'create_rule'],
                        'description' => 'search: cerca email e mostra risultati. import: importa allegati. create_rule: crea regola automatica.',
                    ],
                    'from' => [
                        'type' => 'string',
                        'description' => 'Mittente da cercare (es: unipol, marco@studio.it)',
                    ],
                    'subject' => [
                        'type' => 'string',
                        'description' => 'Parole chiave nell\'oggetto',
                    ],
                    'query' => [
                        'type' => 'string',
                        'description' => 'Query generica di ricerca Gmail',
                    ],
                    'proyecto_id' => [
                        'type' => 'integer',
                        'description' => 'ID del progetto dove salvare i documenti',
                    ],
                    'categoria_name' => [
                        'type' => 'string',
                        'description' => 'Nome della categoria dove salvare (verrà creata se non esiste)',
                    ],
                    'rule_name' => [
                        'type' => 'string',
                        'description' => 'Nome della regola automatica da creare',
                    ],
                ],
                'required' => ['action'],
            ],
        ];
    }

    public function execute(array $input, $user): array
    {
        // Verificar conexión Gmail
        $connection = UserConnection::where('user_id', $user->id)
            ->where('provider', 'gmail')
            ->where('active', true)
            ->first();

        if (!$connection) {
            return [
                'tool_result' => 'Gmail non è collegato. Vai in Impostazioni → Connessioni per collegare il tuo account Gmail.',
                'frontend_action' => 'open_settings',
                'frontend_payload' => ['tab' => 'connections'],
            ];
        }

        $action = $input['action'] ?? 'search';

        return match ($action) {
            'search' => $this->search($input, $user, $connection),
            'import' => $this->import($input, $user, $connection),
            'create_rule' => $this->createRule($input, $user, $connection),
            default => ['tool_result' => 'Azione non riconosciuta'],
        };
    }

    private function search(array $input, $user, UserConnection $connection): array
    {
        $gmail = new GmailService($connection);

        $filters = array_filter([
            'from' => $input['from'] ?? null,
            'subject' => $input['subject'] ?? null,
            'query' => $input['query'] ?? null,
            'has_attachment' => true,
        ]);

        $emails = $gmail->search($filters, 10);

        if (empty($emails)) {
            return ['tool_result' => 'Nessuna email trovata con questi criteri.'];
        }

        $summary = "Ho trovato " . count($emails) . " email:\n\n";
        $totalAttachments = 0;

        foreach ($emails as $i => $email) {
            $attCount = count($email['attachments']);
            $totalAttachments += $attCount;
            $summary .= ($i + 1) . ". **{$email['subject']}** — Da: {$email['from']}\n";
            if ($attCount > 0) {
                $fileNames = array_map(fn($a) => $a['filename'], $email['attachments']);
                $summary .= "   📎 " . implode(', ', $fileNames) . "\n";
            }
        }

        $summary .= "\nTotale: {$totalAttachments} allegati trovati.";
        $summary .= "\n\nVuoi che li importi in un progetto? Oppure vuoi creare una regola automatica per importare automaticamente ogni giorno?";

        return [
            'tool_result' => $summary,
            'frontend_action' => 'gmail_search_results',
            'frontend_payload' => [
                'emails' => $emails,
                'filters' => $filters,
                'count' => count($emails),
                'attachments_count' => $totalAttachments,
            ],
        ];
    }

    private function import(array $input, $user, UserConnection $connection): array
    {
        $gmail = new GmailService($connection);

        $filters = array_filter([
            'from' => $input['from'] ?? null,
            'subject' => $input['subject'] ?? null,
            'query' => $input['query'] ?? null,
            'has_attachment' => true,
        ]);

        $emails = $gmail->search($filters, 20);

        if (empty($emails)) {
            return ['tool_result' => 'Nessuna email trovata da importare.'];
        }

        // Buscar proyecto activo o el especificado
        $proyectoId = $input['proyecto_id'] ?? null;
        if (!$proyectoId) {
            $proyecto = \App\Models\Proyecto::where('user_id', $user->id)->first();
            if (!$proyecto) {
                return ['tool_result' => 'Nessun progetto trovato. Crea prima un progetto.'];
            }
            $proyectoId = $proyecto->id;
        }

        $imported = 0;
        $claude = new ClaudeService();

        foreach ($emails as $email) {
            foreach ($email['attachments'] as $attachment) {
                // Verificar duplicados
                $exists = Documento::where('user_id', $user->id)
                    ->where('descripcion', 'LIKE', "%gmail:{$email['id']}%")
                    ->where('nombre', $attachment['filename'])
                    ->exists();

                if ($exists) continue;

                $fileContent = $gmail->downloadAttachment($email['id'], $attachment['id']);
                if (!$fileContent) continue;

                $path = "proyectos/{$proyectoId}/" . uniqid() . '_' . $attachment['filename'];
                Storage::disk('local')->put($path, $fileContent);

                // Categorizar con AI
                $categoriaId = null;
                $tipologiaId = null;
                $descripcion = "Importato da Gmail — Da: {$email['from']} — Oggetto: {$email['subject']}";
                $fechaDoc = null;
                $fechaScad = null;

                try {
                    $analisis = $claude->analizarDocumento($path, $attachment['mimeType']);
                    if ($analisis['success']) {
                        $cat = Categoria::firstOrCreate([
                            'proyecto_id' => $proyectoId,
                            'nombre' => $input['categoria_name'] ?? $analisis['categoria'],
                        ]);
                        $tip = Tipologia::firstOrCreate([
                            'categoria_id' => $cat->id,
                            'nombre' => $analisis['tipologia'],
                        ]);
                        $categoriaId = $cat->id;
                        $tipologiaId = $tip->id;
                        $descripcion = $analisis['descrizione'] ?? $descripcion;
                        $fechaDoc = $analisis['data_documento'];
                        $fechaScad = $analisis['data_scadenza'];
                    }
                } catch (\Exception $e) {
                    Log::warning('AI categorize failed during import', ['error' => $e->getMessage()]);
                }

                if (!$categoriaId) {
                    $cat = Categoria::firstOrCreate(['proyecto_id' => $proyectoId, 'nombre' => 'Senza Categoria']);
                    $categoriaId = $cat->id;
                    $tip = Tipologia::firstOrCreate(['categoria_id' => $cat->id, 'nombre' => 'Generale']);
                    $tipologiaId = $tip->id;
                }

                Documento::create([
                    'proyecto_id' => $proyectoId,
                    'categoria_id' => $categoriaId,
                    'tipologia_id' => $tipologiaId,
                    'user_id' => $user->id,
                    'nombre' => $attachment['filename'],
                    'archivo' => $path,
                    'mime_type' => $attachment['mimeType'],
                    'descripcion' => $descripcion . " [gmail:{$email['id']}]",
                    'fecha_documento' => $fechaDoc,
                    'fecha_scadenza' => $fechaScad,
                    'estado' => 'completado',
                ]);

                $imported++;
            }
        }

        return [
            'tool_result' => "Ho importato {$imported} allegati dalle email in Docum24. Vuoi creare una regola automatica per importare nuove email ogni giorno?",
            'frontend_action' => 'refresh_sidebar',
            'frontend_payload' => ['imported' => $imported],
        ];
    }

    private function createRule(array $input, $user, UserConnection $connection): array
    {
        $proyectoId = $input['proyecto_id'] ?? null;
        if (!$proyectoId) {
            $proyecto = \App\Models\Proyecto::where('user_id', $user->id)->first();
            $proyectoId = $proyecto?->id;
        }

        if (!$proyectoId) {
            return ['tool_result' => 'Serve un progetto per creare la regola. Creane uno prima.'];
        }

        $filters = array_filter([
            'from' => $input['from'] ?? null,
            'subject' => $input['subject'] ?? null,
            'query' => $input['query'] ?? null,
            'has_attachment' => true,
        ]);

        $ruleName = $input['rule_name'] ?? 'Email da ' . ($input['from'] ?? 'Gmail');

        $rule = ImportRule::create([
            'user_id' => $user->id,
            'provider' => 'gmail',
            'name' => $ruleName,
            'filters' => $filters,
            'proyecto_id' => $proyectoId,
            'auto_categorize' => true,
            'frequency' => 'daily',
        ]);

        return [
            'tool_result' => "✅ Regola creata: **{$ruleName}**\nOgni giorno alle 06:00 cercherò nuove email e importerò gli allegati automaticamente nel tuo progetto.",
        ];
    }
}
