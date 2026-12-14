<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;

class RegisterResponse implements RegisterResponseContract
{
    public function toResponse($request)
    {
        // Tras registrarse, va siempre a la página de verifica email
        return redirect()->route('verification.notice');
    }
}
