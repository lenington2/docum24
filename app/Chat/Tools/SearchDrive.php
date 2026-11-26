<?php

namespace App\Chat\Tools;

use App\Chat\ChatTool;
use App\Models\UserConnection;
use App\Models\Documento;
use App\Models\Categoria;
use App\Models\Tipologia;
use App\Services\DriveService;
use App\Services\ClaudeService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class SearchDrive implements ChatTool
{
    public function definition(): array
    {
        return [
            'name' => 'search_drive',
            'description' => "Cerca e importa file dal Google Drive dell'utente in Docum24. Usa questo tool quando l'utente chiede di cercare file nel Drive, importare documenti dal Drive, o sincronizzare cartelle.",
            'input_schema' => [
                'type' => 'object',
                'properties' => [
                    'action' => [
                        'type' => 'string',
                        'enum' => ['search', 'import', 'list_folders'],
                        'description' => 'search: cerca file. import: importa file in Docum24. list_folders: mostra cartelle.',
                    ],
                    'query' => [
                        'type' => 'string',
                        'description' => 'Termine di ricerca per nome o contenuto file',
                    ],
                    'folder_id' => [
                        'type' => 'string',
                        'description' => 'ID cartella Google Drive per cercare al suo interno',
                    ],
                    'file_ids' => [
                        'type' => 'array',
                        'items' => ['type' => 'string'],
                        'description' => 'ID dei file da importare',
                    ],
                    'proyecto_id' => [
                        'type' => 'integer',
                        'description' => 'ID del progetto dove salvare i file importati',
                    ],
                ],
                'required' => ['action'],
            ],
        ];
    }

    public function execute(array $input, $user): array
    {
        $connection = UserConnection::where('user_id', $user->id)
            ->where('provider', 'drive')
            ->where('active', true)
            ->first();

        if (!$connection) {
            return [
                'tool_result' => 'Google Drive non è collegato. Vai in Impostazioni → Connessioni per collegare il tuo Drive.',
                'frontend_action' => 'open_settings',
                'frontend_payload' => ['tab' => 'connections'],
            ];
        }

        $action = $input['action'] ?? 'search';

        return match ($action) {
            'search' => $this->search($input, $user, $connection),
            'import' => $this->import($input, $user, $connection),
            'list_folders' => $this->listFolders($input, $connection),
            default => ['tool_result' => 'Azione non riconosciuta'],
        };
    }

    private function search(array $input, $user, UserConnection $connection): array
    {
        $drive = new DriveService($connection);
        $files = $drive->search($input['query'] ?? '', 15, $input['folder_id'] ?? null);

        if (empty($files)) {
            return ['tool_result' => 'Nessun file trovato nel Drive con questi criteri.'];
        }

        $summary = "Ho trovato " . count($files) . " file nel tuo Google Drive:\n\n";
        foreach ($files as $i => $file) {
            $size = isset($file['size']) ? $this->formatSize((int)$file['size']) : 'Google Doc';
            $date = isset($file['modifiedTime']) ? date('d/m/Y', strtotime($file['modifiedTime'])) : '';
            $summary .= ($i + 1) . ". **{$file['name']}** — {$size} — {$date}\n";
        }

        $summary .= "\nVuoi che li importi in un progetto Docum24?";

        return [
            'tool_result' => $summary,
            'frontend_action' => 'drive_search_results',
            'frontend_payload' => ['files' => $files, 'count' => count($files)],
        ];
    }

    private function import(array $input, $user, UserConnection $connection): array
    {
        $drive = new DriveService($connection);

        // Si vienen file_ids específicos, importar esos
        $fileIds = $input['file_ids'] ?? [];

        // Si no hay IDs, buscar por query e importar todos
        if (empty($fileIds) && !empty($input['query'])) {
            $files = $drive->search($input['query'], 20, $input['folder_id'] ?? null);
            $fileIds = array_column($files, 'id');
        }

        if (empty($fileIds)) {
            return ['tool_result' => 'Nessun file specificato da importare.'];
        }

        $proyectoId = $input['proyecto_id'] ?? null;
        if (!$proyectoId) {
            $proyecto = \App\Models\Proyecto::where('user_id', $user->id)->first();
            $proyectoId = $proyecto?->id;
        }
        if (!$proyectoId) {
            return ['tool_result' => 'Nessun progetto trovato. Crea prima un progetto.'];
        }

        $imported = 0;
        $claude = new ClaudeService();

        foreach ($fileIds as $fileId) {
            try {
                $fileMeta = $drive->getFile($fileId);
                if (!$fileMeta) continue;

                $fileName = $fileMeta['name'];
                $mimeType = $fileMeta['mimeType'];

                // Verificar duplicados
                $exists = Documento::where('user_id', $user->id)
                    ->where('descripcion', 'LIKE', "%drive:{$fileId}%")
                    ->exists();
                if ($exists) continue;

                // Descargar o exportar
                if ($drive->isGoogleFormat($mimeType)) {
                    $exportMime = $drive->getExportMimeType($mimeType);
                    $content = $drive->export($fileId, $exportMime);
                    $fileName .= $drive->getExportExtension($mimeType);
                    $mimeType = $exportMime;
                } else {
                    $content = $drive->download($fileId);
                }

                if (!$content) continue;

                $path = "proyectos/{$proyectoId}/" . uniqid() . '_' . $fileName;
                Storage::disk('local')->put($path, $content);

                // Categorizar con AI
                $categoriaId = null;
                $tipologiaId = null;
                $descripcion = "Importato da Google Drive [drive:{$fileId}]";
                $fechaDoc = null;
                $fechaScad = null;

                try {
                    $analisis = $claude->analizarDocumento($path, $mimeType);
                    if ($analisis['success']) {
                        $cat = Categoria::firstOrCreate([
                            'proyecto_id' => $proyectoId,
                            'nombre' => $analisis['categoria'],
                        ]);
                        $tip = Tipologia::firstOrCreate([
                            'categoria_id' => $cat->id,
                            'nombre' => $analisis['tipologia'],
                        ]);
                        $categoriaId = $cat->id;
                        $tipologiaId = $tip->id;
                        $descripcion = ($analisis['descrizione'] ?? '') . " [drive:{$fileId}]";
                        $fechaDoc = $analisis['data_documento'];
                        $fechaScad = $analisis['data_scadenza'];
                    }
                } catch (\Exception $e) {
                    Log::warning('AI categorize failed for Drive file', ['error' => $e->getMessage()]);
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
                    'nombre' => $fileName,
                    'archivo' => $path,
                    'mime_type' => $mimeType,
                    'descripcion' => $descripcion,
                    'fecha_documento' => $fechaDoc,
                    'fecha_scadenza' => $fechaScad,
                    'estado' => 'completado',
                ]);

                $imported++;
            } catch (\Exception $e) {
                Log::error('Drive import error', ['fileId' => $fileId, 'error' => $e->getMessage()]);
            }
        }

        return [
            'tool_result' => "Ho importato {$imported} file dal Google Drive in Docum24.",
            'frontend_action' => 'refresh_sidebar',
            'frontend_payload' => ['imported' => $imported],
        ];
    }

    private function listFolders(array $input, UserConnection $connection): array
    {
        $drive = new DriveService($connection);
        $folders = $drive->listFolders($input['folder_id'] ?? null);

        if (empty($folders)) {
            return ['tool_result' => 'Nessuna cartella trovata.'];
        }

        $summary = "Cartelle nel tuo Drive:\n\n";
        foreach ($folders as $f) {
            $summary .= "📁 **{$f['name']}** (ID: {$f['id']})\n";
        }

        return ['tool_result' => $summary];
    }

    private function formatSize(int $bytes): string
    {
        if ($bytes < 1024) return $bytes . ' B';
        if ($bytes < 1048576) return round($bytes / 1024, 1) . ' KB';
        return round($bytes / 1048576, 1) . ' MB';
    }
}
