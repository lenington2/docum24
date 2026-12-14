@php
    $t = [
        'it' => [
            'preview' => 'Verifica la tua email per attivare Docum24',
            'greeting' => 'Ciao',
            'title' => 'Verifica la tua email',
            'body' => 'Grazie per esserti registrato a Docum24! Clicca sul pulsante qui sotto per verificare il tuo indirizzo email e attivare il tuo account.',
            'button' => 'Verifica email',
            'ignore' => 'Se non hai creato un account, ignora pure questa email.',
            'trouble' => 'Se il pulsante non funziona, copia e incolla questo link nel browser:',
            'footer' => 'Gestione documentale intelligente per le aziende italiane',
        ],
        'en' => [
            'preview' => 'Verify your email to activate Docum24',
            'greeting' => 'Hi',
            'title' => 'Verify your email',
            'body' => 'Thanks for signing up to Docum24! Click the button below to verify your email address and activate your account.',
            'button' => 'Verify email',
            'ignore' => 'If you did not create an account, you can safely ignore this email.',
            'trouble' => 'If the button does not work, copy and paste this link into your browser:',
            'footer' => 'Smart document management for businesses',
        ],
        'es' => [
            'preview' => 'Verifica tu email para activar Docum24',
            'greeting' => 'Hola',
            'title' => 'Verifica tu email',
            'body' => '¡Gracias por registrarte en Docum24! Haz clic en el botón de abajo para verificar tu dirección de email y activar tu cuenta.',
            'button' => 'Verificar email',
            'ignore' => 'Si no creaste una cuenta, puedes ignorar este email.',
            'trouble' => 'Si el botón no funciona, copia y pega este enlace en tu navegador:',
            'footer' => 'Gestión documental inteligente para empresas',
        ],
    ];
    $L = $t[$lang] ?? $t['it'];
    $name = $user->name ?? '';
@endphp
<!DOCTYPE html>
<html lang="{{ $lang }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Docum24</title>
</head>
<body style="margin:0;padding:0;background:#f8f6f2;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;">
<span style="display:none;max-height:0;overflow:hidden;opacity:0;">{{ $L['preview'] }}</span>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f8f6f2;padding:40px 16px;">
<tr><td align="center">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:480px;background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,0.06);">

<!-- Header with logo -->
<tr><td style="background:linear-gradient(135deg,#F53003,#d42a02);padding:32px 40px;text-align:center;">
<img src="{{ asset('images/logo-ligth.png') }}" alt="Docum24" height="36" style="height:36px;width:auto;display:inline-block;">
</td></tr>

<!-- Mascot + content -->
<tr><td style="padding:40px 40px 32px;text-align:center;">
<img src="{{ asset('images/docu-email.png') }}" alt="Docu" width="140" style="width:140px;max-width:140px;height:auto;margin-bottom:8px;" onerror="this.style.display='none'">
<h1 style="margin:16px 0 12px;font-size:22px;font-weight:700;color:#1b1b18;">{{ $L['title'] }}</h1>
<p style="margin:0 0 8px;font-size:15px;color:#706f6c;line-height:1.6;">{{ $L['greeting'] }} <strong style="color:#1b1b18;">{{ $name }}</strong>,</p>
<p style="margin:0 0 28px;font-size:15px;color:#706f6c;line-height:1.6;">{{ $L['body'] }}</p>

<!-- Button -->
<a href="{{ $url }}" style="display:inline-block;background:#F53003;color:#ffffff;text-decoration:none;padding:14px 36px;border-radius:8px;font-size:15px;font-weight:600;">{{ $L['button'] }}</a>

<p style="margin:28px 0 0;font-size:12px;color:#a8a7a3;line-height:1.6;">{{ $L['ignore'] }}</p>
</td></tr>

<!-- Fallback link -->
<tr><td style="padding:0 40px 32px;">
<p style="margin:0 0 6px;font-size:11px;color:#a8a7a3;">{{ $L['trouble'] }}</p>
<p style="margin:0;font-size:11px;word-break:break-all;"><a href="{{ $url }}" style="color:#F53003;">{{ $url }}</a></p>
</td></tr>

<!-- Footer -->
<tr><td style="background:#faf9f7;padding:20px 40px;text-align:center;border-top:1px solid #f0ede9;">
<p style="margin:0;font-size:12px;color:#a8a7a3;">© {{ date('Y') }} Docum24 — {{ $L['footer'] }}</p>
</td></tr>

</table>
</td></tr>
</table>
</body>
</html>
