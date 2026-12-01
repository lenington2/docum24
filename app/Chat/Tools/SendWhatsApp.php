<?php

namespace App\Chat\Tools;

use App\Chat\ChatTool;
use App\Models\Documento;
use App\Services\WhatsAppService;
use App\Models\Contact;

class SendWhatsApp implements ChatTool
{
    public function definition(): array
    {
        return [
            'name' => 'send_whatsapp',
            'description' => "Invia messaggi e/o documenti tramite WhatsApp. Usa questo tool quando l'utente chiede di inviare un messaggio o documento su WhatsApp. Puoi specificare il numero di telefono OPPURE il nome del contatto (es: 'Isabella', 'Marco Rossi') e il sistema cercherà il numero nella rubrica. Richiede il numero di telefono del destinatario (con prefisso internazionale, es: +39 333 1234567) e l'ID o nome del documento.",
            'input_schema' => [
                'type' => 'object',
                'properties' => [
                    'telefono' => [
                        'type' => 'string',
                        'description' => 'Numero di telefono del destinatario con prefisso internazionale (es: +393331234567). Opzionale se viene fornito destinatario.',
                    ],
                    'destinatario' => [
                        'type' => 'string',
                        'description' => 'Nome del contatto nella rubrica (es: Isabella, Marco Rossi). Il sistema cercherà automaticamente il numero.',
                    ],
                    'documento_ids' => [
                        'type' => 'array',
                        'items' => ['type' => 'integer'],
                        'description' => 'Array di ID dei documenti da inviare',
                    ],
                    'file_name' => [
                        'type' => 'string',
                        'description' => 'Nome del file da cercare (se non hai gli ID)',
                    ],
                    'messaggio' => [
                        'type' => 'string',
                        'description' => 'Messaggio opzionale da accompagnare al documento',
                    ],
                ],
                'required' => [],
            ],
        ];
    }

    public function execute(array $input, $user): array
    {
        $telefono = $input['telefono'] ?? '';
        $destinatario = $input['destinatario'] ?? '';
        $contactName = '';

        // Se c'e un nome contatto, cercare nella rubrica
        if (!empty($destinatario) && empty($telefono)) {
            $contact = Contact::findByName($user->id, $destinatario);
            if ($contact && $contact->telefono) {
                $telefono = $contact->telefono;
                $contactName = $contact->fullName();
            } else if ($contact && !$contact->telefono) {
                return [
                    'tool_result' => "Ho trovato {$contact->fullName()} nella rubrica ma non ha un numero di telefono salvato. Aggiungi il numero al contatto.",
                ];
            } else {
                return [
                    'tool_result' => "Non ho trovato '{$destinatario}' nella rubrica. Vuoi che lo aggiunga? Dimmi nome e numero di telefono.",
                ];
            }
        }

        if (empty($telefono)) {
            return [
                'tool_result' => 'Serve il numero di telefono o il nome del contatto.',
            ];
        }

        // Recoger los documentos a enviar
        $docs = collect();

        if (!empty($input['documento_ids'])) {
            $docs = Documento::whereIn('id', $input['documento_ids'])
                ->where('user_id', $user->id)
                ->get();
        } elseif (!empty($input['file_name'])) {
            $doc = Documento::where('user_id', $user->id)
                ->whereRaw('LOWER(nombre) LIKE ?', ['%' . strtolower(trim($input['file_name'])) . '%'])
                ->orderBy('created_at', 'desc')
                ->first();

            if ($doc) {
                $docs = collect([$doc]);
            }
        }

        // Se non ci sono documenti ma c'e un messaggio, invia solo il testo
        if ($docs->isEmpty() && !empty($input['messaggio'])) {
            $service = new WhatsAppService();
            $result = $service->sendText($telefono, $input['messaggio']);

            if (isset($result['error'])) {
                return [
                    'tool_result' => 'Errore invio WhatsApp: ' . ($result['error']['message'] ?? 'Errore sconosciuto'),
                ];
            }

            return [
                'tool_result' => "Messaggio inviato via WhatsApp al numero {$telefono}.",
                'frontend_action' => 'whatsapp_sent',
                'frontend_payload' => ['telefono' => $telefono, 'count' => 0, 'text' => true],
            ];
        }

        if ($docs->isEmpty()) {
            return [
                'tool_result' => 'Nessun documento trovato da inviare. Specifica il nome del file o scrivi un messaggio da inviare.',
            ];
        }

        $service = new WhatsAppService();
        $sent = 0;
        $errors = [];

        // Enviar mensaje de texto primero si hay mensaje
        $messaggio = $input['messaggio'] ?? '';
        if ($messaggio) {
            $result = $service->sendText(
                $telefono,
                "📄 *{$user->name}* ti ha inviato dei documenti tramite Docum24:\n\n{$messaggio}"
            );
            if (isset($result['error'])) {
                return [
                    'tool_result' => 'Errore invio WhatsApp: ' . ($result['error']['message'] ?? 'Errore sconosciuto') . '. Verifica il numero di telefono.',
                ];
            }
        }

        // Enviar cada documento
        foreach ($docs as $doc) {
            $token = encrypt([
                'id' => $doc->id,
                'expires' => now()->addHours(24)->timestamp,
            ]);
            $url = url('/preview-public?token=' . urlencode($token));

            $filename = $doc->nombre_original ?? ($doc->nombre . '.' . $doc->extension);

            $result = $service->sendDocument(
                $telefono,
                $url,
                $filename,
                "Inviato da {$user->name} via Docum24"
            );

            if (isset($result['error'])) {
                $errors[] = $doc->nombre . ': ' . ($result['error']['message'] ?? 'errore');
            } else {
                $sent++;
            }
        }

        if ($sent === 0 && !empty($errors)) {
            return [
                'tool_result' => 'Errore invio WhatsApp: ' . implode(', ', $errors),
            ];
        }

        $docNames = $docs->pluck('nombre')->implode(', ');

        return [
            'tool_result' => "Ho inviato {$sent} documento/i ({$docNames}) via WhatsApp al numero {$telefono}.",
            'frontend_action' => 'whatsapp_sent',
            'frontend_payload' => [
                'telefono' => $telefono,
                'count' => $sent,
                'documents' => $docs->pluck('nombre')->toArray(),
            ],
        ];
    }
}
