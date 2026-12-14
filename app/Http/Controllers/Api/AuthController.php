<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            throw ValidationException::withMessages([
                'email' => ['Credenziali non valide.'],
            ]);
        }

        $user = Auth::user();
        $token = $user->createToken('app_docum24')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user'  => $user,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['success' => true]);
    }

    public function user(Request $request)
    {
        return response()->json($request->user());
    }

    public function updateLang(Request $request)
    {
        $data = $request->validate([
            'lang' => 'required|string|in:it,en,es',
        ]);
        $user = $request->user();
        $user->lang = $data['lang'];
        $user->save();
        return response()->json(['ok' => true, 'lang' => $user->lang]);
    }
}