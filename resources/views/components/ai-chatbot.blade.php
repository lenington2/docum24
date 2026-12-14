{{-- AI Chatbot Component - Visor Meteorológico --}}
{{-- @include('components.ai-chatbot') --}}

<div id="ai-chatbot-container">

    {{-- Pestaña lateral (se muestra cuando el FAB está oculto) --}}
    <div id="chatbot-side-tab" class="chatbot-side-tab" style="display:none;">
        <span class="side-tab-label">AI</span>
    </div>

    {{-- Botón Flotante --}}
    <button id="chatbot-toggle" class="chatbot-float-button" aria-label="Abrir chat AI">
        <svg class="chatbot-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
        </svg>
        <svg class="chatbot-close-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
        </svg>
        <span class="chatbot-notification-badge pulse" style="display: none;">1</span>
        {{-- Mini botón para ocultar el FAB --}}
        <span class="chatbot-hide-fab" id="chatbot-hide-fab" title="Ocultar botón">✕</span>
    </button>

    {{-- Tooltip de Notificación --}}
    <div class="chatbot-notification-tooltip" id="chatbotNotification">
        <div class="tooltip-arrow"></div>
        <div class="tooltip-header">
            <div class="tooltip-avatar"><span>AI</span></div>
            <div class="tooltip-title">
                <h4>Asistente AI Disponible</h4>
                <p>Visor Meteorológico</p>
            </div>
            <button class="tooltip-close" id="closeNotification">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>
        <div class="tooltip-body">
            <p>Hola <strong>{{ auth()->user()->name ?? 'Usuario' }}</strong>,</p>
            <p style="margin-top: 8px;">
                El <strong>Asistente AI</strong> está activo y listo para ayudarte.
                Consulta <strong>estaciones</strong>, <strong>datos meteorológicos</strong> y <strong>sensores</strong> directamente desde el chat.
            </p>
            <p style="margin-top: 8px; font-size: 12px; color: #6b7280;">
                Fase de prueba — ¡Tu feedback es muy importante! 🚀
            </p>
        </div>
        <div class="tooltip-footer">
            <button class="tooltip-btn tooltip-btn-secondary" id="dismissNotification">Más tarde</button>
            <button class="tooltip-btn tooltip-btn-primary" id="openChatFromNotification">Probar ahora</button>
        </div>
    </div>

    {{-- Modal del Chat --}}
    <div id="chatbot-modal" class="chatbot-modal">

        {{-- Header --}}
        <div class="chatbot-header">
            <div class="chatbot-header-content">
                <div class="chatbot-avatar"><span>AI</span></div>
                <div class="chatbot-header-text">
                    <h3>Asistente AI — Meteorológico</h3>
                    <p class="chatbot-status">
                        <span class="status-indicator"></span>
                        En línea
                    </p>
                </div>
            </div>
            <div class="chatbot-header-actions">
                {{-- NUEVO: Botón Historial --}}
                <button class="chatbot-action-btn" id="chatbot-history" title="Historial">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                </button>
                <button class="chatbot-action-btn" id="chatbot-clear" title="Limpiar chat">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="3 6 5 6 21 6"></polyline>
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                    </svg>
                </button>
                <button class="chatbot-action-btn" id="chatbot-expand" title="Expandir">
                    <svg id="expand-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="15 3 21 3 21 9"></polyline>
                        <polyline points="9 21 3 21 3 15"></polyline>
                        <line x1="21" y1="3" x2="14" y2="10"></line>
                        <line x1="3" y1="21" x2="10" y2="14"></line>
                    </svg>
                    <svg id="compress-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:none;">
                        <polyline points="4 14 10 14 10 20"></polyline>
                        <polyline points="20 10 14 10 14 4"></polyline>
                        <line x1="10" y1="14" x2="3" y2="21"></line>
                        <line x1="21" y1="3" x2="14" y2="10"></line>
                    </svg>
                </button>
                <button class="chatbot-action-btn" id="chatbot-minimize" title="Minimizar">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                </button>
                <button class="chatbot-action-btn" id="chatbot-close" title="Cerrar">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
        </div>

        {{-- NUEVO: Panel de Historial (se muestra/oculta) --}}
        <div id="chatbot-history-panel" class="chatbot-history-panel" style="display:none;">
            <div class="history-panel-header">
                <span>🕐 Conversaciones anteriores</span>
                <button class="history-back-btn" id="history-back">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
            <div class="history-panel-content" id="history-panel-content">
                <div class="history-loading">
                    <div class="analisis-spinner"></div>
                    <p style="font-size:13px;color:#6b7280;margin-top:8px;">Cargando historial...</p>
                </div>
            </div>
        </div>

        {{-- Messages Container --}}
        <div class="chatbot-messages" id="chatbot-messages">

            {{-- Bienvenida --}}
            <div class="chatbot-message bot-message">
                <div class="message-avatar"><span>AI</span></div>
                <div class="message-content">
                    <div class="message-bubble">
                        <p>¡Hola {{ auth()->user()->name ?? 'Usuario' }}! 👋</p>
                    </div>
                    <span class="message-time">Ahora</span>
                </div>
            </div>

            {{-- Aviso de capacidades --}}
            <div class="chatbot-message bot-message">
                <div class="message-avatar"><span>AI</span></div>
                <div class="message-content">
                    <div class="message-bubble message-bubble-notice">
                        <p><strong>🌤️ Asistente Meteorológico AI</strong></p>
                        <p style="margin-top: 8px; font-size: 13px; line-height: 1.5;">
                            Puedo ayudarte a consultar la red de estaciones:
                        </p>
                        <ul style="margin: 8px 0 0 20px; font-size: 13px; line-height: 1.6;">
                            <li>🏔️ <strong>Estaciones</strong> — "estaciones activas en Antioquia"</li>
                            <li>🌧️ <strong>Precipitación</strong> — "lluvia de los últimos 7 días"</li>
                            <li>🌊 <strong>Nivel</strong> — "datos de nivel de hoy"</li>
                            <li>🌡️ <strong>Temperatura</strong> — "temperatura promedio esta semana"</li>
                            <li>📡 <strong>Sensores</strong> — "sensores de humedad relativa"</li>
                        </ul>
                        <p style="margin-top: 8px; font-size: 12px; opacity: 0.8;">
                            ¡Escribe tu consulta en lenguaje natural!
                        </p>
                    </div>
                    <span class="message-time">Ahora</span>
                </div>
            </div>
        </div>

        {{-- Typing Indicator --}}
        <div class="chatbot-typing" id="chatbot-typing" style="display: none;">
            <div class="message-avatar"><span>AI</span></div>
            <div class="typing-indicator">
                <span></span><span></span><span></span>
            </div>
        </div>

        {{-- Input Area --}}
        <div class="chatbot-input-container">
            <form id="chatbot-form" class="chatbot-form">
                <div class="chatbot-input-wrapper">
                    <input
                        type="text"
                        id="chatbot-input"
                        class="chatbot-input"
                        placeholder="Ej: precipitación de los últimos 7 días..."
                        autocomplete="off"
                    >
                    <button type="submit" class="chatbot-send-btn" id="chatbot-send">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="22" y1="2" x2="11" y2="13"></line>
                            <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                        </svg>
                    </button>
                </div>
            </form>

            {{-- Botones de acceso rápido --}}
            <div class="chatbot-quick-btns">
                <button class="chatbot-quick-btn" onclick="quickSend('estaciones activas')">
                    🏔️ Estaciones
                </button>
                <button class="chatbot-quick-btn" onclick="quickSend('precipitación últimos 7 días')">
                    🌧️ Precipitación
                </button>
                <button class="chatbot-quick-btn" onclick="quickSend('datos de nivel de hoy')">
                    🌊 Nivel
                </button>
                <button class="chatbot-quick-btn chatbot-quick-btn--report" onclick="abrirReporteDesdeChat()">
                    📄 Reporte
                </button>
            </div>

            <p class="chatbot-footer-text">Powered by LeningtonWeb AI · Visor Meteorológico</p>
        </div>
    </div>
</div>

<style>
/* ============================================
   AI CHATBOT STYLES
   ============================================ */

#ai-chatbot-container { position: fixed; z-index: 9999; }

