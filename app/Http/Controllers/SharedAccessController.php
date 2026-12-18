<?php

namespace App\Http\Controllers;

use App\Models\SharedAccess;
use App\Models\Proyecto;
use App\Models\Documento;
use App\Models\Categoria;
use App\Models\Tipologia;
use App\Services\ClaudeService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SharedAccessController extends Controller
{
    protected ClaudeService $claude;

    public function __construct(ClaudeService $claude)
    {
        $this->claude = $claude;
    }

    // ============================================
    // CRUD para el owner (usuario autenticado)
    // ============================================

    public function index(Request $request)
    {
        $shares = SharedAccess::where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($s) {
                $proyectos = Proyecto::whereIn('id', $s->proyecto_ids ?? [])->get(['id', 'nombre']);
                return [
                    'id' => $s->id,
                    'email' => $s->email,
                    'name' => $s->name,
                    'role' => $s->role,
                    'active' => $s->active,
                    'proyecto_ids' => $s->proyecto_ids,
                    'proyectos' => $proyectos,
                    'last_access_at' => $s->last_access_at,
                    'expires_at' => $s->expires_at,
                    'created_at' => $s->created_at,
                    'link' => url('/shared/' . $s->token),
                ];
            });

        return response()->json($shares);
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'name' => 'required|string|max:100',
            'role' => 'required|in:view,edit',
            'proyecto_ids' => 'required|array|min:1',
            'proyecto_ids.*' => 'integer|exists:proyectos,id',
            'expires_at' => 'nullable|date|after:now',
        ]);

        $user = $request->user();

        // Verificar que los proyectos pertenecen al usuario
        $validIds = Proyecto::where('user_id', $user->id)
            ->whereIn('id', $request->proyecto_ids)
            ->pluck('id')
            ->toArray();

        if (empty($validIds)) {
            return response()->json(['message' => 'Nessun progetto valido'], 422);
        }

        // Verificar si ya existe un share para este email
        $existing = SharedAccess::where('user_id', $user->id)
            ->where('email', $request->email)
            ->first();

        if ($existing) {
            // Actualizar el existente
            $existing->update([
                'name' => $request->name,
                'role' => $request->role,
                'proyecto_ids' => $validIds,
                'active' => true,
                'expires_at' => $request->expires_at,
            ]);
            $share = $existing;
        } else {
            $share = SharedAccess::create([
                'user_id' => $user->id,
                'email' => $request->email,
                'name' => $request->name,
                'token' => Str::random(48),
                'role' => $request->role,
                'proyecto_ids' => $validIds,
                'expires_at' => $request->expires_at,
            ]);
        }

        // Enviar email de invitación
        $this->sendInviteEmail($share, $user);

        return response()->json([
            'success' => true,
            'share' => $share,
            'link' => url('/shared/' . $share->token),
            'message' => 'Condivisione creata e email inviata a ' . $share->email,
        ]);
    }

    public function update(Request $request, SharedAccess $share)
    {
        if ($share->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Non autorizzato'], 403);
        }

        $request->validate([
            'role' => 'sometimes|in:view,edit',
            'proyecto_ids' => 'sometimes|array|min:1',
            'active' => 'sometimes|boolean',
            'expires_at' => 'nullable|date',
        ]);

        if ($request->has('proyecto_ids')) {
            $validIds = Proyecto::where('user_id', $request->user()->id)
                ->whereIn('id', $request->proyecto_ids)
                ->pluck('id')
                ->toArray();
            $share->proyecto_ids = $validIds;
        }

        if ($request->has('role')) $share->role = $request->role;
        if ($request->has('active')) $share->active = $request->active;
        if ($request->has('expires_at')) $share->expires_at = $request->expires_at;

        $share->save();

        return response()->json(['success' => true, 'share' => $share]);
    }

    public function destroy(Request $request, SharedAccess $share)
    {
        if ($share->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Non autorizzato'], 403);
        }

        $share->delete();
        return response()->json(['success' => true, 'message' => 'Condivisione rimossa']);
    }

    public function resend(Request $request, SharedAccess $share)
    {
        if ($share->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Non autorizzato'], 403);
        }

        $this->sendInviteEmail($share, $request->user());

        return response()->json(['success' => true, 'message' => 'Email inviata a ' . $share->email]);
    }

    // ============================================
    // Acceso externo (invitado con token)
    // ============================================

    public function accessByToken(Request $request, string $token)
    {
        $share = SharedAccess::where('token', $token)->first();

        if (!$share || !$share->isValid()) {
            return response()->json(['message' => 'Link non valido o scaduto'], 403);
        }

        $share->update(['last_access_at' => now()]);

        $proyectos = Proyecto::whereIn('id', $share->proyecto_ids ?? [])
            ->get(['id', 'nombre', 'descripcion', 'created_at']);

        return response()->json([
            'name' => $share->name,
            'email' => $share->email,
            'role' => $share->role,
            'owner' => $share->user->name ?? 'Utente',
            'proyectos' => $proyectos,
            'token' => $share->token,
            'expires_at' => $share->expires_at,
        ]);
    }

    public function sharedDataroom(Request $request, string $token, int $proyectoId)
    {
        $share = SharedAccess::where('token', $token)->first();

        if (!$share || !$share->isValid() || !$share->hasAccessTo($proyectoId)) {
            return response()->json(['message' => 'Accesso non autorizzato'], 403);
        }

        $share->update(['last_access_at' => now()]);

        $proyecto = Proyecto::with(['categorias.tipologias'])->find($proyectoId);
        if (!$proyecto) return response()->json(['message' => 'Progetto non trovato'], 404);

        // I contenuti privati non sono mai esposti via link di condivisione
        if ($proyecto->is_private) {
            return response()->json(['message' => 'Progetto non disponibile'], 403);
        }

        // Obtener documentos agrupados por categoría (escludendo i privati)
        $categorias = $proyecto->categorias
            ->filter(fn($cat) => !$cat->is_private)
            ->values()
            ->map(function ($cat) {
                return [
                    'id' => $cat->id,
                    'nombre' => $cat->nombre,
                    'documentos' => Documento::where('categoria_id', $cat->id)
                        ->where(function ($q) { $q->where('is_private', false)->orWhereNull('is_private'); })
                        ->get(['id', 'nombre', 'mime_type', 'tipologia_id', 'descripcion', 'fecha_documento', 'created_at'])
                        ->map(function ($doc) {
                            return [
                                'id' => $doc->id,
                                'nombre' => $doc->nombre,
                                'mime_type' => $doc->mime_type,
                                'descripcion' => $doc->descripcion,
                                'fecha_documento' => $doc->fecha_documento,
                                'created_at' => $doc->created_at,
                            ];
                        }),
                ];
            });

        return response()->json([
            'proyecto' => ['id' => $proyecto->id, 'nombre' => $proyecto->nombre],
            'categorias' => $categorias,
            'role' => $share->role,
            'expires_at' => $share->expires_at,
        ]);
    }

    public function sharedDownload(Request $request, string $token, int $documentoId)
    {
        $share = SharedAccess::where('token', $token)->first();
        if (!$share || !$share->isValid()) {
            return response()->json(['message' => 'Accesso non autorizzato'], 403);
        }

        $doc = Documento::find($documentoId);
        if (!$doc || !$share->hasAccessTo($doc->proyecto_id) || $this->docEsPrivado($doc)) {
            return response()->json(['message' => 'Documento non autorizzato'], 403);
        }

        if (!Storage::disk('local')->exists($doc->archivo)) {
            return response()->json(['message' => 'File non trovato'], 404);
        }

        return Storage::disk('local')->download($doc->archivo, $doc->nombre, [
            'Content-Type' => $doc->mime_type,
        ]);
    }

    // Anteprima inline (immagini, PDF, ecc.) per l'invitato
    public function sharedPreview(Request $request, string $token, int $documentoId)
    {
        $share = SharedAccess::where('token', $token)->first();
        if (!$share || !$share->isValid()) {
            return response()->json(['message' => 'Accesso non autorizzato'], 403);
        }

        $doc = Documento::find($documentoId);
        if (!$doc || !$share->hasAccessTo($doc->proyecto_id) || $this->docEsPrivado($doc)) {
            return response()->json(['message' => 'Documento non autorizzato'], 403);
        }

        if (!Storage::disk('local')->exists($doc->archivo)) {
            return response()->json(['message' => 'File non trovato'], 404);
        }

        return Storage::disk('local')->response($doc->archivo, $doc->nombre, [
            'Content-Type' => $doc->mime_type,
            'Content-Disposition' => 'inline; filename="' . $doc->nombre . '"',
        ]);
    }

    // Upload dall'invitato (solo ruolo edit)
    public function sharedUpload(Request $request, string $token)
    {
        $share = SharedAccess::where('token', $token)->first();
        if (!$share || !$share->isValid()) {
            return response()->json(['message' => 'Accesso non autorizzato'], 403);
        }
        if ($share->role !== 'edit') {
            return response()->json(['message' => 'Permesso di sola lettura'], 403);
        }

        $request->validate([
            'archivos'    => 'required|array|max:10',
            'archivos.*'  => 'file|max:51200',
            'proyecto_id' => 'required|integer',
        ]);

        $proyectoId = (int) $request->proyecto_id;
        if (!$share->hasAccessTo($proyectoId)) {
            return response()->json(['message' => 'Progetto non autorizzato'], 403);
        }
        $proyecto = Proyecto::find($proyectoId);
        if (!$proyecto || $proyecto->is_private) {
            return response()->json(['message' => 'Progetto non disponibile'], 403);
        }

        $resultados = [];
        foreach ($request->file('archivos') as $file) {
            try {
                $nombre = $file->getClientOriginalName();
                $hash   = @hash_file('sha256', $file->getRealPath()) ?: null;
                if ($hash) {
                    $dup = Documento::where('proyecto_id', $proyectoId)->where('hash', $hash)->first();
                    if ($dup) {
                        $resultados[] = ['success' => false, 'duplicate' => true, 'nombre' => $nombre, 'existing' => $dup->nombre];
                        continue;
                    }
                }

                $path     = $file->store("proyectos/{$proyectoId}", 'local');
                $mimeType = $file->getMimeType();
                $analisis = $this->claude->analizarDocumento($path, $mimeType);

                $categoria = Categoria::firstOrCreate(['proyecto_id' => $proyectoId, 'nombre' => $analisis['categoria']]);
                $tipologia = Tipologia::firstOrCreate(['categoria_id' => $categoria->id, 'nombre' => $analisis['tipologia']]);

                $doc = Documento::create([
                    'proyecto_id'     => $proyectoId,
                    'categoria_id'    => $categoria->id,
                    'tipologia_id'    => $tipologia->id,
                    'user_id'         => $share->user_id,
                    'nombre'          => $nombre,
                    'archivo'         => $path,
                    'mime_type'       => $mimeType,
                    'descripcion'     => $analisis['descrizione'],
                    'fecha_documento' => $analisis['data_documento'],
                    'fecha_scadenza'  => $analisis['data_scadenza'],
                    'categoria_ia'    => $analisis['categoria'],
                    'tipologia_ia'    => $analisis['tipologia'],
                    'hash'            => $hash,
                    'estado'          => ($analisis['success'] || !empty($analisis['oversized'])) ? 'completado' : 'error',
                ]);

                try {
                    $ext = new \App\Services\TextExtractorService();
                    $txt = $ext->extract($path, $mimeType);
                    if ($txt) $doc->update(['contenido_texto' => $txt]);
                } catch (\Exception $e) { /* ignore */ }

                try { \App\Models\Actividad::registrar($share->user_id, 'documento_caricato', "Caricato (condiviso): {$doc->nombre}", $proyectoId); } catch (\Exception $e) { /* ignore */ }

                $resultados[] = ['success' => true, 'nombre' => $nombre, 'oversized' => !empty($analisis['oversized'])];
            } catch (\Exception $e) {
                Log::error('shared upload error', ['error' => $e->getMessage()]);
                $resultados[] = ['success' => false, 'nombre' => $file->getClientOriginalName()];
            }
        }

        return response()->json(['success' => true, 'resultados' => $resultados]);
    }

    // L'invitato chiede al proprietario di estendere la scadenza
    public function requestExtension(Request $request, string $token)
    {
        $share = SharedAccess::where('token', $token)->first();
        if (!$share) {
            return response()->json(['message' => 'Link non valido'], 404);
        }

        $owner = $share->user;
        if (!$owner || !$owner->email) {
            return response()->json(['message' => 'Proprietario non disponibile'], 422);
        }

        $scadenza = $share->expires_at ? $share->expires_at->format('d/m/Y') : '—';
        $html = "<div style='font-family:Poppins,Arial,sans-serif;max-width:480px;margin:0 auto'>"
            . "<div style='background:linear-gradient(135deg,#F53003,#ff6a3d);padding:20px 24px;color:#fff;border-radius:12px 12px 0 0'><strong>Docum24</strong></div>"
            . "<div style='border:1px solid #eee;border-top:none;border-radius:0 0 12px 12px;padding:24px;color:#1b1b18'>"
            . "<h2 style='margin:0 0 10px;font-size:17px'>Richiesta di più tempo</h2>"
            . "<p style='font-size:14px;color:#555;line-height:1.6;margin:0'><strong>{$share->name}</strong> ({$share->email}) chiede di estendere l'accesso ai documenti che hai condiviso.</p>"
            . "<p style='font-size:13px;color:#777;margin:14px 0 0'>Scadenza attuale: <strong>{$scadenza}</strong></p>"
            . "<p style='font-size:12px;color:#999;margin:18px 0 0'>Puoi aggiornare la scadenza dalla sezione Condivisione in Docum24.</p>"
            . "</div></div>";

        try {
            Mail::html($html, function ($m) use ($owner, $share) {
                $m->to($owner->email)->subject("{$share->name} chiede più tempo — Docum24");
            });
        } catch (\Exception $e) {
            Log::error('extension request mail failed: ' . $e->getMessage());
            return response()->json(['message' => 'Invio non riuscito'], 500);
        }

        return response()->json(['success' => true]);
    }

    // Chatbot AI limitato ai documenti del progetto condiviso
    public function sharedChat(Request $request, string $token)
    {
        $share = SharedAccess::where('token', $token)->first();
        if (!$share || !$share->isValid()) {
            return response()->json(['message' => 'Accesso non autorizzato'], 403);
        }

        $data = $request->validate([
            'message'     => 'required|string|max:2000',
            'ids'         => 'nullable|array|max:20',
            'ids.*'       => 'integer',
            'historial'   => 'nullable|array',
            'lang'        => 'nullable|string|in:it,en,es',
        ]);

        // Senza file selezionati → modalità CATALOGO (cerca/elenca/riassume dai metadati)
        if (empty($data['ids'])) {
            $r = $this->catalogReply($share, $data['message'], $data['historial'] ?? [], $data['lang'] ?? null);
            return response()->json(['success' => true, 'response' => $r['response'], 'open_file' => $r['open_file'] ?? null]);
        }

        // Con file selezionati → chat sul CONTENUTO
        $docs = Documento::whereIn('id', $data['ids'])
            ->where('user_id', $share->user_id)
            ->get();

        $allowed = $docs
            ->filter(fn($d) => $share->hasAccessTo($d->proyecto_id) && !$this->docEsPrivado($d))
            ->pluck('id')->map(fn($x) => (int) $x)->values()->all();

        if (empty($allowed)) {
            return response()->json(['message' => 'Nessun documento valido'], 422);
        }

        $service = app(\App\Services\ChatDocumentService::class);
        $result  = $service->chat($allowed, $data['message'], $data['historial'] ?? [], $share->user_id, $data['lang'] ?? null);

        return response()->json([
            'success'  => true,
            'response' => $result['response'],
            'meta'     => $result['meta'] ?? null,
        ]);
    }

    // Risposta basata sull'elenco dei documenti condivisi (nomi/categorie/descrizioni)
    private function catalogReply(SharedAccess $share, string $message, array $historial, ?string $lang): array
    {
        $lines = [];
        foreach ($share->proyecto_ids ?? [] as $pid) {
            $proy = Proyecto::find($pid);
            if (!$proy || $proy->is_private) continue;
            $lines[] = "PROGETTO: {$proy->nombre}";
            $cats = Categoria::where('proyecto_id', $pid)
                ->where(function ($q) { $q->where('is_private', false)->orWhereNull('is_private'); })
                ->get();
            foreach ($cats as $cat) {
                $docs = Documento::where('categoria_id', $cat->id)
                    ->where(function ($q) { $q->where('is_private', false)->orWhereNull('is_private'); })
                    ->get();
                foreach ($docs as $d) {
                    $fecha = $d->fecha_documento ? ' | ' . $d->fecha_documento : '';
                    $desc  = $d->descripcion ? ' | ' . mb_substr($d->descripcion, 0, 160) : '';
                    $lines[] = "(#{$d->id}) {$d->nombre} [{$cat->nombre}]{$fecha}{$desc}";
                }
            }
        }
        $catalogo = count($lines) ? implode("\n", $lines) : '(nessun documento)';

        $system = "Sei l'assistente di Docum24 per dei documenti condivisi. "
            . "Aiuti a cercare file, dire in quale progetto/categoria si trovano, aprirli e fare brevi riepiloghi, "
            . "basandoti SOLO sull'elenco qui sotto (ogni file ha un id tra parentesi come (#12)). "
            . "Non inventare contenuti non presenti. Per il dettaglio del CONTENUTO di un file, invita a selezionarlo con la casella.\n\n"
            . "Rispondi SEMPRE e SOLO con un JSON valido, senza markdown, con questi campi:\n"
            . "{\"reply\": \"testo per l'utente\", \"open_file_id\": <id numerico del file se l'utente chiede di APRIRE/VEDERE/MOSTRARE un file specifico, altrimenti null>}\n"
            . "Quando apri un file, nel reply conferma brevemente quale file stai aprendo.\n\n"
            . "ELENCO DOCUMENTI:\n{$catalogo}"
            . \App\Support\LangInstruction::for($lang ?: 'it');

        $messages = [];
        foreach ($historial as $m) {
            if (!empty($m['role']) && !empty($m['content'])) {
                $messages[] = ['role' => $m['role'], 'content' => $m['content']];
            }
        }
        $messages[] = ['role' => 'user', 'content' => $message];

        try {
            $resp = Http::withHeaders([
                    'x-api-key'         => config('services.anthropic.key'),
                    'anthropic-version' => '2023-06-01',
                    'content-type'      => 'application/json',
                ])
                ->timeout(40)
                ->post('https://api.anthropic.com/v1/messages', [
                    'model'      => 'claude-haiku-4-5-20251001',
                    'max_tokens' => 900,
                    'system'     => $system,
                    'messages'   => $messages,
                ]);

            $raw = $resp->json('content.0.text') ?: '';
            $reply = $raw;
            $openFile = null;

            if (preg_match('/\{.*\}/s', $raw, $mm)) {
                $parsed = json_decode($mm[0], true);
                if (is_array($parsed)) {
                    $reply = $parsed['reply'] ?? $raw;
                    $fid = $parsed['open_file_id'] ?? null;
                    if ($fid) {
                        $doc = Documento::find((int) $fid);
                        if ($doc && $share->hasAccessTo($doc->proyecto_id) && !$this->docEsPrivado($doc)) {
                            $openFile = ['id' => $doc->id, 'nombre' => $doc->nombre, 'mime_type' => $doc->mime_type];
                        }
                    }
                }
            }

            return ['response' => $reply ?: 'Mi dispiace, non ho una risposta.', 'open_file' => $openFile];
        } catch (\Exception $e) {
            Log::error('shared catalog chat error: ' . $e->getMessage());
            return ['response' => 'Errore nel servizio AI. Riprova.', 'open_file' => null];
        }
    }

    // Report dei documenti condivisi in CSV o PDF
    public function sharedReport(Request $request, string $token)
    {
        $share = SharedAccess::where('token', $token)->first();
        if (!$share || !$share->isValid()) {
            return response()->json(['message' => 'Accesso non autorizzato'], 403);
        }

        $format = $request->query('format', 'pdf') === 'csv' ? 'csv' : 'pdf';
        $nonPrivate = function ($q) { $q->where('is_private', false)->orWhereNull('is_private'); };

        // Raccogli i documenti condivisi (non privati) raggruppati per progetto/categoria
        $grupos = [];
        foreach ($share->proyecto_ids ?? [] as $pid) {
            $proy = Proyecto::find($pid);
            if (!$proy || $proy->is_private) continue;
            $cats = Categoria::where('proyecto_id', $pid)->where($nonPrivate)->get();
            $catData = [];
            foreach ($cats as $cat) {
                $docs = Documento::where('categoria_id', $cat->id)->where($nonPrivate)->with('tipologia')->get();
                if ($docs->isEmpty()) continue;
                $catData[] = ['categoria' => $cat->nombre, 'docs' => $docs];
            }
            if ($catData) $grupos[] = ['proyecto' => $proy->nombre, 'cats' => $catData];
        }

        $fname = 'report_' . now()->format('Ymd_His');

        if ($format === 'csv') {
            $out = "\xEF\xBB\xBF"; // BOM per Excel
            $out .= "Progetto,Categoria,Tipologia,Nome,Data,Descrizione\n";
            $esc = fn($v) => '"' . str_replace('"', '""', (string) $v) . '"';
            foreach ($grupos as $g) {
                foreach ($g['cats'] as $c) {
                    foreach ($c['docs'] as $d) {
                        $out .= implode(',', [
                            $esc($g['proyecto']), $esc($c['categoria']),
                            $esc($d->tipologia->nombre ?? ''), $esc($d->nombre),
                            $esc($d->fecha_documento ?? ''), $esc($d->descripcion ?? ''),
                        ]) . "\n";
                    }
                }
            }
            return response($out, 200, [
                'Content-Type'        => 'text/csv; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="' . $fname . '.csv"',
            ]);
        }

        // PDF via markdown + ReporteGeneratorService (Dompdf)
        $md = "# Report documenti condivisi\n\n";
        $total = 0;
        foreach ($grupos as $g) {
            $md .= "## {$g['proyecto']}\n\n";
            foreach ($g['cats'] as $c) {
                $md .= "### {$c['categoria']}\n\n";
                foreach ($c['docs'] as $d) {
                    $total++;
                    $fecha = $d->fecha_documento ? " ({$d->fecha_documento})" : '';
                    $tip = $d->tipologia->nombre ?? '';
                    $md .= "- **{$d->nombre}**" . ($tip ? " — {$tip}" : '') . $fecha . "\n";
                    if ($d->descripcion) $md .= "  " . mb_substr($d->descripcion, 0, 300) . "\n";
                }
                $md .= "\n";
            }
        }
        if ($total === 0) $md .= "_Nessun documento._\n";

        try {
            $path = app(\App\Services\ReporteGeneratorService::class)->generarPDF($md, 'Documenti condivisi');
            return response()->download($path, $fname . '.pdf', ['Content-Type' => 'application/pdf'])->deleteFileAfterSend(true);
        } catch (\Exception $e) {
            Log::error('shared report pdf error: ' . $e->getMessage());
            return response()->json(['message' => 'Errore nella generazione del PDF'], 500);
        }
    }

    // File caricati di recente (per il badge di notifica dell'invitato)
    public function sharedUpdates(Request $request, string $token)
    {
        $share = SharedAccess::where('token', $token)->first();
        if (!$share || !$share->isValid()) {
            return response()->json(['message' => 'Accesso non autorizzato'], 403);
        }

        $since = null;
        if ($request->filled('since')) {
            try { $since = \Carbon\Carbon::parse($request->query('since')); } catch (\Exception $e) { $since = null; }
        }

        $nonPrivate = function ($q) { $q->where('is_private', false)->orWhereNull('is_private'); };

        // Categorie non private dei progetti condivisi non privati
        $catIds = [];
        foreach ($share->proyecto_ids ?? [] as $pid) {
            $proy = Proyecto::find($pid);
            if (!$proy || $proy->is_private) continue;
            $catIds = array_merge($catIds, Categoria::where('proyecto_id', $pid)->where($nonPrivate)->pluck('id')->all());
        }

        $q = Documento::whereIn('categoria_id', $catIds)->where($nonPrivate);
        if ($since) $q->where('created_at', '>', $since);

        $items = $q->orderByDesc('created_at')->limit(50)->get()
            ->map(fn($d) => [
                'id'         => $d->id,
                'nombre'     => $d->nombre,
                'mime_type'  => $d->mime_type,
                'created_at' => $d->created_at,
            ]);

        return response()->json(['count' => $items->count(), 'items' => $items]);
    }

    private function docEsPrivado(Documento $doc): bool
    {
        if ($doc->is_private) return true;
        $cat = $doc->categoria_id ? Categoria::find($doc->categoria_id) : null;
        if ($cat && $cat->is_private) return true;
        $proy = $doc->proyecto_id ? Proyecto::find($doc->proyecto_id) : null;
        if ($proy && $proy->is_private) return true;
        return false;
    }

    // ============================================
    // Email
    // ============================================

    private function sendInviteEmail(SharedAccess $share, $owner)
    {
        $link = config('app.frontend_url', 'https://app.docum24.com') . '/shared/' . $share->token;
        $ownerName = $owner->name ?? 'Un utente';
        $proyectos = Proyecto::whereIn('id', $share->proyecto_ids ?? [])->pluck('nombre')->toArray();
        $proyectosText = implode(', ', $proyectos);
        $roleText = $share->role === 'edit' ? 'Collaboratore (modifica)' : 'Visualizzatore (sola lettura)';

        $html = "
        <div style='font-family:-apple-system,BlinkMacSystemFont,Segoe UI,sans-serif;max-width:560px;margin:0 auto;'>
            <div style='text-align:center;padding:32px 0 24px;'>
                <img src='" . url('/images/logo.png') . "' height='28' alt='Docum24'>
            </div>
            <div style='background:#fff;border:1px solid #e3e3e0;border-radius:12px;padding:32px;'>
                <h2 style='font-size:20px;font-weight:600;margin:0 0 8px;color:#1b1b18;'>Hai ricevuto dei documenti</h2>
                <p style='font-size:14px;color:#706f6c;line-height:1.6;margin:0 0 20px;'>
                    <strong style='color:#1b1b18;'>{$ownerName}</strong> ha condiviso con te dei progetti su Docum24.
                </p>
                <div style='background:#f8f6f2;border-radius:8px;padding:14px 16px;margin-bottom:20px;'>
                    <div style='font-size:11px;color:#706f6c;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:6px;'>Progetti condivisi</div>
                    <div style='font-size:14px;font-weight:500;color:#1b1b18;'>{$proyectosText}</div>
                    <div style='font-size:12px;color:#706f6c;margin-top:4px;'>Ruolo: {$roleText}</div>
                </div>
                <a href='{$link}' style='display:inline-block;background:#F53003;color:#fff;padding:12px 28px;border-radius:8px;text-decoration:none;font-size:14px;font-weight:600;'>
                    Accedi ai documenti →
                </a>
                <p style='font-size:11px;color:#a8a7a3;margin-top:20px;line-height:1.5;'>
                    Se non riconosci questo invito, puoi ignorare questa email.
                </p>
            </div>
            <p style='text-align:center;font-size:11px;color:#a8a7a3;margin-top:16px;'>
                Docum24 — Gestione documentale con AI
            </p>
        </div>";

        try {
            Mail::html($html, function ($msg) use ($share, $ownerName) {
                $msg->to($share->email, $share->name)
                    ->subject("{$ownerName} ha condiviso dei documenti con te — Docum24");
            });
        } catch (\Exception $e) {
            \Log::error('Share email failed: ' . $e->getMessage());
        }
    }
}
