<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Documento;
use App\Models\Proyecto;
use App\Support\PrivacyUnlock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class PrivacyController extends Controller
{
    /** Send a 6-digit unlock code to the owner's email. */
    public function sendCode(Request $request)
    {
        $user = Auth::user();
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        PrivacyUnlock::putCode($user->id, $code);

        $lang = in_array($user->lang ?? 'it', ['it', 'en', 'es'], true) ? $user->lang : 'it';
        $tx = [
            'it' => ['subj' => 'Codice di sblocco Docum24', 'title' => 'Codice di sblocco', 'intro' => 'Usa questo codice per sbloccare i contenuti privati. Scade tra 10 minuti.', 'ignore' => 'Se non hai richiesto tu questo codice, ignora questa email.'],
            'en' => ['subj' => 'Docum24 unlock code', 'title' => 'Unlock code', 'intro' => 'Use this code to unlock your private content. It expires in 10 minutes.', 'ignore' => "If you didn't request this code, ignore this email."],
            'es' => ['subj' => 'Código de desbloqueo Docum24', 'title' => 'Código de desbloqueo', 'intro' => 'Usa este código para desbloquear tu contenido privado. Caduca en 10 minutos.', 'ignore' => 'Si no solicitaste este código, ignora este email.'],
        ][$lang];

        $html = '<div style="font-family:Poppins,Arial,sans-serif;max-width:460px;margin:0 auto;border:1px solid #eee;border-radius:14px;overflow:hidden">'
            . '<div style="background:linear-gradient(135deg,#F53003,#ff6a3d);padding:22px 24px;color:#fff">'
            . '<div style="font-size:18px;font-weight:700">Docum24</div></div>'
            . '<div style="padding:28px 24px;color:#1b1b18">'
            . '<h2 style="margin:0 0 8px;font-size:18px">' . $tx['title'] . '</h2>'
            . '<p style="margin:0 0 20px;font-size:14px;color:#555;line-height:1.5">' . $tx['intro'] . '</p>'
            . '<div style="font-size:34px;font-weight:800;letter-spacing:10px;text-align:center;color:#F53003;background:#F5300310;border-radius:12px;padding:16px 0">' . $code . '</div>'
            . '<p style="margin:22px 0 0;font-size:12px;color:#999">' . $tx['ignore'] . '</p>'
            . '</div></div>';

        try {
            Mail::html($html, function ($m) use ($user, $tx) {
                $m->to($user->email)->subject($tx['subj']);
            });
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('privacy code mail failed', ['e' => $e->getMessage()]);
            return response()->json(['ok' => false, 'error' => 'mail_failed'], 500);
        }

        return response()->json(['ok' => true]);
    }

    /** Verify the code; on success unlock private content for the session window. */
    public function verifyCode(Request $request)
    {
        $data = $request->validate(['code' => 'required|string|max:10']);
        $user = Auth::user();

        if (PrivacyUnlock::checkCode($user->id, $data['code'])) {
            $until = PrivacyUnlock::unlock($user->id);
            return response()->json(['ok' => true, 'unlocked_until' => $until]);
        }
        return response()->json(['ok' => false, 'error' => 'invalid_code'], 422);
    }

    public function status()
    {
        $uid = Auth::id();
        return response()->json([
            'unlocked'       => PrivacyUnlock::isUnlocked($uid),
            'unlocked_until' => PrivacyUnlock::until($uid),
        ]);
    }

    /** Toggle private flag at any of the 3 levels (owner only). */
    public function toggle(Request $request)
    {
        $data = $request->validate([
            'type'       => 'required|in:proyecto,categoria,documento',
            'id'         => 'required|integer',
            'is_private' => 'required|boolean',
        ]);
        $uid = Auth::id();

        if ($data['type'] === 'proyecto') {
            $m = Proyecto::findOrFail($data['id']);
            if ($m->user_id !== $uid) abort(403);
        } elseif ($data['type'] === 'categoria') {
            $m = Categoria::with('proyecto')->findOrFail($data['id']);
            if (($m->proyecto->user_id ?? null) !== $uid) abort(403);
        } else {
            $m = Documento::findOrFail($data['id']);
            if ($m->user_id !== $uid) abort(403);
        }

        $m->is_private = $data['is_private'];
        $m->save();

        return response()->json(['ok' => true, 'is_private' => (bool) $m->is_private]);
    }
}
