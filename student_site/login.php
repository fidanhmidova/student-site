<?php
session_start();
include "db.php";

$message = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // ZEİF KOD - SQL Injection mümkündür
    // $username birbaşa sorğuya yerləşdirilir
    // Hücumçu ' OR '1'='1' # yazaraq sisteme girə bilər
   /* $result = $conn->query("SELECT * FROM users WHERE username='" . $username . "' LIMIT 1");

    if ($result->num_rows > 0) {
        // şifrə yoxlanmır - birbaşa daxil olur
        $_SESSION['user'] = $username;
        header("Location: voleybol.php");
        exit();
    } else {
        $message = "error:İstifadəçi tapılmadı!";
    } */

    //Tehlukesiz kod^
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $username;
            header("Location: voleybol.php");
            exit();
        } else {
            $message = "error:Şifrə səhvdir!";
        }
    } else {
        $message = "error:İstifadəçi tapılmadı!";
    }
     
    //tehlukesızlık kodu bıtır

}

$msgType = "";
$msgText = "";
if ($message) {
    [$msgType, $msgText] = explode(":", $message, 2);
}
?>

<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daxil ol · Voleybol Akademiyası</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --bg: #0a0a0f;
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
            position: fixed; inset: 0; z-index: 0;
            background:
                radial-gradient(ellipse 60% 50% at 20% 20%, rgba(255,107,53,0.08) 0%, transparent 60%),
                radial-gradient(ellipse 60% 50% at 80% 80%, rgba(245,195,0,0.07) 0%, transparent 60%);
            pointer-events: none;
        }

        .net-lines {
            position: fixed; inset: 0; z-index: 0; opacity: 0.03;
            background-image:
                repeating-linear-gradient(0deg, transparent, transparent 38px, var(--accent) 38px, var(--accent) 40px),
                repeating-linear-gradient(90deg, transparent, transparent 38px, var(--accent) 38px, var(--accent) 40px);
            pointer-events: none;
        }

        /* Deco rings bottom-left */
        .deco-ring {
            position: fixed;
            border-radius: 50%;
            border: 1px solid rgba(255,107,53,0.07);
            bottom: -120px; left: -120px;
            width: 400px; height: 400px;
            z-index: 0;
            animation: drift 14s ease-in-out infinite;
        }
        .deco-ring::before {
            content: ''; position: absolute; inset: 40px;
            border-radius: 50%; border: 1px solid rgba(255,107,53,0.05);
        }
        @keyframes drift {
            0%,100% { transform: translate(0,0); }
            50% { transform: translate(16px,-16px); }
        }

        .wrapper {
            position: relative; z-index: 1;
            width: 100%; max-width: 420px;
            padding: 24px;
            animation: slideUp 0.6s cubic-bezier(0.22,1,0.36,1) forwards;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(32px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .back-link {
            display: inline-flex; align-items: center; gap: 8px;
            text-decoration: none; color: var(--muted);
            font-size: 0.82rem; letter-spacing: 0.05em;
            margin-bottom: 32px; transition: color 0.2s;
        }
        .back-link:hover { color: var(--accent); }

        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 44px 40px;
            box-shadow: 0 40px 80px rgba(0,0,0,0.4);
        }

        .card-tag {
            display: inline-flex; align-items: center; gap: 6px;
            font-size: 0.72rem; letter-spacing: 0.14em;
            text-transform: uppercase; color: var(--accent2);
            margin-bottom: 12px;
        }
        .card-tag-dot { width: 5px; height: 5px; border-radius: 50%; background: var(--accent2); }

        .card-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 3rem; letter-spacing: 0.04em; line-height: 1;
        }
        .card-title span { color: var(--accent2); }
        .card-sub { margin-top: 8px; font-size: 0.88rem; color: var(--muted); font-weight: 300; }

        .card-header { margin-bottom: 36px; }

        .field { margin-bottom: 20px; }

        label {
            display: block; font-size: 0.78rem;
            letter-spacing: 0.08em; text-transform: uppercase;
            color: var(--muted); margin-bottom: 8px;
        }

        .input-wrap { position: relative; }

        .input-wrap svg {
            position: absolute; left: 14px; top: 50%;
            transform: translateY(-50%);
            color: var(--muted); pointer-events: none;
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
            border-color: rgba(255,107,53,0.5);
            box-shadow: 0 0 0 3px rgba(255,107,53,0.08);
        }

        /* toggle password visibility */
        .toggle-pw {
            position: absolute; right: 14px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none;
            color: var(--muted); cursor: pointer;
            padding: 0; transition: color 0.2s;
        }
        .toggle-pw:hover { color: var(--text); }

        .btn-submit {
            width: 100%; margin-top: 28px;
            padding: 15px;
            background: var(--accent2);
            color: #fff;
            font-family: 'Outfit', sans-serif;
            font-size: 1rem; font-weight: 600;
            letter-spacing: 0.05em;
            border: none; border-radius: 8px;
            cursor: pointer;
            transition: background 0.2s, transform 0.2s, box-shadow 0.2s;
        }
        .btn-submit:hover {
            background: var(--accent);
            color: #0a0a0f;
            transform: translateY(-2px);
            box-shadow: 0 12px 32px rgba(255,107,53,0.2);
        }
        .btn-submit:active { transform: translateY(0); }

        .msg {
            margin-top: 18px; padding: 12px 16px;
            border-radius: 8px; font-size: 0.88rem;
            display: flex; align-items: center; gap: 8px;
            animation: fadeIn 0.3s ease;
        }
        @keyframes fadeIn { from { opacity:0; transform:translateY(6px); } to { opacity:1; transform:translateY(0); } }

        .msg.error {
            background: rgba(231,76,60,0.1);
            border: 1px solid rgba(231,76,60,0.2);
            color: #e74c3c;
        }

        .divider {
            display: flex; align-items: center; gap: 12px;
            margin: 28px 0 0;
            color: var(--muted); font-size: 0.78rem;
        }
        .divider::before, .divider::after {
            content: ''; flex: 1; height: 1px;
            background: var(--input-border);
        }

        .card-footer {
            margin-top: 20px; text-align: center;
            font-size: 0.85rem; color: var(--muted);
        }
        .card-footer a {
            color: var(--accent); text-decoration: none;
            font-weight: 500; transition: opacity 0.2s;
        }
        .card-footer a:hover { opacity: 0.75; }

        @media (max-width: 480px) { .card { padding: 32px 24px; } }
    </style>
