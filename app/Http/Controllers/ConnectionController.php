<?php

namespace App\Http\Controllers;

use App\Models\UserConnection;
use App\Models\ImportRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class ConnectionController extends Controller
{
    /**
     * Listar conexiones del usuario
     */
    public function index()
    {
        $connections = UserConnection::where('user_id', Auth::id())
            ->get()
            ->map(fn($c) => [
                'id' => $c->id,
                'provider' => $c->provider,
                'email' => $c->email,
                'active' => $c->active,
                'connected_at' => $c->created_at->format('d/m/Y'),
            ]);

        return response()->json($connections);
    }

    /**
     * Iniciar OAuth para conectar Gmail
     */
    public function connectGmail()
    {
        return Socialite::driver('google')
            ->stateless()
            ->redirectUrl(config('services.google_gmail.redirect'))
            ->scopes([
                'https://www.googleapis.com/auth/gmail.readonly',
                'https://www.googleapis.com/auth/gmail.labels',
            ])
            ->with([
                'access_type' => 'offline',
                'prompt' => 'consent',
                'state' => 'gmail_connect',
            ])
            ->redirect();
    }

    /**
     * Callback OAuth para Gmail
     */
    public function callbackGmail(Request $request)
    {
        try {
            $socialUser = Socialite::driver('google')
                ->stateless()
                ->redirectUrl(config('services.google_gmail.redirect'))
                ->user();

            $user = Auth::user();

            // Si no hay usuario logueado, buscar por state/session
            if (!$user) {
                // Intentar obtener usuario del token en cookie/session
                $token = $request->cookie('auth_token') ?? session('auth_token');
                if ($token) {
                    $user = \Laravel\Sanctum\PersonalAccessToken::findToken($token)?->tokenable;
                }
            }

            if (!$user) {
                return redirect(config('app.frontend_url', 'https://app.docum24.com')
                    . '/settings?error=not_authenticated');
            }

            UserConnection::updateOrCreate(
                ['user_id' => $user->id, 'provider' => 'gmail'],
                [
                    'access_token' => $socialUser->token,
                    'refresh_token' => $socialUser->refreshToken,
                    'token_expires_at' => now()->addSeconds($socialUser->expiresIn ?? 3600),
                    'email' => $socialUser->getEmail(),
                    'scopes' => ['gmail.readonly', 'gmail.labels'],
                    'active' => true,
                ]
            );

            $frontendUrl = config('app.frontend_url', 'https://app.docum24.com');
            return redirect("{$frontendUrl}/settings?connected=gmail");

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Gmail connect failed', ['error' => $e->getMessage()]);
            return redirect(config('app.frontend_url', 'https://app.docum24.com')
                . '/settings?error=gmail_connect_failed');
        }
    }


    /**
     * Iniciar OAuth para conectar Google Drive
     */
    public function connectDrive()
    {
        return Socialite::driver('google')
            ->stateless()
            ->redirectUrl(config('services.google_drive.redirect'))
            ->scopes([
                'https://www.googleapis.com/auth/drive.readonly',
            ])
            ->with([
                'access_type' => 'offline',
                'prompt' => 'consent',
                'state' => 'drive_connect',
            ])
            ->redirect();
    }

    /**
     * Callback OAuth para Drive
     */
    public function callbackDrive(Request $request)
    {
        try {
            $socialUser = Socialite::driver('google')
                ->stateless()
                ->redirectUrl(config('services.google_drive.redirect'))
                ->user();

            $user = Auth::user();
            if (!$user) {
                $token = $request->cookie('auth_token') ?? session('auth_token');
                if ($token) {
                    $user = \Laravel\Sanctum\PersonalAccessToken::findToken($token)?->tokenable;
                }
            }

            if (!$user) {
                return redirect(config('app.frontend_url', 'https://app.docum24.com')
                    . '/settings?error=not_authenticated');
            }

            UserConnection::updateOrCreate(
                ['user_id' => $user->id, 'provider' => 'drive'],
                [
                    'access_token' => $socialUser->token,
                    'refresh_token' => $socialUser->refreshToken,
                    'token_expires_at' => now()->addSeconds($socialUser->expiresIn ?? 3600),
                    'email' => $socialUser->getEmail(),
                    'scopes' => ['drive.readonly'],
                    'active' => true,
                ]
            );

            $frontendUrl = config('app.frontend_url', 'https://app.docum24.com');
            return redirect("{$frontendUrl}/settings?connected=drive");

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Drive connect failed', ['error' => $e->getMessage()]);
            return redirect(config('app.frontend_url', 'https://app.docum24.com')
                . '/settings?error=drive_connect_failed');
        }
    }

    /**
     * Desconectar un servicio
     */
    public function disconnect(string $provider)
    {
        UserConnection::where('user_id', Auth::id())
            ->where('provider', $provider)
            ->delete();

        // Desactivar reglas asociadas
        ImportRule::where('user_id', Auth::id())
            ->where('provider', $provider)
            ->update(['active' => false]);

        return response()->json(['success' => true]);
    }

    /**
     * Listar reglas de importación
     */
    public function rules()
    {
        $rules = ImportRule::where('user_id', Auth::id())
            ->with(['proyecto:id,nombre', 'categoria:id,nombre', 'tipologia:id,nombre'])
            ->get();

        return response()->json($rules);
    }

    /**
     * Crear regla de importación
     */
    public function createRule(Request $request)
    {
        $request->validate([
            'provider' => 'required|in:gmail,drive',
            'name' => 'required|string|max:255',
            'filters' => 'required|array',
            'proyecto_id' => 'required|exists:proyectos,id',
            'categoria_id' => 'nullable|exists:categorias,id',
            'tipologia_id' => 'nullable|exists:tipologias,id',
            'frequency' => 'in:daily,hourly',
        ]);

        // Verificar que tiene la conexión activa
        $connection = UserConnection::where('user_id', Auth::id())
            ->where('provider', $request->provider)
            ->where('active', true)
            ->first();

        if (!$connection) {
            return response()->json([
                'success' => false,
                'error' => "Devi prima collegare {$request->provider}",
            ], 422);
        }

        $rule = ImportRule::create([
            'user_id' => Auth::id(),
            'provider' => $request->provider,
            'name' => $request->name,
            'filters' => $request->filters,
            'proyecto_id' => $request->proyecto_id,
            'categoria_id' => $request->categoria_id,
            'tipologia_id' => $request->tipologia_id,
            'auto_categorize' => $request->auto_categorize ?? true,
            'frequency' => $request->frequency ?? 'daily',
        ]);

        return response()->json(['success' => true, 'rule' => $rule]);
    }

    /**
     * Toggle regla activa/inactiva
     */
    public function toggleRule(ImportRule $rule)
    {
        if ($rule->user_id !== Auth::id()) abort(403);

        $rule->update(['active' => !$rule->active]);

        return response()->json(['success' => true, 'active' => $rule->active]);
    }

    /**
     * Eliminar regla
     */
    public function deleteRule(ImportRule $rule)
    {
        if ($rule->user_id !== Auth::id()) abort(403);

        $rule->delete();

        return response()->json(['success' => true]);
    }
}
