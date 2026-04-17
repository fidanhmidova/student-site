<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voleybol Akademiyası</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --bg: #0a0a0f;
            --surface: #13131a;
            --accent: #f5c300;
            --accent2: #ff6b35;
            --text: #f0eee8;
            --muted: #6b6b7a;
            --border: rgba(245, 195, 0, 0.15);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg);
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Animated background */
        .bg-layer {
            position: fixed;
            inset: 0;
            z-index: 0;
            background:
                radial-gradient(ellipse 80% 60% at 70% 20%, rgba(245,195,0,0.07) 0%, transparent 60%),
                radial-gradient(ellipse 50% 40% at 20% 80%, rgba(255,107,53,0.06) 0%, transparent 60%);
            pointer-events: none;
        }

        .net-lines {
            position: fixed;
            inset: 0;
            z-index: 0;
            opacity: 0.04;
            background-image:
                repeating-linear-gradient(0deg, transparent, transparent 38px, var(--accent) 38px, var(--accent) 40px),
                repeating-linear-gradient(90deg, transparent, transparent 38px, var(--accent) 38px, var(--accent) 40px);
            pointer-events: none;
        }

        /* Layout */
        .page {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 28px 48px;
            border-bottom: 1px solid var(--border);
            backdrop-filter: blur(10px);
        }

        .logo {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.6rem;
            letter-spacing: 0.12em;
            color: var(--accent);
        }

        .logo span {
            color: var(--text);
        }

        .header-pill {
            background: rgba(245,195,0,0.1);
            border: 1px solid var(--border);
            border-radius: 100px;
            padding: 6px 16px;
            font-size: 0.75rem;
            letter-spacing: 0.08em;
            color: var(--accent);
            text-transform: uppercase;
        }

        /* Hero */
        .hero {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 80px 24px 60px;
            text-align: center;
            gap: 16px;
        }

        .eyebrow {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.78rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--muted);
            opacity: 0;
            animation: fadeUp 0.6s ease forwards 0.1s;
        }

        .eyebrow::before,
        .eyebrow::after {
            content: '';
            width: 30px;
            height: 1px;
            background: var(--muted);
        }

        .hero-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(4rem, 12vw, 10rem);
            line-height: 0.92;
            letter-spacing: 0.03em;
            color: var(--text);
            opacity: 0;
            animation: fadeUp 0.7s ease forwards 0.25s;
        }

        .hero-title .highlight {
            color: var(--accent);
            display: block;
        }

        .hero-subtitle {
            font-size: 1.05rem;
            font-weight: 300;
            color: var(--muted);
            max-width: 420px;
            line-height: 1.65;
            opacity: 0;
            animation: fadeUp 0.7s ease forwards 0.4s;
        }

        /* Volleyball icon */
        .ball-icon {
            width: 56px;
            height: 56px;
            margin-bottom: 4px;
            opacity: 0;
            animation: fadeUp 0.6s ease forwards 0.15s, spin 18s linear infinite 0.8s;
        }

        /* CTA Cards */
        .cta-group {
            display: flex;
            gap: 14px;
            margin-top: 32px;
            flex-wrap: wrap;
            justify-content: center;
            opacity: 0;
            animation: fadeUp 0.7s ease forwards 0.55s;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 16px 36px;
            border-radius: 6px;
            text-decoration: none;
            font-family: 'Outfit', sans-serif;
            font-size: 0.95rem;
            font-weight: 600;
            letter-spacing: 0.04em;
            transition: all 0.25s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-primary {
            background: var(--accent);
            color: #0a0a0f;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--accent2);
            opacity: 0;
            transition: opacity 0.25s;
        }

        .btn-primary:hover::before { opacity: 1; }
        .btn-primary span { position: relative; }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 40px rgba(245,195,0,0.25);
        }

        .btn-secondary {
            background: transparent;
            color: var(--text);
            border: 1px solid rgba(240,238,232,0.2);
        }

        .btn-secondary:hover {
            background: rgba(240,238,232,0.05);
            border-color: rgba(240,238,232,0.4);
            transform: translateY(-2px);
        }

        .btn-outline {
            background: transparent;
            color: var(--accent);
            border: 1px solid var(--border);
        }

        .btn-outline:hover {
            background: rgba(245,195,0,0.07);
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(245,195,0,0.12);
        }

        /* Stats row */
        .stats {
            display: flex;
            gap: 0;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            margin: 60px 48px 0;
            opacity: 0;
            animation: fadeUp 0.7s ease forwards 0.7s;
        }

        .stat {
            flex: 1;
            padding: 28px 24px;
            text-align: center;
            border-right: 1px solid var(--border);
        }

        .stat:last-child { border-right: none; }

        .stat-number {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2.6rem;
            color: var(--accent);
            line-height: 1;
        }

        .stat-label {
            font-size: 0.78rem;
            color: var(--muted);
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-top: 4px;
        }

        footer {
            text-align: center;
            padding: 32px;
            font-size: 0.75rem;
            color: var(--muted);
            letter-spacing: 0.05em;
        }

        /* Animations */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to   { transform: rotate(360deg); }
        }

        @media (max-width: 640px) {
            header { padding: 20px 24px; }
            .stats { margin: 40px 24px 0; flex-direction: column; }
            .stat { border-right: none; border-bottom: 1px solid var(--border); }
            .stat:last-child { border-bottom: none; }
        }
    </style>
</head>
<body>

<div class="bg-layer"></div>
<div class="net-lines"></div>

<div class="page">

    <header>
        <div class="logo">VOLEY<span>BOL</span></div>
        <div class="header-pill">🏐 Akademiya</div>
    </header>

    <main class="hero">

        <svg class="ball-icon" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="28" cy="28" r="26" stroke="#f5c300" stroke-width="2"/>
            <path d="M28 2 C16 10, 10 22, 28 28" stroke="#f5c300" stroke-width="1.5" fill="none"/>
            <path d="M28 54 C40 46, 46 34, 28 28" stroke="#f5c300" stroke-width="1.5" fill="none"/>
            <path d="M2 28 C10 16, 22 10, 28 28" stroke="#ff6b35" stroke-width="1.5" fill="none"/>
            <path d="M54 28 C46 40, 34 46, 28 28" stroke="#ff6b35" stroke-width="1.5" fill="none"/>
            <path d="M10 10 C18 18, 28 20, 28 28" stroke="#f5c300" stroke-width="1.5" fill="none"/>
            <path d="M46 46 C38 38, 28 36, 28 28" stroke="#f5c300" stroke-width="1.5" fill="none"/>
        </svg>

        <div class="eyebrow">Azərbaycan · Peşəkar Kurs</div>

        <h1 class="hero-title">
            Voleybol
            <span class="highlight">Öyrən</span>
        </h1>

        <p class="hero-subtitle">
            Əsaslardan başlayaraq turnir səviyyəsinə qədər — addım-addım dərslərlə voleybolda mükəmməlliyi kəşf edin.
        </p>

        <div class="cta-group">
            <a href="register.php" class="btn btn-primary">
                <span>Qeydiyyat</span>
                <span>→</span>
            </a>
            <a href="login.php" class="btn btn-secondary">Daxil ol</a>
        </div>

    </main>

   

    <footer>
        © 2026 Voleybol Akademiyası · Bütün hüquqlar qorunur
    </footer>

</div>

</body>
</html>