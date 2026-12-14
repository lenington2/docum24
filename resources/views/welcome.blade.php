<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Docum24 — Gestione Documentale Intelligente per la tua Azienda</title>
    <link rel="shortcut icon" type="image/png" href="{{ url('images/icon.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600|instrument-serif:400i" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --cream: #F8F6F2;
            --ink: #1b1b18;
            --mid: #706f6c;
            --dim: #a8a7a3;
            --red: #F53003;
            --line: #e3e3e0;
            --line2: #19140035;
            --white: #ffffff;
        }

        html {
            font-family: 'Instrument Sans', sans-serif;
            background: var(--cream);
            color: var(--ink);
        }

        body {
            min-height: 100vh;
            overflow-x: hidden;
        }


        /* Language Switcher */
        .lang-switch {
            display: flex;
            align-items: center;
            gap: 4px;
            margin-right: 8px;
        }
        .lang-btn {
            width: 26px; height: 20px;
            border-radius: 3px;
            border: 2px solid transparent;
            cursor: pointer;
            transition: border-color 0.15s, transform 0.15s;
            overflow: hidden;
            padding: 0;
            background: none;
            line-height: 0;
        }
        .lang-btn:hover { transform: scale(1.1); }
        .lang-btn.active { border-color: var(--red); transform: scale(1.1); }
        .lang-btn img { width: 100%; height: 100%; object-fit: cover; display: block; }

        /* NAV */
        nav.topbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 200;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2.5rem;
            height: 56px;
            background: rgba(253, 253, 252, .9);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--line);
        }

        .nav-logo {
            display: flex;
            align-items: center;
            gap: .45rem;
            font-weight: 600;
            font-size: 15px;
            letter-spacing: -.015em;
            text-decoration: none;
            color: var(--ink);
        }

        .nav-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--red);
            flex-shrink: 0;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: .2rem;
        }

        .nav-links a {
            display: inline-block;
            padding: .35rem .9rem;
            font-size: 13px;
            color: var(--ink);
            text-decoration: none;
            border: 1px solid transparent;
            border-radius: 4px;
            transition: border-color .15s;
        }

        .nav-links a:hover {
            border-color: var(--line2);
        }

        .nav-links .pill {
            background: var(--ink);
            color: #fff;
            border-color: var(--ink);
        }

        .nav-links .pill:hover {
            background: #2e2e2a;
            border-color: #2e2e2a;
        }

        /* HERO */
        .hero-wrap {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #0f0c29 0%, #1a1a2e 30%, #16213e 60%, #0f3460 100%);
            border-bottom: none;
            padding-bottom: 0;
        }
        .hero-wrap::before {
            content: '';
            position: absolute;
            top: -50%; left: -50%;
            width: 200%; height: 200%;
            background: radial-gradient(circle at 30% 50%, rgba(245,48,3,0.12) 0%, transparent 50%),
                        radial-gradient(circle at 70% 30%, rgba(59,130,246,0.1) 0%, transparent 40%),
                        radial-gradient(circle at 50% 80%, rgba(16,185,129,0.08) 0%, transparent 40%);
            animation: heroMesh 12s ease-in-out infinite alternate;
        }
        @keyframes heroMesh {
            0% { transform: translate(0,0) scale(1); }
            100% { transform: translate(-3%,2%) scale(1.05); }
        }
        .hero-wrap .hero h1, .hero-wrap .hero-sub, .hero-wrap .badge, .hero-wrap .ai-callout-text { color: rgba(255,255,255,0.75); }
        .hero-wrap .hero h1 { color: #fff; }
        .hero-wrap .hero h1 em { color: #FF6B47; }
        .hero-wrap .ai-callout { background: rgba(255,255,255,0.06); border-color: rgba(255,255,255,0.1); backdrop-filter: blur(12px); }
        .hero-wrap .ai-callout-text strong { color: #fff; }
        .hero-wrap .badge { border-color: rgba(255,255,255,0.15); color: rgba(255,255,255,0.6); }
        .hero-wrap .badge-dot { background: #FF6B47; }
        .hero-wrap .btn-dark { background: #F53003; border-color: #F53003; }
        .hero-wrap .btn-dark:hover { background: #ff4520; border-color: #ff4520; }
        .hero-wrap .btn-ghost { color: #fff; border-color: rgba(255,255,255,0.2); }
        .hero-wrap .btn-ghost:hover { border-color: rgba(255,255,255,0.5); }

        .hero {
            padding: 7.5rem 2.5rem 2rem;
            max-width: 1120px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 5rem;
            align-items: center;
        }

        @media(max-width:800px) {
            .hero {
                grid-template-columns: 1fr;
                padding: 6rem 1.5rem 2rem;
                gap: 3rem;
            }
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            border: 1px solid var(--line2);
            border-radius: 99px;
            padding: .25rem .8rem;
            font-size: 11px;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--mid);
            margin-bottom: 1.2rem;
        }

        .badge-dot {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: var(--red);
            animation: pulsedot 2s infinite;
        }

        @keyframes pulsedot {

            0%,
            100% {
                opacity: 1
            }

            50% {
                opacity: .35
            }
        }

        .hero h1 {
            font-size: clamp(2.6rem, 4.5vw, 3.7rem);
            font-weight: 600;
            line-height: 1.07;
            letter-spacing: -.03em;
            margin-bottom: 1.2rem;
        }

        .hero h1 em {
            font-family: 'Instrument Serif', serif;
            font-style: italic;
            font-weight: 400;
            color: var(--red);
        }

        .hero-sub {
            font-size: 15px;
            line-height: 1.75;
            color: var(--mid);
            max-width: 420px;
            margin-bottom: 1.1rem;
        }

        .ai-callout {
            display: flex;
            align-items: flex-start;
            gap: .7rem;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: .9rem 1rem;
            margin-bottom: 2rem;
            max-width: 420px;
        }

        .ai-callout-ico {
            width: 28px;
            height: 28px;
            border-radius: 6px;
            background: var(--ink);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .ai-callout-ico svg {
            width: 14px;
            height: 14px;
            color: #fff;
        }

        .ai-callout-text {
            font-size: 12px;
            line-height: 1.6;
            color: var(--mid);
        }

        .ai-callout-text strong {
            color: var(--ink);
            font-weight: 600;
        }

        .hero-actions {
            display: flex;
            gap: .7rem;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: .5rem 1.3rem;
            font-size: 13px;
            font-weight: 500;
            border-radius: 4px;
            text-decoration: none;
            border: 1px solid;
            transition: all .15s;
        }

        .btn-dark {
            background: var(--ink);
            color: #fff;
            border-color: var(--ink);
        }

        .btn-dark:hover {
            background: #2e2e2a;
            border-color: #2e2e2a;
        }

        .btn-ghost {
            background: transparent;
            color: var(--ink);
            border-color: var(--line2);
        }

        .btn-ghost:hover {
            border-color: #19140060;
        }

        /* HERO VISUAL — Mockup con perspectiva */
        .hero-visual-wrap {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 0;
            perspective: 1200px;
        }
        .hero-mockup {
            width: 100%;
            max-width: 520px;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 40px 80px rgba(0,0,0,0.4), 0 0 0 1px rgba(255,255,255,0.08);
            transform: rotateY(-8deg) rotateX(4deg);
            transition: transform 0.5s ease;
            animation: mockupFloat 6s ease-in-out infinite;
            position: relative;
            z-index: 2;
        }
        .hero-mockup:hover { transform: rotateY(-2deg) rotateX(1deg) scale(1.02); }
        @keyframes mockupFloat {
            0%,100% { transform: rotateY(-8deg) rotateX(4deg) translateY(0); }
            50% { transform: rotateY(-8deg) rotateX(4deg) translateY(-8px); }
        }
        .hero-mockup-bar {
            height: 32px; background: #1e1e1e; display: flex; align-items: center; padding: 0 12px; gap: 6px;
        }
        .hero-mockup-dot { width: 10px; height: 10px; border-radius: 50%; }
        .hero-mockup-screen { width: 100%; display: block; }
        .hero-glow {
            position: absolute; width: 300px; height: 300px; border-radius: 50%;
            background: rgba(245,48,3,0.2); filter: blur(80px);
            top: 50%; left: 50%; transform: translate(-50%,-50%);
            z-index: 1; pointer-events: none;
        }
        /* Stats flotantes sobre el mockup */
        .hero-float-card {
            position: absolute; z-index: 3;
            background: rgba(255,255,255,0.95); backdrop-filter: blur(12px);
            border-radius: 12px; padding: 12px 16px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.15);
            animation: floatCard 4s ease-in-out infinite;
        }
        .hero-float-card.hf-1 { top: 15%; right: -30px; animation-delay: 0s; }
        .hero-float-card.hf-2 { bottom: 20%; left: -30px; animation-delay: 1.5s; }
        @keyframes floatCard {
            0%,100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        .hf-num { font-size: 20px; font-weight: 700; color: #1b1b18; line-height: 1; }
        .hf-label { font-size: 10px; color: #706f6c; margin-top: 2px; }
        .hf-icon { font-size: 18px; margin-bottom: 4px; }

        /* 3D Icon spin in hero */

        /* 3D Wireframe Section */
        .section-3d {
            position: relative;
            overflow: hidden;
            background: #faf9f6;
            padding: 6rem 2rem;
            min-height: 420px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .section-3d-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }
        /* Docum24 Animated Mascot Widget */
        .docum24-mascot-widget {
            --mascot-bg: transparent; --mascot-size: 280px; --body-color: #F53003;
            position: relative; width: 100%; max-width: var(--mascot-size);
            background: var(--mascot-bg); display: flex; flex-direction: column;
            align-items: center; justify-content: center; user-select: none;
            cursor: pointer; margin: 0 auto 1rem; box-sizing: border-box;
        }
        .docum24-float-layer { position: relative; width: 100%; animation: docum24-float 3.4s ease-in-out infinite; will-change: transform; }
        .docum24-tilt-layer { position: relative; width: 100%; transition: transform 0.15s ease-out; will-change: transform; }
        .docum24-hover-layer { position: relative; width: 100%; transition: transform 0.35s cubic-bezier(0.34,1.56,0.64,1); will-change: transform; }
        .docum24-mascot-widget:hover .docum24-hover-layer,
        .docum24-mascot-widget.is-excited .docum24-hover-layer { transform: scale(1.05) rotate(-2deg); }
        .docum24-layer { display: block; width: 100%; height: auto; pointer-events: none; }
        .docum24-layer--overlay { position: absolute; inset: 0; will-change: transform; }
        /* Arm animations */
        .docum24-arm--left { z-index: 2; transform-origin: 29.5% 49.0%; animation: docum24-wave-idle 3.2s ease-in-out infinite; }
        .docum24-arm--right { z-index: 1; transform-origin: 76.5% 51.5%; animation: docum24-arm-pendulum 3.8s ease-in-out infinite; }
        .docum24-mascot-widget:hover .docum24-arm--left,
        .docum24-mascot-widget.is-excited .docum24-arm--left { animation: docum24-wave-greet 0.65s cubic-bezier(0.36,0.07,0.19,0.97) 2; }
        .docum24-mascot-widget:hover .docum24-arm--right,
        .docum24-mascot-widget.is-excited .docum24-arm--right { animation: docum24-arm-excited 0.65s ease-in-out 2; }
        /* Eyes */
        .docum24-eye { position: absolute; z-index: 3; top: 33%; width: 11.2%; aspect-ratio: 1/1.15; border-radius: 50%; overflow: hidden; pointer-events: none; }
        .docum24-eye--left { left: 38.2%; }
        .docum24-eye--right { left: 59.0%; }
        .docum24-pupil { position: absolute; top: 22%; left: 22%; width: 56%; height: 56%; border-radius: 50%; background: radial-gradient(circle at 35% 35%, rgba(255,255,255,0.3) 0%, rgba(255,255,255,0.1) 30%, transparent 60%); transition: transform 0.08s ease-out; will-change: transform; }
        .docum24-eyelid { position: absolute; inset: -4%; background: radial-gradient(circle at 50% 30%, #ff4d24 0%, var(--body-color) 75%); border-radius: 50%; transform-origin: top center; transform: scaleY(0); opacity: 0; will-change: transform, opacity; }
        .docum24-mascot-widget.is-blinking .docum24-eyelid { animation: docum24-blink 0.24s cubic-bezier(0.4,0,0.2,1) forwards; }
        /* Shadow */
        .docum24-shadow { width: 52%; height: 16px; margin-top: -12px; border-radius: 50%; background: radial-gradient(ellipse at center, rgba(245,48,3,0.22) 0%, rgba(0,0,0,0.14) 45%, rgba(0,0,0,0) 75%); animation: docum24-shadow-pulse 3.4s ease-in-out infinite; will-change: transform, opacity; pointer-events: none; }
        /* Keyframes */
        @keyframes docum24-float { 0%, 100% { transform: translate3d(0,0,0); } 50% { transform: translate3d(0,-12px,0); } }
        @keyframes docum24-shadow-pulse { 0%, 100% { transform: scale3d(1,1,1); opacity: 0.85; } 50% { transform: scale3d(0.76,0.76,1); opacity: 0.45; } }
        @keyframes docum24-wave-idle { 0%, 100% { transform: rotate(0deg); } 50% { transform: rotate(6.5deg); } }
        @keyframes docum24-wave-greet { 0% { transform: rotate(0deg); } 25% { transform: rotate(15deg); } 55% { transform: rotate(-9deg); } 80% { transform: rotate(11deg); } 100% { transform: rotate(0deg); } }
        @keyframes docum24-arm-pendulum { 0%, 100% { transform: rotate(-2.5deg); } 50% { transform: rotate(4.5deg); } }
        @keyframes docum24-arm-excited { 0%, 100% { transform: rotate(0deg); } 40% { transform: rotate(-9deg); } 75% { transform: rotate(5deg); } }
        @keyframes docum24-blink { 0% { transform: scaleY(0); opacity: 0.9; } 45%, 55% { transform: scaleY(1.05); opacity: 1; } 100% { transform: scaleY(0); opacity: 0.9; } }

        /* Floating Docu Support Button */
        .docu-fab {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 150;
            cursor: pointer;
            transition: transform 0.3s cubic-bezier(0.34,1.56,0.64,1);
        }
        .docu-fab:hover { transform: scale(1.1); }
        .docu-fab-img {
            width: 80px;
            height: auto;
            filter: drop-shadow(0 6px 20px rgba(0,0,0,0.18));
            animation: docuFabBob 3s ease-in-out infinite;
        }
        .docu-fab-pulse {
            position: absolute;
            top: -4px; right: -4px;
            width: 18px; height: 18px;
            background: #10b981;
            border-radius: 50%;
            border: 3px solid #fff;
            animation: docuFabPulse 2s ease-in-out infinite;
        }
        .docu-fab-tooltip {
            position: absolute;
            right: 90px;
            bottom: 20px;
            background: #fff;
            color: #1b1b18;
            padding: 8px 14px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 500;
            white-space: nowrap;
            box-shadow: 0 4px 16px rgba(0,0,0,0.1);
            opacity: 0;
            transform: translateX(10px);
            transition: opacity 0.3s, transform 0.3s;
            pointer-events: none;
        }
        .docu-fab-tooltip::after {
            content: '';
            position: absolute;
            right: -6px;
            top: 50%;
            transform: translateY(-50%);
            border: 6px solid transparent;
            border-left-color: #fff;
        }
        .docu-fab:hover .docu-fab-tooltip {
            opacity: 1;
            transform: translateX(0);
        }
        @keyframes docuFabBob {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }
        @keyframes docuFabPulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.6; transform: scale(1.2); }
        }
        @media (prefers-reduced-motion: reduce) {
            .docum24-float-layer, .docum24-shadow, .docum24-arm--left, .docum24-arm--right { animation: none !important; }
            .docum24-tilt-layer, .docum24-hover-layer, .docum24-pupil { transition: none; }
        }

        .sec-3d-title {
            font-size: clamp(1.8rem, 3vw, 2.6rem);
            font-weight: 600;
            line-height: 1.1;
            letter-spacing: -.03em;
            color: var(--ink);
            margin-bottom: .8rem;
        }
        .sec-3d-title em {
            font-family: 'Instrument Serif', serif;
            font-style: italic;
            font-weight: 400;
            color: #c8963e;
        }
        .sec-3d-sub {
            font-size: 13px;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--mid);
        }


        /* Hero Waving Mascot */
        .hero-mascot-wave {
            position: absolute;
            top: -30px;
            right: -20px;
            width: 130px;
            z-index: 5;
            animation: hwFloat 3s ease-in-out infinite;
        }
        .hw-layer { display: block; width: 100%; height: auto; pointer-events: none; }
        .hw-overlay { position: absolute; inset: 0; }
        .hw-arm-left { z-index: 2; transform-origin: 29.5% 49%; animation: hwWave 1.2s ease-in-out infinite; }
        .hw-arm-right { z-index: 1; transform-origin: 76.5% 51.5%; animation: hwSway 3.5s ease-in-out infinite; }
        @keyframes hwFloat { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
        @keyframes hwWave { 0%, 100% { transform: rotate(0deg); } 25% { transform: rotate(12deg); } 50% { transform: rotate(-5deg); } 75% { transform: rotate(10deg); } }
        @keyframes hwSway { 0%, 100% { transform: rotate(-2deg); } 50% { transform: rotate(4deg); } }
        @media(max-width:800px) { .hero-mascot-wave { width: 120px; } }
        @media(max-width:800px) {
            .hero-visual-wrap { display: none; }
            .section-3d { min-height: 350px; padding: 4rem 1.5rem; }
        }

        .doc-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 20px rgba(0, 0, 0, .08), 0 0 0 1px rgba(26, 26, 0, .07);
            padding: 1.2rem 1.2rem .9rem;
            font-size: 11px;
            width: 100%;
            max-width: 300px;
            position: relative;
            z-index: 2;
        }

        .doc-card-header {
            display: flex;
            align-items: center;
            gap: .5rem;
            margin-bottom: .9rem;
        }

        .doc-card-title {
            font-weight: 600;
            font-size: 12px;
            flex: 1;
        }

        .tag {
            padding: .12rem .45rem;
            border-radius: 3px;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        .tag-red {
            background: #fff2f2;
            color: var(--red);
        }

        .tag-grn {
            background: #f0fdf4;
            color: #15803d;
        }

        .tag-blu {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .tag-act {
            background: #1b1b18;
            color: #fff;
        }

        .doc-row {
            display: flex;
            align-items: center;
            gap: .55rem;
            padding: .4rem 0;
            border-bottom: 1px solid var(--line);
        }

        .doc-row:last-of-type {
            border-bottom: none;
        }

        .doc-ico {
            width: 22px;
            height: 22px;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .doc-ico svg {
            width: 11px;
            height: 11px;
        }

        .doc-name {
            flex: 1;
            font-weight: 500;
            color: var(--ink);
            font-size: 11px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 120px;
        }

        .doc-date {
            color: var(--dim);
            font-size: 10px;
            white-space: nowrap;
        }

        /* Floating cards — OUTSIDE overflow:hidden wrapper */
        .fc {
            position: absolute;
            background: #fff;
            border-radius: 8px;
            padding: .65rem .9rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, .1), 0 0 0 1px rgba(26, 26, 0, .06);
            font-size: 11px;
            z-index: 3;
        }

        .fc-stat {
            font-size: 20px;
            font-weight: 600;
            color: var(--ink);
            line-height: 1;
        }

        .fc-label {
            font-size: 10px;
            color: var(--mid);
            margin-top: 2px;
        }

        .fc-top {
            top: 4px;
            right: -8px;
        }

        .fc-bot {
            bottom: 24px;
            left: -8px;
        }

        .ai-chip {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            background: var(--ink);
            color: #fff;
            border-radius: 5px;
            padding: .3rem .6rem;
            font-size: 10px;
            font-weight: 500;
            margin-top: .85rem;
        }

        .ai-chip svg {
            width: 10px;
            height: 10px;
        }

        /* DIVIDER */
        .divider {
            border: none;
            border-top: 1px solid var(--line);
        }

        /* SECTION */
        .section {
            padding: 5rem 2.5rem;
            max-width: 1120px;
            margin: 0 auto;
        }

        .sec-label {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            font-size: 11px;
            letter-spacing: .07em;
            text-transform: uppercase;
            color: var(--mid);
            margin-bottom: .9rem;
        }

        .sec-label::before {
            content: '';
            display: block;
            width: 16px;
            height: 1px;
            background: var(--red);
        }

        .sec-title {
            font-size: clamp(1.7rem, 3vw, 2.3rem);
            font-weight: 600;
            letter-spacing: -.025em;
            margin-bottom: .7rem;
        }

        .sec-sub {
            font-size: 14px;
            color: var(--mid);
            line-height: 1.7;
            max-width: 500px;
        }

        /* AI GRID */
        .ai-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1px;
            background: var(--line);
            border: 1px solid var(--line);
            border-radius: 10px;
            overflow: hidden;
            margin-top: 3rem;
        }

        @media(max-width:700px) {
            .ai-grid {
                grid-template-columns: 1fr;
            }
        }

        .ai-item {
            background: var(--cream);
            padding: 2rem 1.75rem;
            transition: background .15s;
        }

        .ai-item:hover {
            background: #fff;
        }

        .ai-item-head {
            display: flex;
            align-items: center;
            gap: .7rem;
            margin-bottom: .75rem;
        }

        .ai-ico {
            width: 34px;
            height: 34px;
            border-radius: 7px;
            border: 1px solid var(--line);
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .ai-ico svg {
            width: 16px;
            height: 16px;
            color: var(--red);
        }

        .ai-item-title {
            font-size: 14px;
            font-weight: 600;
        }

        .ai-item-desc {
            font-size: 13px;
            color: var(--mid);
            line-height: 1.65;
        }

        /* AGENT STRIP */
        .agent-strip {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 0;
            margin-top: 1.5rem;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            overflow: hidden;
            position: relative;
        }

        @media(max-width:700px) {
            .agent-strip {
                grid-template-columns: 1fr 1fr;
            }
        }

        .agent-strip::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, #fff8f7 0%, transparent 55%);
            pointer-events: none;
            z-index: 0;
        }

        .agent {
            padding: 1.25rem 1.2rem;
            border-right: 1px solid var(--line);
            position: relative;
            z-index: 1;
        }

        .agent:last-child {
            border-right: none;
        }

        @media(max-width:700px) {
            .agent:nth-child(2n) {
                border-right: none;
            }

            .agent:nth-child(n+3) {
                border-top: 1px solid var(--line);
            }
        }

        .agent-tag {
            font-size: 9px;
            font-weight: 600;
            letter-spacing: .07em;
            text-transform: uppercase;
            color: var(--red);
            margin-bottom: .35rem;
        }

        .agent-name {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: .25rem;
        }

        .agent-desc {
            font-size: 11px;
            color: var(--mid);
            line-height: 1.55;
        }

        /* STEPS */
        .steps {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            border: 1px solid var(--line);
            border-radius: 10px;
            overflow: hidden;
            margin-top: 3rem;
        }

        @media(max-width:700px) {
            .steps {
                grid-template-columns: 1fr 1fr;
            }
        }

        .step {
            padding: 1.6rem 1.4rem;
            border-right: 1px solid var(--line);
        }

        .step:last-child {
            border-right: none;
        }

        @media(max-width:700px) {
            .step:nth-child(2n) {
                border-right: none;
            }

            .step:nth-child(n+3) {
                border-top: 1px solid var(--line);
            }
        }

        .step-num {
            font-size: 11px;
            font-weight: 600;
            color: var(--red);
            letter-spacing: .06em;
            margin-bottom: .65rem;
        }

        .step-title {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: .35rem;
        }

        .step-desc {
            font-size: 12px;
            color: var(--mid);
            line-height: 1.6;
        }

        /* PRICING */
        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            margin-top: 3rem;
            align-items: start;
        }

        @media(max-width:860px) {
            .pricing-grid {
                grid-template-columns: 1fr;
                max-width: 360px;
                margin-inline: auto;
            }
        }

        .plan {
            border: 1px solid var(--line);
            border-radius: 10px;
            background: #fff;
            overflow: hidden;
            transition: box-shadow .2s, transform .2s;
        }

        .plan:hover {
            box-shadow: 0 8px 32px rgba(0, 0, 0, .08);
            transform: translateY(-2px);
        }

        .plan.featured {
            border-color: var(--ink);
            background: var(--ink);
            color: #fff;
        }

        .plan-head {
            padding: 1.75rem 1.75rem 1.2rem;
        }

        .plan-name {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .07em;
            text-transform: uppercase;
            margin-bottom: .55rem;
            color: var(--mid);
        }

        .plan.featured .plan-name {
            color: #7a7a72;
        }

        .plan-price {
            font-size: 2.3rem;
            font-weight: 600;
            letter-spacing: -.04em;
            line-height: 1;
        }

        .plan-price sub {
            font-size: 13px;
            font-weight: 400;
            color: var(--mid);
            vertical-align: baseline;
        }

        .plan.featured .plan-price sub {
            color: #7a7a72;
        }

        .plan-tagline {
            font-size: 12px;
            color: var(--mid);
            margin-top: .45rem;
            line-height: 1.5;
        }

        .plan.featured .plan-tagline {
            color: #9a9990;
        }

        .plan-body {
            padding: 0 1.75rem 1.75rem;
        }

        .plan-hr {
            border: none;
            border-top: 1px solid var(--line);
            margin: 0 -1.75rem 1.2rem;
        }

        .plan.featured .plan-hr {
            border-color: #2e2e2a;
        }

        .feat-row {
            display: flex;
            align-items: flex-start;
            gap: .55rem;
            font-size: 13px;
            color: var(--mid);
            margin-bottom: .65rem;
            line-height: 1.4;
        }

        .plan.featured .feat-row {
            color: #9a9990;
        }

        .feat-row strong {
            color: var(--ink);
            font-weight: 600;
        }

        .plan.featured .feat-row strong {
            color: #fff;
        }

        .check {
            width: 15px;
            height: 15px;
            border-radius: 50%;
            flex-shrink: 0;
            margin-top: 1px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--line);
        }

        .plan.featured .check {
            background: #2e2e2a;
        }

        .check svg {
            width: 8px;
            height: 8px;
            color: var(--mid);
        }

        .plan.featured .check svg {
            color: #9a9990;
        }

        .plan-cta {
            display: block;
            text-align: center;
            padding: .6rem 1rem;
            border-radius: 5px;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            border: 1px solid;
            transition: all .15s;
            margin-top: 1.2rem;
        }

        .cta-border {
            border-color: var(--line2);
            color: var(--ink);
        }

        .cta-border:hover {
            border-color: var(--ink);
        }

        .cta-white {
            background: #fff;
            color: var(--ink);
            border-color: #fff;
        }

        .cta-white:hover {
            background: #f0f0ee;
        }

        /* CTA BANNER */
        .cta-wrap {
            padding: 0 2.5rem 5rem;
            max-width: 1160px;
            margin: 0 auto;
        }

        .cta-banner {
            background: var(--ink);
            border-radius: 14px;
            padding: 3.5rem 3rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 2rem;
            flex-wrap: wrap;
        }

        .cta-banner h2 {
            font-size: clamp(1.6rem, 3vw, 2.2rem);
            font-weight: 600;
            letter-spacing: -.025em;
            color: #fff;
        }

        .cta-banner h2 em {
            font-family: 'Instrument Serif', serif;
            font-style: italic;
            font-weight: 400;
            color: #7a7a72;
        }

        .cta-banner p {
            font-size: 13px;
            color: #7a7a72;
            margin-top: .4rem;
        }

        .btn-white {
            background: #fff;
            color: var(--ink);
            border-color: #fff;
            padding: .65rem 1.75rem;
            font-size: 14px;
            font-weight: 500;
            border-radius: 4px;
            text-decoration: none;
            white-space: nowrap;
            border: 1px solid #fff;
            transition: background .15s;
            display: inline-block;
        }

        .btn-white:hover {
            background: #f0f0ee;
        }

        /* FOOTER */
        footer {
            border-top: 1px solid var(--line);
            padding: 1.75rem 2.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
            font-size: 12px;
            color: var(--dim);
            max-width: 1120px;
            margin: 0 auto;
        }

        footer a {
            color: var(--dim);
            text-decoration: none;
        }

        footer a:hover {
            color: var(--ink);
        }

        /* ANIM */
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(14px)
            }

            to {
                opacity: 1;
                transform: translateY(0)
            }
        }

        .fu {
            animation: fadeUp .55s ease both;
        }

        .fu2 {
            animation: fadeUp .55s .12s ease both;
        }

        .fu3 {
            animation: fadeUp .55s .22s ease both;
        }

        .fu4 {
            animation: fadeUp .55s .34s ease both;
        }

        .fu5 {
            animation: fadeUp .55s .44s ease both;
        }
    </style>
</head>

<body>

    <!-- NAV -->
    <nav class="topbar">
        <a class="nav-logo" href="/">
            <img src="{{ asset('images/logo.png') }}" alt="Docum24" style="height:30px;">
        </a>        
        <div class="nav-links">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}">Dashboard</a>
                @else

                <!-- Language Switcher -->
                <div class="lang-switch">
                    <button class="lang-btn active" onclick="switchLang('it')" title="Italiano">
                        <svg viewBox="0 0 36 24" xmlns="http://www.w3.org/2000/svg"><rect width="12" height="24" fill="#009246"/><rect x="12" width="12" height="24" fill="#fff"/><rect x="24" width="12" height="24" fill="#CE2B37"/></svg>
                    </button>
                    <button class="lang-btn" onclick="switchLang('en')" title="English">
                        <svg viewBox="0 0 36 24" xmlns="http://www.w3.org/2000/svg"><rect width="36" height="24" fill="#012169"/><path d="M0 0l36 24M36 0L0 24" stroke="#fff" stroke-width="4"/><path d="M0 0l36 24M36 0L0 24" stroke="#C8102E" stroke-width="2.5"/><path d="M18 0v24M0 12h36" stroke="#fff" stroke-width="6"/><path d="M18 0v24M0 12h36" stroke="#C8102E" stroke-width="3.5"/></svg>
                    </button>
                    <button class="lang-btn" onclick="switchLang('es')" title="Español">
                        <svg viewBox="0 0 36 24" xmlns="http://www.w3.org/2000/svg"><rect width="36" height="6" fill="#AA151B"/><rect y="6" width="36" height="12" fill="#F1BF00"/><rect y="18" width="36" height="6" fill="#AA151B"/></svg>
                    </button>
                </div>
                    <a href="https://app.docum24.com/login" style="background:#F53003;color:#fff;border:none;padding:8px 20px;border-radius:6px;
        font-size:12px;font-weight:600;cursor:pointer;white-space:nowrap;font-family:'Instrument Sans',sans-serif;" data-i18n="accedi">Accedi</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="pill">Inizia gratis</a>
                    @endif
                @endauth
            @endif
        </div>
    </nav>


    <!-- HERO -->
<div class="hero-wrap">
    <div class="hero">
    
        <div>
            <div class="badge fu"><span class="badge-dot"></span>Gestione documentale con AI</div>
            <div class="badge fu" style="margin-left:8px;background:#1b1b18;color:#fff;border-color:#1b1b18;">
                <span class="material-symbols-rounded" style="font-size:14px;vertical-align:middle;">construction</span> <strong>Beta - Versione 1.3</strong>
            </div>
            <h1 class="fu2" data-i18n="heroTitle">I tuoi documenti,<br><em>gestiti dall'AI.</em></h1>
            <p class="hero-sub fu3" data-i18n="heroSub">Docum24 organizza tutta la documentazione della tua azienda, impara il tuo
                settore e diventa un esperto del tuo business. Accesso istantaneo, report automatici, collaborazione
                di team.</p>

            <div class="ai-callout fu4">
                <div class="ai-callout-ico">
                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                        <circle cx="8" cy="8" r="3" />
                        <path d="M8 1v2M8 13v2M1 8h2M13 8h2M3.05 3.05l1.42 1.42M11.53 11.53l1.42 1.42" />
                    </svg>
                </div>
                <div class="ai-callout-text" data-i18n="aiCallout">
                    <strong>Agenti AI specializzati per settore</strong> — Docum24 analizza il tipo di azienda e si
                    configura automaticamente. Categorie, tipologie e flussi su misura. Si adatta a studi legali,
                    agenzie, manifattura e molto altro.
                </div>
            </div>

            <div class="hero-actions fu5">
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-dark" data-i18n="btnStart">Inizia gratis</a>
                @endif
                <a href="#piani" class="btn btn-ghost" data-i18n="btnPlans">Vedi i piani</a>
            </div>
        </div>

        <!-- VISUAL -->
        <div class="hero-visual-wrap fu3">
            <!-- Docu Waving -->
            <div class="hero-mascot-wave">
                <img src="{{ asset('images/docu-wave-body.png') }}" class="hw-layer" draggable="false" alt="">
                <img src="{{ asset('images/docu-wave-arm-right.png') }}" class="hw-layer hw-overlay hw-arm-right" draggable="false" alt="">
                <img src="{{ asset('images/docu-wave-arm-left.png') }}" class="hw-layer hw-overlay hw-arm-left" draggable="false" alt="">
            </div>
            <div class="hero-glow"></div>
            
            <!-- Floating stats -->
            <div class="hero-float-card hf-1">
                <div class="hf-icon"><span class="material-symbols-rounded" style="font-size:18px;">description</span></div>
                <div class="hf-num" id="hero-doc-counter">142</div>
                <div class="hf-label">Documenti questo mese</div>
            </div>
            <div class="hero-float-card hf-2">
                <div class="hf-icon"><span class="material-symbols-rounded" style="font-size:18px;">bolt</span></div>
                <div class="hf-num">−78%</div>
                <div class="hf-label">Tempo di ricerca</div>
            </div>

            <!-- App mockup -->
            <div class="hero-mockup">
                <div class="hero-mockup-bar">
                    <span class="hero-mockup-dot" style="background:#ff5f57;"></span>
                    <span class="hero-mockup-dot" style="background:#febc2e;"></span>
                    <span class="hero-mockup-dot" style="background:#28c840;"></span>
                    <span style="flex:1;text-align:center;font-size:11px;color:rgba(255,255,255,0.4);font-family:monospace;">app.docum24.com</span>
                </div>
                <img class="hero-mockup-screen" src="{{ asset('images/screenshot-dashboard.png') }}" alt="Docum24 Dashboard"
                     onerror="this.style.height='280px';this.style.background='linear-gradient(135deg,#1a1a2e,#0f3460)';this.alt='';"
                     loading="lazy">
            </div>
        </div>

    </div>
</div>

    
    <!-- AI CORE -->
    <section class="section">
        <div class="sec-label">Intelligenza Artificiale</div>
        <h2 class="sec-title">Un sistema che impara il tuo business</h2>
        <p class="sec-sub">Docum24 non è un semplice archivio. Si adatta al tuo settore, capisce i tuoi documenti e ti
            assiste come un esperto interno sempre disponibile.</p>

        <div class="ai-grid">
            <div class="ai-item">
                <div class="ai-item-head">
                    <div class="ai-ico"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor"
                            stroke-width="1.5">
                            <circle cx="8" cy="8" r="3" />
                            <path d="M8 1v2M8 13v2M1 8h2M13 8h2" />
                        </svg></div>
                    <div class="ai-item-title">Configurazione automatica per settore</div>
                </div>
                <div class="ai-item-desc">Al primo accesso Docum24 analizza il tipo di azienda e configura categorie,
                    tipologie documentali e flussi di lavoro su misura — senza nessuna configurazione manuale.</div>
            </div>
            <div class="ai-item">
                <div class="ai-item-head">
                    <div class="ai-ico"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor"
                            stroke-width="1.5">
                            <rect x="2" y="3" width="12" height="10" rx="1.5" />
                            <path d="M5 7h6M5 10h4" />
                        </svg></div>
                    <div class="ai-item-title">Assistente documentale AI</div>
                </div>
                <div class="ai-item-desc">Chiedi all'AI di trovare un documento, riassumerne il contenuto, confrontare
                    versioni o verificare scadenze. Come avere un assistente esperto sempre al tuo fianco.</div>
            </div>
            <div class="ai-item">
                <div class="ai-item-head">
                    <div class="ai-ico"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor"
                            stroke-width="1.5">
                            <path d="M2 13l4-4 3 3 5-6" />
                            <circle cx="13" cy="4" r="2" />
                        </svg></div>
                    <div class="ai-item-title">Agenti specializzati per report</div>
                </div>
                <div class="ai-item-desc">Agenti AI dedicati generano report personalizzati per il tuo settore: analisi
                    contratti, sintesi finanziarie, stato avanzamento commesse — nel linguaggio della tua azienda.</div>
            </div>
            <div class="ai-item">
                <div class="ai-item-head">
                    <div class="ai-ico"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor"
                            stroke-width="1.5">
                            <path d="M8 2l1.5 3 3.5.5-2.5 2.5.5 3.5L8 10l-3 1.5.5-3.5L3 5.5 6.5 5z" />
                        </svg></div>
                    <div class="ai-item-title">Classificazione intelligente</div>
                </div>
                <div class="ai-item-desc">Carica qualsiasi file: l'AI legge il contenuto e suggerisce automaticamente
                    progetto, categoria e tipologia corretti. Zero errori di archiviazione, zero tempo perso.</div>
            </div>
        </div>

        <!-- Agenti per settore -->
    <div class="agent-strip">
        <div class="agent">
            <div class="agent-tag">Agente</div>
            <div class="agent-name">
                <span class="material-symbols-rounded" style="font-size:20px;vertical-align:middle;margin-right:6px;">gavel</span>
                Studio Legale
            </div>
            <div class="agent-desc">Contratti, scadenze, fascicoli clienti e atti giudiziari.</div>
        </div>
        <div class="agent">
            <div class="agent-tag">Agente</div>
            <div class="agent-name">
                <span class="material-symbols-rounded" style="font-size:20px;vertical-align:middle;margin-right:6px;">construction</span>
                Edilizia & Appalti
            </div>
            <div class="agent-desc">Capitolati, permessi, SAL, collaudi e documentazione cantiere.</div>
        </div>
        <div class="agent">
            <div class="agent-tag">Agente</div>
            <div class="agent-name">
                <span class="material-symbols-rounded" style="font-size:20px;vertical-align:middle;margin-right:6px;">business_center</span>
                Agenzia & Consulenza
            </div>
            <div class="agent-desc">Proposte, report clienti, brief e rendicontazione ore.</div>
        </div>
        <div class="agent">
            <div class="agent-tag">Agente</div>
            <div class="agent-name">
                <span class="material-symbols-rounded" style="font-size:20px;vertical-align:middle;margin-right:6px;">factory</span>
                PMI & Manifattura
            </div>
            <div class="agent-desc">Ordini, DDT, certificazioni qualità e compliance normativa.</div>
        </div>
    </div>
    </section>

    <hr class="divider">

    <!-- MASCOT SECTION -->
    <section class="section-3d">
        <div class="section-3d-content">
            <div class="docum24-mascot-widget" id="docum24Mascot">
                <div class="docum24-float-layer">
                    <div class="docum24-tilt-layer" data-tilt>
                        <div class="docum24-hover-layer">
                            <img src="{{ asset('images/docu-mascot.png') }}" alt="Docu - Assistente Docum24" class="docum24-layer" draggable="false">
                            <div class="docum24-eye docum24-eye--left"><div class="docum24-pupil" data-pupil></div><div class="docum24-eyelid"></div></div>
                            <div class="docum24-eye docum24-eye--right"><div class="docum24-pupil" data-pupil></div><div class="docum24-eyelid"></div></div>
                        </div>
                    </div>
                </div>
                <div class="docum24-shadow"></div>
            </div>
            <h2 class="sec-3d-title" data-i18n="mascotTitle">La tua azienda,<br><em>potenziata dall'AI.</em></h2>
            <p class="sec-3d-sub" data-i18n="mascotSub">Ciao! Sono Docu, il tuo assistente documentale.</p>
        </div>
    </section>

    <hr class="divider">

    <!-- STRUTTURA -->
    <section class="section">
        <div style="display:flex;align-items:center;justify-content:space-between;">
            <div>
                <div class="sec-label">Struttura</div>
                <h2 class="sec-title" style="margin-bottom:8px;">Tutto al suo posto</h2>
                <p class="sec-sub">Tre livelli di organizzazione configurabili per qualsiasi tipo di azienda. L'AI suggerisce
                    la struttura migliore per il tuo settore.</p>
            </div>
            <img src="{{ asset('images/logo_vertical_color.png') }}" 
                alt="Docum24" 
                style="height:100px;flex-shrink:0;margin-left:40px;">
        </div>

        <div class="steps">
            <div class="step">
                <div class="step-num">01</div>
                <div class="step-title">Progetti</div>
                <div class="step-desc">Raggruppa il lavoro per cliente, commessa o area aziendale in uno spazio
                    dedicato.</div>
            </div>
            <div class="step">
                <div class="step-num">02</div>
                <div class="step-title">Categorie</div>
                <div class="step-desc">Dentro ogni progetto, crea le sezioni che servono: Legale, Finanziario, Tecnico,
                    Marketing…</div>
            </div>
            <div class="step">
                <div class="step-num">03</div>
                <div class="step-title">Tipologie</div>
                <div class="step-desc">Definisci i tipi documento per categoria: Contratti, Fatture, Relazioni —
                    adattati al tuo settore dall'AI.</div>
            </div>
            <div class="step">
                <div class="step-num">04</div>
                <div class="step-title">Documenti</div>
                <div class="step-desc">Carica, classifica e ritrova qualsiasi file in pochi secondi. L'AI guida ogni
                    passo.</div>
            </div>
        </div>
    </section>

    <hr class="divider">


    <!-- PIANI -->
    <section class="section" id="piani">
        <div style="display:flex;align-items:center;justify-content:space-between;">
            <div>
                <div class="sec-label">Prezzi</div>
                <h2 class="sec-title" style="margin-bottom:8px;">Il piano che cresce con te</h2>
                <p class="sec-sub">Inizia gratis e scala quando la tua azienda ne ha bisogno. Nessuna sorpresa.</p>
            </div>
            <img src="{{ asset('images/logo_vertical_color.png') }}" 
                alt="Docum24" 
                style="height:100px;flex-shrink:0;margin-left:40px;">
        </div>

        <div class="pricing-grid">

            <div class="plan">
                <div class="plan-head" style="position:relative;">
                    <div class="plan-name">Trial</div>
                    <div class="plan-price">Gratis <sub>/ 30 giorni</sub></div>
                    <div class="plan-tagline">Prova Docum24 senza impegno. Nessuna carta richiesta.</div>
                </div>
                <div class="plan-body">
                    <hr class="plan-hr">
                    <div class="feat-row">
                        <div class="check"><svg viewBox="0 0 10 10" fill="none" stroke="currentColor"
                                stroke-width="1.5">
                                <path d="M2 5l2 2 4-4" />
                            </svg></div><span><strong>1 progetto</strong> attivo</span>
                    </div>
                    <div class="feat-row">
                        <div class="check"><svg viewBox="0 0 10 10" fill="none" stroke="currentColor"
                                stroke-width="1.5">
                                <path d="M2 5l2 2 4-4" />
                            </svg></div><span><strong>5 categorie</strong> per progetto</span>
                    </div>
                    <div class="feat-row">
                        <div class="check"><svg viewBox="0 0 10 10" fill="none" stroke="currentColor"
                                stroke-width="1.5">
                                <path d="M2 5l2 2 4-4" />
                            </svg></div><span><strong>5 tipologie</strong> per categoria</span>
                    </div>
                    <div class="feat-row">
                        <div class="check"><svg viewBox="0 0 10 10" fill="none" stroke="currentColor"
                                stroke-width="1.5">
                                <path d="M2 5l2 2 4-4" />
                            </svg></div><span>Archiviazione <strong>100 MB</strong></span>
                    </div>
                    <div class="feat-row">
                        <div class="check"><svg viewBox="0 0 10 10" fill="none" stroke="currentColor"
                                stroke-width="1.5">
                                <path d="M2 5l2 2 4-4" />
                            </svg></div><span><strong>500k token</strong> AI inclusi</span>
                    </div>
                    <div class="feat-row">
                        <div class="check"><svg viewBox="0 0 10 10" fill="none" stroke="currentColor"
                                stroke-width="1.5">
                                <path d="M2 5l2 2 4-4" />
                            </svg></div><span>Utente <strong>singolo</strong></span>
                    </div>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="plan-cta cta-border">Inizia gratis</a>
                    @endif
                </div>
            </div>

            <div class="plan featured">
                <div class="plan-head">
                    <div class="plan-name">Basic</div>
                    <div class="plan-price">€9 <sub>/ mese</sub></div>
                    <div class="plan-tagline">Per freelance e studi professionali che crescono.</div>
                </div>
                <div class="plan-body">
                    <hr class="plan-hr">
                    <div class="feat-row">
                        <div class="check"><svg viewBox="0 0 10 10" fill="none" stroke="currentColor"
                                stroke-width="1.5">
                                <path d="M2 5l2 2 4-4" />
                            </svg></div><span><strong>5 progetti</strong> attivi</span>
                    </div>
                    <div class="feat-row">
                        <div class="check"><svg viewBox="0 0 10 10" fill="none" stroke="currentColor"
                                stroke-width="1.5">
                                <path d="M2 5l2 2 4-4" />
                            </svg></div><span><strong>20 categorie</strong> per progetto</span>
                    </div>
                    <div class="feat-row">
                        <div class="check"><svg viewBox="0 0 10 10" fill="none" stroke="currentColor"
                                stroke-width="1.5">
                                <path d="M2 5l2 2 4-4" />
                            </svg></div><span><strong>20 tipologie</strong> per categoria</span>
                    </div>
                    <div class="feat-row">
                        <div class="check"><svg viewBox="0 0 10 10" fill="none" stroke="currentColor"
                                stroke-width="1.5">
                                <path d="M2 5l2 2 4-4" />
                            </svg></div><span>Archiviazione <strong>1 GB</strong></span>
                    </div>
                    <div class="feat-row">
                        <div class="check"><svg viewBox="0 0 10 10" fill="none" stroke="currentColor"
                                stroke-width="1.5">
                                <path d="M2 5l2 2 4-4" />
                            </svg></div><span><strong>2M token</strong> AI inclusi</span>
                    </div>
                    <div class="feat-row">
                        <div class="check"><svg viewBox="0 0 10 10" fill="none" stroke="currentColor"
                                stroke-width="1.5">
                                <path d="M2 5l2 2 4-4" />
                            </svg></div><span>Utente <strong>singolo</strong></span>
                    </div>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}?plan=Basic" class="plan-cta cta-white">Inizia con Basic</a>
                    @endif
                </div>
            </div>

            <div class="plan">
                <div class="plan-head">
                    <div class="plan-name">Pro</div>
                    <div class="plan-price">€29 <sub>/ mese</sub></div>
                    <div class="plan-tagline">Per PMI e team che collaborano senza limiti.</div>
                </div>
                <div class="plan-body">
                    <hr class="plan-hr">
                    <div class="feat-row">
                        <div class="check"><svg viewBox="0 0 10 10" fill="none" stroke="currentColor"
                                stroke-width="1.5">
                                <path d="M2 5l2 2 4-4" />
                            </svg></div><span><strong>Progetti illimitati</strong></span>
                    </div>
                    <div class="feat-row">
                        <div class="check"><svg viewBox="0 0 10 10" fill="none" stroke="currentColor"
                                stroke-width="1.5">
                                <path d="M2 5l2 2 4-4" />
                            </svg></div><span><strong>Categorie illimitate</strong> per progetto</span>
                    </div>
                    <div class="feat-row">
                        <div class="check"><svg viewBox="0 0 10 10" fill="none" stroke="currentColor"
                                stroke-width="1.5">
                                <path d="M2 5l2 2 4-4" />
                            </svg></div><span><strong>Tipologie illimitate</strong></span>
                    </div>
                    <div class="feat-row">
                        <div class="check"><svg viewBox="0 0 10 10" fill="none" stroke="currentColor"
                                stroke-width="1.5">
                                <path d="M2 5l2 2 4-4" />
                            </svg></div><span>Archiviazione <strong>10 GB</strong></span>
                    </div>
                    <div class="feat-row">
                        <div class="check"><svg viewBox="0 0 10 10" fill="none" stroke="currentColor"
                                stroke-width="1.5">
                                <path d="M2 5l2 2 4-4" />
                            </svg></div><span><strong>8M token</strong> AI inclusi</span>
                    </div>
                    <div class="feat-row">
                        <div class="check"><svg viewBox="0 0 10 10" fill="none" stroke="currentColor"
                                stroke-width="1.5">
                                <path d="M2 5l2 2 4-4" />
                            </svg></div><span>Fino a <strong>5 utenti</strong> nel team</span>
                    </div>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}?plan=Pro" class="plan-cta cta-border">Inizia con Pro</a>
                    @endif
                </div>
            </div>

        </div>
    </section>

    

    <!-- CONTATTO -->
    <section class="section" id="contatto" style="padding-bottom:2rem;">
        <div class="sec-label" data-i18n="contactLabel">Contatto</div>
        <h2 class="sec-title" data-i18n="contactTitle" style="margin-bottom:8px;">Parlaci del tuo progetto</h2>
        <p class="sec-sub" data-i18n="contactSub">Hai domande? Scrivici e ti risponderemo entro 24 ore.</p>

        <form id="contactForm" style="max-width:520px;margin:2rem auto 0;display:flex;flex-direction:column;gap:14px;">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                <input type="text" name="name" required placeholder="Nome" data-i18n-placeholder="contactName"
                    style="padding:10px 14px;border:1px solid var(--line);border-radius:6px;font-size:13px;font-family:'Instrument Sans',sans-serif;background:#fff;outline:none;transition:border-color .15s;"
                    onfocus="this.style.borderColor='#F53003'" onblur="this.style.borderColor='var(--line)'">
                <input type="email" name="email" required placeholder="Email" data-i18n-placeholder="contactEmail"
                    style="padding:10px 14px;border:1px solid var(--line);border-radius:6px;font-size:13px;font-family:'Instrument Sans',sans-serif;background:#fff;outline:none;transition:border-color .15s;"
                    onfocus="this.style.borderColor='#F53003'" onblur="this.style.borderColor='var(--line)'">
            </div>
            <input type="text" name="subject" required placeholder="Oggetto" data-i18n-placeholder="contactSubject"
                style="padding:10px 14px;border:1px solid var(--line);border-radius:6px;font-size:13px;font-family:'Instrument Sans',sans-serif;background:#fff;outline:none;transition:border-color .15s;"
                onfocus="this.style.borderColor='#F53003'" onblur="this.style.borderColor='var(--line)'">
            <textarea name="message" required rows="4" placeholder="Il tuo messaggio..." data-i18n-placeholder="contactMessage"
                style="padding:10px 14px;border:1px solid var(--line);border-radius:6px;font-size:13px;font-family:'Instrument Sans',sans-serif;background:#fff;outline:none;resize:vertical;transition:border-color .15s;"
                onfocus="this.style.borderColor='#F53003'" onblur="this.style.borderColor='var(--line)'"></textarea>
            <button type="submit" id="contactSubmitBtn" data-i18n="contactBtn"
                style="background:#F53003;color:#fff;border:none;padding:12px;border-radius:6px;font-size:14px;font-weight:600;cursor:pointer;font-family:'Instrument Sans',sans-serif;transition:background .15s;"
                onmouseover="this.style.background='#d42a02'" onmouseout="this.style.background='#F53003'">
                Invia messaggio
            </button>
            <div id="contactStatus" style="text-align:center;font-size:13px;display:none;"></div>
        </form>
    </section>

    <hr class="divider">

    <!-- CTA BANNER -->
    <div class="cta-wrap">
        <div class="cta-banner">
            <div>
                <h2 data-i18n="ctaTitle">Pronto a trasformare<br><em>la tua gestione documentale?</em></h2>
                <p data-i18n="ctaSub">Crea il tuo account in meno di 2 minuti. Nessuna carta di credito richiesta.</p>
            </div>

            @if (Route::has('register'))
                <div style="display:flex;flex-direction:column;align-items:center;gap:12px;">
                    <img src="{{ asset('images/logo-ligth.png') }}" 
                        alt="Docum24" 
                        style="height:50px;">
                    <a href="{{ route('register') }}" class="btn-white" data-i18n="ctaBtn">Inizia gratis →</a>
                </div>
            @endif
        </div>
    </div>



    <!-- Docu Support Floating Button -->
    <div class="docu-fab" id="docuFab" onclick="toggleDocuChat()">
        <div class="docu-fab-tooltip" data-i18n="chatTooltip">Ciao! Come posso aiutarti?</div>
        <div class="docu-fab-pulse"></div>
        <img src="{{ asset('images/docu-support.png') }}" alt="Chatta con Docu" class="docu-fab-img">
    </div>


    <!-- Docu Chat Modal -->
    <div id="docuChatModal" style="display:none;position:fixed;bottom:110px;right:24px;width:360px;max-height:500px;
        background:#fff;border-radius:16px;box-shadow:0 12px 48px rgba(0,0,0,0.15);z-index:160;
        display:none;flex-direction:column;overflow:hidden;font-family:'Instrument Sans',sans-serif;">

        <!-- Chat Header -->
        <div style="background:linear-gradient(135deg,#F53003,#e02a00);padding:14px 16px;display:flex;align-items:center;gap:10px;">
            <img src="{{ asset('images/docu-support.png') }}" style="width:36px;height:36px;border-radius:50%;object-fit:cover;background:#fff;" alt="">
            <div style="flex:1;">
                <div style="color:#fff;font-weight:600;font-size:14px;">Docu — Assistente AI</div>
                <div style="color:rgba(255,255,255,0.7);font-size:11px;display:flex;align-items:center;gap:4px;">
                    <span style="width:6px;height:6px;background:#4ade80;border-radius:50;display:inline-block;"></span> Online
                </div>
            </div>
            <div style="display:flex;gap:4px;">
                <button onclick="clearDocuChat()" title="Cronologia" style="background:rgba(255,255,255,0.15);border:none;color:#fff;cursor:pointer;width:30px;height:30px;border-radius:6px;display:flex;align-items:center;justify-content:center;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </button>
                <button onclick="clearDocuChat()" title="Pulisci chat" style="background:rgba(255,255,255,0.15);border:none;color:#fff;cursor:pointer;width:30px;height:30px;border-radius:6px;display:flex;align-items:center;justify-content:center;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                </button>
                <button onclick="toggleDocuChatSize()" title="Espandi" style="background:rgba(255,255,255,0.15);border:none;color:#fff;cursor:pointer;width:30px;height:30px;border-radius:6px;display:flex;align-items:center;justify-content:center;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" y1="3" x2="14" y2="10"/><line x1="3" y1="21" x2="10" y2="14"/></svg>
                </button>
                <button onclick="minimizeDocuChat()" title="Minimizza" style="background:rgba(255,255,255,0.15);border:none;color:#fff;cursor:pointer;width:30px;height:30px;border-radius:6px;display:flex;align-items:center;justify-content:center;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                </button>
                <button onclick="toggleDocuChat()" title="Chiudi" style="background:rgba(255,255,255,0.15);border:none;color:#fff;cursor:pointer;width:30px;height:30px;border-radius:6px;display:flex;align-items:center;justify-content:center;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
        </div>

        <!-- Chat Messages -->
        <div id="docuChatMessages" style="flex:1;overflow-y:auto;padding:16px;display:flex;flex-direction:column;gap:10px;min-height:280px;max-height:340px;background:#faf9f7;">
            <!-- Welcome message -->
            <div style="display:flex;gap:8px;align-items:flex-start;">
                <img src="{{ asset('images/docu-support.png') }}" style="width:28px;height:28px;border-radius:50%;object-fit:cover;flex-shrink:0;background:#fef2f0;" alt="">
                <div style="background:#fff;border:1px solid #f0ede9;border-radius:12px 12px 12px 4px;padding:10px 14px;font-size:13px;line-height:1.5;color:#1b1b18;max-width:85%;">
                    <span data-i18n-chat="welcome">Ciao! 👋 Sono <strong>Docu</strong>, l'assistente di Docum24.<br>Come posso aiutarti?</span>
                </div>
            </div>
        </div>

        <!-- Chat Input -->
        <div style="padding:12px;border-top:1px solid #f0ede9;display:flex;gap:8px;background:#fff;">
            <input type="text" id="docuChatInput" placeholder="Scrivi un messaggio..." data-i18n-placeholder="chatPlaceholder"
                style="flex:1;border:1px solid #e3e3e0;border-radius:8px;padding:9px 12px;font-size:13px;
                font-family:'Instrument Sans',sans-serif;outline:none;transition:border-color 0.15s;"
                onfocus="this.style.borderColor='#F53003'" onblur="this.style.borderColor='#e3e3e0'"
                onkeydown="if(event.key==='Enter')sendDocuChat()">
            <button onclick="sendDocuChat()" style="background:#F53003;color:#fff;border:none;border-radius:8px;
                padding:9px 14px;cursor:pointer;font-size:13px;font-weight:500;font-family:'Instrument Sans',sans-serif;
                transition:background 0.15s;" onmouseover="this.style.background='#d42a02'" onmouseout="this.style.background='#F53003'">
                Invia
            </button>
        </div>

        <!-- Footer -->
        <div style="padding:6px 12px;background:#faf9f7;border-top:1px solid #f0ede9;text-align:center;">
            <span style="font-size:10px;color:#a8a7a3;">Powered by <strong style="color:#706f6c;">Docum24 AI</strong> · <a href="https://leningtonweb.com" target="_blank" style="color:#F53003;text-decoration:none;">LeningtonWeb</a></span>
        </div>
    </div>

    <!-- FOOTER -->
    <footer>
        <div style="display:flex;align-items:center;gap:.5rem;">
            <img src="{{ asset('images/logo.png') }}" alt="Docum24" style="height:20px;">
            <span>— Gestione documentale intelligente per le aziende italiane</span>
        </div>
        <div style="display:flex;gap:1.5rem;">
            <a href="#" onclick="document.getElementById('modal-privacy').style.display='flex';return false;">Privacy</a>
            <a href="#" onclick="document.getElementById('modal-dati').style.display='flex';return false;">Dati personali</a>
            <a href="#" onclick="document.getElementById('modal-termini').style.display='flex';return false;">Termini</a>
            <a href="#" onclick="document.getElementById('modal-contatti').style.display='flex';return false;">Contatti</a>
        </div>
    </footer>

    <script>
        async function animateCounter(el, target, duration = 1200) {
            const start = performance.now();
            const update = (now) => {
                const progress = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3); // ease-out cubic
                el.textContent = Math.floor(eased * target);
                if (progress < 1) requestAnimationFrame(update);
                else el.textContent = target;
            };
            requestAnimationFrame(update);
        }

        fetch('/api/user-count')
            .then(r => r.json())
            .then(data => {
                const el = document.getElementById('hero-doc-counter');
                animateCounter(el, data.count);
            })
            .catch(() => {
                var hdc = document.getElementById('hero-doc-counter'); if(hdc) hdc.textContent = '—';
            });
    </script>
    @include('partials.modal-styles')
    @include('partials.privacy-modal')
    @include('partials.termini-modal')
    @include('partials.dati-modal')
    @include('partials.contatti-modal')

    <div id="cookie-banner" style="display:none;position:fixed;bottom:0;left:0;right:0;
    background:#1b1b18;color:#fff;padding:14px 24px;z-index:9999;
    display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap;
    border-top:1px solid #2e2e2a;font-family:'Instrument Sans',sans-serif;">
    <p style="margin:0;font-size:12px;color:#a8a7a3;max-width:700px;">
        🍪 Questo sito utilizza esclusivamente <strong style="color:#fff;">cookie tecnici</strong> necessari al funzionamento. 
        Nessun cookie di profilazione o marketing. 
        <a href="#" onclick="openModal('modal-privacy');return false;" style="color:#F53003;text-decoration:underline;">Privacy Policy</a>
    </p>
    <button onclick="document.getElementById('cookie-banner').style.display='none';localStorage.setItem('cookie_ok','1')"
        style="background:#F53003;color:#fff;border:none;padding:8px 20px;border-radius:6px;
        font-size:12px;font-weight:600;cursor:pointer;white-space:nowrap;font-family:'Instrument Sans',sans-serif;">
        Ho capito
    </button>
</div>

<script>
if (!localStorage.getItem('cookie_ok')) {
    document.getElementById('cookie-banner').style.display = 'flex';
}
</script>


<!-- Mascot Eye Tracking, Blink & Arm Wave -->
<script>
(function(){
    var w = document.getElementById('docum24Mascot');
    if (!w) return;
    var tl = w.querySelector('[data-tilt]'), ps = w.querySelectorAll('[data-pupil]');
    var MP = 4, MT = 5, px = 0, py = 0, tk = false;
    function up() {
        var r = w.getBoundingClientRect(), cx = r.left+r.width/2, cy = r.top+r.height*0.4;
        var nx = Math.max(-1,Math.min(1,(px-cx)/(innerWidth*0.45)));
        var ny = Math.max(-1,Math.min(1,(py-cy)/(innerHeight*0.45)));
        ps.forEach(function(p){p.style.transform='translate3d('+(nx*MP).toFixed(2)+'px,'+(ny*MP).toFixed(2)+'px,0)';});
        tl.style.transform='perspective(600px) rotateX('+(-ny*MT*0.6).toFixed(2)+'deg) rotateY('+(nx*MT*0.8).toFixed(2)+'deg) rotateZ('+(nx*MT).toFixed(2)+'deg)';
        tk=false;
    }
    function mv(e){var p=e.touches?e.touches[0]:e;px=p.clientX;py=p.clientY;if(!tk){requestAnimationFrame(up);tk=true;}}
    addEventListener('mousemove',mv,{passive:true});
    addEventListener('touchmove',mv,{passive:true});
    document.addEventListener('mouseleave',function(){ps.forEach(function(p){p.style.transform='translate3d(0,0,0)';});tl.style.transform='perspective(600px) rotateX(0) rotateY(0) rotateZ(0)';});
    w.addEventListener('touchstart',function(){w.classList.remove('is-excited');void w.offsetWidth;w.classList.add('is-excited');setTimeout(function(){w.classList.remove('is-excited');},1350);},{passive:true});
    function bk(){w.classList.remove('is-blinking');void w.offsetWidth;w.classList.add('is-blinking');setTimeout(bk,3000+Math.random()*1000);}
    setTimeout(bk,2500);
})();
</script>


<!-- Docu Landing Chat -->
<script>
var docuChatOpen = false;
var docuHistorial = [];

function toggleDocuChat() {
    var modal = document.getElementById('docuChatModal');
    docuChatOpen = !docuChatOpen;
    modal.style.display = docuChatOpen ? 'flex' : 'none';
    if (docuChatOpen) {
        document.getElementById('docuChatInput').focus();
    }
}

function addDocuMessage(text, isUser) {
    var container = document.getElementById('docuChatMessages');
    var wrapper = document.createElement('div');
    wrapper.style.cssText = 'display:flex;gap:8px;align-items:flex-start;' + (isUser ? 'flex-direction:row-reverse;' : '');

    if (!isUser) {
        var avatar = document.createElement('img');
        avatar.src = '/images/docu-support.png';
        avatar.style.cssText = 'width:28px;height:28px;border-radius:50%;object-fit:cover;flex-shrink:0;background:#fef2f0;';
        wrapper.appendChild(avatar);
    }

    var bubble = document.createElement('div');
    bubble.style.cssText = isUser
        ? 'background:#F53003;color:#fff;border-radius:12px 12px 4px 12px;padding:10px 14px;font-size:13px;line-height:1.5;max-width:85%;'
        : 'background:#fff;border:1px solid #f0ede9;border-radius:12px 12px 12px 4px;padding:10px 14px;font-size:13px;line-height:1.5;color:#1b1b18;max-width:85%;';
    bubble.textContent = text;
    wrapper.appendChild(bubble);

    container.appendChild(wrapper);
    container.scrollTop = container.scrollHeight;
    return bubble;
}

function typeDocuMessage(text) {
    var bubble = addDocuMessage('', false);
    var container = document.getElementById('docuChatMessages');
    var i = 0;
    var speed = 12; // ms per character — faster than normal
    // Render HTML (like <strong>, <br>) progressively by using a plain-text clone
    var plain = text.replace(/<br\s*\/?>/gi, '\n').replace(/<[^>]+>/g, '');
    function step() {
        if (i < plain.length) {
            // Type 2 chars at a time for extra speed
            i = Math.min(i + 2, plain.length);
            bubble.textContent = plain.substring(0, i);
            container.scrollTop = container.scrollHeight;
            setTimeout(step, speed);
        } else {
            // Final: render full HTML (bold, line breaks)
            bubble.innerHTML = text;
            container.scrollTop = container.scrollHeight;
        }
    }
    step();
}

function clearDocuChat() {
    var container = document.getElementById('docuChatMessages');
    var wt = i18n[docuLang].chatWelcome;
    container.innerHTML = '<div style="display:flex;gap:8px;align-items:flex-start;">' +
        '<img src="/images/docu-support.png" style="width:28px;height:28px;border-radius:50%;object-fit:cover;flex-shrink:0;background:#fef2f0;" alt="">' +
        '<div style="background:#fff;border:1px solid #f0ede9;border-radius:12px 12px 12px 4px;padding:10px 14px;font-size:13px;line-height:1.5;color:#1b1b18;max-width:85%;">' +
        wt + '</div></div>';
    docuHistorial = [];
}

function toggleDocuChatSize() {
    var modal = document.getElementById('docuChatModal');
    if (modal.style.width === '360px' || !modal.style.width || modal.style.width === '') {
        modal.style.width = '500px';
        modal.style.maxHeight = '600px';
    } else {
        modal.style.width = '360px';
        modal.style.maxHeight = '500px';
    }
}

function minimizeDocuChat() {
    toggleDocuChat();
}

function sendDocuChat() {
    var input = document.getElementById('docuChatInput');
    var message = input.value.trim();
    if (!message) return;

    input.value = '';
    addDocuMessage(message, true);
    docuHistorial.push({role: 'user', content: message});

    // Typing indicator
    var typing = addDocuMessage('...', false);
    typing.style.opacity = '0.5';
    typing.style.animation = 'pulse 1s infinite';

    fetch('/api/landing-chat', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'Accept': 'application/json'},
        body: JSON.stringify({message: message, historial: docuHistorial.slice(-6), lang: docuLang})
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        typing.parentElement.remove();
        var response = data.response || 'Mi dispiace, riprova tra un momento.';
        typeDocuMessage(response);
        docuHistorial.push({role: 'assistant', content: response});
    })
    .catch(function() {
        typing.parentElement.remove();
        addDocuMessage('Errore di connessione. Riprova!', false);
    });
}
</script>


