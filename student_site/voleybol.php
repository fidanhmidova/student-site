<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dərslər · Voleybol Akademiyası</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root { /*her yerde deyisiklik aparmaga komek edir*/
            --bg: #0a0a0f;
            --surface: #13131a;
            --card: #17171f;
            --accent: #f5c300;
            --accent2: #ff6b35;
            --text: #f0eee8;
            --muted: #6b6b7a;
            --border: rgba(245,195,0,0.13);
            --border2: rgba(255,255,255,0.07);
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.7;
        }

        /* ── Backgrounds ── */
        .bg-fixed {
            position: fixed; inset: 0; z-index: 0; pointer-events: none;
            background:
                radial-gradient(ellipse 70% 40% at 80% 5%, rgba(245,195,0,0.07) 0%, transparent 60%),
                radial-gradient(ellipse 50% 40% at 10% 90%, rgba(255,107,53,0.06) 0%, transparent 60%);
        }
        .net-lines {
            position: fixed; inset: 0; z-index: 0; pointer-events: none; opacity: 0.025;
            background-image:
                repeating-linear-gradient(0deg, transparent, transparent 38px, var(--accent) 38px, var(--accent) 40px),
                repeating-linear-gradient(90deg, transparent, transparent 38px, var(--accent) 38px, var(--accent) 40px);
        }

        /* ── Nav ── */
        nav {
            position: sticky; top: 0; z-index: 100;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 48px;
            height: 68px;
            background: rgba(10,10,15,0.85);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
        }

        .nav-logo {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.5rem; letter-spacing: 0.1em;
            color: var(--accent); text-decoration: none;
        }
        .nav-logo span { color: var(--text); }

        .nav-links {
            display: flex; gap: 4px; list-style: none;
        }

        .nav-links a {
            display: block;
            padding: 8px 16px;
            color: var(--muted);
            text-decoration: none;
            font-size: 0.88rem;
            letter-spacing: 0.04em;
            border-radius: 6px;
            transition: color 0.2s, background 0.2s;
        }
        .nav-links a:hover, .nav-links a.active {
            color: var(--text);
            background: rgba(255,255,255,0.06);
        }

        .nav-cta {
            display: flex; gap: 10px;
        }

        .btn-sm {
            padding: 8px 20px; border-radius: 6px; text-decoration: none;
            font-size: 0.83rem; font-weight: 600; letter-spacing: 0.04em;
            transition: all 0.2s;
        }
        .btn-sm-ghost {
            color: var(--muted); border: 1px solid var(--border2);
        }
        .btn-sm-ghost:hover { color: var(--text); border-color: rgba(255,255,255,0.15); }
        .btn-sm-solid {
            background: var(--accent); color: #0a0a0f;
        }
        .btn-sm-solid:hover { background: var(--accent2); color: #fff; }

        /* ── Hero ── */
        .hero {
            position: relative; z-index: 1;
            text-align: center;
            padding: 100px 24px 80px;
        }

        .hero-tag {
            display: inline-flex; align-items: center; gap: 8px;
            font-size: 0.75rem; letter-spacing: 0.16em; text-transform: uppercase;
            color: var(--muted); margin-bottom: 20px;
            opacity: 0; animation: up 0.6s ease forwards 0.1s;
        }
        .hero-tag::before, .hero-tag::after {
            content: ''; width: 28px; height: 1px; background: var(--muted);
        }

        .hero-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(3.5rem, 9vw, 8rem);
            line-height: 0.93; letter-spacing: 0.03em;
            opacity: 0; animation: up 0.7s ease forwards 0.25s;
        }
        .hero-title .gold { color: var(--accent); }

        .hero-sub {
            margin-top: 20px; font-size: 1rem; font-weight: 300;
            color: var(--muted); max-width: 480px; margin-left: auto; margin-right: auto;
            opacity: 0; animation: up 0.7s ease forwards 0.4s;
        }

        .hero-pills {
            display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;
            margin-top: 36px;
            opacity: 0; animation: up 0.7s ease forwards 0.55s;
        }
        .pill {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 22px; border-radius: 100px;
            border: 1px solid var(--border2);
            background: rgba(255,255,255,0.03);
            text-decoration: none; color: var(--text);
            font-size: 0.88rem; font-weight: 500;
            transition: all 0.2s;
        }
        .pill:hover {
            border-color: rgba(245,195,0,0.4);
            background: rgba(245,195,0,0.06);
            color: var(--accent);
            transform: translateY(-2px);
        }
        .pill-icon { font-size: 1rem; }

        /* ── Sections ── */
        .content { position: relative; z-index: 1; }

        .lesson {
            max-width: 900px; margin: 0 auto 80px;
            padding: 0 24px;
        }

        .lesson-header {
            display: flex; align-items: flex-start; gap: 20px;
            margin-bottom: 32px;
            padding-bottom: 24px;
            border-bottom: 1px solid var(--border);
        }

        .lesson-num {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 4rem; line-height: 1;
            color: var(--border); flex-shrink: 0;
            min-width: 64px;
        }

        .lesson-meta {}
        .lesson-badge {
            display: inline-block;
            font-size: 0.7rem; letter-spacing: 0.12em; text-transform: uppercase;
            color: var(--accent2); margin-bottom: 6px;
        }
        .lesson-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2.4rem; line-height: 1; letter-spacing: 0.03em;
        }
        .lesson-title span { color: var(--accent); }

        /* Content text */
        .lesson-body {
            display: grid; grid-template-columns: 1fr 1fr; gap: 24px;
            margin-bottom: 32px;
        }

        .info-card {
            background: var(--card);
            border: 1px solid var(--border2);
            border-radius: 12px;
            padding: 24px;
        }

        .info-card.wide { grid-column: 1 / -1; }

        .info-card h3 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.1rem; letter-spacing: 0.08em;
            color: var(--accent); margin-bottom: 14px;
        }

        .info-card p, .info-card li {
            font-size: 0.9rem; color: rgba(240,238,232,0.75);
            line-height: 1.75;
        }

        .info-card ul { list-style: none; padding: 0; }
        .info-card li { display: flex; align-items: flex-start; gap: 8px; margin-bottom: 6px; }
        .info-card li::before { content: '→'; color: var(--accent); flex-shrink: 0; margin-top: 1px; }

        .step-list { counter-reset: steps; list-style: none; padding: 0; }
        .step-list li {
            counter-increment: steps;
            display: flex; gap: 14px; margin-bottom: 12px;
            align-items: flex-start;
        }
        .step-list li::before {
            content: counter(steps);
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.2rem;
            color: var(--accent2);
            background: rgba(255,107,53,0.1);
            border: 1px solid rgba(255,107,53,0.2);
            width: 30px; height: 30px;
            border-radius: 6px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }

        /* Video */
        .video-wrap {
            position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden;
            border-radius: 12px;
            border: 1px solid var(--border2);
            box-shadow: 0 24px 60px rgba(0,0,0,0.5);
            margin-bottom: 20px;
        }
        .video-wrap iframe {
            position: absolute; inset: 0; width: 100%; height: 100%;
            border: none;
        }

        /* Tip box */
        .tip-box {
            display: flex; gap: 14px; align-items: flex-start;
            background: rgba(245,195,0,0.06);
            border: 1px solid rgba(245,195,0,0.18);
            border-left: 3px solid var(--accent);
            border-radius: 8px;
            padding: 16px 20px;
            font-size: 0.88rem; color: rgba(240,238,232,0.8);
            margin-bottom: 32px;
        }
        .tip-icon { font-size: 1.2rem; flex-shrink: 0; margin-top: 1px; }

        /* Divider */
        .section-divider {
            display: flex; align-items: center; gap: 20px;
            max-width: 900px; margin: 0 auto 80px; padding: 0 24px;
        }
        .section-divider::before, .section-divider::after {
            content: ''; flex: 1; height: 1px; background: var(--border);
        }
        .divider-ball {
            font-size: 1.4rem;
            opacity: 0.5;
        }

        /* ── Footer ── */
        footer {
            position: relative; z-index: 1;
            border-top: 1px solid var(--border);
            padding: 40px 48px;
            display: flex; align-items: center; justify-content: space-between;
            font-size: 0.8rem; color: var(--muted);
        }
        footer a { color: var(--accent); text-decoration: none; }

        /* ── Animations ── */
        @keyframes up {
            from { opacity: 0; transform: translateY(22px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .reveal {
            opacity: 0; transform: translateY(28px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }
        .reveal.visible { opacity: 1; transform: translateY(0); }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            nav { padding: 0 20px; }
            .nav-cta { display: none; }
            .nav-links a { padding: 8px 10px; font-size: 0.8rem; }
            .lesson-body { grid-template-columns: 1fr; }
            .lesson-header { flex-direction: column; gap: 8px; }
            .lesson-num { font-size: 2.5rem; }
            footer { flex-direction: column; gap: 12px; text-align: center; }
        }
        @media (max-width: 480px) {
            .nav-links { display: none; }
        }
    </style>
</head>
<body>

<div class="bg-fixed"></div>
<div class="net-lines"></div>

<!-- NAV -->
<nav>
    <a href="index.php" class="nav-logo">VOLEY<span>BOL</span></a>
    <ul class="nav-links">
        <li><a href="#servis">Servis</a></li>
        <li><a href="#manset">Manşet</a></li>
        <li><a href="#barmaq">Barmaq pası</a></li>
    </ul>
    <div class="nav-cta">
        <a href="login.php" class="btn-sm btn-sm-ghost">Daxil ol</a>
        <a href="register.php" class="btn-sm btn-sm-solid">Qeydiyyat</a>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="hero-tag">Texnika Dərsləri</div>
    <h1 class="hero-title">
        Voleybolu<br>
        <span class="gold">Öyrən.</span>
    </h1>
    <p class="hero-sub">Əsas texnikaları videolar və addım-addım izahlarla mənimsə. Başlanğıcdan turnir səviyyəsinə qədər.</p>
    <div class="hero-pills">
        <a href="#servis" class="pill"><span class="pill-icon">🏐</span> Servis</a>
        <a href="#manset" class="pill"><span class="pill-icon">💪</span> Manşet</a>
        <a href="#barmaq" class="pill"><span class="pill-icon">🖐</span> Barmaq pası</a>
    </div>
</section>

<div class="content">

    <!-- ═══ SERVIS ═══ -->
    <section id="servis" class="lesson reveal">
        <div class="lesson-header">
            <div class="lesson-num">01</div>
            <div class="lesson-meta">
                <div class="lesson-badge">Hücum · Başlanğıc</div>
                <h2 class="lesson-title">Overhand Float <span>Serve</span></h2>
            </div>
        </div>

        <div class="lesson-body">
            <div class="info-card wide">
                <h3>Servis nədir?</h3>
                <p>Servis oyunun başlanğıcıdır — topu rəqib meydançasına göndərərək komandanıza ilk üstünlüyü qazandıran texnikadır. Həm hücum elementidir, həm də birbaşa xal (ace) qazanmaq fürsəti yaradır.</p>
            </div>

            <div class="info-card">
                <h3>Servis növləri</h3>
                <ul>
                    <li>Alt servis — sadə, yeni başlayanlar üçün</li>
                    <li>Float serve — hava hərəkəti, gözlənilməz</li>
                    <li>Topspin serve — sürətli, güclü eniş</li>
                    <li>Jump serve — ən güclü, ən riskli</li>
                </ul>
            </div>

            <div class="info-card">
                <h3>Texnika addımları</h3>
                <ol class="step-list">
                    <li>Ayaqlar çiyin enində, dominant ayaq öndə</li>
                    <li>Topu qeyri-dominant əllə tutun</li>
                    <li>Topu 1–1.5m yuxarı düz atın</li>
                    <li>Dirsək yuxarıda, əl açıq — vurun</li>
                    <li>Follow-through: əl aşağı, bədən irəli</li>
                </ol>
            </div>
        </div>

        <div class="video-wrap">
            <iframe src="https://www.youtube.com/embed/eg0Yx8VI-ek"
                title="Overhand Float Serve Tutorial"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        </div>

        <div class="tip-box">
            <span class="tip-icon">💡</span>
            <span><strong>Məsləhət:</strong> Topu yuxarı atanda "bow and arrow" vəziyyəti qurun və açıq əllə yüngülcə toxunun — float effekti üçün topa spin verməyin.</span>
        </div>
    </section>

    <div class="section-divider reveal"><div class="divider-ball">🏐</div></div>

    <!-- ═══ MANSET ═══ -->
    <section id="manset" class="lesson reveal">
        <div class="lesson-header">
            <div class="lesson-num">02</div>
            <div class="lesson-meta">
                <div class="lesson-badge">Müdafiə · Qəbul</div>
                <h2 class="lesson-title">Forearm Pass — <span>Manşet</span></h2>
            </div>
        </div>

        <div class="lesson-body">
            <div class="info-card wide">
                <h3>Manşet nədir?</h3>
                <p>Topun iki qolun alt hissəsi (bilək-alt qol) ilə qəbul edilməsidir. Servis qəbulunda, müdafiədə və güclü hücumların qarşılanmasında istifadə olunur. Yaxşı manşet olmadan hücum qurmaq mümkün deyil.</p>
            </div>

            <div class="info-card">
                <h3>Bədən mövqeyi</h3>
                <ul>
                    <li>Ayaqlar çiyin enliliyində açıq</li>
                    <li>Dizlər yüngül bükülü, bədən öndə</li>
                    <li>Qollar düz, dirsəklər bükülmür</li>
                    <li>Biləklər birləşdirilir — düz platforma</li>
                    <li>Ovuc içləri içəriyə baxır</li>
                </ul>
            </div>

            <div class="info-card">
                <h3>Kontakt nöqtəsi</h3>
                <ul>
                    <li>Top ovuca dəyməməlidir</li>
                    <li>Barmağa dəyməməlidir</li>
                    <li>Alt qolun düz hissəsinə dəyməlidir</li>
                    <li>Əsas güc ayaqlardan gəlir</li>
                    <li>Platforma bucaq altında olur</li>
                </ul>
            </div>
        </div>

        <div class="video-wrap">
            <iframe src="https://www.youtube.com/embed/gOgfoEGUDCA"
                title="Passing Fundamentals Tutorial"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        </div>

        <div class="tip-box">
            <span class="tip-icon">💡</span>
            <span><strong>Məsləhət:</strong> Əlləri birləşdirib platforma yaradın, dizləri əyin və topu ayaq hərəkəti ilə qarşılayın — dirsəkləri yox, bədəni istifadə edin.</span>
        </div>
    </section>

    <div class="section-divider reveal"><div class="divider-ball">🏐</div></div>

    <!-- ═══ BARMAQ PAS ═══ -->
    <section id="barmaq" class="lesson reveal">
        <div class="lesson-header">
            <div class="lesson-num">03</div>
            <div class="lesson-meta">
                <div class="lesson-badge">Hücum qurmaq · Setter</div>
                <h2 class="lesson-title">Overhead Set — <span>Barmaq pası</span></h2>
            </div>
        </div>

        <div class="lesson-body">
            <div class="info-card wide">
                <h3>Barmaq pası nədir?</h3>
                <p>Topun iki əlin barmaqları ilə qəbul edilib yuxarı istiqamətdə nəzarətli şəkildə ötürülməsidir. Setter (pas verən) tərəfindən istifadə olunur. Manşet topu qəbul edir, barmaq pası hücumu qurur.</p>
            </div>

            <div class="info-card">
                <h3>Əllərin forması</h3>
                <ul>
                    <li>Barmaqlar açıq, elastik</li>
                    <li>Baş + şəhadət barmağı üçbucaq yaradır</li>
                    <li>Ovuc topa toxunmur</li>
                    <li>Kontakt barmaqların ucu ilə olur</li>
                    <li>Biləklər yumşaq, elastik</li>
                </ul>
            </div>

            <div class="info-card">
                <h3>Hərəkət zənciri</h3>
                <ol class="step-list">
                    <li>Ayaqlardan güc başlayır</li>
                    <li>Dizlər açılır, bədən qalxır</li>
                    <li>Qollar yuxarı uzanır</li>
                    <li>Barmaqlar topu yönləndirir</li>
                    <li>Top alın üzərindən dəyir</li>
                </ol>
            </div>
        </div>

        <div class="video-wrap">
            <iframe src="https://www.youtube.com/embed/lEkr3qgIDlI"
                title="Setting Fundamentals Tutorial"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        </div>

        <div class="tip-box">
            <span class="tip-icon">💡</span>
            <span><strong>Məsləhət:</strong> Barmaqları "üçbucaq" şəklində qoyun, topu alınla qarşılayın və biləkləri itələyərək pas verin — topu tutmursunuz, yönləndirirsiniz.</span>
        </div>
    </section>

</div>

<!-- FOOTER -->
<footer>
    <span>© 2026 <strong>Voleybol Akademiyası</strong></span>
    <span>
        <a href="index.php">Ana səhifə</a> · 
        <a href="login.php">Daxil ol</a> · 
        <a href="register.php">Qeydiyyat</a>
    </span>
</footer>

<script>
    // Scroll reveal
    const reveals = document.querySelectorAll('.reveal');
    const observer = new IntersectionObserver(entries => {
        entries.forEach((e, i) => {
            if (e.isIntersecting) {
                setTimeout(() => e.target.classList.add('visible'), i * 80);
                observer.unobserve(e.target);
            }
        });
    }, { threshold: 0.08 });
    reveals.forEach(el => observer.observe(el));

    // Active nav link on scroll
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-links a');
    const spy = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                navLinks.forEach(a => a.classList.remove('active'));
                const link = document.querySelector(`.nav-links a[href="#${e.target.id}"]`);
                if (link) link.classList.add('active');
            }
        });
    }, { rootMargin: '-40% 0px -55% 0px' });
    sections.forEach(s => spy.observe(s));
</script>

</body>
</html>