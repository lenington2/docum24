<?php

namespace App\Services;

use App\Models\UserConnection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GmailService
{
    private string $baseUrl = 'https://gmail.googleapis.com/gmail/v1/users/me';
    private UserConnection $connection;

    public function __construct(UserConnection $connection)
    {
        $this->connection = $connection;
        $this->refreshTokenIfNeeded();
    }

    /**
     * Buscar emails con filtros
     */
    public function search(array $filters, int $maxResults = 20): array
    {
        $query = $this->buildQuery($filters);

        $response = Http::withToken($this->connection->access_token)
            ->get("{$this->baseUrl}/messages", [
                'q' => $query,
                'maxResults' => $maxResults,
            ]);

        if (!$response->successful()) {
            Log::error('Gmail search failed', ['status' => $response->status(), 'body' => $response->body()]);
            return [];
        }

        $messages = $response->json('messages', []);
        $results = [];

        foreach ($messages as $msg) {
            $detail = $this->getMessage($msg['id']);
            if ($detail) {
                $results[] = $detail;
            }
        }

        return $results;
    }

    /**
     * Obtener detalle de un email
     */
    public function getMessage(string $messageId): ?array
    {
        $response = Http::withToken($this->connection->access_token)
            ->get("{$this->baseUrl}/messages/{$messageId}");

        if (!$response->successful()) return null;

        $data = $response->json();
        $headers = collect($data['payload']['headers'] ?? []);

        return [
            'id' => $data['id'],
            'threadId' => $data['threadId'],
            'subject' => $headers->firstWhere('name', 'Subject')['value'] ?? '(Senza oggetto)',
            'from' => $headers->firstWhere('name', 'From')['value'] ?? '',
            'date' => $headers->firstWhere('name', 'Date')['value'] ?? '',
            'snippet' => $data['snippet'] ?? '',
            'attachments' => $this->extractAttachmentInfo($data['payload']),
            'internalDate' => $data['internalDate'] ?? null,
        ];
    }

    /**
     * Descargar un adjunto
     */
    public function downloadAttachment(string $messageId, string $attachmentId): ?string
    {
        $response = Http::withToken($this->connection->access_token)
            ->get("{$this->baseUrl}/messages/{$messageId}/attachments/{$attachmentId}");

        if (!$response->successful()) return null;

        $data = $response->json('data');
        // Gmail usa base64url encoding
        return base64_decode(strtr($data, '-_', '+/'));
    }

    /**
     * Buscar emails con adjuntos desde un remitente (para import rules)
     */
    public function searchNewSince(array $filters, string $sinceDate): array
    {
        $filters['after'] = $sinceDate;
        $filters['has_attachment'] = true;
        return $this->search($filters, 50);
    }

    private function buildQuery(array $filters): string
    {
        $parts = [];

        if (!empty($filters['from'])) {
            $parts[] = "from:{$filters['from']}";
        }
        if (!empty($filters['subject'])) {
            $parts[] = "subject:{$filters['subject']}";
        }
        if (!empty($filters['has_attachment'])) {
            $parts[] = "has:attachment";
        }
        if (!empty($filters['after'])) {
            $parts[] = "after:{$filters['after']}";
        }
        if (!empty($filters['before'])) {
            $parts[] = "before:{$filters['before']}";
        }
        if (!empty($filters['label'])) {
            $parts[] = "label:{$filters['label']}";
        }
        if (!empty($filters['query'])) {
            $parts[] = $filters['query'];
        }

        return implode(' ', $parts);
    }

    private function extractAttachmentInfo(array $payload): array
    {
        $attachments = [];
        $this->findAttachments($payload, $attachments);
        return $attachments;
    }

    private function findAttachments(array $part, array &$attachments): void
    {
        if (!empty($part['filename']) && !empty($part['body']['attachmentId'])) {
            $attachments[] = [
                'id' => $part['body']['attachmentId'],
                'filename' => $part['filename'],
                'mimeType' => $part['mimeType'] ?? 'application/octet-stream',
                'size' => $part['body']['size'] ?? 0,
            ];
        }

        foreach ($part['parts'] ?? [] as $subPart) {
            $this->findAttachments($subPart, $attachments);
        }
    }

    private function refreshTokenIfNeeded(): void
    {
        if (!$this->connection->isExpired()) return;
        if (!$this->connection->refresh_token) return;

        $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'client_id' => config('services.google.client_id'),
            'client_secret' => config('services.google.client_secret'),
            'refresh_token' => $this->connection->refresh_token,
            'grant_type' => 'refresh_token',
        ]);

        if ($response->successful()) {
            $this->connection->update([
                'access_token' => $response->json('access_token'),
                'token_expires_at' => now()->addSeconds($response->json('expires_in', 3600)),
            ]);
        }
    }
}
