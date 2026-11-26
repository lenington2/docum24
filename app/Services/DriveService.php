<?php

namespace App\Services;

use App\Models\UserConnection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DriveService
{
    private string $baseUrl = 'https://www.googleapis.com/drive/v3';
    private UserConnection $connection;

    public function __construct(UserConnection $connection)
    {
        $this->connection = $connection;
        $this->refreshTokenIfNeeded();
    }

    /**
     * Buscar archivos en Drive
     */
    public function search(string $query = '', int $maxResults = 20, ?string $folderId = null): array
    {
        $q = "trashed = false";

        if ($query) {
            $q .= " and (name contains '{$query}' or fullText contains '{$query}')";
        }
        if ($folderId) {
            $q .= " and '{$folderId}' in parents";
        }

        $response = Http::withToken($this->connection->access_token)
            ->get("{$this->baseUrl}/files", [
                'q' => $q,
                'pageSize' => $maxResults,
                'fields' => 'files(id,name,mimeType,size,createdTime,modifiedTime,webViewLink,parents)',
                'orderBy' => 'modifiedTime desc',
            ]);

        if (!$response->successful()) {
            Log::error('Drive search failed', ['status' => $response->status(), 'body' => $response->body()]);
            return [];
        }

        return $response->json('files', []);
    }

    /**
     * Listar carpetas
     */
    public function listFolders(?string $parentId = null): array
    {
        $q = "mimeType = 'application/vnd.google-apps.folder' and trashed = false";
        if ($parentId) {
            $q .= " and '{$parentId}' in parents";
        }

        $response = Http::withToken($this->connection->access_token)
            ->get("{$this->baseUrl}/files", [
                'q' => $q,
                'pageSize' => 50,
                'fields' => 'files(id,name,createdTime)',
                'orderBy' => 'name',
            ]);

        return $response->successful() ? $response->json('files', []) : [];
    }

    /**
     * Descargar archivo
     */
    public function download(string $fileId): ?string
    {
        $response = Http::withToken($this->connection->access_token)
            ->get("{$this->baseUrl}/files/{$fileId}", [
                'alt' => 'media',
            ]);

        return $response->successful() ? $response->body() : null;
    }

    /**
     * Exportar Google Doc/Sheet/Slide como PDF
     */
    public function export(string $fileId, string $mimeType = 'application/pdf'): ?string
    {
        $response = Http::withToken($this->connection->access_token)
            ->get("{$this->baseUrl}/files/{$fileId}/export", [
                'mimeType' => $mimeType,
            ]);

        return $response->successful() ? $response->body() : null;
    }

    /**
     * Obtener metadata de un archivo
     */
    public function getFile(string $fileId): ?array
    {
        $response = Http::withToken($this->connection->access_token)
            ->get("{$this->baseUrl}/files/{$fileId}", [
                'fields' => 'id,name,mimeType,size,createdTime,modifiedTime,webViewLink,parents',
            ]);

        return $response->successful() ? $response->json() : null;
    }

    /**
     * Verificar si es un Google Doc/Sheet/Slide (necesita export en vez de download)
     */
    public function isGoogleFormat(string $mimeType): bool
    {
        return str_starts_with($mimeType, 'application/vnd.google-apps.');
    }

    /**
     * Mapear mime type de Google a extensión descargable
     */
    public function getExportMimeType(string $googleMime): string
    {
        return match ($googleMime) {
            'application/vnd.google-apps.document' => 'application/pdf',
            'application/vnd.google-apps.spreadsheet' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/vnd.google-apps.presentation' => 'application/pdf',
            default => 'application/pdf',
        };
    }

    public function getExportExtension(string $googleMime): string
    {
        return match ($googleMime) {
            'application/vnd.google-apps.document' => '.pdf',
            'application/vnd.google-apps.spreadsheet' => '.xlsx',
            'application/vnd.google-apps.presentation' => '.pdf',
            default => '.pdf',
        };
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
