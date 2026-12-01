<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    private string $accountSid;
    private string $authToken;
    private string $fromNumber;
    private string $baseUrl;
    private string $provider; // 'twilio' o 'meta'

    public function __construct()
    {
        $this->provider = config('services.whatsapp.provider', 'twilio');

        if ($this->provider === 'twilio') {
            $this->accountSid = config('services.twilio.sid');
            $this->authToken = config('services.twilio.token');
            $this->fromNumber = config('services.twilio.whatsapp_from', 'whatsapp:+14155238886');
            $this->baseUrl = "https://api.twilio.com/2010-04-01/Accounts/{$this->accountSid}/Messages.json";
        } else {
            // Meta directo (legacy)
            $this->accountSid = config('services.whatsapp.phone_id');
            $this->authToken = config('services.whatsapp.token');
            $this->baseUrl = "https://graph.facebook.com/" . config('services.whatsapp.api_version', 'v21.0') . "/{$this->accountSid}";
        }
    }

    /**
     * Enviar mensaje de texto
     */
    public function sendText(string $to, string $message): array
    {
        if ($this->provider === 'twilio') {
            return $this->twilioSend($to, $message);
        }
        return $this->metaSendText($to, $message);
    }

    /**
     * Enviar documento por URL
     */
    public function sendDocument(string $to, string $url, string $filename, string $caption = ''): array
    {
        if ($this->provider === 'twilio') {
            $msg = $caption ? "{$caption}\n📎 {$filename}" : "📎 {$filename}";
            return $this->twilioSend($to, $msg, $url);
        }
        return $this->metaSendDocument($to, $url, $filename, $caption);
    }

    /**
     * Enviar imagen por URL
     */
    public function sendImage(string $to, string $url, string $caption = ''): array
    {
        if ($this->provider === 'twilio') {
            return $this->twilioSend($to, $caption ?: 'Immagine', $url);
        }
        return $this->metaSendImage($to, $url, $caption);
    }

    /**
     * Enviar SMS (solo Twilio)
     */
    public function sendSms(string $to, string $message, string $fromNumber = null): array
    {
        $to = $this->formatPhone($to);
        $from = $fromNumber ?: config('services.twilio.sms_from');

        if (!$from) {
            return ['success' => false, 'error' => 'Nessun numero SMS configurato'];
        }

        try {
            $response = Http::withBasicAuth($this->accountSid, $this->authToken)
                ->asForm()
                ->post($this->baseUrl, [
                    'To' => "+{$to}",
                    'From' => $from,
                    'Body' => $message,
                ]);

            $data = $response->json();
            Log::info('SMS sent', ['to' => $to, 'status' => $data['status'] ?? 'unknown']);

            return [
                'success' => !isset($data['code']),
                'sid' => $data['sid'] ?? null,
                'status' => $data['status'] ?? null,
                'error' => isset($data['code']) ? $data['message'] : null,
            ];
        } catch (\Exception $e) {
            Log::error('SMS error', ['to' => $to, 'error' => $e->getMessage()]);
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    // ============================================
    // Twilio methods
    // ============================================

    private function twilioSend(string $to, string $body, string $mediaUrl = null): array
    {
        $to = $this->formatPhone($to);

        $payload = [
            'To' => "whatsapp:+{$to}",
            'From' => $this->fromNumber,
            'Body' => $body,
        ];

        if ($mediaUrl) {
            $payload['MediaUrl'] = $mediaUrl;
        }

        try {
            $response = Http::withBasicAuth($this->accountSid, $this->authToken)
                ->asForm()
                ->post($this->baseUrl, $payload);

            $data = $response->json();
            Log::info('Twilio WhatsApp sent', [
                'to' => $to,
                'sid' => $data['sid'] ?? null,
                'status' => $data['status'] ?? 'unknown',
            ]);

            if (isset($data['code'])) {
                return [
                    'success' => false,
                    'error' => ['message' => $data['message'] ?? 'Errore Twilio'],
                ];
            }

            return [
                'success' => true,
                'sid' => $data['sid'],
                'status' => $data['status'],
            ];
        } catch (\Exception $e) {
            Log::error('Twilio WhatsApp error', ['error' => $e->getMessage()]);
            return ['success' => false, 'error' => ['message' => $e->getMessage()]];
        }
    }

    // ============================================
    // Meta direct methods (legacy)
    // ============================================

    private function metaSendText(string $to, string $message): array
    {
        $to = $this->formatPhone($to);
        $response = Http::withToken($this->authToken)
            ->post("{$this->baseUrl}/messages", [
                'messaging_product' => 'whatsapp',
                'to' => $to,
                'type' => 'text',
                'text' => ['body' => $message],
            ]);
        return $response->json();
    }

    private function metaSendDocument(string $to, string $url, string $filename, string $caption): array
    {
        $to = $this->formatPhone($to);
        $payload = [
            'messaging_product' => 'whatsapp',
            'to' => $to,
            'type' => 'document',
            'document' => ['link' => $url, 'filename' => $filename],
        ];
        if ($caption) $payload['document']['caption'] = $caption;
        $response = Http::withToken($this->authToken)->post("{$this->baseUrl}/messages", $payload);
        return $response->json();
    }

    private function metaSendImage(string $to, string $url, string $caption): array
    {
        $to = $this->formatPhone($to);
        $payload = [
            'messaging_product' => 'whatsapp',
            'to' => $to,
            'type' => 'image',
            'image' => ['link' => $url],
        ];
        if ($caption) $payload['image']['caption'] = $caption;
        $response = Http::withToken($this->authToken)->post("{$this->baseUrl}/messages", $payload);
        return $response->json();
    }

    /**
     * Formatear número (quitar +, espacios, guiones)
     */
    private function formatPhone(string $phone): string
    {
        return preg_replace('/[^0-9]/', '', $phone);
    }
}
