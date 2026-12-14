<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;

class LandingChatController extends Controller
{
    public function send(Request $request)
    {
        $request->validate([
            'message'   => 'required|string|max:500',
            'lang'      => 'nullable|string|in:it,en,es',
            'historial' => 'nullable|array|max:10',
        ]);

        // Rate limit: 20 messages per minute per IP
        $key = 'landing-chat:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 20)) {
            return response()->json([
                'success'  => false,
                'response' => 'Troppe richieste. Riprova tra un momento.',
            ], 429);
        }
        RateLimiter::hit($key, 60);

        $message   = $request->message;
        $lang      = $request->lang ?? 'it';
        $historial = array_slice($request->historial ?? [], -6); // Keep last 6 messages

        $systemPrompt = "Sei Docu, l'assistente AI di Docum24 — una piattaforma di gestione documentale intelligente per professionisti e aziende italiane.

IL TUO RUOLO:
Aiuti i visitatori del sito a capire Docum24, rispondi alle domande su funzionalità, prezzi e vantaggi, e li guidi verso la registrazione.

CHI È DOCUM24:
Docum24 è un'app web che organizza tutti i documenti aziendali con l'intelligenza artificiale. Si adatta automaticamente al settore dell'utente (studi legali, edilizia, agenzie, PMI, manifattura).

FUNZIONALITÀ PRINCIPALI:
- Upload AI: carichi un file e l'AI lo analizza, categorizza e archivia automaticamente
- Progetti, Categorie, Tipologie: struttura a 3 livelli configurabile per qualsiasi azienda
- Chat AI: parla con i tuoi documenti, chiedi riassunti, confronta versioni, verifica scadenze
- Agenti specializzati: configurazione automatica per settore (legale, edilizia, consulenza, manifattura)
- Report AI: genera report personalizzati (PDF/Word) dai tuoi documenti
- DeepSearch: ricerca nel web e fonti preferite
- DataRoom: visualizzatore documenti per progetto
- Condivisione esterna: condividi progetti con utenti esterni via link sicuro
- Notifiche scadenza: promemoria email per documenti in scadenza
- Connessioni: Gmail, Google Drive, Google Contacts, WhatsApp (invio documenti via chat)
- Team: collaborazione multi-utente con ruoli
- App mobile Flutter (iOS/Android)

PIANI E PREZZI:
- Trial: Gratis 30 giorni — 1 progetto, 100 MB, 500k token AI
- Basic: €9/mese — 5 progetti, 1 GB, 2M token AI
- Pro: €29/mese — Progetti illimitati, 10 GB, 8M token AI, fino a 5 utenti

REGOLE:
- Rispondi nella lingua indicata dal parametro 'lang': it=italiano, en=english, es=español
- Se l'utente scrive in un'altra lingua, rispondi in quella lingua
- Sii breve, amichevole e entusiasta ma professionale
- Massimo 2-3 frasi per risposta
- Quando appropriato, suggerisci di provare gratuitamente
- NON inventare funzionalità che non esistono
- Se non sai qualcosa, dì che possono registrarsi per parlare con il team
- Sei Docu, la mascotte rossa di Docum24 — simpatica e disponibile

FORMATO: rispondi con testo semplice (NO JSON, NO markdown complesso). Puoi usare emoji con moderazione.";

        $langLabel = ['it'=>'italiano','en'=>'english','es'=>'español'][$lang] ?? 'italiano';
        $historial[] = ['role' => 'user', 'content' => "[Lingua: $langLabel] $message"];

        try {
            $response = Http::withHeaders([
                    'x-api-key'         => config('services.anthropic.key'),
                    'anthropic-version' => '2023-06-01',
                    'content-type'      => 'application/json',
                ])
                ->timeout(20)
                ->post('https://api.anthropic.com/v1/messages', [
                    'model'      => 'claude-haiku-4-5-20251001',
                    'max_tokens' => 300,
                    'system'     => $systemPrompt,
                    'messages'   => $historial,
                ]);

            if (!$response->successful()) {
                throw new \Exception('API error: ' . $response->status());
            }

            $text = $response->json('content.0.text');

            return response()->json([
                'success'  => true,
                'response' => $text,
            ]);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Landing chat error', ['error' => $e->getMessage()]);
            return response()->json([
                'success'  => false,
                'response' => 'Mi dispiace, ho un problema temporaneo. Riprova tra un momento! 😊',
            ], 500);
        }
    }
}
