<?php
include "db.php";

$message = "";
$success = false;

if (isset($_POST['register'])) { //formu yoxlayir
    $username = $_POST['username']; //melumatlari alir ve onu bazaya yazmazdan evvel sifreleyir
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT /*ən güclü alqoritmi secir*/ );

    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");//databaseə yeni sətir əlavə edir
    $stmt->bind_param("ss", $username, $password);//yerine deyerler qoyur

    if ($stmt->execute()) { // sorğunu dbə gonderir
        $success = true;
        $message = "Qeydiyyat uğurlu oldu!";
    } else {
        $message = "Xəta baş verdi. Yenidən cəhd edin.";
    }
}
?>
<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Qeydiyyat · Voleybol Akademiyası</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root { /* bir seyi her yerde deyismek ucun istifade olunur */
            --bg: #0a0a0f;
            --surface: #13131a;
            --card: #17171f;
            --accent: #f5c300;
            --accent2: #ff6b35;
            --text: #f0eee8;
            --muted: #6b6b7a;
            --border: rgba(245, 195, 0, 0.15);
            --input-bg: rgba(255,255,255,0.04);
            --input-border: rgba(255,255,255,0.1);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .bg-layer {
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse 70% 50% at 80% 10%, rgba(245,195,0,0.08) 0%, transparent 60%),
                radial-gradient(ellipse 50% 60% at 10% 90%, rgba(255,107,53,0.07) 0%, transparent 60%);
            pointer-events: none;
            z-index: 0;
        }

        .net-lines {
            position: fixed;
            inset: 0;
            z-index: 0;
            opacity: 0.03;
            background-image:
                repeating-linear-gradient(0deg, transparent, transparent 38px, var(--accent) 38px, var(--accent) 40px),
                repeating-linear-gradient(90deg, transparent, transparent 38px, var(--accent) 38px, var(--accent) 40px);
            pointer-events: none;
        }

        /* Floating ball decoration */
        .deco-ball {
            position: fixed;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            border: 1px solid rgba(245,195,0,0.06);
            top: -80px;
            right: -80px;
            z-index: 0;
            animation: drift 12s ease-in-out infinite;
        }
        .deco-ball::before {
            content: '';
            position: absolute;
            inset: 30px;
            border-radius: 50%;
            border: 1px solid rgba(245,195,0,0.05);
        }
        .deco-ball::after {
            content: '';
            position: absolute;
            inset: 60px;
            border-radius: 50%;
            border: 1px solid rgba(245,195,0,0.04);
        }

        @keyframes drift {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(-20px, 20px) rotate(15deg); }
        }

        /* Wrapper */
        .wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 440px;
            padding: 24px;
            animation: slideUp 0.6s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(32px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Back link */
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: var(--muted);
            font-size: 0.82rem;
            letter-spacing: 0.05em;
            margin-bottom: 32px;
            transition: color 0.2s;
        }
        .back-link:hover { color: var(--accent); }

        /* Card */
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 44px 40px;
            box-shadow: 0 40px 80px rgba(0,0,0,0.4);
        }

        .card-header {
            margin-bottom: 36px;
        }

        .card-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.72rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 12px;
        }

        .card-tag-dot {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: var(--accent);
        }

        .card-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 3rem;
            letter-spacing: 0.04em;
            line-height: 1;
            color: var(--text);
        }

        .card-title span { color: var(--accent); }

        .card-sub {
            margin-top: 8px;
            font-size: 0.88rem;
            color: var(--muted);
            font-weight: 300;
        }

        /* Form */
        .field {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 0.78rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 8px;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap svg {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
            pointer-events: none;
            transition: color 0.2s;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 14px 14px 14px 42px;
            background: var(--input-bg);
            border: 1px solid var(--input-border);
            border-radius: 8px;
            color: var(--text);
            font-family: 'Outfit', sans-serif;
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input:focus {
            border-color: rgba(245,195,0,0.5);
            box-shadow: 0 0 0 3px rgba(245,195,0,0.08);
        }

        input:focus + svg,
        .input-wrap:focus-within svg { color: var(--accent); }

        .btn-submit {
            width: 100%;
            margin-top: 28px;
            padding: 15px;
            background: var(--accent);
            color: #0a0a0f;
            font-family: 'Outfit', sans-serif;
            font-size: 1rem;
            font-weight: 600;
            letter-spacing: 0.05em;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.2s, transform 0.2s, box-shadow 0.2s;
            position: relative;
            overflow: hidden;
        }

        .btn-submit:hover {
            background: var(--accent2);
            transform: translateY(-2px);
            box-shadow: 0 12px 32px rgba(245,195,0,0.2);
        }

        .btn-submit:active { transform: translateY(0); }

        /* Message */
        .msg {
            margin-top: 20px;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 0.88rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .msg.success {
            background: rgba(46,204,113,0.1);
            border: 1px solid rgba(46,204,113,0.2);
            color: #2ecc71;
        }

        .msg.error {
            background: rgba(231,76,60,0.1);
            border: 1px solid rgba(231,76,60,0.2);
            color: #e74c3c;
        }

        /* Footer */
        .card-footer {
            margin-top: 28px;
            text-align: center;
            font-size: 0.85rem;
            color: var(--muted);
        }

        .card-footer a {
            color: var(--accent);
            text-decoration: none;
            font-weight: 500;
            transition: opacity 0.2s;
        }

        .card-footer a:hover { opacity: 0.75; }

        @media (max-width: 480px) {
            .card { padding: 32px 24px; }
        }
    </style>
</head>
<body>

<div class="bg-layer"></div>
<div class="net-lines"></div>
<div class="deco-ball"></div>

<div class="wrapper">

    <a href="index.php" class="back-link">
        ← Ana səhifə
    </a>

    <div class="card">

        <div class="card-header">
            <div class="card-tag">
                <div class="card-tag-dot"></div>
                Voleybol Akademiyası
            </div>
            <h1 class="card-title">Qeydiyyat<span>.</span></h1>
            <p class="card-sub">Hesab yarat və öyrənməyə başla</p>
        </div>

        <form method="POST" id="regForm">

            <div class="field">
                <label for="username">İstifadəçi adı</label>
                <div class="input-wrap">
                    <input type="text" id="username" name="username" placeholder="adınızı daxil edin" required autocomplete="off">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                </div>
            </div>

            <div class="field">
                <label for="password">Şifrə</label>
                <div class="input-wrap">
                    <input type="password" id="password" name="password" placeholder="şifrənizi daxil edin" required>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                </div>
            </div>

            <button type="submit" name="register" class="btn-submit">Qeydiyyatdan keç →</button>

            <?php if ($message): ?>
            <div class="msg <?= $success ? 'success' : 'error' ?>">
                <?= $success ? '✓' : '✕' ?> <?= htmlspecialchars($message) ?>
            </div>
            <?php endif; ?>

        </form>

        <div class="card-footer">
            Artıq hesabınız var? <a href="login.php">Daxil olun</a>
        </div>

    </div>

</div>

<script></script>

</body>
</html>