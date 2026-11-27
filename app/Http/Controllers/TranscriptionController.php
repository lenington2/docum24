<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TranscriptionController extends Controller
{
    /**
     * Transcribir audio con Whisper (via Groq - gratis y ultra-rápido)
     * POST /api/transcribe
     * Body: multipart con 'audio' file
     */
    public function transcribe(Request $request)
    {
        $request->validate([
            'audio' => 'required|file|max:25600', // max 25MB
            'language' => 'nullable|string|max:5',
        ]);

        $file = $request->file('audio');
        $language = $request->input('language', 'it');

        try {
            $response = Http::withToken(config('services.groq.key'))
                ->timeout(30)
                ->attach(
                    'file',
                    file_get_contents($file->getRealPath()),
                    $file->getClientOriginalName()
                )
                ->post('https://api.groq.com/openai/v1/audio/transcriptions', [
                    'model' => 'whisper-large-v3',
                    'language' => $language,
                    'response_format' => 'json',
                ]);

            if ($response->successful()) {
                $text = $response->json('text', '');

                return response()->json([
                    'success' => true,
                    'text' => $text,
                ]);
            }

            Log::error('Groq Whisper error', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Transcription failed',
            ], 500);

        } catch (\Exception $e) {
            Log::error('Transcription error', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
