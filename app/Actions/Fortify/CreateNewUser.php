<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    public function create(array $input): User
    {
        \Illuminate\Support\Facades\Log::info('Register attempt', [
            'email' => $input['email'] ?? 'none',
            'honeypot' => $input['website'] ?? 'empty',
            'ip' => request()->ip(),
        ]);

        // Honeypot — si viene relleno es un bot
        if (!empty($input['website'])) {
            \Illuminate\Support\Facades\Log::warning('Register blocked by honeypot', [
                'email' => $input['email'] ?? 'none',
            ]);
            abort(403, 'Bot detected');
        }

        // Anti-bot: verifica el token humano (set por JavaScript)
        if (empty($input['human_token'])) {
            \Illuminate\Support\Facades\Log::warning('Register blocked: no human token', [
                'email' => $input['email'] ?? 'none',
            ]);
            abort(422, 'Verifica di non essere un robot.');
        }

        // Anti-bot: el formulario debe tardar al menos 3 segundos (los bots son instantáneos)
        $formTime = (int) ($input['form_time'] ?? 0);
        $elapsed = (microtime(true) * 1000) - $formTime;
        if ($formTime > 0 && $elapsed < 3000) {
            \Illuminate\Support\Facades\Log::warning('Register blocked: too fast', [
                'email' => $input['email'] ?? 'none',
                'elapsed_ms' => $elapsed,
            ]);
            abort(422, 'Modulo inviato troppo velocemente.');
        }

        Validator::make($input, [
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password'      => $this->passwordRules(),
            'business_type' => ['nullable', 'string', 'max:255'],
            'ai_prompt'     => ['nullable', 'string'],
            'lang'          => ['nullable', 'string', 'in:it,en,es'],
            'terms'         => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['accepted', 'required'] : '',
        ])->validate();

        $user = User::create([
            'name'          => $input['name'],
            'email'         => $input['email'],
            'password'      => Hash::make($input['password']),
            'business_type' => $input['business_type'] ?? null,
            'ai_prompt'     => $input['ai_prompt'] ?? null,
            'lang'          => in_array($input['lang'] ?? 'it', ['it','en','es']) ? ($input['lang'] ?? 'it') : 'it',
        ]);

        // Crear Trial siempre
        (new \App\Services\TokenService())->crearTrialParaUsuario($user);

        // Guardar plan pendiente en session si eligió Basic o Pro
        if (!empty($input['selected_plan']) && $input['selected_plan'] !== 'Trial') {
            session(['pending_plan' => $input['selected_plan']]);
        }

        return $user;
    }
}
