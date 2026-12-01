<?php

namespace App\Http\Controllers;

use App\Models\SharedAccess;
use App\Models\Proyecto;
use App\Models\Documento;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;

class SharedAccessController extends Controller
{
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

        // Obtener documentos agrupados por categoría
        $categorias = $proyecto->categorias->map(function ($cat) {
            return [
                'id' => $cat->id,
                'nombre' => $cat->nombre,
                'documentos' => Documento::where('categoria_id', $cat->id)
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
        ]);
    }

    public function sharedDownload(Request $request, string $token, int $documentoId)
    {
        $share = SharedAccess::where('token', $token)->first();
        if (!$share || !$share->isValid()) {
            return response()->json(['message' => 'Accesso non autorizzato'], 403);
        }

        $doc = Documento::find($documentoId);
        if (!$doc || !$share->hasAccessTo($doc->proyecto_id)) {
            return response()->json(['message' => 'Documento non autorizzato'], 403);
        }

        $path = storage_path('app/' . $doc->archivo);
        if (!file_exists($path)) {
            return response()->json(['message' => 'File non trovato'], 404);
        }

        return response()->download($path, $doc->nombre, [
            'Content-Type' => $doc->mime_type,
        ]);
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