/* ── PESTAÑA LATERAL (cuando el FAB está oculto) ── */
.chatbot-side-tab {
    position: fixed; right: 0; bottom: 50px;
    background: linear-gradient(135deg, #040e27 0%, #0c2461 100%);
    color: white; padding: 12px 6px; border-radius: 10px 0 0 10px;
    cursor: pointer; z-index: 10000; display: flex; flex-direction: column;
    align-items: center; gap: 4px;
    box-shadow: -2px 2px 12px rgba(29,78,216,0.35);
    transition: all 0.3s cubic-bezier(0.4,0,0.2,1);
    writing-mode: vertical-lr; text-orientation: mixed;
}
.chatbot-side-tab:hover {
    padding-right: 10px;
    box-shadow: -4px 2px 18px rgba(29,78,216,0.5);
}
.side-tab-icon { font-size: 18px; writing-mode: horizontal-tb; }
.side-tab-label { font-size: 12px; font-weight: 700; letter-spacing: 1px; writing-mode: horizontal-tb; }

/* Mini botón ✕ para ocultar el FAB */
.chatbot-hide-fab {
    position: absolute; top: -6px; left: -6px;
    width: 20px; height: 20px; border-radius: 50%;
    background: #ef4444; color: white; font-size: 11px; font-weight: 700;
    display: none; align-items: center; justify-content: center;
    cursor: pointer; line-height: 1; border: 2px solid white;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    transition: all 0.2s ease; z-index: 10001;
}
.chatbot-float-button:hover .chatbot-hide-fab { display: flex; }
.chatbot-float-button.active .chatbot-hide-fab { display: none; }
.chatbot-hide-fab:hover { transform: scale(1.15); background: #dc2626; }

.chatbot-float-button {
    position: fixed; bottom: 90px; right: 24px;
    width: 60px; height: 60px;
    background: linear-gradient(135deg, #040e27 0%, #0c2461 100%);
    border: none; border-radius: 50%; cursor: pointer;
    box-shadow: 0 4px 12px rgba(29,78,216,0.4), 0 8px 24px rgba(0,0,0,0.15);
    display: flex; align-items: center; justify-content: center;
    transition: all 0.3s cubic-bezier(0.4,0,0.2,1); z-index: 10000;
}
.chatbot-float-button:hover { transform: scale(1.1); box-shadow: 0 6px 16px rgba(29,78,216,0.5), 0 12px 32px rgba(0,0,0,0.2); }
.chatbot-float-button:active { transform: scale(0.95); }
.chatbot-float-button.fab-hidden { display: none !important; }

.chatbot-icon, .chatbot-close-icon { width: 28px; height: 28px; color: white; transition: all 0.3s ease; }
.chatbot-close-icon { position: absolute; opacity: 0; transform: rotate(90deg); }
.chatbot-float-button.active .chatbot-icon { opacity: 0; transform: rotate(-90deg); }
.chatbot-float-button.active .chatbot-close-icon { opacity: 1; transform: rotate(0deg); }

.chatbot-notification-badge {
    position: absolute; top: -4px; right: -4px;
    background: #ef4444; color: white; font-size: 11px; font-weight: 700;
    min-width: 20px; height: 20px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    padding: 0 6px; border: 2px solid white;
}
@keyframes pulse-badge {
    0%,100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(29,78,216,0.7); }
    50% { transform: scale(1.05); box-shadow: 0 0 0 6px rgba(29,78,216,0); }
}
.chatbot-notification-badge.pulse { animation: pulse-badge 2s infinite; }

.chatbot-modal {
    position: fixed; bottom: 170px; right: 24px;
    width: 420px; max-width: calc(100vw - 48px);
    height: 600px; max-height: calc(100vh - 140px);
    background: white; border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.15), 0 0 0 1px rgba(0,0,0,0.05);
    display: flex; flex-direction: column;
    opacity: 0; transform: translateY(20px) scale(0.95);
    pointer-events: none; transition: all 0.3s cubic-bezier(0.4,0,0.2,1); overflow: hidden;
}
.chatbot-modal.active { opacity: 1; transform: translateY(0) scale(1); pointer-events: all; }
.chatbot-modal.expanded { width: 720px; max-width: calc(100vw - 48px); height: 80vh; max-height: 800px; }
@media (max-width: 800px) { .chatbot-modal.expanded { width: calc(100vw - 48px); height: 75vh; } }

.chatbot-header {
    background: linear-gradient(135deg, #040e27 0%, #0c2461 100%);
    color: white; padding: 16px 20px;
    display: flex; justify-content: space-between; align-items: center;
    border-radius: 16px 16px 0 0; box-shadow: 0 2px 8px rgba(0,0,0,0.3); flex-shrink: 0;
}
.chatbot-header-content { display: flex; align-items: center; gap: 12px; }
.chatbot-avatar {
    width: 40px; height: 40px; background: rgba(255,255,255,0.2);
    border-radius: 50%; display: flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: 16px; border: 2px solid rgba(255,255,255,0.3);
}
.chatbot-header-text h3 { margin: 0; font-size: 16px; font-weight: 600; line-height: 1.2; }
.chatbot-status { margin: 4px 0 0 0; font-size: 12px; display: flex; align-items: center; gap: 6px; opacity: 0.95; }
.status-indicator { width: 8px; height: 8px; background: #4ade80; border-radius: 50%; animation: pulse-status 2s infinite; }
@keyframes pulse-status { 0%,100%{opacity:1} 50%{opacity:0.6} }
.chatbot-header-actions { display: flex; gap: 8px; }
.chatbot-action-btn {
    width: 32px; height: 32px; background: rgba(255,255,255,0.15);
    border: none; border-radius: 8px; color: white; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    transition: all 0.2s ease; position: relative;
}
.chatbot-action-btn:hover { background: rgba(255,255,255,0.25); transform: scale(1.05); }

/* ── HISTORIAL PANEL ── */
.chatbot-history-panel {
    flex: 1; overflow: hidden; display: flex; flex-direction: column;
    background: #f9fafb; animation: slideIn 0.25s ease;
}
.history-panel-header {
    display: flex; justify-content: space-between; align-items: center;
    padding: 14px 20px; background: white; border-bottom: 1px solid #e5e7eb;
    font-size: 14px; font-weight: 600; color: #1e3a5f; flex-shrink: 0;
}
.history-back-btn {
    width: 28px; height: 28px; border-radius: 6px; background: #f3f4f6;
    border: none; cursor: pointer; display: flex; align-items: center;
    justify-content: center; color: #374151; transition: all 0.2s ease;
}
.history-back-btn:hover { background: #e5e7eb; transform: scale(1.05); }
.history-panel-content {
    flex: 1; overflow-y: auto; padding: 12px 16px;
    display: flex; flex-direction: column; gap: 8px;
}
.history-panel-content::-webkit-scrollbar { width: 5px; }
.history-panel-content::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 3px; }

.history-item {
    background: white; border-radius: 10px; padding: 12px 14px;
    border: 1px solid #e5e7eb; cursor: pointer; transition: all 0.2s ease;
}
.history-item:hover { border-color: #93c5fd; background: #eff6ff; transform: translateX(3px); }
.history-item-preview {
    font-size: 13px; font-weight: 500; color: #111827;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    margin: 0 0 4px 0;
}
.history-item-meta {
    display: flex; justify-content: space-between; align-items: center;
    font-size: 11px; color: #9ca3af;
}
.history-item-badge {
    background: #eff6ff; color: #1d4ed8; padding: 2px 8px;
    border-radius: 10px; font-size: 10px; font-weight: 600;
}
.history-empty {
    text-align: center; padding: 40px 20px; color: #9ca3af;
}
.history-empty-icon { font-size: 40px; margin-bottom: 12px; }

/* Vista detalle de un hilo */
.history-hilo-detail { display: flex; flex-direction: column; gap: 10px; }
.history-hilo-back {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: 12px; color: #1d4ed8; cursor: pointer; font-weight: 500;
    padding: 6px 0; border: none; background: none; transition: color 0.2s;
}
.history-hilo-back:hover { color: #1e40af; }
.history-continuar-btn {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 11px; font-weight: 600; color: white; cursor: pointer;
    padding: 6px 12px; border-radius: 8px; border: none;
    background: linear-gradient(135deg, #1d4ed8, #1e40af);
    box-shadow: 0 2px 6px rgba(29,78,216,0.25);
    transition: all 0.2s ease;
}
.history-continuar-btn:hover { transform: translateY(-1px); box-shadow: 0 4px 10px rgba(29,78,216,0.35); }
.history-msg {
    padding: 10px 14px; border-radius: 10px; font-size: 13px; line-height: 1.5;
}
.history-msg-user {
    background: linear-gradient(135deg, #1d4ed8, #1e40af); color: white;
    align-self: flex-end; max-width: 85%; margin-left: auto; border-radius: 10px 10px 2px 10px;
}
.history-msg-bot {
    background: white; color: #374151; border: 1px solid #e5e7eb;
    max-width: 85%; border-radius: 10px 10px 10px 2px;
}
.history-msg-time { font-size: 10px; opacity: 0.7; margin-top: 4px; display: block; }
.history-loading {
    display: flex; flex-direction: column; align-items: center;
    justify-content: center; padding: 40px 20px;
}

.chatbot-messages {
    flex: 1; overflow-y: auto; padding: 20px;
    background: #f9fafb; display: flex; flex-direction: column; gap: 16px;
}
.chatbot-messages::-webkit-scrollbar { width: 6px; }
.chatbot-messages::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 3px; }
.chatbot-messages::-webkit-scrollbar-thumb:hover { background: #9ca3af; }

.chatbot-message { display: flex; gap: 10px; animation: slideIn 0.3s ease; }
@keyframes slideIn { from{opacity:0;transform:translateY(10px)} to{opacity:1;transform:translateY(0)} }

.message-avatar {
    width: 32px; height: 32px;
    background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
    border-radius: 50%; display: flex; align-items: center; justify-content: center;
    color: white; font-size: 12px; font-weight: 600; flex-shrink: 0;
}
.user-message { flex-direction: row-reverse; }
.user-message .message-avatar { background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); }
.message-content { display: flex; flex-direction: column; gap: 4px; max-width: 80%; }
.user-message .message-content { align-items: flex-end; }

.message-bubble { background: white; padding: 12px 16px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
.user-message .message-bubble { background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%); color: white; }
.message-bubble p { margin: 0; font-size: 14px; line-height: 1.5; }
.message-bubble-notice {
    background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%) !important;
    border-left: 4px solid #3b82f6; color: #1e3a5f !important;
}
.message-bubble-notice strong { color: #1e40af; }
.message-time { font-size: 11px; color: #6b7280; padding: 0 4px; }

/* Botón copiar en mensajes bot */
.bot-message .message-content { position: relative; }
.copy-msg-btn {
    position: absolute; top: 4px; right: 4px;
    width: 26px; height: 26px; border-radius: 6px;
    background: rgba(255,255,255,0.85); border: 1px solid #e5e7eb;
    cursor: pointer; display: flex; align-items: center; justify-content: center;
    font-size: 13px; color: #6b7280; opacity: 0;
    transition: all 0.2s ease; z-index: 2; padding: 0; line-height: 1;
}
.bot-message .message-content:hover .copy-msg-btn { opacity: 1; }
.copy-msg-btn:hover { background: #eff6ff; border-color: #93c5fd; color: #1d4ed8; transform: scale(1.1); }
.copy-msg-btn.copied { color: #059669; border-color: #6ee7b7; background: #f0fdf4; }

.message-bubble-simple { padding: 8px 12px !important; }
.simple-list { display: flex; flex-direction: column; gap: 6px; }
.simple-item {
    display: flex; align-items: center; gap: 10px;
    padding: 8px 10px; background: #f9fafb; border-radius: 8px; transition: all 0.2s ease;
}
.simple-item:hover { background: #eff6ff; transform: translateX(3px); }
.simple-icon { font-size: 18px; flex-shrink: 0; }
.simple-link {
    flex: 1; color: #111827; font-size: 14px; font-weight: 500;
    text-decoration: none; transition: color 0.2s ease; word-break: break-word; display: inline;
}
.simple-link::after { display: none !important; }
.simple-link:hover { color: #1d4ed8; }

.reporte-btn {
    display: inline-flex; align-items: center; gap: 8px;
    margin-top: 12px; padding: 9px 16px;
    background: linear-gradient(135deg, #1d4ed8, #1e40af);
    color: white; border-radius: 8px; text-decoration: none;
    font-size: 12px; font-weight: 600; box-shadow: 0 2px 8px rgba(29,78,216,0.3);
    transition: all 0.2s ease;
}
.reporte-btn:hover { transform: translateY(-1px); box-shadow: 0 4px 14px rgba(29,78,216,0.4); color: white; }
.reporte-btn.disabled { background: linear-gradient(135deg, #94a3b8, #64748b); box-shadow: none; cursor: not-allowed; opacity: 0.55; pointer-events: none; }

.confirm-dialog {
    position: absolute; top: 60px; right: 20px;
    background: white; border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    padding: 16px; z-index: 1000; min-width: 280px; animation: slideDown 0.2s ease;
}
@keyframes slideDown { from{opacity:0;transform:translateY(-10px)} to{opacity:1;transform:translateY(0)} }
.confirm-dialog-content p { margin: 0; color: #374151; font-size: 14px; line-height: 1.5; }
.confirm-dialog-actions { display: flex; gap: 8px; justify-content: flex-end; margin-top: 12px; }
.confirm-btn { padding: 6px 16px; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer; border: none; transition: all 0.2s ease; }
.confirm-btn-cancel { background: #f3f4f6; color: #374151; }
.confirm-btn-cancel:hover { background: #e5e7eb; }
.confirm-btn-confirm { background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%); color: white; }
.confirm-btn-confirm:hover { transform: scale(1.05); }

.chatbot-notification-tooltip {
    position: fixed; bottom: 160px; right: 24px;
    background: linear-gradient(135deg, #040e27 0%, #0c2461 100%); border-radius: 12px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.15), 0 0 0 1px rgba(0,0,0,0.05);
    padding: 16px 20px; max-width: 320px; z-index: 9998;
    opacity: 0; transform: translateY(20px) scale(0.95);
    transition: all 0.4s cubic-bezier(0.4,0,0.2,1); pointer-events: none;
}
.chatbot-notification-tooltip.show { opacity: 1; transform: translateY(0) scale(1); pointer-events: all; }
.chatbot-notification-tooltip.hide { opacity: 0; transform: translateY(20px) scale(0.95); pointer-events: none; }
.tooltip-arrow {
    position: absolute; bottom: -8px; right: 32px;
    width: 0; height: 0;
    border-left: 8px solid transparent; border-right: 8px solid transparent;
    border-top: 8px solid white; filter: drop-shadow(0 2px 2px rgba(0,0,0,0.1));
}
.tooltip-header { display: flex; align-items: center; gap: 12px; margin-bottom: 10px; }
.tooltip-avatar {
    width: 40px; height: 40px;
    background: rgba(255,255,255,0.15);
    border-radius: 50%; display: flex; align-items: center; justify-content: center;
    color: white; font-weight: 700; font-size: 16px; flex-shrink: 0;
    box-shadow: none; border: 2px solid rgba(255,255,255,0.3);
}
.tooltip-title { flex: 1; }
.tooltip-title h4 { margin: 0; font-size: 15px; font-weight: 600; color: #ffffff; }
.tooltip-title p { margin: 2px 0 0 0; font-size: 12px; color: rgba(255,255,255,0.7); }
.tooltip-close {
    width: 24px; height: 24px; background: rgba(255,255,255,0.15);
    border: none; border-radius: 50%; color: #ffffff; cursor: pointer;
    display: flex; align-items: center; justify-content: center; transition: all 0.2s ease;
}
.tooltip-close:hover { background: rgba(255,255,255,0.25); transform: scale(1.1); }
.tooltip-body { color: rgba(255,255,255,0.85); font-size: 13px; line-height: 1.6; margin-bottom: 12px; }
.tooltip-body strong { color: #ffffff; }
.tooltip-footer { display: flex; gap: 8px; }
.tooltip-btn { flex: 1; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; border: none; transition: all 0.2s ease; }
.tooltip-btn-primary { background: #ffffff; color: #0c2461; box-shadow: 0 2px 6px rgba(0,0,0,0.2); }
.tooltip-btn-primary:hover { transform: translateY(-1px); }
.tooltip-btn-secondary { background: rgba(255,255,255,0.15); color: #ffffff; }
.tooltip-btn-secondary:hover { background: rgba(255,255,255,0.25); }

.chatbot-typing { display: flex; gap: 10px; padding: 0 20px 12px; animation: slideIn 0.3s ease; flex-shrink: 0; }
.typing-indicator { background: white; padding: 12px 16px; border-radius: 12px; display: flex; gap: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
.typing-indicator span { width: 8px; height: 8px; background: #9ca3af; border-radius: 50%; animation: typing 1.4s infinite; }
.typing-indicator span:nth-child(2) { animation-delay: 0.2s; }
.typing-indicator span:nth-child(3) { animation-delay: 0.4s; }
@keyframes typing {
    0%,60%,100% { transform: translateY(0); opacity: 0.7; }
    30% { transform: translateY(-10px); opacity: 1; }
}

.chatbot-input-container { padding: 16px 20px; background: white; border-top: 1px solid #e5e7eb; flex-shrink: 0; }
.chatbot-form { margin-bottom: 8px; }
.chatbot-input-wrapper {
    display: flex; gap: 8px; align-items: center;
    background: #f3f4f6; border-radius: 12px; padding: 8px 12px; transition: all 0.2s ease;
}
.chatbot-input-wrapper:focus-within { background: #e5e7eb; box-shadow: 0 0 0 3px rgba(29,78,216,0.1); }
.chatbot-input { flex: 1; border: none; background: transparent; font-size: 14px; outline: none; color: #111827; }
.chatbot-input::placeholder { color: #9ca3af; }
.chatbot-send-btn {
    background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
    border: none; color: white; width: 36px; height: 36px; border-radius: 8px; cursor: pointer;
    display: flex; align-items: center; justify-content: center; transition: all 0.2s ease; flex-shrink: 0;
}
.chatbot-send-btn:hover { transform: scale(1.05); box-shadow: 0 4px 12px rgba(29,78,216,0.3); }
.chatbot-send-btn:active { transform: scale(0.95); }
.chatbot-footer-text { margin: 0; text-align: center; font-size: 11px; color: #9ca3af; }

/* Botones de acceso rápido */
.chatbot-quick-btns {
    display: flex; gap: 6px; flex-wrap: wrap;
    margin-bottom: 8px;
}
.chatbot-quick-btn {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 5px 10px; border-radius: 20px;
    border: 1.5px solid #e5e7eb; background: white;
    color: #374151; font-size: 11px; font-weight: 500;
    cursor: pointer; transition: all 0.2s ease;
    white-space: nowrap; font-family: inherit;
}
.chatbot-quick-btn:hover {
    border-color: #93c5fd; background: #eff6ff;
    color: #1d4ed8; transform: translateY(-1px);
}
.chatbot-quick-btn--report {
    border-color: #6ee7b7; background: #f0fdf4; color: #065f46;
}
.chatbot-quick-btn--report:hover {
    border-color: #059669; background: #dcfce7;
    color: #047857; transform: translateY(-1px);
}

/* Tabla inline en chat */
.chat-table-wrapper { overflow-x: auto; margin-top: 4px; border-radius: 8px; border: 1px solid #e5e7eb; }
.chat-table { width: 100%; border-collapse: collapse; font-size: 12px; }
.chat-table thead tr { background: linear-gradient(135deg, #1d4ed8, #1e40af); color: white; }
.chat-table th { padding: 7px 10px; text-align: left; font-weight: 600; white-space: nowrap; }
.chat-table td { padding: 6px 10px; border-bottom: 1px solid #f1f5f9; color: #374151; white-space: nowrap; }
.chat-table tbody tr:last-child td { border-bottom: none; }
.chat-table tbody tr:hover { background: #eff6ff; }

/* Botón Excel */
.excel-btn {
    display: inline-flex; align-items: center; gap: 8px;
    margin-top: 12px; padding: 8px 16px;
    background: linear-gradient(135deg, #059669, #047857);
    color: white; border-radius: 8px; text-decoration: none;
    font-size: 12px; font-weight: 600;
    box-shadow: 0 2px 8px rgba(5,150,105,0.3); transition: all 0.2s ease;
}
.excel-btn:hover { transform: translateY(-1px); box-shadow: 0 4px 14px rgba(5,150,105,0.4); color: white; }

.chart-container { position: relative; }
.chart-fullscreen-btn {
    position: absolute; top: 4px; right: 4px; z-index: 10;
    width: 28px; height: 28px; border-radius: 6px;
    background: rgba(255,255,255,0.9); border: 1px solid #e5e7eb;
    cursor: pointer; font-size: 16px; display: flex;
    align-items: center; justify-content: center;
    transition: all 0.2s ease; color: #374151;
}
.chart-fullscreen-btn:hover { background: #eff6ff; border-color: #3b82f6; color: #1d4ed8; }

.chart-modal-overlay {
    position: fixed; top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(0,0,0,0.6); z-index: 100000;
    display: flex; align-items: center; justify-content: center;
    animation: fadeIn 0.2s ease;
    backdrop-filter: blur(4px);
}
@keyframes fadeIn { from{opacity:0} to{opacity:1} }
.chart-modal-box {
    background: white; border-radius: 16px;
    width: 92vw; max-width: 1100px; height: 80vh; max-height: 700px;
    padding: 20px 24px; display: flex; flex-direction: column;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    animation: slideUp 0.25s ease;
}
@keyframes slideUp { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }
.chart-modal-header {
    display: flex; justify-content: space-between; align-items: center;
    margin-bottom: 12px; flex-shrink: 0;
}
.chart-modal-title { font-size: 15px; font-weight: 600; color: #1e3a5f; }
.chart-modal-close {
    width: 36px; height: 36px; border-radius: 8px;
    background: #f3f4f6; border: none; cursor: pointer;
    font-size: 18px; display: flex; align-items: center; justify-content: center;
    color: #374151; transition: all 0.2s ease;
}
.chart-modal-close:hover { background: #e5e7eb; transform: scale(1.05); }
.chart-modal-canvas { flex: 1; min-height: 0; }

.chart-modal-action {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 7px 14px; border-radius: 8px;
    font-size: 12px; font-weight: 600; cursor: pointer;
    border: none; text-decoration: none; transition: all 0.2s ease;
}
.chart-modal-excel {
    background: linear-gradient(135deg, #059669, #047857);
    color: white; box-shadow: 0 2px 6px rgba(5,150,105,0.25);
}
.chart-modal-excel:hover { transform: translateY(-1px); color: white; box-shadow: 0 4px 12px rgba(5,150,105,0.35); }
.chart-modal-download {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white; box-shadow: 0 2px 6px rgba(29,78,216,0.25);
}
.chart-modal-download:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(29,78,216,0.35); }

.chart-modal-analisis {
    background: linear-gradient(135deg, #7c3aed, #5b21b6);
    color: white; box-shadow: 0 2px 6px rgba(124,58,237,0.25);
}
.chart-modal-analisis:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(124,58,237,0.35); }
.chart-modal-analisis:disabled { background: linear-gradient(135deg, #94a3b8, #64748b); box-shadow: none; cursor: wait; opacity: 0.7; }

.chart-modal-body { display: flex; flex: 1; min-height: 0; gap: 0; transition: all 0.3s ease; }
.chart-modal-canvas { flex: 1; min-width: 0; transition: all 0.3s ease; }

.analisis-panel {
    width: 0; opacity: 0; overflow: hidden;
    transition: all 0.4s cubic-bezier(0.4,0,0.2,1);
    display: flex; flex-direction: column;
}
.analisis-panel.visible {
    width: 380px; opacity: 1;
    border-left: 1px solid #e5e7eb; padding-left: 20px; margin-left: 20px;
}
.analisis-panel-header {
    font-size: 14px; font-weight: 700; color: #1e3a5f;
    padding-bottom: 10px; border-bottom: 2px solid #7c3aed;
    margin-bottom: 12px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: space-between;
}
.analisis-copy { cursor: pointer; font-size: 15px; transition: transform 0.15s ease; }
.analisis-copy:hover { transform: scale(1.15); }
.analisis-panel-content {
    flex: 1; overflow-y: auto; font-size: 13px; line-height: 1.75;
    color: #374151; text-align: justify; padding-right: 4px;
}
.analisis-panel-content::-webkit-scrollbar { width: 4px; }
.analisis-panel-content::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 2px; }
.analisis-cursor {
    display: inline-block; width: 2px; height: 14px;
    background: #7c3aed; margin-left: 2px;
    animation: blink-cursor 0.8s infinite;
    vertical-align: text-bottom;
}

.analisis-loading {
    display: flex; flex-direction: column; align-items: center;
    justify-content: center; gap: 16px; padding: 30px 16px; text-align: center;
}
.analisis-spinner {
    width: 36px; height: 36px;
    border: 3px solid #ede9fe; border-top-color: #7c3aed;
    border-radius: 50%; animation: spin-analisis 0.8s linear infinite;
}
@keyframes spin-analisis { to { transform: rotate(360deg); } }
.analisis-loading-text {
    font-size: 13px; color: #6b46c1; font-weight: 500; margin: 0;
    transition: opacity 0.25s ease; line-height: 1.5;
}

@keyframes blink-cursor { 0%,100%{opacity:1} 50%{opacity:0} }

@media (max-width: 900px) {
    .chart-modal-body { flex-direction: column; }
    .analisis-panel.visible { width: 100%; border-left: none; padding-left: 0; margin-left: 0; border-top: 1px solid #e5e7eb; padding-top: 16px; margin-top: 16px; max-height: 40vh; }
}

@media (max-width: 640px) {
    .chatbot-modal { bottom: 90px; right: 16px; left: 16px; width: auto; height: 500px; }
    .chatbot-float-button { background: linear-gradient(135deg, #040e27 0%, #0c2461 100%);}
    .chatbot-modal.expanded { left: 16px; right: 16px; width: auto; height: 80vh; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const chatbotToggle   = document.getElementById('chatbot-toggle');
    const chatbotModal    = document.getElementById('chatbot-modal');
    const chatbotClose    = document.getElementById('chatbot-close');
    const chatbotMinimize = document.getElementById('chatbot-minimize');
    const chatbotClear    = document.getElementById('chatbot-clear');
    const chatbotExpand   = document.getElementById('chatbot-expand');
    const expandIcon      = document.getElementById('expand-icon');
    const compressIcon    = document.getElementById('compress-icon');
    const chatbotForm     = document.getElementById('chatbot-form');
    const chatbotInput    = document.getElementById('chatbot-input');
    const chatbotMessages = document.getElementById('chatbot-messages');
    const chatbotTyping   = document.getElementById('chatbot-typing');
    const historyBtn      = document.getElementById('chatbot-history');
    const historyPanel    = document.getElementById('chatbot-history-panel');
    const historyContent  = document.getElementById('history-panel-content');
    const historyBack     = document.getElementById('history-back');
    const sideTab         = document.getElementById('chatbot-side-tab');
    const hideFabBtn      = document.getElementById('chatbot-hide-fab');

    // ── Obtener CSRF token de forma segura ──
    function getCsrfToken() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        if (meta) return meta.getAttribute('content');
        const match = document.cookie.match(/XSRF-TOKEN=([^;]+)/);
        return match ? decodeURIComponent(match[1]) : '';
    }

    const STATE_KEY    = 'meteo_chatbot_state';
    const MESSAGES_KEY = 'meteo_chatbot_messages';
    const SCROLL_KEY   = 'meteo_chatbot_scroll';
    const EXPAND_KEY   = 'meteo_chatbot_expanded';
    const HILO_KEY     = 'meteo_chatbot_hilo';
    const FAB_HIDDEN_KEY = 'meteo_chatbot_fab_hidden';

    // ── Generar / obtener hilo de sesión ──
    function getHilo() {
        let hilo = sessionStorage.getItem(HILO_KEY);
        if (!hilo) {
            hilo = 'h-' + Date.now().toString(36) + '-' + Math.random().toString(36).substr(2, 6);
            sessionStorage.setItem(HILO_KEY, hilo);
        }
        return hilo;
    }

    /* ── HIDE / SHOW FAB (pestaña lateral) ── */
    function hideFab() {
        chatbotToggle.classList.add('fab-hidden');
        sideTab.style.display = 'flex';
        sessionStorage.setItem(FAB_HIDDEN_KEY, 'true');
    }

    function showFab() {
        chatbotToggle.classList.remove('fab-hidden');
        sideTab.style.display = 'none';
        sessionStorage.setItem(FAB_HIDDEN_KEY, 'false');
    }

    hideFabBtn.addEventListener('click', function(e) {
        e.stopPropagation(); // no abrir el chat
        hideFab();
    });

    sideTab.addEventListener('click', function() {
        showFab();
        openChat();
    });

    // Restaurar estado del FAB al cargar
    if (sessionStorage.getItem(FAB_HIDDEN_KEY) === 'true') {
        hideFab();
    }

    /* ── OPEN / CLOSE ── */
    function openChat() {
        showFab(); // siempre mostrar FAB al abrir chat
        chatbotModal.classList.add('active');
        chatbotToggle.classList.add('active');
        if (sessionStorage.getItem(EXPAND_KEY) === 'true') {
            chatbotModal.classList.add('expanded');
            expandIcon.style.display   = 'none';
            compressIcon.style.display = 'block';
        }
        sessionStorage.setItem(STATE_KEY, 'open');
        hideHistoryPanel();
        setTimeout(() => chatbotInput.focus(), 300);
    }

    window.closeChat = function () {
        chatbotModal.classList.remove('active');
        chatbotToggle.classList.remove('active');
        sessionStorage.setItem(STATE_KEY, 'closed');
        saveMessages();
    };

    window.keepChatOpen = function () {
        sessionStorage.setItem(STATE_KEY, 'open');
        saveMessages();
    };

    chatbotToggle.addEventListener('click', () =>
        chatbotModal.classList.contains('active') ? closeChat() : openChat()
    );
    chatbotClose.addEventListener('click', closeChat);
    chatbotMinimize.addEventListener('click', closeChat);

    /* ── EXPAND ── */
    chatbotExpand.addEventListener('click', () => {
        const isExpanded = chatbotModal.classList.toggle('expanded');
        expandIcon.style.display   = isExpanded ? 'none'  : 'block';
        compressIcon.style.display = isExpanded ? 'block' : 'none';
        chatbotExpand.title = isExpanded ? 'Reducir' : 'Expandir';
        sessionStorage.setItem(EXPAND_KEY, isExpanded ? 'true' : 'false');
        setTimeout(() => chatbotMessages.scrollTop = chatbotMessages.scrollHeight, 310);
    });

    /* ── HISTORIAL ── */
    historyBtn.addEventListener('click', toggleHistoryPanel);
    historyBack.addEventListener('click', hideHistoryPanel);

    function toggleHistoryPanel() {
        if (historyPanel.style.display === 'none' || historyPanel.style.display === '') {
            showHistoryPanel();
        } else {
            hideHistoryPanel();
        }
    }

    function showHistoryPanel() {
        historyPanel.style.display = 'flex';
        chatbotMessages.style.display = 'none';
        chatbotTyping.style.display = 'none';
        document.querySelector('.chatbot-input-container').style.display = 'none';
        loadHistorial();
    }

    function hideHistoryPanel() {
        historyPanel.style.display = 'none';
        chatbotMessages.style.display = 'flex';
        document.querySelector('.chatbot-input-container').style.display = 'block';
    }

    function loadHistorial() {
        historyContent.innerHTML = `<div class="history-loading">
            <div class="analisis-spinner"></div>
            <p style="font-size:13px;color:#6b7280;margin-top:8px;">Cargando historial...</p>
        </div>`;

        fetch('/api/chatbot/historial', {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getCsrfToken() }
        })
        .then(r => r.json())
        .then(data => {
            if (!data.success || !data.hilos || data.hilos.length === 0) {
                historyContent.innerHTML = `<div class="history-empty">
                    <div class="history-empty-icon">💬</div>
                    <p style="font-size:14px;font-weight:500;color:#6b7280;">Sin conversaciones previas</p>
                    <p style="font-size:12px;color:#9ca3af;margin-top:4px;">Tus consultas aparecerán aquí</p>
                </div>`;
                return;
            }
            let html = '';
            data.hilos.forEach(h => {
                const hiloId = escapeHtml(h.hilo);
                html += `<div class="history-item" data-hilo="${hiloId}" onclick="loadHilo('${hiloId}')">
                    <p class="history-item-preview">💬 ${escapeHtml(h.preview)}</p>
                    <div class="history-item-meta">
                        <span>${escapeHtml(h.fecha)}</span>
                        <span class="history-item-badge">${h.mensajes} msg</span>
                    </div>
                </div>`;
            });
            historyContent.innerHTML = html;
        })
        .catch(() => {
            historyContent.innerHTML = `<div class="history-empty">
                <div class="history-empty-icon">⚠️</div>
                <p style="font-size:13px;color:#ef4444;">Error al cargar el historial</p>
            </div>`;
        });
    }

    window.loadHilo = function(hiloId) {
        historyContent.innerHTML = `<div class="history-loading">
            <div class="analisis-spinner"></div>
            <p style="font-size:13px;color:#6b7280;margin-top:8px;">Cargando conversación...</p>
        </div>`;

        fetch('/api/chatbot/historial/' + encodeURIComponent(hiloId), {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getCsrfToken() }
        })
        .then(r => r.json())
        .then(data => {
            if (!data.success || !data.mensajes || data.mensajes.length === 0) {
                historyContent.innerHTML = `<div class="history-empty">
                    <div class="history-empty-icon">📭</div>
                    <p style="font-size:13px;color:#6b7280;">Sin mensajes en este hilo</p>
                </div>`;
                return;
            }
            let html = `<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px;">
                <button class="history-hilo-back" onclick="loadHistorial()">
                    ← Volver al listado
                </button>
                <button class="history-continuar-btn" onclick="continuarHilo('${escapeHtml(hiloId)}')">
                    💬 Continuar conversación
                </button>
            </div>
            <div class="history-hilo-detail">`;

            const chartQueue = []; // charts para renderizar después

            data.mensajes.forEach((m, idx) => {
                html += `<div class="history-msg history-msg-user">
                    ${escapeHtml(m.pregunta)}
                    <span class="history-msg-time">${escapeHtml(m.fecha)}</span>
                </div>`;

                if (m.metadata && m.metadata.table) {
                    // Respuesta con tabla + posible gráfica
                    const meta = m.metadata;
                    const chartId = 'hist_chart_' + idx + '_' + Date.now();
                    html += `<div class="history-msg history-msg-bot" style="max-width:95%;">
                        <div style="font-size:13px;line-height:1.6;margin-bottom:8px;white-space:pre-line;">${escapeHtml(m.respuesta)}</div>
                        ${buildHistoryTable(meta.table)}
                        ${meta.table && meta.table.chart ? `<div style="margin-top:10px;"><canvas id="${chartId}" style="max-height:180px;"></canvas></div>` : ''}
                        <span class="history-msg-time">${escapeHtml(m.fecha)}</span>
                    </div>`;
                    if (meta.table && meta.table.chart) {
                        chartQueue.push({ id: chartId, chart: meta.table.chart });
                    }
                } else if (m.metadata && m.metadata.data && m.metadata.type === 'chat_con_lista') {
                    // Respuesta con lista
                    let listHtml = '';
                    (m.metadata.data || []).slice(0, 8).forEach(item => {
                        listHtml += `<div style="display:flex;align-items:center;gap:8px;padding:4px 0;font-size:12px;">
                            <span>${item.icon || '📊'}</span>
                            <span style="color:#111827;">${escapeHtml(item.title || '')}</span>
                        </div>`;
                    });
                    html += `<div class="history-msg history-msg-bot">
                        <div style="font-size:13px;line-height:1.6;margin-bottom:6px;white-space:pre-line;">${escapeHtml(m.respuesta)}</div>
                        ${listHtml}
                        <span class="history-msg-time">${escapeHtml(m.fecha)}</span>
                    </div>`;
                } else if (m.respuesta) {
                    html += `<div class="history-msg history-msg-bot">
                        ${escapeHtml(m.respuesta)}
                        <span class="history-msg-time">${escapeHtml(m.fecha)}</span>
                    </div>`;
                }
            });

            html += '</div>';
            historyContent.innerHTML = html;
            historyContent.scrollTop = historyContent.scrollHeight;

            // Renderizar gráficas pendientes
            if (chartQueue.length > 0) {
                chartQueue.forEach(item => renderChart(item.id, item.chart));
            }
        })
        .catch(() => {
            historyContent.innerHTML = `<div class="history-empty">
                <div class="history-empty-icon">⚠️</div>
                <p style="font-size:13px;color:#ef4444;">Error al cargar la conversación</p>
            </div>`;
        });
    };

    // Tabla compacta para historial
    function buildHistoryTable(tableData) {
        if (!tableData || !tableData.headers || !tableData.rows || tableData.rows.length === 0) return '';
        const maxRows = 5;
        const shown = tableData.rows.slice(0, maxRows);
        const extra = tableData.rows.length - maxRows;
        const th = tableData.headers.map(h => `<th style="padding:5px 8px;text-align:left;font-weight:600;white-space:nowrap;font-size:11px;">${escapeHtml(h.label)}</th>`).join('');
        const tb = shown.map(row => {
            const tds = tableData.headers.map(h => {
                const v = row[h.key];
                return `<td style="padding:4px 8px;border-bottom:1px solid #f1f5f9;font-size:11px;white-space:nowrap;">${(v !== null && v !== undefined) ? escapeHtml(String(v)) : '—'}</td>`;
            }).join('');
            return `<tr>${tds}</tr>`;
        }).join('');
        const extraRow = extra > 0
            ? `<tr><td colspan="${tableData.headers.length}" style="text-align:center;color:#94a3b8;font-size:10px;padding:4px;">… y ${extra} más</td></tr>` : '';
        return `<div style="overflow-x:auto;border-radius:6px;border:1px solid #e5e7eb;margin-top:6px;">
            <table style="width:100%;border-collapse:collapse;">
                <thead><tr style="background:linear-gradient(135deg,#1d4ed8,#1e40af);color:white;">${th}</tr></thead>
                <tbody>${tb}${extraRow}</tbody>
            </table></div>`;
    }

    // Exponer para el botón "volver" dentro del detalle
    window.loadHistorial = loadHistorial;

    /* ── CLEAR ── */
    chatbotClear.addEventListener('click', showConfirmDialog);

    function showConfirmDialog() {
        if (document.getElementById('confirmDialog')) return;
        const dialog = document.createElement('div');
        dialog.id = 'confirmDialog';
        dialog.className = 'confirm-dialog';
        dialog.innerHTML = `
            <div class="confirm-dialog-content">
                <p><strong>¿Limpiar el chat?</strong></p>
                <p style="margin-top:4px;font-size:13px;color:#6b7280;">Esta acción no se puede deshacer.</p>
            </div>
            <div class="confirm-dialog-actions">
                <button class="confirm-btn confirm-btn-cancel" id="confirmCancel">Cancelar</button>
                <button class="confirm-btn confirm-btn-confirm" id="confirmClear">Limpiar</button>
            </div>`;
        chatbotModal.appendChild(dialog);
        document.getElementById('confirmCancel').addEventListener('click', () => dialog.remove());
        document.getElementById('confirmClear').addEventListener('click', () => { dialog.remove(); clearChat(); });
        setTimeout(() => {
            document.addEventListener('click', function closeDlg(e) {
                if (!dialog.contains(e.target) && e.target !== chatbotClear) {
                    dialog.remove();
                    document.removeEventListener('click', closeDlg);
                }
            });
        }, 100);
    }

    function clearChat() {
        chatbotMessages.innerHTML = '';
        addMessageToDOM('¡Hola {{ auth()->user()->name ?? "Usuario" }}! 👋', 'bot', 'Ahora');
        const notice = document.createElement('div');
        notice.className = 'chatbot-message bot-message';
        notice.innerHTML = `
            <div class="message-avatar"><span>AI</span></div>
            <div class="message-content">
                <div class="message-bubble message-bubble-notice">
                    <p><strong>🌤️ Asistente Meteorológico AI</strong></p>
                    <p style="margin-top:8px;font-size:13px;line-height:1.5;">Puedo ayudarte a consultar:</p>
                    <ul style="margin:8px 0 0 20px;font-size:13px;line-height:1.6;">
                        <li>🏔️ <strong>Estaciones</strong> — "estaciones activas en Antioquia"</li>
                        <li>🌧️ <strong>Precipitación</strong> — "lluvia de los últimos 7 días"</li>
                        <li>🌊 <strong>Nivel</strong> — "datos de nivel de hoy"</li>
                        <li>🌡️ <strong>Temperatura</strong> — "temperatura promedio esta semana"</li>
                        <li>📡 <strong>Sensores</strong> — "sensores de humedad relativa"</li>
                    </ul>
                </div>
                <span class="message-time">Ahora</span>
            </div>`;
        chatbotMessages.appendChild(notice);
        sessionStorage.removeItem(MESSAGES_KEY);
        sessionStorage.removeItem(SCROLL_KEY);
        // Nuevo hilo al limpiar
        sessionStorage.removeItem(HILO_KEY);
    }

    /* ── SAVE / RESTORE ── */
    function saveMessages() {
        const msgs = [];
        chatbotMessages.querySelectorAll('.chatbot-message').forEach(el => {
            const isUser     = el.classList.contains('user-message');
            const bubble     = el.querySelector('.message-bubble');
            const timeEl     = el.querySelector('.message-time');
            const simpleList = el.querySelector('.simple-list');
            const reporteA   = el.querySelector('a[data-reporte]');

            if (simpleList) {
                const items = [];
                simpleList.querySelectorAll('.simple-item[data-title]').forEach(item => {
                    items.push({
                        icon:  item.getAttribute('data-icon')  || '📊',
                        title: item.getAttribute('data-title') || '',
                        sub:   item.getAttribute('data-sub')   || '',
                        url:   item.getAttribute('data-url')   || '#',
                    });
                });
                const introEl = el.querySelector('[data-intro]');
                msgs.push({
                    type:       'chat_con_lista',
                    data:       items,
                    time:       timeEl ? timeEl.textContent : getCurrentTime(),
                    reporteUrl: reporteA ? reporteA.getAttribute('href') : null,
                    total:      reporteA ? parseInt(reporteA.getAttribute('data-total') || '0') : 0,
                    intro:      introEl ? introEl.textContent.trim() : '',
                });
            } else if (bubble && bubble.classList.contains('message-bubble-simple')) {
                const p = bubble.querySelector('p');
                msgs.push({
                    type:       'chat_con_boton',
                    text:       p ? p.textContent.trim() : '',
                    time:       timeEl ? timeEl.textContent : getCurrentTime(),
                    reporteUrl: reporteA ? (reporteA.getAttribute('data-original-href') || reporteA.getAttribute('href')) : null,
                    total:      reporteA ? parseInt(reporteA.getAttribute('data-total') || '0') : 0,
                });
            } else {
                const p = bubble ? bubble.querySelector('p') : null;
                if (p && timeEl) {
                    msgs.push({ text: p.textContent, type: isUser ? 'user' : 'bot', time: timeEl.textContent });
                }
            }
        });
        sessionStorage.setItem(MESSAGES_KEY, JSON.stringify(msgs));
        sessionStorage.setItem(SCROLL_KEY, chatbotMessages.scrollTop);
    }

    function restoreState() {
        if (sessionStorage.getItem(STATE_KEY) === 'open') openChat();
        const saved = sessionStorage.getItem(MESSAGES_KEY);
        if (saved) {
            try {
                const msgs = JSON.parse(saved);
                chatbotMessages.innerHTML = '';
                msgs.forEach(m => {
                    if (m.type === 'chat_con_lista')       restoreChatConLista(m);
                    else if (m.type === 'chat_con_boton')  restoreChatConBoton(m);
                    else                                   addMessageToDOM(m.text, m.type, m.time);
                });
                const scroll = sessionStorage.getItem(SCROLL_KEY);
                if (scroll) chatbotMessages.scrollTop = parseInt(scroll);
            } catch (e) { console.error('Error restaurando mensajes:', e); }
        }
    }

    function restoreChatConBoton(m) {
        const div = document.createElement('div');
        div.className = 'chatbot-message bot-message';
        div.innerHTML = `
            <div class="message-avatar"><span>AI</span></div>
            <div class="message-content" style="max-width:80%;">
                <div class="message-bubble message-bubble-simple" style="padding:14px 16px;">
                    <p style="font-size:14px;line-height:1.6;margin:0;white-space:pre-line;">${escapeHtml(m.text)}</p>
                    ${buildReporteBtn(m.reporteUrl, m.total)}
                </div>
                <span class="message-time">${m.time}</span>
            </div>`;
        chatbotMessages.appendChild(div);
    }

    function restoreChatConLista(m) {
        const div = document.createElement('div');
        div.className = 'chatbot-message bot-message';
        let itemsHTML = '';
        (m.data || []).forEach(item => { itemsHTML += buildSimpleItem(item); });
        const introHtml = m.intro
            ? `<p data-intro style="font-size:14px;line-height:1.6;margin:0 0 10px 0;padding-bottom:10px;border-bottom:1px solid #e5e7eb;white-space:pre-line;">${escapeHtml(m.intro)}</p>`
            : '';
        div.innerHTML = `
            <div class="message-avatar"><span>AI</span></div>
            <div class="message-content" style="max-width:80%;">
                <div class="message-bubble message-bubble-simple" style="padding:14px 16px;">
                    ${introHtml}
                    <div class="simple-list">${itemsHTML}</div>
                    ${buildReporteBtn(m.reporteUrl, m.total)}
                </div>
                <span class="message-time">${m.time}</span>
            </div>`;
        chatbotMessages.appendChild(div);
    }

    chatbotMessages.addEventListener('scroll', () => {
        if (chatbotModal.classList.contains('active'))
            sessionStorage.setItem(SCROLL_KEY, chatbotMessages.scrollTop);
    });

    // ── Envío rápido desde botones ──
    window.quickSend = function(texto) {
        if (!chatbotModal.classList.contains('active')) openChat();
        chatbotInput.value = texto;
        chatbotForm.dispatchEvent(new Event('submit'));
    };

    /* ── SEND MESSAGE ── */
    chatbotForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const message = chatbotInput.value.trim();
        if (!message) return;
        addMessageToDOM(message, 'user', getCurrentTime());
        chatbotInput.value = '';
        showTypingIndicator();
        sendToBackend(message);
        saveMessages();
    });

    function addMessage(text, type) {
        const time = getCurrentTime();
        if (type === 'bot') addMessageWithTypingEffect(text, time);
        else addMessageToDOM(text, type, time);
        saveMessages();
    }

    function addMessageWithTypingEffect(text, time) {
        const div = document.createElement('div');
        div.className = 'chatbot-message bot-message';
        div.innerHTML = `<div class="message-avatar"><span>AI</span></div>
            <div class="message-content">
                <div class="message-bubble"><p style="white-space:pre-line;"></p></div>
                <span class="message-time">${time}</span>
            </div>`;
        chatbotMessages.appendChild(div);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
        const p = div.querySelector('p');
        let i = 0;
        function typeWriter() {
            if (i < text.length) {
                p.textContent += text.charAt(i++);
                chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
                setTimeout(typeWriter, 4);
            } else saveMessages();
        }
        typeWriter();
    }

    function addMessageToDOM(text, type, time) {
        const initials = type === 'user'
            ? '{{ strtoupper(substr(auth()->user()->name ?? "YO", 0, 2)) }}'
            : 'AI';
        const div = document.createElement('div');
        div.className = `chatbot-message ${type}-message`;
        div.innerHTML = `<div class="message-avatar"><span>${initials}</span></div>
            <div class="message-content">
                <div class="message-bubble"><p style="white-space:pre-line;">${escapeHtml(text)}</p></div>
                <span class="message-time">${time}</span>
            </div>`;
        chatbotMessages.appendChild(div);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
    }

    /* ── TYPING INDICATOR ── */
    function showTypingIndicator() {
        chatbotTyping.style.display = 'flex';
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
    }
    function hideTypingIndicator() { chatbotTyping.style.display = 'none'; }

    /* ── BACKEND ── */
    function sendToBackend(message) {
        const csrfToken = getCsrfToken();

        if (!csrfToken) {
            hideTypingIndicator();
            addMessage('Error: no se encontró el token CSRF. Verifica que el layout tenga <meta name="csrf-token">.', 'bot');
            return;
        }

        fetch('/api/chatbot/message', {
            method: 'POST',
            headers: {
                'Content-Type':  'application/json',
                'X-CSRF-TOKEN':  csrfToken,
                'Accept':        'application/json',
            },
            body: JSON.stringify({ message, hilo: getHilo() })
        })
        .then(r => {
            if (!r.ok) throw new Error(`HTTP ${r.status}`);
            return r.json();
        })
        .then(data => {
            hideTypingIndicator();
            if (data.success) {
                // Si el usuario pidió un reporte → abrir wizard
                if (data.pide_reporte && typeof window.abrirReporteDesdeChat === 'function') {
                    addMessage('Abriendo el generador de reportes profesionales...', 'bot');
                    window.abrirReporteDesdeChat();
                    return;
                }
                switch (data.type) {
                    case 'chat_con_tabla':
                        addChatConTabla(data.message, data.table, data.total, data.excel_url);
                        break;
                    case 'chat_con_boton':
                        addChatConBoton(data.message, data.reporte_url, data.total);
                        break;
                    case 'chat_con_lista':
                        addChatConLista(data.message, data.data, data.reporte_url, data.total);
                        break;
                    default:
                        addMessage(data.message, 'bot');
                }
            } else {
                addMessage(data.message || 'Ocurrió un error. Intenta de nuevo.', 'bot');
            }
        })
        .catch(err => {
            hideTypingIndicator();
            console.error('Chatbot error:', err);
            addMessage('Error de conexión. Verifica tu conexión a internet.', 'bot');
        });
    }

    /* ── TIPOS DE MENSAJE ── */

    // Tabla + gráfica inline
    function addChatConTabla(message, tableData, total, excelUrl) {
        const time   = getCurrentTime();
        const div    = document.createElement('div');
        div.className = 'chatbot-message bot-message';
        const chartId = 'chart_' + Date.now();

        const excelBtnHtml = excelUrl
            ? `<a href="${escapeHtml(excelUrl)}" target="_blank" class="excel-btn" onclick="keepChatOpen();">
                   <span>📊</span> Descargar Excel (${total} registro${total !== 1 ? 's' : ''})
               </a>`
            : '';

        div.innerHTML = `
            <div class="message-avatar"><span>AI</span></div>
            <div class="message-content" style="max-width:95%;">
                <div class="message-bubble message-bubble-simple" style="padding:14px 16px;">
                    <p style="font-size:14px;line-height:1.6;margin:0 0 12px 0;white-space:pre-line;">${escapeHtml(message)}</p>
                    ${buildTableHtml(tableData)}
                    ${tableData && tableData.chart ? `
                    <div class="chart-container" id="container_${chartId}" style="position:relative;margin-top:14px;">
                        <button class="chart-fullscreen-btn" onclick="toggleChartFullscreen('container_${chartId}')" title="Ampliar gráfica">
                            ⛶
                        </button>
                        <canvas id="${chartId}" style="max-height:220px;"></canvas>
                    </div>` : ''}
                    ${excelBtnHtml}
                </div>
                <span class="message-time">${time}</span>
            </div>`;

        chatbotMessages.appendChild(div);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;

        if (tableData && tableData.chart) renderChart(chartId, tableData.chart);
        saveMessages();
    }

    function buildTableHtml(tableData) {
        if (!tableData || !tableData.headers || tableData.rows.length === 0) return '<p style="color:#94a3b8;font-size:13px;">Sin datos para mostrar.</p>';
        const maxRows = 10;
        const shown   = tableData.rows.slice(0, maxRows);
        const extra   = tableData.rows.length - maxRows;

        const th = tableData.headers.map(h => `<th>${escapeHtml(h.label)}</th>`).join('');
        const tb = shown.map(row => {
            const tds = tableData.headers.map(h => {
                const v = row[h.key];
                return `<td>${(v !== null && v !== undefined) ? escapeHtml(String(v)) : '—'}</td>`;
            }).join('');
            return `<tr>${tds}</tr>`;
        }).join('');

        const extraRow = extra > 0
            ? `<tr><td colspan="${tableData.headers.length}" style="text-align:center;color:#94a3b8;font-size:11px;padding:6px;">… y ${extra} registros más en el Excel</td></tr>`
            : '';

        return `<div class="chat-table-wrapper"><table class="chat-table"><thead><tr>${th}</tr></thead><tbody>${tb}${extraRow}</tbody></table></div>`;
    }

    function renderChart(canvasId, chartData) {
        if (!chartData) return;
        const loadChartJs = (cb) => {
            if (typeof Chart !== 'undefined') { cb(); return; }
            const s = document.createElement('script');
            s.src = 'https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js';
            s.onload = cb; document.head.appendChild(s);
        };

        // Rosa de vientos
        if (chartData.type === 'windrose') {
            loadChartJs(() => renderWindrose(canvasId, chartData.data));
            return;
        }

        // Dual-axis (pH + conductividad, etc.)
        if (chartData.type === 'dualaxis') {
            loadChartJs(() => {
                const ctx = document.getElementById(canvasId);
                if (!ctx) return;
                const palette = ['#3b82f6','#f59e0b','#10b981','#ef4444'];
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: chartData.labels,
                        datasets: chartData.datasets.map((ds, i) => ({
                            label:           ds.label,
                            data:            ds.data,
                            borderColor:     ds.color || palette[i],
                            backgroundColor: (ds.color || palette[i]) + '22',
                            borderWidth:     2,
                            pointRadius:     3,
                            pointHoverRadius: 5,
                            tension:         0.35,
                            fill:            false,
                            yAxisID:         ds.yAxisID || (i === 0 ? 'y' : 'y1'),
                        }))
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        interaction: { mode: 'index', intersect: false },
                        plugins: {
                            legend: { display: true, position: 'top',
                                labels: { font: { size: 11 }, boxWidth: 12, padding: 10 } },
                            tooltip: { backgroundColor: 'rgba(15,23,42,0.85)',
                                titleFont: { size: 11 }, bodyFont: { size: 11 },
                                padding: 8, cornerRadius: 6 }
                        },
                        scales: {
                            x: { grid: { display: false },
                                ticks: { font: { size: 10 }, maxRotation: 45 } },
                            y: {
                                type: 'linear', display: true, position: 'left',
                                title: { display: true, text: chartData.datasets[0]?.label || '', font: { size: 11 } },
                                grid: { color: 'rgba(0,0,0,0.05)' },
                                ticks: { font: { size: 10 }, color: chartData.datasets[0]?.color || '#3b82f6' }
                            },
                            y1: {
                                type: 'linear', display: true, position: 'right',
                                title: { display: true, text: chartData.datasets[1]?.label || '', font: { size: 11 } },
                                grid: { drawOnChartArea: false },
                                ticks: { font: { size: 10 }, color: chartData.datasets[1]?.color || '#f59e0b' }
                            }
                        }
                    }
                });
            });
            return;
        }

        loadChartJs(() => {
            const ctx = document.getElementById(canvasId);
            if (!ctx) return;

            const type      = chartData.type || 'bar';
            const isBar     = type === 'bar';
            const isArea    = type === 'area';
            const isLine    = type === 'line' || isArea;
            const multiSerie = chartData.datasets.length > 1;

            const palette = ['#3b82f6','#10b981','#f59e0b','#ef4444','#8b5cf6','#06b6d4','#f97316','#84cc16'];

            new Chart(ctx, {
                type: isBar ? 'bar' : 'line',
                data: {
                    labels: chartData.labels,
                    datasets: chartData.datasets.map((ds, i) => {
                        const color = ds.color || palette[i % palette.length];
                        return {
                            label:           ds.label,
                            data:            ds.data,
                            backgroundColor: isBar   ? color + '88'
                                           : isArea  ? color + '33'
                                           :           color + '22',
                            borderColor:     color,
                            borderWidth:     isBar ? 0 : 2,
                            pointRadius:     multiSerie ? 2 : 3,
                            pointHoverRadius: 5,
                            tension:         0.35,
                            fill:            isArea,
                            borderRadius:    isBar ? 4 : 0,
                        };
                    })
                },
                options: {
                    responsive:          true,
                    maintainAspectRatio: true,
                    interaction:         { mode: 'index', intersect: false },
                    plugins: {
                        legend: {
                            display:  multiSerie,
                            position: 'top',
                            labels:   { font: { size: 11 }, boxWidth: 12, padding: 10 }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(15,23,42,0.85)',
                            titleFont: { size: 11 }, bodyFont: { size: 11 },
                            padding: 8, cornerRadius: 6,
                        }
                    },
                    scales: {
                        x: {
                            grid:  { display: false },
                            ticks: { font: { size: 10 }, maxRotation: 45 }
                        },
                        y: {
                            grid:  { color: 'rgba(0,0,0,0.05)' },
                            ticks: { font: { size: 10 } },
                            beginAtZero: isBar || chartData.varType === 'precipitacion'
                        }
                    }
                }
            });
        });
    }

    // ── Rosa de vientos ──
    function renderWindrose(canvasId, windData) {
        const ctx = document.getElementById(canvasId);
        if (!ctx || !windData || windData.length === 0) return;

        const sectorCount = 16;
        const sectorSize  = 360 / sectorCount;
        const labels16    = ['N','NNE','NE','ENE','E','ESE','SE','SSE','S','SSO','SO','OSO','O','ONO','NO','NNO'];
        const bins        = Array(sectorCount).fill(0).map(() => ({ count: 0, speedSum: 0 }));

        windData.forEach(({ speed, dir }) => {
            if (speed === null || dir === null) return;
            const idx = Math.floor(((dir % 360) + sectorSize / 2) / sectorSize) % sectorCount;
            bins[idx].count++;
            bins[idx].speedSum += speed;
        });

        const total    = windData.length || 1;
        const freqs    = bins.map(b => +((b.count / total) * 100).toFixed(1));
        const avgSpeed = bins.map(b => b.count > 0 ? +(b.speedSum / b.count).toFixed(1) : 0);

        const maxSpeed = Math.max(...avgSpeed, 1);
        const bgColors = avgSpeed.map(s => {
            const t = s / maxSpeed;
            const r = Math.round(59  + t * (239 - 59));
            const g = Math.round(130 + t * (68  - 130));
            const b = Math.round(246 + t * (68  - 246));
            return `rgba(${r},${g},${b},0.75)`;
        });

        new Chart(ctx, {
            type: 'polarArea',
            data: {
                labels:   labels16,
                datasets: [{
                    label:           'Frecuencia (%)',
                    data:            freqs,
                    backgroundColor: bgColors,
                    borderColor:     bgColors.map(c => c.replace('0.75','1')),
                    borderWidth:     1,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => {
                                const i = ctx.dataIndex;
                                return ` ${freqs[i]}%  —  vel. prom: ${avgSpeed[i]} m/s`;
                            }
                        }
                    },
                    title: {
                        display: true,
                        text: `Rosa de Vientos  (${windData.length} obs.)`,
                        font: { size: 12, weight: '600' }, color: '#1e3a5f'
                    }
                },
                scales: {
                    r: {
                        ticks: { font: { size: 9 }, backdropColor: 'transparent',
                                 callback: v => v + '%' },
                        grid:  { color: 'rgba(0,0,0,0.08)' }
                    }
                }
            }
        });
    }

    function addChatConBoton(message, reporteUrl, total) {
        const time = getCurrentTime();
        const div  = document.createElement('div');
        div.className = 'chatbot-message bot-message';
        div.innerHTML = `
            <div class="message-avatar"><span>AI</span></div>
            <div class="message-content" style="max-width:80%;">
                <div class="message-bubble message-bubble-simple" style="padding:14px 16px;">
                    <p style="font-size:14px;line-height:1.6;margin:0;white-space:pre-line;">${escapeHtml(message)}</p>
                    ${buildReporteBtn(reporteUrl, total)}
                </div>
                <span class="message-time">${time}</span>
            </div>`;
        disablePreviousReporteButtons();
        chatbotMessages.appendChild(div);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
        saveMessages();
    }

    function addChatConLista(message, items, reporteUrl, total) {
        const time = getCurrentTime();
        const div  = document.createElement('div');
        div.className = 'chatbot-message bot-message';
        const maxVisible = 8;
        let itemsHTML = '';
        items.slice(0, maxVisible).forEach(item => { itemsHTML += buildSimpleItem(item); });
        if (items.length > maxVisible) {
            itemsHTML += `<div class="simple-item" style="justify-content:center;color:#64748b;font-size:11px;padding:6px 10px;">
                … y ${items.length - maxVisible} más en el reporte
            </div>`;
        }
        div.innerHTML = `
            <div class="message-avatar"><span>AI</span></div>
            <div class="message-content" style="max-width:80%;">
                <div class="message-bubble message-bubble-simple" style="padding:14px 16px;">
                    <p data-intro style="font-size:14px;line-height:1.6;margin:0 0 10px 0;padding-bottom:10px;
                                         border-bottom:1px solid #e5e7eb;white-space:pre-line;">${escapeHtml(message)}</p>
                    <div class="simple-list">${itemsHTML}</div>
                    ${buildReporteBtn(reporteUrl, total)}
                </div>
                <span class="message-time">${time}</span>
            </div>`;
        disablePreviousReporteButtons();
        chatbotMessages.appendChild(div);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
        saveMessages();
    }

    /* ── HELPERS ── */
    function buildReporteBtn(url, total) {
        if (!url) return '';
        return `<a href="${escapeHtml(url)}" target="_blank"
                   class="reporte-btn"
                   data-reporte="1"
                   data-total="${total}"
                   data-original-href="${escapeHtml(url)}"
                   onclick="keepChatOpen();">
                    <span>📥</span>
                    Descargar reporte PDF (${total} registro${total !== 1 ? 's' : ''})
                </a>`;
    }

    function buildSimpleItem(item) {
        const hasLink   = item.url && item.url !== '#';
        const titleHtml = hasLink
            ? `<a href="${escapeHtml(item.url)}" class="simple-link" target="_blank" onclick="keepChatOpen();">${escapeHtml(item.title || '')}</a>`
            : `<span class="simple-link" style="cursor:default;">${escapeHtml(item.title || '')}</span>`;
        return `<div class="simple-item"
                     data-icon="${escapeHtml(item.icon  || '📊')}"
                     data-title="${escapeHtml(item.title || '')}"
                     data-sub="${escapeHtml(item.sub    || '')}"
                     data-url="${escapeHtml(item.url    || '#')}">
            <span class="simple-icon">${item.icon || '📊'}</span>
            <div style="flex:1;min-width:0;">
                ${titleHtml}
                ${item.sub ? `<div style="font-size:10px;color:#94a3b8;margin-top:1px;">${escapeHtml(item.sub)}</div>` : ''}
            </div>
        </div>`;
    }

    function disablePreviousReporteButtons() {
        chatbotMessages.querySelectorAll('a[data-reporte="1"]').forEach(btn => {
            btn.classList.add('disabled');
            btn.setAttribute('data-reporte', 'disabled');
            btn.removeAttribute('href');
            btn.onclick = (e) => e.preventDefault();
            const span = btn.querySelector('span');
            if (span) span.textContent = '🚫';
            btn.childNodes.forEach(node => {
                if (node.nodeType === 3 && node.textContent.includes('Descargar')) {
                    node.textContent = ' Reporte desactualizado';
                }
            });
        });
    }

    /* ── NOTIFICATION ── */
    function showWelcomeNotification() {
        if (sessionStorage.getItem('meteo_chatbot_notif_shown')) return;
        const notif = document.getElementById('chatbotNotification');
        const badge = document.querySelector('.chatbot-notification-badge');
        setTimeout(() => {
            notif.classList.add('show');
            if (badge) badge.style.display = 'flex';
            setTimeout(hideNotification, 10000);
        }, 2000);
    }

    function hideNotification() {
        const notif = document.getElementById('chatbotNotification');
        const badge = document.querySelector('.chatbot-notification-badge');
        notif.classList.remove('show');
        notif.classList.add('hide');
        if (badge) badge.style.display = 'none';
        sessionStorage.setItem('meteo_chatbot_notif_shown', 'true');
    }

    document.getElementById('closeNotification')?.addEventListener('click', hideNotification);
    document.getElementById('dismissNotification')?.addEventListener('click', hideNotification);
    document.getElementById('openChatFromNotification')?.addEventListener('click', () => { hideNotification(); openChat(); });

    /* ── UTILS ── */
    function escapeHtml(text) {
        if (text === null || text === undefined) return '';
        const d = document.createElement('div');
        d.textContent = String(text);
        return d.innerHTML;
    }
    function getCurrentTime() {
        return new Date().toLocaleTimeString('es-CO', { hour: '2-digit', minute: '2-digit' });
    }

/* ── CHART FULLSCREEN (modal con panel de análisis) ── */
    window.toggleChartFullscreen = function(containerId) {
        const container = document.getElementById(containerId);
        if (!container) return;
        const originalCanvas = container.querySelector('canvas');
        if (!originalCanvas) return;

        const msgBubble = container.closest('.message-bubble');
        const excelBtn = msgBubble ? msgBubble.querySelector('.excel-btn') : null;
        const excelHref = excelBtn ? excelBtn.getAttribute('href') : null;
        const excelText = excelBtn ? excelBtn.textContent.trim() : '';

        const overlay = document.createElement('div');
        overlay.className = 'chart-modal-overlay';
        overlay.innerHTML = `
            <div class="chart-modal-box">
                <div class="chart-modal-header">
                    <span class="chart-modal-title">📊 Gráfica — Vista ampliada</span>
                    <div style="display:flex;gap:8px;align-items:center;">
                        ${excelHref ? `<a href="${excelHref}" target="_blank" class="chart-modal-action chart-modal-excel" onclick="event.stopPropagation();">
                            <span>📊</span> ${escapeHtml(excelText)}
                        </a>` : ''}
                        <button class="chart-modal-action chart-modal-analisis" id="chartModalAnalisis">
                            <span>🔬</span> Análisis IA
                        </button>
                        <button class="chart-modal-action chart-modal-download" id="chartModalDownload">
                            <span>📷</span> Descargar imagen
                        </button>
                        <button class="chart-modal-close" id="chartModalClose">✕</button>
                    </div>
                </div>
                <div class="chart-modal-body">
                    <div class="chart-modal-canvas">
                        <canvas id="chartModalCanvas" style="width:100%;height:100%;"></canvas>
                    </div>
                    <div class="analisis-panel" id="analisisPanel">
                        <div class="analisis-panel-header">
                            <span>🔬 Análisis</span>
                            <span class="analisis-copy" id="analisisCopy" title="Copiar" style="display:none;">📋</span>
                        </div>
                        <div class="analisis-panel-content" id="analisisContent"></div>
                    </div>
                </div>
            </div>`;
        document.body.appendChild(overlay);

        const closeModal = () => overlay.remove();
        overlay.querySelector('#chartModalClose').addEventListener('click', closeModal);
        overlay.addEventListener('click', (e) => { if (e.target === overlay) closeModal(); });
        document.addEventListener('keydown', function escClose(e) {
            if (e.key === 'Escape') { closeModal(); document.removeEventListener('keydown', escClose); }
        });

        const chartInstance = Chart.getChart(originalCanvas);
        if (!chartInstance) return;

        const modalCanvas = overlay.querySelector('#chartModalCanvas');
        const modalChart = new Chart(modalCanvas, {
            type: chartInstance.config.type,
            data: JSON.parse(JSON.stringify(chartInstance.config.data)),
            options: {
                ...JSON.parse(JSON.stringify(chartInstance.config.options)),
                maintainAspectRatio: false,
                responsive: true,
            }
        });

        // Descargar imagen
        overlay.querySelector('#chartModalDownload').addEventListener('click', () => {
            const link = document.createElement('a');
            link.download = 'grafica_meteo_' + new Date().toISOString().slice(0, 10) + '.png';
            link.href = modalCanvas.toDataURL('image/png', 1.0);
            link.click();
        });

        // Análisis IA
        const analisisBtn = overlay.querySelector('#chartModalAnalisis');
        const analisisPanel = overlay.querySelector('#analisisPanel');
        const analisisContent = overlay.querySelector('#analisisContent');

        analisisBtn.addEventListener('click', function() {
            if (this.disabled) return;
            this.disabled = true;
            this.innerHTML = '<span>⏳</span> Analizando...';

            const labels = modalChart.data.labels;
            const anioActual = new Date().getFullYear();
            const periodo = labels[0] + '/' + anioActual + ' al ' + labels[labels.length - 1] + '/' + anioActual;
            let resumen = 'Período: ' + periodo + ' (año ' + anioActual + '). ';

            modalChart.data.datasets.forEach(ds => {
                const vals = ds.data.filter(v => v !== null && v !== 0);
                if (vals.length === 0) return;
                const min = Math.min(...vals).toFixed(2);
                const max = Math.max(...vals).toFixed(2);
                const avg = (vals.reduce((a, b) => a + b, 0) / vals.length).toFixed(2);
                resumen += ds.label + ': mínimo=' + min + ', máximo=' + max + ', promedio=' + avg + ', registros=' + vals.length + '. ';
            });

            analisisPanel.classList.add('visible');
            const mensajesProgreso = [
                '📡 Consultando los registros de las estaciones...',
                '📊 Procesando las estadísticas de cada variable...',
                '🌡️ Evaluando umbrales y rangos según normas OMM...',
                '✍️ Redactando el análisis técnico...'
            ];
            let msgIdx = 0;
            analisisContent.innerHTML = `<div class="analisis-loading" id="analisisLoading">
                <div class="analisis-spinner"></div>
                <p class="analisis-loading-text">${mensajesProgreso[0]}</p>
            </div>`;
            const loadingText = analisisContent.querySelector('.analisis-loading-text');
            const progresoInterval = setInterval(() => {
                msgIdx++;
                if (msgIdx < mensajesProgreso.length && loadingText) {
                    loadingText.style.opacity = '0';
                    setTimeout(() => {
                        loadingText.textContent = mensajesProgreso[msgIdx];
                        loadingText.style.opacity = '1';
                    }, 250);
                }
            }, 1800);

            setTimeout(() => modalChart.resize(), 400);

            const csrfToken = getCsrfToken();
            fetch('/api/chatbot/analisis', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ datos: resumen })
            })
            .then(r => r.json())
            .then(data => {
                clearInterval(progresoInterval);
                this.innerHTML = '<span>✅</span> Análisis listo';
                if (data.success && data.analisis) {
                    typeInPanel(analisisContent, data.analisis);
                    const copyEl = overlay.querySelector('#analisisCopy');
                    if (copyEl) {
                        copyEl.style.display = 'inline';
                        copyEl.onclick = () => {
                            navigator.clipboard.writeText(data.analisis.replace(/[*#]/g, '').trim());
                            copyEl.textContent = '✅';
                            setTimeout(() => copyEl.textContent = '📋', 1500);
                        };
                    }
                } else {
                    analisisContent.textContent = data.analisis || 'No se pudo generar el análisis.';
                }
            })
            .catch(() => {
                clearInterval(progresoInterval);
                this.disabled = false;
                this.innerHTML = '<span>🔬</span> Análisis IA';
                analisisContent.textContent = 'Error al generar el análisis.';
            });
        });
    };

   function typeInPanel(container, text) {
        text = text.replace(/\*\*([^*]+)\*\*/g, '$1')
                   .replace(/\*([^*]+)\*/g, '$1')
                   .replace(/^#+\s*/gm, '')
                   .trim();

        const parrafos = text.split(/\n\n+/).filter(p => p.trim().length > 0);
        container.innerHTML = '';

        let pIndex = 0;

        function typeParrafo() {
            if (pIndex >= parrafos.length) return;

            const p = document.createElement('p');
            p.style.cssText = 'margin:0 0 14px 0;text-align:justify;line-height:1.75;font-size:13px;color:#374151;';
            const cursor = document.createElement('span');
            cursor.className = 'analisis-cursor';
            p.appendChild(cursor);
            container.appendChild(p);

            const texto = parrafos[pIndex].replace(/\n/g, ' ').trim();
            let i = 0;

            function typeChar() {
                if (i < texto.length) {
                    cursor.insertAdjacentText('beforebegin', texto.charAt(i++));
                    container.scrollTop = container.scrollHeight;
                    setTimeout(typeChar, 3);
                } else {
                    cursor.remove();
                    pIndex++;
                    if (pIndex < parrafos.length) {
                        setTimeout(typeParrafo, 200);
                    }
                }
            }
            typeChar();
        }

        typeParrafo();
    }

    /* ── ANÁLISIS IA ── */
    window.generarAnalisis = function(btn, chartId) {
        const canvas = document.getElementById(chartId);
        if (!canvas) return;
        const chartInstance = Chart.getChart(canvas);
        if (!chartInstance) return;

        const labels = chartInstance.data.labels;
        const anioActual = new Date().getFullYear();
        const periodo = labels[0] + '/' + anioActual + ' al ' + labels[labels.length - 1] + '/' + anioActual;
        let resumen = 'Período: ' + periodo + ' (año ' + anioActual + '). ';

        chartInstance.data.datasets.forEach(ds => {
            const vals = ds.data.filter(v => v !== null && v !== 0);
            if (vals.length === 0) return;
            const min = Math.min(...vals).toFixed(2);
            const max = Math.max(...vals).toFixed(2);
            const avg = (vals.reduce((a, b) => a + b, 0) / vals.length).toFixed(2);
            resumen += ds.label + ': mínimo=' + min + ', máximo=' + max + ', promedio=' + avg + ', registros=' + vals.length + '. ';
        });

        btn.disabled = true;
        btn.innerHTML = '<span>⏳</span> Analizando...';
        showTypingIndicator();

        const csrfToken = getCsrfToken();
        fetch('/api/chatbot/analisis', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ datos: resumen })
        })
        .then(r => r.json())
        .then(data => {
            hideTypingIndicator();
            btn.innerHTML = '<span>✅</span> Análisis generado';

            if (data.success && data.analisis) {
                addMessageWithTypingEffect('🔬 Análisis OMM:\n\n' + data.analisis, getCurrentTime());
            } else {
                addMessage(data.analisis || 'No se pudo generar el análisis.', 'bot');
            }
        })
        .catch(() => {
            hideTypingIndicator();
            btn.disabled = false;
            btn.innerHTML = '<span>🔬</span> Análisis IA';
            addMessage('Error al generar el análisis. Intenta de nuevo.', 'bot');
        });
    };

    /* ── CONTINUAR HILO DESDE HISTORIAL ── */
    window.continuarHilo = function(hiloId) {
        // Mostrar loading en el panel
        historyContent.innerHTML = `<div class="history-loading">
            <div class="analisis-spinner"></div>
            <p style="font-size:13px;color:#6b7280;margin-top:8px;">Restaurando conversación...</p>
        </div>`;

        fetch('/api/chatbot/historial/' + encodeURIComponent(hiloId), {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getCsrfToken() }
        })
        .then(r => r.json())
        .then(data => {
            if (!data.success || !data.mensajes) return;

            // Limpiar chat actual
            chatbotMessages.innerHTML = '';
            sessionStorage.removeItem(MESSAGES_KEY);

            // Cambiar al hilo seleccionado
            sessionStorage.setItem(HILO_KEY, hiloId);

            // Reconstruir mensajes en el chat principal
            data.mensajes.forEach(m => {
                // Pregunta del usuario
                addMessageToDOM(m.pregunta, 'user', m.fecha);

                // Respuesta del bot según tipo
                if (m.metadata && m.metadata.type === 'chat_con_tabla' && m.metadata.table) {
                    addChatConTabla(
                        m.respuesta,
                        m.metadata.table,
                        m.metadata.total || 0,
                        m.metadata.excel_url || null
                    );
                } else if (m.metadata && m.metadata.type === 'chat_con_lista' && m.metadata.data) {
                    addChatConLista(
                        m.respuesta,
                        m.metadata.data,
                        m.metadata.reporte_url || null,
                        m.metadata.total || 0
                    );
                } else if (m.metadata && m.metadata.type === 'chat_con_boton') {
                    addChatConBoton(
                        m.respuesta,
                        m.metadata.reporte_url || null,
                        m.metadata.total || 0
                    );
                } else if (m.respuesta) {
                    addMessageToDOM(m.respuesta, 'bot', m.fecha);
                }
            });

            // Cerrar historial, volver al chat
            hideHistoryPanel();
            saveMessages();
            chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
            setTimeout(() => chatbotInput.focus(), 200);
        })
        .catch(() => {
            historyContent.innerHTML = `<div class="history-empty">
                <div class="history-empty-icon">⚠️</div>
                <p style="font-size:13px;color:#ef4444;">Error al restaurar la conversación</p>
            </div>`;
        });
    };

    /* ── COPY BUTTON EN MENSAJES BOT ── */
    function injectCopyBtn(msgEl) {
        if (!msgEl || msgEl.classList.contains('user-message')) return;
        const content = msgEl.querySelector('.message-content');
        if (!content || content.querySelector('.copy-msg-btn')) return;
        const btn = document.createElement('button');
        btn.className = 'copy-msg-btn';
        btn.title = 'Copiar';
        btn.innerHTML = '📋';
        content.appendChild(btn);
    }

    // Inyectar en mensajes existentes al cargar
    function injectAllCopyBtns() {
        chatbotMessages.querySelectorAll('.bot-message').forEach(injectCopyBtn);
    }

    // Observer para mensajes nuevos
    const msgObserver = new MutationObserver(mutations => {
        mutations.forEach(m => {
            m.addedNodes.forEach(node => {
                if (node.nodeType === 1 && node.classList && node.classList.contains('bot-message')) {
                    injectCopyBtn(node);
                }
            });
        });
    });
    msgObserver.observe(chatbotMessages, { childList: true });

    // Delegado de click
    chatbotMessages.addEventListener('click', function(e) {
        const btn = e.target.closest('.copy-msg-btn');
        if (!btn) return;
        const bubble = btn.closest('.message-content').querySelector('.message-bubble');
        if (!bubble) return;
        const texto = bubble.innerText.replace(/📋|📥|📊|🚫/g, '').trim();
        navigator.clipboard.writeText(texto).then(() => {
            btn.innerHTML = '✅';
            btn.classList.add('copied');
            setTimeout(() => { btn.innerHTML = '📋'; btn.classList.remove('copied'); }, 1500);
        });
    });

    /* ── INIT ── */
    restoreState();
    injectAllCopyBtns();
    showWelcomeNotification();
});
</script>