<!-- Language Switcher -->
<script>
var docuLang = localStorage.getItem('docuLang') || 'it';
var i18n = {
    it: {
        contactLabel: 'Contatto',
        contactTitle: 'Parlaci del tuo progetto',
        contactSub: 'Hai domande? Scrivici e ti risponderemo entro 24 ore.',
        contactName: 'Nome',
        contactEmail: 'Email',
        contactSubject: 'Oggetto',
        contactMessage: 'Il tuo messaggio...',
        contactBtn: 'Invia messaggio',
        contactSuccess: 'Messaggio inviato! Ti risponderemo presto.',
        contactError: "Errore nell'invio. Riprova.",
        chatSend: 'Invia',
        chatPlaceholder: 'Scrivi un messaggio...',
        chatWelcome: "Ciao! 👋 Sono <strong>Docu</strong>, l'assistente di Docum24.<br>Come posso aiutarti?",
        heroTitle: "I tuoi documenti,<br><em>gestiti dall'AI.</em>",
        heroSub: 'Docum24 organizza tutta la documentazione della tua azienda, impara il tuo settore e diventa un esperto del tuo business. Accesso istantaneo, report automatici, collaborazione di team.',
        aiCallout: '<strong>Agenti AI specializzati per settore</strong> — Docum24 analizza il tipo di azienda e si configura automaticamente. Categorie, tipologie e flussi su misura. Si adatta a studi legali, agenzie, manifattura e molto altro.',
        btnStart: 'Inizia gratis',
        btnPlans: 'Vedi i piani',
        accedi: 'Accedi',
        secAiTitle: 'Un sistema che impara il tuo business',
        secAiSub: "Docum24 non è un semplice archivio. Si adatta al tuo settore, capisce i tuoi documenti e ti assiste come un esperto interno sempre disponibile.",
        mascotTitle: "La tua azienda,<br><em>potenziata dall'AI.</em>",
        mascotSub: 'Ciao! Sono Docu, il tuo assistente documentale.',
        secStructTitle: 'Tutto al suo posto',
        ctaTitle: 'Pronto a trasformare<br><em>la tua gestione documentale?</em>',
        ctaSub: 'Crea il tuo account in meno di 2 minuti. Nessuna carta di credito richiesta.',
        ctaBtn: 'Inizia gratis →',
        chatTooltip: 'Ciao! Come posso aiutarti?',
    },
    en: {
        contactLabel: 'Contact',
        contactTitle: 'Tell us about your project',
        contactSub: "Have questions? Write to us and we'll reply within 24 hours.",
        contactName: 'Name',
        contactEmail: 'Email',
        contactSubject: 'Subject',
        contactMessage: 'Your message...',
        contactBtn: 'Send message',
        contactSuccess: "Message sent! We'll get back to you soon.",
        contactError: 'Error sending. Please try again.',
        chatSend: 'Send',
        chatPlaceholder: 'Write a message...',
        chatWelcome: "Hi! 👋 I'm <strong>Docu</strong>, the Docum24 assistant.<br>How can I help you?",
        heroTitle: 'Your documents,<br><em>managed by AI.</em>',
        heroSub: 'Docum24 organizes all your business documentation, learns your industry and becomes an expert for your business. Instant access, automated reports, team collaboration.',
        aiCallout: '<strong>AI agents specialized by industry</strong> — Docum24 analyzes your business type and configures itself automatically. Custom categories, typologies and workflows. Adapts to law firms, agencies, manufacturing and more.',
        btnStart: 'Start free',
        btnPlans: 'See plans',
        accedi: 'Sign in',
        secAiTitle: 'A system that learns your business',
        secAiSub: "Docum24 is not a simple archive. It adapts to your industry, understands your documents and assists you like an always-available expert.",
        mascotTitle: 'Your business,<br><em>powered by AI.</em>',
        mascotSub: "Hi! I'm Docu, your document assistant.",
        secStructTitle: 'Everything in its place',
        ctaTitle: 'Ready to transform<br><em>your document management?</em>',
        ctaSub: 'Create your account in less than 2 minutes. No credit card required.',
        ctaBtn: 'Start free →',
        chatTooltip: 'Hi! How can I help you?',
    },
    es: {
        contactLabel: 'Contacto',
        contactTitle: 'Cuéntanos sobre tu proyecto',
        contactSub: "¿Tienes preguntas? Escríbenos y te responderemos en 24 horas.",
        contactName: 'Nombre',
        contactEmail: 'Email',
        contactSubject: 'Asunto',
        contactMessage: 'Tu mensaje...',
        contactBtn: 'Enviar mensaje',
        contactSuccess: "¡Mensaje enviado! Te responderemos pronto.",
        contactError: "Error al enviar. Inténtalo de nuevo.",
        chatSend: 'Enviar',
        chatPlaceholder: 'Escribe un mensaje...',
        chatWelcome: "¡Hola! 👋 Soy <strong>Docu</strong>, el asistente de Docum24.<br>¿Cómo puedo ayudarte?",
        heroTitle: 'Tus documentos,<br><em>gestionados por IA.</em>',
        heroSub: 'Docum24 organiza toda la documentación de tu empresa, aprende tu sector y se convierte en un experto de tu negocio. Acceso instantáneo, reportes automáticos, colaboración en equipo.',
        aiCallout: '<strong>Agentes IA especializados por sector</strong> — Docum24 analiza el tipo de empresa y se configura automáticamente. Categorías, tipologías y flujos a medida. Se adapta a bufetes, agencias, manufactura y mucho más.',
        btnStart: 'Empezar gratis',
        btnPlans: 'Ver planes',
        accedi: 'Acceder',
        secAiTitle: 'Un sistema que aprende tu negocio',
        secAiSub: "Docum24 no es un simple archivo. Se adapta a tu sector, entiende tus documentos y te asiste como un experto interno siempre disponible.",
        mascotTitle: 'Tu empresa,<br><em>potenciada por IA.</em>',
        mascotSub: "¡Hola! Soy Docu, tu asistente documental.",
        secStructTitle: 'Todo en su lugar',
        ctaTitle: "Listo para transformar<br><em>tu gestión documental?</em>",
        ctaSub: 'Crea tu cuenta en menos de 2 minutos. Sin tarjeta de crédito.',
        ctaBtn: 'Empezar gratis →',
        chatTooltip: "¡Hola! ¿Cómo puedo ayudarte?",
    }
};