</head>
<body>

<div class="bg-layer"></div>
<div class="net-lines"></div>
<div class="deco-ring"></div>

<div class="wrapper">

    <a href="index.php" class="back-link">← Ana səhifə</a>

    <div class="card">
        <div class="card-header">
            <div class="card-tag"><div class="card-tag-dot"></div>Voleybol Akademiyası</div>
            <h1 class="card-title">Xoş gəldin<span>.</span></h1>
            <p class="card-sub">Hesabınıza daxil olun</p>
        </div>

        <form method="POST" id="loginForm">

            <div class="field">
                <label for="username">İstifadəçi adı</label>
                <div class="input-wrap">
                    <input type="text" id="username" name="username" placeholder="adınızı daxil edin" required autocomplete="username">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                    </svg>
                </div>
            </div>

            <div class="field">
                <label for="password">Şifrə</label>
                <div class="input-wrap">
                    <input type="password" id="password" name="password" placeholder="şifrənizi daxil edin" required autocomplete="current-password">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    <button type="button" class="toggle-pw" id="togglePw" aria-label="Şifrəni göstər">
                        <svg id="eyeIcon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" name="login" class="btn-submit">Daxil ol →</button>

            <?php if ($msgText): ?>
            <div class="msg error">✕ <?= htmlspecialchars($msgText) ?></div>
            <?php endif; ?>

        </form>

        <div class="divider">və ya</div>

        <div class="card-footer">
            Hesabınız yoxdur? <a href="register.php">Qeydiyyatdan keçin</a>
        </div>
    </div>

</div>

<script>
    const toggleBtn = document.getElementById('togglePw');
    const pwInput   = document.getElementById('password');
    const eyeIcon   = document.getElementById('eyeIcon');

    const eyeOpen   = `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>`;
    const eyeClosed = `<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>`;

    let visible = false;
    toggleBtn.addEventListener('click', () => {//hadıseye esasen funksıya teyın edır
        visible = !visible;
        pwInput.type = visible ? 'text' : 'password';
        eyeIcon.innerHTML = visible ? eyeClosed : eyeOpen;
    });
</script>

</body>
</html>