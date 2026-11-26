<?php

namespace App\Jobs;

use App\Models\ImportRule;
use App\Models\UserConnection;
use App\Models\Documento;
use App\Services\GmailService;
use App\Services\ClaudeService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProcessImportRules implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        $rules = ImportRule::where('active', true)->get();

        foreach ($rules as $rule) {
            try {
                $this->processRule($rule);
            } catch (\Exception $e) {
                Log::error('Import rule failed', [
                    'rule_id' => $rule->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }

    private function processRule(ImportRule $rule): void
    {
        $connection = UserConnection::where('user_id', $rule->user_id)
            ->where('provider', $rule->provider)
            ->where('active', true)
            ->first();

        if (!$connection) {
            Log::warning('No active connection for import rule', ['rule_id' => $rule->id]);
            return;
        }

        if ($rule->provider === 'gmail') {
            $this->processGmailRule($rule, $connection);
        }

        $rule->update(['last_run_at' => now()]);
    }

    private function processGmailRule(ImportRule $rule, UserConnection $connection): void
    {
        $gmail = new GmailService($connection);

        // Buscar emails nuevos desde la última ejecución
        $since = $rule->last_run_at
            ? $rule->last_run_at->format('Y/m/d')
            : now()->subDays(30)->format('Y/m/d');

        $emails = $gmail->searchNewSince($rule->filters, $since);

        $imported = 0;

        foreach ($emails as $email) {
            foreach ($email['attachments'] as $attachment) {
                // Verificar si ya fue importado (por message_id)
                $exists = Documento::where('user_id', $rule->user_id)
                    ->where('nombre', $attachment['filename'])
                    ->where('descripcion', 'LIKE', "%gmail:{$email['id']}%")
                    ->exists();

                if ($exists) continue;

                // Descargar adjunto
                $fileContent = $gmail->downloadAttachment($email['id'], $attachment['id']);
                if (!$fileContent) continue;

                // Guardar archivo
                $path = "proyectos/{$rule->proyecto_id}/" . uniqid() . '_' . $attachment['filename'];
                Storage::disk('local')->put($path, $fileContent);

                // Categorizar con AI si está habilitado
                $categoriaId = $rule->categoria_id;
                $tipologiaId = $rule->tipologia_id;
                $descripcion = "Importato da Gmail — Da: {$email['from']} — Oggetto: {$email['subject']}";
                $fechaDoc = null;
                $fechaScad = null;

                if ($rule->auto_categorize) {
                    try {
                        $claude = new ClaudeService();
                        $analisis = $claude->analizarDocumento($path, $attachment['mimeType']);

                        if ($analisis['success']) {
                            $controller = new \App\Http\Controllers\ClaudeController($claude);
                            // Usar resolverCategoria/Tipologia via reflection o directamente
                            $cat = \App\Models\Categoria::firstOrCreate([
                                'proyecto_id' => $rule->proyecto_id,
                                'nombre' => $analisis['categoria'],
                            ]);
                            $tip = \App\Models\Tipologia::firstOrCreate([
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
                        Log::warning('Auto-categorize failed', ['error' => $e->getMessage()]);
                    }
                }

                // Si no tiene categoría, usar "Senza Categoria"
                if (!$categoriaId) {
                    $cat = \App\Models\Categoria::firstOrCreate([
                        'proyecto_id' => $rule->proyecto_id,
                        'nombre' => 'Senza Categoria',
                    ]);
                    $categoriaId = $cat->id;

                    if (!$tipologiaId) {
                        $tip = \App\Models\Tipologia::firstOrCreate([
                            'categoria_id' => $cat->id,
                            'nombre' => 'Generale',
                        ]);
                        $tipologiaId = $tip->id;
                    }
                }

                Documento::create([
                    'proyecto_id' => $rule->proyecto_id,
                    'categoria_id' => $categoriaId,
                    'tipologia_id' => $tipologiaId,
                    'user_id' => $rule->user_id,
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

        if ($imported > 0) {
            $rule->increment('imported_count', $imported);
            Log::info("Import rule processed", [
                'rule_id' => $rule->id,
                'imported' => $imported,
            ]);
        }
    }
}
