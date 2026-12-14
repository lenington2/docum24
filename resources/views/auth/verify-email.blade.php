@php
    $lang = auth()->user()->lang ?? 'it';
    $t = [
        'it' => [
            'title' => 'Verifica la tua email',
            'sent' => 'Abbiamo inviato un link di verifica a',
            'instruction' => 'Controlla la tua casella di posta e clicca sul link per attivare il tuo account Docum24.',
            'resent' => 'Nuovo link inviato con successo.',
            'resend' => 'Invia di nuovo il link',
            'spam' => 'Non trovi l\'email? Controlla la cartella spam.',
            'logout' => 'Esci',
        ],
        'en' => [
            'title' => 'Verify your email',
            'sent' => 'We sent a verification link to',
            'instruction' => 'Check your inbox and click the link to activate your Docum24 account.',
            'resent' => 'New link sent successfully.',
            'resend' => 'Resend the link',
            'spam' => 'Can\'t find the email? Check your spam folder.',
            'logout' => 'Log out',
        ],
        'es' => [
            'title' => 'Verifica tu email',
            'sent' => 'Enviamos un enlace de verificación a',
            'instruction' => 'Revisa tu bandeja de entrada y haz clic en el enlace para activar tu cuenta Docum24.',
            'resent' => 'Nuevo enlace enviado con éxito.',
            'resend' => 'Reenviar el enlace',
            'spam' => '¿No encuentras el email? Revisa tu carpeta de spam.',
            'logout' => 'Salir',
        ],
    ];
    $L = $t[$lang] ?? $t['it'];
@endphp
<!DOCTYPE html>
<html lang="{{ $lang }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Docum24 — {{ $L['title'] }}</title>
    <link rel="shortcut icon" type="image/png" href="{{ url('images/icon.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700|instrument-serif:400i" rel="stylesheet"/>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root { --cream: #F8F6F2; --ink: #1b1b18; --mid: #706f6c; --red: #F53003; --line: #e3e3e0; --white: #fff; }
        html { font-family: 'Instrument Sans', sans-serif; background: var(--cream); color: var(--ink); min-height: 100vh; }
        body { min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 2rem; }
        nav.topbar {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            display: flex; align-items: center; padding: 0 2rem; height: 60px;
            background: rgba(248,246,242,.9); backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--line);
        }
        .nav-logo img { height: 28px; }
        .card {
            background: var(--white); border: 1px solid var(--line); border-radius: 20px;
            padding: 2.5rem 2.5rem 2rem; width: 100%; max-width: 440px; text-align: center;
            box-shadow: 0 8px 32px rgba(0,0,0,0.07); position: relative;
        }
        .mascot {
            width: 150px; height: auto; margin: -70px auto 0; display: block;
            animation: floatM 3s ease-in-out infinite;
            filter: drop-shadow(0 12px 20px rgba(0,0,0,0.12));
        }
        @keyframes floatM { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
        h1 { font-size: 1.5rem; font-weight: 700; letter-spacing: -.025em; margin: 1rem 0 .75rem; }
        .email-badge {
            display: inline-block; background: #fff8f7; border: 1px solid rgba(245,48,3,.2);
            color: var(--red); font-weight: 600; font-size: 14px; padding: .4rem 1rem;
            border-radius: 8px; margin-bottom: 1rem; word-break: break-all;
        }
        p.instruction { font-size: 14px; color: var(--mid); line-height: 1.65; margin-bottom: 1.5rem; }
        .alert-success {
            background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px;
            padding: .75rem 1rem; font-size: 13px; color: #16a34a; margin-bottom: 1.25rem;
        }
        .btn-primary {
            width: 100%; padding: .8rem 1rem; background: var(--red); color: #fff;
            border: none; border-radius: 8px; font-family: 'Instrument Sans', sans-serif;
            font-size: 14px; font-weight: 600; cursor: pointer; transition: background .15s;
        }
        .btn-primary:hover { background: #d42a02; }
        .spam-hint { font-size: 12px; color: var(--mid); margin-top: 1rem; }
        .logout-link { margin-top: 1rem; }
        .logout-link button {
            font-size: 12px; color: var(--mid); background: none; border: none;
            cursor: pointer; font-family: 'Instrument Sans', sans-serif;
            text-decoration: underline; text-underline-offset: 3px;
        }
        .logout-link button:hover { color: var(--ink); }
    </style>
</head>
<body>
    <nav class="topbar">
        <a class="nav-logo" href="/"><img src="{{ asset('images/logo.png') }}" alt="Docum24"></a>
    </nav>

    <div class="card">
        <img src="{{ asset('images/docu-email.png') }}" alt="Docu" class="mascot"
             onerror="this.style.margin='0 auto 1rem';this.style.width='80px';this.src='{{ asset('images/icon-512x512.png') }}'">

        <h1>{{ $L['title'] }}</h1>
        <div class="email-badge">{{ auth()->user()->email }}</div>
        <p class="instruction">{{ $L['instruction'] }}</p>

        @if (session('status') == 'verification-link-sent')
            <div class="alert-success">✓ {{ $L['resent'] }}</div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn-primary">{{ $L['resend'] }}</button>
        </form>

        <p class="spam-hint">{{ $L['spam'] }}</p>

        <div class="logout-link">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">{{ $L['logout'] }}</button>
            </form>
        </div>
    </div>
</body>
</html>
