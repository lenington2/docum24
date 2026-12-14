<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Docum24 — Crea il tuo account</title>
    <link rel="shortcut icon" type="image/png" href="{{ url('images/icon.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700|instrument-serif:400i" rel="stylesheet" />

    <style>
        :root {
            /* Colores de marca extraídos del logotipo */
            --brand-red: #FF3503;
            --brand-red-hover: #E02E02;
            --brand-red-light: rgba(255, 53, 3, 0.08);
            --brand-red-border: rgba(255, 53, 3, 0.25);
            
            --brand-dark: #1E2022;
            --brand-dark-hover: #2D3135;
            
            --text-main: #1E2022;
            --text-muted: #64748B;
            --text-dim: #94A3B8;
            
            --bg-page: #F8F6F2;
            --bg-card: #FFFFFF;
            --border-color: #E2E8F0;
            --border-focus: #1E2022;
            --error-bg: #FEF2F2;
            --error-border: #FCA5A5;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html {
            font-family: 'Instrument Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bg-page);
            color: var(--text-main);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        body { min-height: 100vh; display: flex; flex-direction: column; }

        /* NAV */
        nav.topbar {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 2rem; height: 60px;
            background: rgba(248, 246, 242, 0.88); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-color);
        }
        
        .nav-logo { display: flex; align-items: center; gap: .5rem; text-decoration: none; }
        .nav-logo img { height: 28px; width: auto; display: block; }

        .nav-login-hint { font-size: 13px; color: var(--text-muted); }
        .nav-login-hint a { color: var(--brand-dark); font-weight: 600; text-decoration: underline; text-underline-offset: 3px; transition: color .15s; }
        .nav-login-hint a:hover { color: var(--brand-red); }

        /* LAYOUT */
        .page-wrap { flex: 1; display: grid; grid-template-columns: 1fr 1fr; min-height: 100vh; padding-top: 60px; }

        /* LEFT PANEL */
        .left-panel {
            background: var(--brand-dark); color: #fff; padding: 4rem 3.5rem;
            display: flex; flex-direction: column; justify-content: center;
            position: sticky; top: 60px; height: calc(100vh - 60px); overflow: hidden;
        }

        /* Register mascot */
        .reg-mascot {
            position: absolute;
            top: 30px;
            right: 40px;
            width: 240px;
            z-index: 2;
            pointer-events: none;
            animation: regMascotFloat 3.5s ease-in-out infinite;
            filter: drop-shadow(0 16px 30px rgba(0,0,0,0.35));
        }
        .reg-mascot img { width: 100%; height: auto; display: block; }
        @keyframes regMascotFloat {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-14px) rotate(-2deg); }
        }
        @media (max-width: 1100px) { .reg-mascot { width: 180px; top: 20px; right: 20px; } }
        @media (prefers-reduced-motion: reduce) { .reg-mascot { animation: none; } }

        .left-badge {
            display: inline-flex; align-items: center; gap: .5rem; align-self: flex-start;
            border: 1px solid rgba(255,255,255,.18); background: rgba(255,255,255,.05);
            border-radius: 99px; padding: .35rem .85rem; font-size: 11px; font-weight: 500;
            letter-spacing: .05em; text-transform: uppercase; color: rgba(255,255,255,.8); margin-bottom: 2rem;
        }

        .left-dot {
            width: 6px; height: 6px; border-radius: 50%; background: var(--brand-red);
            box-shadow: 0 0 8px var(--brand-red); animation: pulsedot 2s infinite ease-in-out;
        }
        @keyframes pulsedot { 0%,100% { opacity: 1; transform: scale(1); } 50% { opacity: .4; transform: scale(.85); } }

        .left-panel h2 { font-size: clamp(2rem, 2.5vw, 2.75rem); font-weight: 600; letter-spacing: -.03em; line-height: 1.15; margin-bottom: 1.25rem; color: #fff; }
        .left-panel h2 em { font-family: 'Instrument Serif', serif; font-style: italic; font-weight: 400; color: var(--brand-red); }
        .left-panel p { font-size: 14.5px; color: rgba(255,255,255,.7); line-height: 1.65; margin-bottom: 2.5rem; max-width: 460px; }

        .feature-list { display: flex; flex-direction: column; gap: 1rem; }
        .feat { display: flex; align-items: flex-start; gap: .85rem; }
        .feat-icon {
            width: 32px; height: 32px; border-radius: 8px;
            background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.12);
            display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 1px;
        }
        .feat-icon svg { width: 15px; height: 15px; color: #fff; }
        .feat-text { font-size: 13.5px; color: rgba(255,255,255,.7); line-height: 1.5; }
        .feat-text strong { color: #fff; font-weight: 600; }

        .trial-pill {
            display: inline-flex; align-items: center; gap: .6rem; align-self: flex-start;
            background: rgba(255,53,3,.12); border: 1px solid var(--brand-red-border);
            border-radius: 8px; padding: .65rem 1rem; margin-top: 2.5rem; font-size: 12.5px; color: #FF8A73;
        }
        .trial-pill svg { width: 15px; height: 15px; flex-shrink: 0; color: var(--brand-red); }

        /* RIGHT PANEL */
        .right-panel {
            background: var(--bg-card); display: flex; flex-direction: column;
            justify-content: center; padding: 3rem 4rem; min-height: calc(100vh - 60px);
        }

        .form-header { margin-bottom: 2rem; }
        .form-header h1 { font-size: 1.65rem; font-weight: 600; letter-spacing: -.025em; color: var(--brand-dark); margin-bottom: .35rem; }
        .form-header p { font-size: 13.5px; color: var(--text-muted); }

        /* INPUTS */
        .field { margin-bottom: 1.25rem; }
        .field label { display: block; font-size: 12px; font-weight: 600; color: var(--brand-dark); margin-bottom: .4rem; letter-spacing: .01em; }
        
        .input-wrapper { position: relative; display: flex; align-items: center; }
        .field input {
            width: 100%; padding: .7rem .9rem; font-family: 'Instrument Sans', sans-serif;
            font-size: 14px; color: var(--text-main); background: var(--bg-page);
            border: 1px solid var(--border-color); border-radius: 7px; outline: none;
            transition: border-color .15s ease, box-shadow .15s ease, background .15s ease;
        }
        .field input:focus { background: #fff; border-color: var(--brand-dark); box-shadow: 0 0 0 3px rgba(30, 32, 34, 0.08); }
        .field input.error { border-color: var(--brand-red); background: #FFFBFB; }
        .field input.error:focus { box-shadow: 0 0 0 3px rgba(255, 53, 3, 0.12); }

        .pw-toggle {
            position: absolute; right: .75rem; background: none; border: none;
            color: var(--text-muted); cursor: pointer; padding: .2rem; display: flex;
            align-items: center; justify-content: center; transition: color .15s;
        }
        .pw-toggle:hover { color: var(--brand-dark); }

        .field-error { font-size: 11.5px; color: var(--brand-red); margin-top: .35rem; display: none; font-weight: 500; }
        .field-error.show { display: block; }

        /* PASSWORD STRENGTH */
        .pw-strength-wrap { margin-top: .5rem; }
        .pw-strength { display: flex; gap: 4px; }
        .pw-bar { height: 4px; flex: 1; border-radius: 2px; background: var(--border-color); transition: background .25s ease; }

        /* TERMS */
        .terms-row { display: flex; align-items: flex-start; gap: .65rem; margin-bottom: 1.25rem; }
        .terms-check {
            width: 17px; height: 17px; border: 1.5px solid #CBD5E1; border-radius: 4px;
            cursor: pointer; flex-shrink: 0; margin-top: 2px; appearance: none; -webkit-appearance: none;
            background: var(--bg-page); transition: all .15s ease; position: relative;
        }
        .terms-check:checked { background: var(--brand-dark); border-color: var(--brand-dark); }
        .terms-check:checked::after {
            content: ''; position: absolute; left: 4px; top: 1px; width: 5px; height: 9px;
            border: 2px solid #fff; border-top: none; border-left: none; transform: rotate(45deg);
        }
        .terms-check:focus-visible { outline: 2px solid var(--brand-dark); outline-offset: 2px; }

        .terms-label { font-size: 12.5px; color: var(--text-muted); line-height: 1.5; }
        .terms-label a { color: var(--brand-dark); font-weight: 600; text-decoration: underline; text-underline-offset: 2px; transition: color .15s; }
        .terms-label a:hover { color: var(--brand-red); }

        /* BUTTONS */
        .btn-primary {
            width: 100%; padding: .8rem 1.2rem; background: var(--brand-red); color: #fff;
            border: none; border-radius: 7px; font-family: 'Instrument Sans', sans-serif;
            font-size: 14.5px; font-weight: 600; cursor: pointer;
            transition: background .15s ease, transform .1s ease, box-shadow .15s ease;
            box-shadow: 0 2px 4px rgba(255, 53, 3, 0.15);
        }
        .btn-primary:hover { background: var(--brand-red-hover); box-shadow: 0 4px 8px rgba(255, 53, 3, 0.25); }
        .btn-primary:active { transform: translateY(1px); }
        .btn-primary:disabled { opacity: .65; cursor: not-allowed; box-shadow: none; }

        /* TRIAL INFO */
        .trial-info {
            border-radius: 8px; padding: .85rem 1rem; margin-bottom: 1.25rem;
            display: flex; align-items: flex-start; gap: .75rem; font-size: 12.5px; line-height: 1.5;
        }
        .trial-info svg { width: 16px; height: 16px; flex-shrink: 0; margin-top: 2px; }
        .trial-info strong { color: var(--brand-dark); }
        .trial-info span { color: var(--text-muted); }

        /* SERVER ERRORS */
        .server-errors {
            background: var(--error-bg); border: 1px solid var(--error-border);
            border-radius: 8px; padding: .85rem 1rem; margin-bottom: 1.25rem; font-size: 12.5px; color: #B91C1C;
        }
        .server-errors ul { padding-left: 1.25rem; }
        .server-errors li { margin-bottom: .2rem; }

        .login-link { margin-top: 1.5rem; text-align: center; font-size: 13px; color: var(--text-muted); }
        .login-link a { color: var(--brand-dark); font-weight: 600; text-decoration: underline; text-underline-offset: 3px; transition: color .15s; }
        .login-link a:hover { color: var(--brand-red); }

        @media(max-width: 900px) {
            .page-wrap { grid-template-columns: 1fr; }
            .left-panel { display: none; }
            .right-panel { padding: 2.5rem 1.5rem; }
        }

        @keyframes fadeUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .fade-up { animation: fadeUp .35s ease-out forwards; }
    
        /* Anti-bot checkbox */
        .robot-check {
            display: inline-flex; align-items: center; gap: 12px;
            background: var(--bg-page); border: 1px solid var(--border-color);
            border-radius: 8px; padding: 12px 16px; cursor: pointer;
            margin-bottom: 1rem; user-select: none; transition: border-color .15s;
        }
        .robot-check:hover { border-color: var(--text-dim); }
        .robot-check.checked { border-color: #10b981; }
        .robot-box {
            width: 24px; height: 24px; border: 2px solid var(--border-color);
            border-radius: 4px; display: flex; align-items: center; justify-content: center;
            position: relative; flex-shrink: 0; transition: all .2s; background: #fff;
        }
        .robot-check.checked .robot-box { background: #10b981; border-color: #10b981; }
        .robot-tick { width: 16px; height: 16px; opacity: 0; transition: opacity .2s; }
        .robot-check.checked .robot-tick { opacity: 1; }
        .robot-spinner {
            position: absolute; width: 16px; height: 16px; border: 2px solid var(--border-color);
            border-top-color: var(--brand-red); border-radius: 50%; display: none;
            animation: robotSpin .6s linear infinite;
        }
        .robot-check.loading .robot-spinner { display: block; }
        .robot-check.loading .robot-tick { opacity: 0; }
        @keyframes robotSpin { to { transform: rotate(360deg); } }
        .robot-label { font-size: 14px; color: var(--text-main); font-weight: 500; }
        .robot-logo { margin-left: auto; font-size: 18px; opacity: .6; }

    </style>
</head>

<body>

    <nav class="topbar">
        <a class="nav-logo" href="/">
            <img src="{{ asset('images/logo.png') }}" alt="Docum24">
        </a>
        <div style="display:flex;align-items:center;">
            <div style="display:flex;align-items:center;gap:4px;margin-right:16px;">
                <button type="button" class="reg-lang-btn active" onclick="regSwitchLang('it')" title="Italiano" style="width:26px;height:20px;border-radius:3px;border:2px solid var(--brand-red);cursor:pointer;overflow:hidden;padding:0;background:none;line-height:0;transition:all .15s;">
                    <svg viewBox="0 0 36 24" style="width:100%;height:100%;"><rect width="12" height="24" fill="#009246"/><rect x="12" width="12" height="24" fill="#fff"/><rect x="24" width="12" height="24" fill="#CE2B37"/></svg>
                </button>
                <button type="button" class="reg-lang-btn" onclick="regSwitchLang('en')" title="English" style="width:26px;height:20px;border-radius:3px;border:2px solid transparent;cursor:pointer;overflow:hidden;padding:0;background:none;line-height:0;transition:all .15s;">
                    <svg viewBox="0 0 36 24" style="width:100%;height:100%;"><rect width="36" height="24" fill="#012169"/><path d="M0 0l36 24M36 0L0 24" stroke="#fff" stroke-width="4"/><path d="M0 0l36 24M36 0L0 24" stroke="#C8102E" stroke-width="2.5"/><path d="M18 0v24M0 12h36" stroke="#fff" stroke-width="6"/><path d="M18 0v24M0 12h36" stroke="#C8102E" stroke-width="3.5"/></svg>
                </button>
                <button type="button" class="reg-lang-btn" onclick="regSwitchLang('es')" title="Español" style="width:26px;height:20px;border-radius:3px;border:2px solid transparent;cursor:pointer;overflow:hidden;padding:0;background:none;line-height:0;transition:all .15s;">
                    <svg viewBox="0 0 36 24" style="width:100%;height:100%;"><rect width="36" height="6" fill="#AA151B"/><rect y="6" width="36" height="12" fill="#F1BF00"/><rect y="18" width="36" height="6" fill="#AA151B"/></svg>
                </button>
            </div>
            <div class="nav-login-hint">
            <span data-i18n="haveAccount">Hai già un account?</span> <a href="{{ route('login') }}" data-i18n="signin">Accedi</a>
        </div>
        </div>
    </nav>

    <div class="page-wrap">

        <!-- LEFT PANEL -->
        <div class="left-panel">
            <div class="reg-mascot">
                <img src="{{ asset('images/docu-register.png') }}" alt="Docu" draggable="false">
            </div>
            <div class="left-badge">
                <span class="left-dot"></span>
                @if (request('plan') && request('plan') !== 'Trial')
                    Piano {{ request('plan') }}
                @else
                    <span data-i18n="freeTrialBadge">Prova gratuita 30 giorni</span>
                @endif
            </div>

            <h2 data-i18n="leftTitle">Il tuo business,<br>gestito <em>dall'AI.</em></h2>
            <p data-i18n="leftSub">Docum24 impara il tuo settore e diventa un esperto della tua azienda. Documenti sempre in ordine, report automatici, zero confusione.</p>

            <div class="feature-list">
                <div class="feat">
                    <div class="feat-icon">
                        <svg viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="7" cy="7" r="3"/><path d="M7 1v2M7 11v2M1 7h2M11 7h2"/></svg>
                    </div>
                    <div class="feat-text"><span data-i18n="feat1"><strong>AI specializzata per settore</strong> — Si configura automaticamente per il tuo tipo di business.</span></div>
                </div>
                <div class="feat">
                    <div class="feat-icon">
                        <svg viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 2h5l3 3v7H3V2z"/><path d="M8 2v3h3"/></svg>
                    </div>
                    <div class="feat-text"><span data-i18n="feat2"><strong>Gestione documentale intelligente</strong> — Carica, classifica e ritrova qualsiasi file in secondi.</span></div>
                </div>
                <div class="feat">
                    <div class="feat-icon">
                        <svg viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 11l3-3 2 2 5-5"/></svg>
                    </div>
                    <div class="feat-text"><span data-i18n="feat3"><strong>Report automatici</strong> — Agenti AI generano analisi e sintesi nel linguaggio del tuo settore.</span></div>
                </div>
                <div class="feat">
                    <div class="feat-icon">
                        <svg viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="5" cy="7" r="3"/><circle cx="9.5" cy="4" r="2.5"/><path d="M7.5 6.5l2-1"/></svg>
                    </div>
                    <div class="feat-text"><span data-i18n="feat4"><strong>Team fino a 5 utenti</strong> — Collabora con il tuo team nel piano Business.</span></div>
                </div>
            </div>

            <div class="trial-pill">
                <svg viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M7 1v6l3 2"/><circle cx="7" cy="7" r="6"/></svg>
                @if (request('plan') && request('plan') !== 'Trial')
                    <span><strong>Piano {{ request('plan') }}</strong> — {{ request('plan') === 'Basic' ? '€9/mese' : '€29/mese' }}</span>
                @else
                    <span data-i18n="trialPill"><strong>30 giorni gratis</strong> — Nessuna carta di credito richiesta.</span>
                @endif
            </div>
        </div>

        <!-- RIGHT PANEL -->
        <div class="right-panel">

            <div class="form-header">
                <h1 data-i18n="formTitle">Crea il tuo account</h1>
                <p data-i18n="formSub">Inizia gratis. Configura Docum24 per la tua azienda in 2 minuti.</p>
            </div>

            @if ($errors->any())
                <div class="server-errors" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            
            <!-- Social Login -->
            <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:0;">
                <a href="/api/auth/google/redirect" class="social-btn" style="display:flex;align-items:center;justify-content:center;gap:10px;width:100%;padding:.7rem 1rem;border:1px solid var(--border-color);border-radius:7px;background:var(--bg-page);color:var(--text-main);font-family:'Instrument Sans',sans-serif;font-size:14px;font-weight:500;text-decoration:none;transition:all .15s;">
                    <svg width="18" height="18" viewBox="0 0 24 24"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 0 1-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
                    <span data-i18n="googleBtn">Registrati con Google</span>
                </a>
                <a href="/api/auth/facebook/redirect" class="social-btn" style="display:flex;align-items:center;justify-content:center;gap:10px;width:100%;padding:.7rem 1rem;border:1px solid var(--border-color);border-radius:7px;background:var(--bg-page);color:var(--text-main);font-family:'Instrument Sans',sans-serif;font-size:14px;font-weight:500;text-decoration:none;transition:all .15s;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="#1877F2"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    <span data-i18n="facebookBtn">Registrati con Facebook</span>
                </a>
            </div>

            <div style="display:flex;align-items:center;gap:12px;margin:20px 0;color:var(--text-dim);font-size:12px;">
                <div style="flex:1;height:1px;background:var(--border-color);"></div>
                <span data-i18n="or">oppure</span>
                <div style="flex:1;height:1px;background:var(--border-color);"></div>
            </div>

            <form method="POST" action="{{ route('register') }}" id="register-form" class="fade-up" novalidate>
                @csrf
                <input type="hidden" name="selected_plan" value="{{ request('plan') }}">
                <input type="hidden" name="lang" id="reg_lang" value="it">
                <input type="text" name="website" style="display:none !important" tabindex="-1" autocomplete="off" value="">

                <div class="field">
                    <label for="name" data-i18n="labelName">Nome e cognome *</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Es. Marco Rossi" data-i18n-placeholder="phName" autocomplete="name" autofocus required aria-describedby="err-name">
                    <div class="field-error" id="err-name" data-i18n="errName">Inserisci il tuo nome</div>
                </div>

                <div class="field">
                    <label for="email" data-i18n="labelEmail">Email *</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="marco@studio.it" data-i18n-placeholder="phEmail" autocomplete="email" required aria-describedby="err-email">
                    <div class="field-error" id="err-email" data-i18n="errEmail">Inserisci un'email valida</div>
                </div>

                <div class="field">
                    <label for="password" data-i18n="labelPassword">Password *</label>
                    <div class="input-wrapper">
                        <input type="password" id="password" name="password" placeholder="Minimo 8 caratteri" data-i18n-placeholder="phPassword" autocomplete="new-password" required aria-describedby="err-password" oninput="updatePwStrength(this.value)">
                        <button type="button" class="pw-toggle" onclick="togglePasswordVisibility('password', this)" aria-label="Mostra password">
                            <svg class="eye-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <div class="pw-strength-wrap">
                        <div class="pw-strength">
                            <div class="pw-bar" id="pw-bar-1"></div>
                            <div class="pw-bar" id="pw-bar-2"></div>
                            <div class="pw-bar" id="pw-bar-3"></div>
                            <div class="pw-bar" id="pw-bar-4"></div>
                        </div>
                    </div>
                    <div class="field-error" id="err-password" data-i18n="errPassword">Minimo 8 caratteri</div>
                </div>

                <div class="field">
                    <label for="password_confirmation" data-i18n="labelConfirm">Conferma password *</label>
                    <div class="input-wrapper">
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ripeti la password" data-i18n-placeholder="phConfirm" autocomplete="new-password" required aria-describedby="err-confirm">
                        <button type="button" class="pw-toggle" onclick="togglePasswordVisibility('password_confirmation', this)" aria-label="Mostra password">
                            <svg class="eye-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <div class="field-error" id="err-confirm" data-i18n="errConfirm">Le password non coincidono</div>
                </div>

                @if (request('plan') && request('plan') !== 'Trial')
                    <div class="trial-info" style="background: rgba(30, 32, 34, 0.03); border: 1px solid var(--border-color);">
                        <svg viewBox="0 0 16 16" fill="none" stroke="var(--brand-dark)" stroke-width="1.5"><path d="M8 1l1.5 3 3.5.5-2.5 2.5.5 3.5L8 10l-3 1.5.5-3.5L3 5.5 6.5 5z"/></svg>
                        <span><strong>Piano {{ request('plan') }} selezionato</strong> — Dopo la registrazione verrai reindirizzato al pagamento sicuro con Stripe.</span>
                    </div>
                @else
                    <div class="trial-info" style="background: var(--brand-red-light); border: 1px solid var(--brand-red-border);">
                        <svg viewBox="0 0 16 16" fill="none" stroke="var(--brand-red)" stroke-width="1.5"><circle cx="8" cy="8" r="6"/><path d="M8 5v3"/><circle cx="8" cy="11" r=".5" fill="var(--brand-red)"/></svg>
                        <span data-i18n="trialInfo"><strong>Prova gratuita di 30 giorni</strong> — Nessuna carta di credito richiesta.</span>
                    </div>
                @endif

                <!-- Anti-bot: I'm not a robot -->
                <div class="robot-check" id="robotCheck" onclick="toggleRobot()">
                    <div class="robot-box" id="robotBox">
                        <svg class="robot-tick" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3"><polyline points="4 12 10 18 20 6"/></svg>
                        <div class="robot-spinner" id="robotSpinner"></div>
                    </div>
                    <span class="robot-label" data-i18n="robotLabel">Non sono un robot</span>
                    <span class="robot-logo">🛡️</span>
                </div>
                <div class="field-error" id="err-robot" data-i18n="errRobot">Conferma di non essere un robot</div>
                <input type="hidden" name="human_token" id="human_token" value="">
                <input type="hidden" name="form_time" id="form_time" value="">

                @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                    <div class="terms-row">
                        <input type="checkbox" class="terms-check" name="terms" id="terms" required aria-describedby="err-terms">
                        <label class="terms-label" for="terms">
                            Accetto i <a target="_blank" href="{{ route('terms.show') }}">Termini di Servizio</a>
                            e la <a target="_blank" href="{{ route('policy.show') }}">Privacy Policy</a> di Docum24.
                        </label>
                    </div>
                @else
                    <div class="terms-row">
                        <input type="checkbox" class="terms-check" id="terms-simple" required aria-describedby="err-terms">
                        <label class="terms-label" for="terms-simple">
                            Accetto i <a href="#" onclick="openModal('modal-termini');return false;">Termini di Servizio</a> e la <a href="#" onclick="openModal('modal-privacy');return false;">Privacy Policy</a> di Docum24.
                        </label>
                    </div>
                @endif

                <div class="field-error" id="err-terms" style="margin-bottom: 1rem;" data-i18n="errTerms">Devi accettare i termini per continuare</div>

                <button type="submit" class="btn-primary" id="btn-submit">
                    @if (request('plan') && request('plan') !== 'Trial')
                        Crea account e vai al pagamento →
                    @else
                        <span data-i18n="btnFree">Crea account gratuito</span>
                    @endif
                </button>
            </form>

            <div class="login-link">
                <span data-i18n="haveAccount">Hai già un account?</span> <a href="{{ route('login') }}" data-i18n="signin">Accedi</a>
            </div>
        </div>
    </div>

    <script>
        function validateForm() {
            let ok = true;
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const pw = document.getElementById('password').value;
            const pwc = document.getElementById('password_confirmation').value;
            const termsEl = document.getElementById('terms') || document.getElementById('terms-simple');

            const isEmailValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

            showErr('err-name', 'name', !name); if (!name) ok = false;
            showErr('err-email', 'email', !isEmailValid); if (!isEmailValid) ok = false;
            showErr('err-password', 'password', pw.length < 8); if (pw.length < 8) ok = false;
            showErr('err-confirm', 'password_confirmation', pw !== pwc || !pwc); if (pw !== pwc || !pwc) ok = false;
            showErr('err-terms', null, !termsEl.checked); if (!termsEl.checked) ok = false;

            console.log('[register] validateForm result:', ok);
            return ok;
        }

        function showErr(errId, inputId, show) {
            const errEl = document.getElementById(errId);
            if (errEl) errEl.classList.toggle('show', show);
            if (inputId) {
                const inputEl = document.getElementById(inputId);
                if (inputEl) inputEl.classList.toggle('error', show);
            }
        }

        function updatePwStrength(pw) {
            let score = 0;
            if (pw.length >= 8) score++;
            if (/[A-Z]/.test(pw)) score++;
            if (/[0-9]/.test(pw)) score++;
            if (/[^A-Za-z0-9]/.test(pw)) score++;

            const colors = ['var(--border-color)', '#EF4444', '#F59E0B', '#3B82F6', '#10B981'];
            for (let i = 1; i <= 4; i++) {
                document.getElementById('pw-bar-' + i).style.background = i <= score ? colors[score] : 'var(--border-color)';
            }
        }

        function togglePasswordVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            if (!input) return;
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            btn.setAttribute('aria-label', isPassword ? 'Nascondi password' : 'Mostra password');
            btn.innerHTML = isPassword 
                ? '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0112 19c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>'
                : '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
        }
    </script>

    @include('partials.modal-styles')
    @include('partials.privacy-modal')
    @include('partials.termini-modal')
    @include('partials.dati-modal')
    @include('partials.contatti-modal')

    <!-- Register i18n -->
    <script>
    (function(){
        var lang = localStorage.getItem('docuLang') || 'it';
        var T = {
            it: {
                title: 'Docum24 — Crea il tuo account',
                haveAccount: 'Hai già un account?', signin: 'Accedi',
                freeTrialBadge: 'Prova gratuita 30 giorni',
                leftTitle: 'Il tuo business,<br>gestito <em>dall\'AI.</em>',
                leftSub: 'Docum24 impara il tuo settore e diventa un esperto della tua azienda. Documenti sempre in ordine, report automatici, zero confusione.',
                feat1: '<strong>AI specializzata per settore</strong> — Si configura automaticamente per il tuo tipo di business.',
                feat2: '<strong>Gestione documentale intelligente</strong> — Carica, classifica e ritrova qualsiasi file in secondi.',
                feat3: '<strong>Report automatici</strong> — Agenti AI generano analisi e sintesi nel linguaggio del tuo settore.',
                feat4: '<strong>Team fino a 5 utenti</strong> — Collabora con il tuo team nel piano Business.',
                trialPill: '<strong>30 giorni gratis</strong> — Nessuna carta di credito richiesta.',
                formTitle: 'Crea il tuo account',
                formSub: 'Inizia gratis. Configura Docum24 per la tua azienda in 2 minuti.',
                googleBtn: 'Registrati con Google', facebookBtn: 'Registrati con Facebook', or: 'oppure',
                labelName: 'Nome e cognome *', labelEmail: 'Email *', labelPassword: 'Password *', labelConfirm: 'Conferma password *',
                phName: 'Es. Marco Rossi', phEmail: 'marco@studio.it', phPassword: 'Minimo 8 caratteri', phConfirm: 'Ripeti la password',
                errName: 'Inserisci il tuo nome', errEmail: "Inserisci un'email valida", errPassword: 'Minimo 8 caratteri', errConfirm: 'Le password non coincidono', errTerms: 'Devi accettare i termini per continuare', robotLabel: 'Non sono un robot', errRobot: 'Conferma di non essere un robot',
                trialInfo: '<strong>Prova gratuita di 30 giorni</strong> — Nessuna carta di credito richiesta.',
                btnFree: 'Crea account gratuito'
            },
            en: {
                title: 'Docum24 — Create your account',
                haveAccount: 'Already have an account?', signin: 'Sign in',
                freeTrialBadge: '30-day free trial',
                leftTitle: 'Your business,<br>managed <em>by AI.</em>',
                leftSub: 'Docum24 learns your industry and becomes an expert for your company. Documents always organized, automated reports, zero confusion.',
                feat1: '<strong>Industry-specialized AI</strong> — Configures itself automatically for your type of business.',
                feat2: '<strong>Smart document management</strong> — Upload, classify and find any file in seconds.',
                feat3: '<strong>Automated reports</strong> — AI agents generate analysis and summaries in your industry language.',
                feat4: '<strong>Teams up to 5 users</strong> — Collaborate with your team on the Business plan.',
                trialPill: '<strong>30 days free</strong> — No credit card required.',
                formTitle: 'Create your account',
                formSub: 'Start free. Configure Docum24 for your business in 2 minutes.',
                googleBtn: 'Sign up with Google', facebookBtn: 'Sign up with Facebook', or: 'or',
                labelName: 'Full name *', labelEmail: 'Email *', labelPassword: 'Password *', labelConfirm: 'Confirm password *',
                phName: 'E.g. John Smith', phEmail: 'john@company.com', phPassword: 'Minimum 8 characters', phConfirm: 'Repeat password',
                errName: 'Enter your name', errEmail: 'Enter a valid email', errPassword: 'Minimum 8 characters', errConfirm: 'Passwords do not match', errTerms: 'You must accept the terms to continue', robotLabel: "I'm not a robot", errRobot: 'Confirm you are not a robot',
                trialInfo: '<strong>30-day free trial</strong> — No credit card required.',
                btnFree: 'Create free account'
            },
            es: {
                title: 'Docum24 — Crea tu cuenta',
                haveAccount: '¿Ya tienes una cuenta?', signin: 'Acceder',
                freeTrialBadge: 'Prueba gratis 30 días',
                leftTitle: 'Tu negocio,<br>gestionado <em>por IA.</em>',
                leftSub: 'Docum24 aprende tu sector y se convierte en un experto de tu empresa. Documentos siempre ordenados, reportes automáticos, cero confusión.',
                feat1: '<strong>IA especializada por sector</strong> — Se configura automáticamente para tu tipo de negocio.',
                feat2: '<strong>Gestión documental inteligente</strong> — Sube, clasifica y encuentra cualquier archivo en segundos.',
                feat3: '<strong>Reportes automáticos</strong> — Agentes IA generan análisis y resúmenes en el lenguaje de tu sector.',
                feat4: '<strong>Equipos hasta 5 usuarios</strong> — Colabora con tu equipo en el plan Business.',
                trialPill: '<strong>30 días gratis</strong> — Sin tarjeta de crédito.',
                formTitle: 'Crea tu cuenta',
                formSub: 'Empieza gratis. Configura Docum24 para tu empresa en 2 minutos.',
                googleBtn: 'Registrarse con Google', facebookBtn: 'Registrarse con Facebook', or: 'o',
                labelName: 'Nombre y apellido *', labelEmail: 'Email *', labelPassword: 'Contraseña *', labelConfirm: 'Confirmar contraseña *',
                phName: 'Ej. Juan Pérez', phEmail: 'juan@empresa.com', phPassword: 'Mínimo 8 caracteres', phConfirm: 'Repite la contraseña',
                errName: 'Ingresa tu nombre', errEmail: 'Ingresa un email válido', errPassword: 'Mínimo 8 caracteres', errConfirm: 'Las contraseñas no coinciden', errTerms: 'Debes aceptar los términos para continuar', robotLabel: 'No soy un robot', errRobot: 'Confirma que no eres un robot',
                trialInfo: '<strong>Prueba gratuita de 30 días</strong> — Sin tarjeta de crédito.',
                btnFree: 'Crear cuenta gratis'
            }
        };

        window.regSwitchLang = function(l) {
            lang = l;
            localStorage.setItem('docuLang', l);
            var lf = document.getElementById('reg_lang'); if(lf) lf.value = l;
            var t = T[l];
            document.documentElement.lang = l;
            if (t.title) document.title = t.title;
            document.querySelectorAll('.reg-lang-btn').forEach(function(b){ b.style.borderColor='transparent'; b.classList.remove('active'); });
            var active = document.querySelector('.reg-lang-btn[onclick*="'+l+'"]');
            if(active){ active.style.borderColor='var(--brand-red)'; active.classList.add('active'); }
            // Text with HTML
            ['leftTitle','feat1','feat2','feat3','feat4','trialPill','trialInfo'].forEach(function(k){
                var el = document.querySelector('[data-i18n="'+k+'"]'); if(el && t[k]) el.innerHTML = t[k];
            });
            // Plain text
            ['haveAccount','signin','freeTrialBadge','leftSub','formTitle','formSub','googleBtn','facebookBtn','or','labelName','labelEmail','labelPassword','labelConfirm','errName','errEmail','errPassword','errConfirm','errTerms','btnFree','robotLabel','errRobot'].forEach(function(k){
                document.querySelectorAll('[data-i18n="'+k+'"]').forEach(function(el){ if(t[k]) el.textContent = t[k]; });
            });
            // Placeholders
            document.querySelectorAll('[data-i18n-placeholder]').forEach(function(el){
                var k = el.getAttribute('data-i18n-placeholder'); if(t[k]) el.placeholder = t[k];
            });
        };

        var lf0 = document.getElementById('reg_lang'); if(lf0) lf0.value = lang;
        if (lang !== 'it') regSwitchLang(lang);
    })();
    </script>

    <!-- Register submit + anti-bot -->
    <script>
    (function(){
        var formLoadTime = Date.now();
        var robotChecked = false;

        // Set form time on load
        document.getElementById('form_time').value = formLoadTime;

        window.toggleRobot = function() {
            if (robotChecked) return;
            var check = document.getElementById('robotCheck');
            check.classList.add('loading');
            console.log('[register] robot check clicked, verifying...');
            // Simulate verification delay (feels like reCAPTCHA)
            setTimeout(function(){
                check.classList.remove('loading');
                check.classList.add('checked');
                robotChecked = true;
                // Generate human token (timestamp + simple hash)
                var token = btoa(formLoadTime + '|' + (Date.now() - formLoadTime) + '|human');
                document.getElementById('human_token').value = token;
                document.getElementById('err-robot').classList.remove('show');
                console.log('[register] robot verified, token set');
            }, 600);
        };

        var form = document.getElementById('register-form');
        form.addEventListener('submit', function(e){
            console.log('[register] submit event fired');
            var valid = validateForm();
            // Check robot
            if (!robotChecked) {
                console.log('[register] robot not checked, blocking');
                document.getElementById('err-robot').classList.add('show');
                valid = false;
            }
            if (!valid) {
                console.log('[register] validation failed, preventing submit');
                e.preventDefault();
                return false;
            }
            console.log('[register] all valid, submitting to server...');
            // Disable button AFTER a tick so it does not cancel the submit
            var btn = document.getElementById('btn-submit');
            setTimeout(function(){
                btn.disabled = true;
                btn.style.opacity = '0.7';
                btn.textContent = 'Creazione account...';
            }, 10);
        });
    })();
    </script>
</body>

</html>