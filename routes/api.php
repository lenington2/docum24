<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\TipologiaController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ActividadController;
use App\Http\Controllers\ConversacionController;
use App\Http\Controllers\ReporteChatController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\NotificaController;
use App\Http\Controllers\UrlFavoritaController;
use App\Http\Controllers\SupportChatController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\ClaudeController;
use App\Http\Controllers\WhatsAppController;
use App\Http\Controllers\TranscriptionController;
use App\Http\Controllers\ConnectionController;

// ─── Auth (público) ────────────────────────────
Route::post('/login', [AuthController::class, 'login']);

// ─── Social Auth (público) ─────────────────────
Route::get('/auth/{provider}/redirect', [\App\Http\Controllers\Api\SocialAuthController::class, 'redirect']);
Route::get('/auth/{provider}/callback', [\App\Http\Controllers\Api\SocialAuthController::class, 'callback']);
Route::get('/connections/drive/callback', [ConnectionController::class, 'callbackDrive']);
Route::get('/connections/contacts/callback', [ConnectionController::class, 'callbackContacts']);
Route::get('/connections/gmail/callback', [ConnectionController::class, 'callbackGmail']);
Route::post('/auth/{provider}/token', [\App\Http\Controllers\Api\SocialAuthController::class, 'tokenLogin']);


// Landing chatbot (público, rate limited)
Route::post("/landing-chat", [\App\Http\Controllers\LandingChatController::class, "send"]);


Route::post("/contact", [\App\Http\Controllers\ContactFormController::class, "send"]);

// ─── Protegidas con Sanctum ────────────────────