function switchLang(lang) {
    docuLang = lang;
    localStorage.setItem('docuLang', lang);
    var t = i18n[lang];

    // Update flag active state
    document.querySelectorAll('.lang-btn').forEach(function(b) { b.classList.remove('active'); });
    document.querySelector('.lang-btn[onclick*="' + lang + '"]').classList.add('active');

    // Update translatable elements
    var el;
    el = document.querySelector('[data-i18n="heroTitle"]'); if(el) el.innerHTML = t.heroTitle;
    el = document.querySelector('[data-i18n="heroSub"]'); if(el) el.textContent = t.heroSub;
    el = document.querySelector('[data-i18n="aiCallout"]'); if(el) el.innerHTML = t.aiCallout;
    el = document.querySelector('[data-i18n="mascotTitle"]'); if(el) el.innerHTML = t.mascotTitle;
    el = document.querySelector('[data-i18n="mascotSub"]'); if(el) el.textContent = t.mascotSub;
    el = document.querySelector('[data-i18n="chatTooltip"]'); if(el) el.textContent = t.chatTooltip;

    document.querySelectorAll('[data-i18n="btnStart"]').forEach(function(e) { e.textContent = t.btnStart; });
    el = document.querySelector('[data-i18n="chatSend"]'); if(el) el.textContent = t.chatSend;
    el = document.querySelector('[data-i18n="contactLabel"]'); if(el) el.textContent = t.contactLabel;
    el = document.querySelector('[data-i18n="contactTitle"]'); if(el) el.textContent = t.contactTitle;
    el = document.querySelector('[data-i18n="contactSub"]'); if(el) el.textContent = t.contactSub;
    el = document.querySelector('[data-i18n="contactBtn"]'); if(el) el.textContent = t.contactBtn;
    el = document.querySelector('[data-i18n-chat="welcome"]'); if(el) el.innerHTML = t.chatWelcome;
    // Placeholders
    document.querySelectorAll('[data-i18n-placeholder]').forEach(function(e) {
        var key = e.getAttribute('data-i18n-placeholder');
        if (t[key]) e.placeholder = t[key];
    });
    el = document.querySelector('[data-i18n="btnPlans"]'); if(el) el.textContent = t.btnPlans;
    el = document.querySelector('[data-i18n="accedi"]'); if(el) el.textContent = t.accedi;
    el = document.querySelector('[data-i18n="ctaTitle"]'); if(el) el.innerHTML = t.ctaTitle;
    el = document.querySelector('[data-i18n="ctaSub"]'); if(el) el.textContent = t.ctaSub;
    el = document.querySelector('[data-i18n="ctaBtn"]'); if(el) el.textContent = t.ctaBtn;
}

// Apply saved language on load
document.addEventListener('DOMContentLoaded', function() {
    if (docuLang !== 'it') switchLang(docuLang);
});
</script>


<!-- Contact Form -->
<script>
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    var form = this;
    var btn = document.getElementById('contactSubmitBtn');
    var status = document.getElementById('contactStatus');
    var t = i18n[docuLang];
    btn.disabled = true;
    btn.textContent = '...';
    status.style.display = 'none';

    fetch('/api/contact', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'Accept': 'application/json'},
        body: JSON.stringify({
            name: form.name.value,
            email: form.email.value,
            subject: form.subject.value,
            message: form.message.value,
            lang: docuLang
        })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        status.style.display = 'block';
        status.style.color = '#10b981';
        status.textContent = t.contactSuccess;
        form.reset();
    })
    .catch(function() {
        status.style.display = 'block';
        status.style.color = '#ef4444';
        status.textContent = t.contactError;
    })
    .finally(function() {
        btn.disabled = false;
        btn.textContent = t.contactBtn;
    });
});
</script>

</body>

</html>
