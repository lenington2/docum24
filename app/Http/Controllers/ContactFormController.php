<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

class ContactFormController extends Controller
{
    public function send(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:200',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:2000',
        ]);

        // Rate limit: 5 per hour per IP
        $key = 'contact-form:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return response()->json(['error' => 'Too many requests'], 429);
        }
        RateLimiter::hit($key, 3600);

        try {
            Mail::raw(
                "Nuovo messaggio dal sito Docum24\n\n" .
                "Nome: {$request->name}\n" .
                "Email: {$request->email}\n" .
                "Oggetto: {$request->subject}\n\n" .
                "Messaggio:\n{$request->message}\n\n" .
                "---\nLingua: {$request->lang}\nIP: {$request->ip()}",
                function ($mail) use ($request) {
                    $mail->to('lenington1@gmail.com')
                         ->replyTo($request->email, $request->name)
                         ->subject("Docum24 Contact: {$request->subject}");
                }
            );

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Contact form error', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Send failed'], 500);
        }
    }
}