// Condivisione - accesso esterno (no auth, solo token)
Route::get('/shared/{token}', [\App\Http\Controllers\SharedAccessController::class, 'accessByToken']);
Route::get('/shared/{token}/proyecto/{proyecto}', [\App\Http\Controllers\SharedAccessController::class, 'sharedDataroom']);
Route::get('/shared/{token}/download/{documento}', [\App\Http\Controllers\SharedAccessController::class, 'sharedDownload']);
Route::get('/shared/{token}/preview/{documento}', [\App\Http\Controllers\SharedAccessController::class, 'sharedPreview']);
Route::post('/shared/{token}/upload', [\App\Http\Controllers\SharedAccessController::class, 'sharedUpload']);
Route::post('/shared/{token}/request-extension', [\App\Http\Controllers\SharedAccessController::class, 'requestExtension'])->middleware('throttle:3,60');
Route::post('/shared/{token}/chat', [\App\Http\Controllers\SharedAccessController::class, 'sharedChat'])->middleware('throttle:30,1');
Route::get('/shared/{token}/report', [\App\Http\Controllers\SharedAccessController::class, 'sharedReport']);
Route::get('/shared/{token}/updates', [\App\Http\Controllers\SharedAccessController::class, 'sharedUpdates']);

Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/user/lang', [AuthController::class, 'updateLang']);

    // Tokens / Plan
    Route::get('/user/tokens', function () {
        $service = new \App\Services\TokenService();
        return response()->json($service->getHeaderData(\Illuminate\Support\Facades\Auth::user()));
    });

    // Proyectos
    Route::get('/contacts', [\App\Http\Controllers\ContactController::class, 'index']);
    Route::post('/contacts', [\App\Http\Controllers\ContactController::class, 'store']);
    Route::put('/contacts/{contact}', [\App\Http\Controllers\ContactController::class, 'update']);
    Route::delete('/contacts/{contact}', [\App\Http\Controllers\ContactController::class, 'destroy']);

    Route::post('/proyectos/{proyecto}/organize', [\App\Http\Controllers\OrganizeController::class, 'organize']);

    Route::get('/dashboard/stats', [\App\Http\Controllers\DashboardController::class, 'stats']);

    Route::get('/proyectos', [ProyectoController::class, 'index']);
    Route::post('/proyectos', [ProyectoController::class, 'store']);
    Route::put('/proyectos/{proyecto}', [ProyectoController::class, 'update']);
    Route::delete('/proyectos/{proyecto}', [ProyectoController::class, 'destroy']);

    // Categorías
    Route::get('/proyectos/{proyecto}/categorias', [CategoriaController::class, 'index']);
    Route::post('/categorias', [CategoriaController::class, 'store']);
    Route::put('/categorias/{categoria}', [CategoriaController::class, 'update']);
    Route::delete('/categorias/{categoria}', [CategoriaController::class, 'destroy']);

    // Tipologías
    Route::get('/categorias/{categoria}/tipologias', [TipologiaController::class, 'index']);
    Route::post('/tipologias', [TipologiaController::class, 'store']);
    Route::put('/tipologias/{tipologia}', [TipologiaController::class, 'update']);
    Route::delete('/tipologias/{tipologia}', [TipologiaController::class, 'destroy']);

    // Documentos
    Route::post('/documentos', [DocumentoController::class, 'store']);
    Route::post('/documentos/check-size', [DocumentoController::class, 'checkSize']);
    Route::post('/documentos/download-multiple', [DocumentoController::class, 'downloadMultiple']);
    Route::post("/documentos/send-email", [DocumentoController::class, "sendEmail"]);
    Route::post('/chat/con-documenti', [DocumentoController::class, 'chatConDocumenti']);
    Route::get('/proyectos/{proyecto}/dataroom', [DocumentoController::class, 'porProyecto']);
    Route::delete('/documentos/{documento}', [DocumentoController::class, 'destroy']);
    Route::get('/documentos/{documento}/download', [DocumentoController::class, 'download']);
    Route::get('/documentos/{documento}/info', [DocumentoController::class, 'info']);
    Route::put('/documentos/{documento}', [DocumentoController::class, 'update']);
    Route::get('/documentos/{documento}/preview-token', [DocumentoController::class, 'previewToken']);
    Route::get('/documentos/{documento}/preview', [DocumentoController::class, 'preview']);
    Route::get('/documentos/buscar', [DocumentoController::class, 'buscar']);
    
    Route::get('/documentos/buscar-chat', [DocumentoController::class, 'buscarParaChat']);

    // AI
    Route::post('/claude/analizar', [ClaudeController::class, 'analizarYGuardar']);
    Route::post('/chat/send', [ChatController::class, 'send']);
    Route::post('/chat/v2/send', [ChatController::class, 'sendV2']);
    Route::post('/user/business-prompt', [ChatController::class, 'generarBusinessPrompt']);

    // Conversaciones
    Route::get('/conversaciones/by-session/{session_id}', function ($session_id) {
        $conv = \App\Models\Conversacion::where('session_id', $session_id)
            ->where('user_id', \Illuminate\Support\Facades\Auth::id())
            ->firstOrFail();
        return response()->json($conv);
    });
    Route::get('/conversaciones', [ConversacionController::class, 'index']);
    Route::get('/conversaciones/{conversacion}', [ConversacionController::class, 'show']);
    Route::put('/conversaciones/{conversacion}', [ConversacionController::class, 'update']);
    Route::delete('/conversaciones/{conversacion}', [ConversacionController::class, 'destroy']);

    // Actividades
    Route::get('/actividades', [ActividadController::class, 'index']);

    // Reportes
    Route::get('/report/proyectos', [ReporteChatController::class, 'proyectos']);
    Route::post('/report/generar', [ReporteChatController::class, 'generar']);

    // Empresa
    Route::get('/empresa', [EmpresaController::class, 'show']);
    Route::post('/empresa', [EmpresaController::class, 'update']);

    // Notifiche
    Route::get('/notifiche', [NotificaController::class, 'index']);
    Route::post('/notifiche', [NotificaController::class, 'store']);
    Route::delete('/notifiche/{notifica}', [NotificaController::class, 'destroy']);

    // URL Favoritas
    Route::get('/url-favoritas', [UrlFavoritaController::class, 'index']);
    Route::post('/url-favoritas', [UrlFavoritaController::class, 'store']);
    Route::delete('/url-favoritas/{urlFavorita}', [UrlFavoritaController::class, 'destroy']);

    // Soporte
    Route::post('/support/chat', [SupportChatController::class, 'send']);

    // Teams
    Route::get('/teams', [TeamController::class, 'index']);
    Route::post('/teams', [TeamController::class, 'store']);
    Route::put('/teams/{team}', [TeamController::class, 'update']);
    Route::delete('/teams/{team}', [TeamController::class, 'destroy']);
    Route::post('/teams/{team}/invite', [TeamController::class, 'invite']);
    Route::post('/teams/{team}/members/{member}/role', [TeamController::class, 'updateRole']);
    Route::delete('/teams/{team}/members/{member}', [TeamController::class, 'removeMember']);
    Route::post('/teams/{team}/projects', [TeamController::class, 'assignProject']);
    Route::post('/teams/{team}/switch', [TeamController::class, 'switchTeam']);

    // Transcription (Whisper)
    Route::post('/transcribe', [TranscriptionController::class, 'transcribe']);

    // WhatsApp
    Route::post('/whatsapp/send-document', [WhatsAppController::class, 'sendDocument']);
    Route::post('/whatsapp/send-message', [WhatsAppController::class, 'sendMessage']);


    // Connections & Import Rules
    Route::get('/connections', [ConnectionController::class, 'index']);
    Route::delete('/connections/{provider}', [ConnectionController::class, 'disconnect']);
    Route::get('/connections/drive/connect', [ConnectionController::class, 'connectDrive']);
    Route::get('/connections/contacts/connect', [\App\Http\Controllers\ConnectionController::class, 'connectContacts']);
    Route::post('/connections/contacts/sync', [\App\Http\Controllers\ConnectionController::class, 'syncContacts']);
    Route::get('/connections/gmail/connect', [ConnectionController::class, 'connectGmail']);

    // Condivisione - gestione (autenticato)
    Route::get('/shares', [\App\Http\Controllers\SharedAccessController::class, 'index']);
    Route::post('/shares', [\App\Http\Controllers\SharedAccessController::class, 'store']);
    Route::put('/shares/{share}', [\App\Http\Controllers\SharedAccessController::class, 'update']);
    Route::delete('/shares/{share}', [\App\Http\Controllers\SharedAccessController::class, 'destroy']);
    Route::post('/shares/{share}/resend', [\App\Http\Controllers\SharedAccessController::class, 'resend']);

    // Privacy (2FA unlock + toggle private at 3 levels)
    Route::post('/privacy/send-code', [\App\Http\Controllers\PrivacyController::class, 'sendCode'])->middleware('throttle:6,1');
    Route::post('/privacy/verify-code', [\App\Http\Controllers\PrivacyController::class, 'verifyCode'])->middleware('throttle:12,1');
    Route::get('/privacy/status', [\App\Http\Controllers\PrivacyController::class, 'status']);
    Route::post('/privacy/toggle', [\App\Http\Controllers\PrivacyController::class, 'toggle']);


    Route::get('/import-rules', [ConnectionController::class, 'rules']);
    Route::post('/import-rules', [ConnectionController::class, 'createRule']);
    Route::post('/import-rules/{rule}/toggle', [ConnectionController::class, 'toggleRule']);
    Route::delete('/import-rules/{rule}', [ConnectionController::class, 'deleteRule']);

});
