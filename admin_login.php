<?php
session_start();
if (isset($_SESSION['admin'])) { header('Location: admin.php'); exit; }

$error = '';
$admin_user = 'admin';
$admin_pass = 'basc@admin2025';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';
    if ($u === $admin_user && $p === $admin_pass) {
        $_SESSION['admin'] = $u;
        header('Location: admin.php');
        exit;
    } else {
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BASCMerch — Admin Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,800;1,700&family=Source+Sans+3:wght@300;400;500;600&family=Source+Serif+4:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --maroon:  #6B1A2A; --maroon2: #8B2535; --maroon3: #A93048;
            --gold:    #C9A227; --gold2:   #E9C46A; --gold3:   #F4D58D;
            --cream:   #FAF5ED; --card:    #FDFAF5;
            --ink:     #1A0A0F; --muted:   #7A5560; --border:  #DDD0C8;
        }
        html, body { height: 100%; }
        body { font-family: 'Source Sans 3', sans-serif; color: var(--ink); background: var(--cream); min-height: 100vh; display: flex; flex-direction: column; }
        body::before { content: ''; position: fixed; inset: 0; background-image: repeating-linear-gradient(45deg, rgba(107,26,42,0.025) 0px, rgba(107,26,42,0.025) 1px, transparent 1px, transparent 12px); pointer-events: none; z-index: 0; }

        nav { z-index: 100; background: linear-gradient(135deg, #3D0A14 0%, var(--maroon) 50%, #4A1020 100%); border-bottom: 3px solid var(--gold); padding: 0 48px; height: 68px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 4px 24px rgba(107,26,42,0.4); position: relative; }
        nav::after { content: ''; position: absolute; bottom: -6px; left: 0; right: 0; height: 3px; background: linear-gradient(90deg, transparent, rgba(201,162,39,0.3), transparent); }
        .nav-brand { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .nav-seal { width: 46px; height: 46px; border-radius: 50%; border: 2px solid var(--gold); object-fit: cover; background: #fff; box-shadow: 0 0 0 3px rgba(201,162,39,0.2), 0 4px 12px rgba(0,0,0,0.3); }
        .nav-name { font-family: 'Playfair Display', serif; font-size: 1.3rem; color: #fff; font-weight: 800; letter-spacing: 0.04em; }
        .nav-name span { color: var(--gold2); }
        .nav-badge { background: rgba(201,162,39,0.22); border: 1px solid rgba(201,162,39,0.5); color: var(--gold2); border-radius: 4px; padding: 4px 12px; font-size: 0.68rem; font-weight: 700; letter-spacing: 0.14em; text-transform: uppercase; font-family: 'Source Serif 4', serif; }
        .nav-back { color: rgba(255,255,255,0.5); font-size: 0.82rem; text-decoration: none; transition: color 0.2s; }
        .nav-back:hover { color: var(--gold2); }

        .page { flex: 1; display: flex; align-items: center; justify-content: center; padding: 40px 24px 64px; position: relative; z-index: 1; }

        .login-wrap { display: grid; grid-template-columns: 1fr 1fr; max-width: 880px; width: 100%; border-radius: 20px; overflow: hidden; box-shadow: 0 32px 80px rgba(107,26,42,0.22), 0 8px 24px rgba(107,26,42,0.12); border: 1px solid rgba(201,162,39,0.25); }

        .login-left { background: linear-gradient(160deg, #3D0A14 0%, var(--maroon) 45%, #4A1020 100%); padding: 52px 44px; display: flex; flex-direction: column; justify-content: space-between; position: relative; overflow: hidden; }
        .login-left::before { content: ''; position: absolute; inset: 14px; border: 1px solid rgba(201,162,39,0.22); border-radius: 6px; pointer-events: none; }
        .login-left::after  { content: ''; position: absolute; inset: 20px; border: 1px solid rgba(201,162,39,0.1); border-radius: 4px; pointer-events: none; }
        .glow  { position: absolute; top: -60px; right: -60px; width: 280px; height: 280px; background: radial-gradient(circle, rgba(201,162,39,0.18) 0%, transparent 65%); pointer-events: none; }
        .glow2 { position: absolute; bottom: -40px; left: -40px; width: 220px; height: 220px; background: radial-gradient(circle, rgba(201,162,39,0.1) 0%, transparent 65%); pointer-events: none; }

        .left-top { position: relative; z-index: 2; }
        .seal { width: 72px; height: 72px; border-radius: 50%; border: 2px solid rgba(201,162,39,0.6); object-fit: cover; background: rgba(255,255,255,0.1); box-shadow: 0 0 0 6px rgba(201,162,39,0.12), 0 8px 24px rgba(0,0,0,0.3); margin-bottom: 20px; }
        .left-badge { display: inline-block; background: rgba(201,162,39,0.18); border: 1px solid rgba(201,162,39,0.45); color: var(--gold2); border-radius: 4px; padding: 4px 14px; font-size: 0.65rem; font-family: 'Source Serif 4', serif; font-style: italic; letter-spacing: 0.12em; text-transform: uppercase; margin-bottom: 18px; }
        .left-title { font-family: 'Playfair Display', serif; font-size: 2rem; color: #fff; font-weight: 800; line-height: 1.15; margin-bottom: 14px; }
        .left-title em { color: var(--gold2); font-style: italic; }
        .left-sub { color: rgba(255,255,255,0.5); font-size: 0.83rem; line-height: 1.65; font-family: 'Source Serif 4', serif; font-style: italic; }

        .left-bottom { position: relative; z-index: 2; }
        .left-divider { height: 1px; background: linear-gradient(90deg, rgba(201,162,39,0.4), transparent); margin-bottom: 16px; }
        .left-note { font-size: 0.72rem; color: rgba(255,255,255,0.3); font-family: 'Source Serif 4', serif; font-style: italic; line-height: 1.6; }
        .left-note strong { color: rgba(255,255,255,0.5); font-style: normal; font-family: 'Source Sans 3', sans-serif; }

        .login-right { background: var(--card); padding: 52px 44px; display: flex; flex-direction: column; justify-content: center; }

        .right-label { font-size: 0.65rem; font-weight: 700; letter-spacing: 0.2em; text-transform: uppercase; color: var(--maroon3); font-family: 'Source Serif 4', serif; margin-bottom: 10px; }
        .right-title { font-family: 'Playfair Display', serif; font-size: 1.9rem; color: var(--ink); font-weight: 800; margin-bottom: 6px; }
        .right-sub { color: var(--muted); font-size: 0.82rem; font-style: italic; font-family: 'Source Serif 4', serif; margin-bottom: 28px; }
        .form-divider { height: 2px; background: linear-gradient(90deg, var(--gold), var(--gold2), transparent); border-radius: 2px; margin-bottom: 26px; width: 60px; }

        .error-box { background: rgba(107,26,42,0.07); border: 1px solid rgba(107,26,42,0.2); border-left: 3px solid var(--maroon2); color: var(--maroon); border-radius: 8px; padding: 11px 14px; font-size: 0.82rem; margin-bottom: 20px; display: flex; align-items: center; gap: 8px; }

        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 0.67rem; font-weight: 700; letter-spacing: 0.14em; text-transform: uppercase; color: var(--maroon2); margin-bottom: 8px; font-family: 'Source Serif 4', serif; }
        input[type=text], input[type=password] { width: 100%; padding: 12px 15px; background: var(--cream); border: 1.5px solid var(--border); border-radius: 8px; font-size: 0.91rem; font-family: 'Source Sans 3', sans-serif; color: var(--ink); outline: none; transition: border-color 0.2s, box-shadow 0.2s; }
        input:focus { border-color: var(--maroon2); box-shadow: 0 0 0 3px rgba(107,26,42,0.1); }
        input::placeholder { color: #B8A8A0; }

        .btn-login { width: 100%; padding: 13px; background: linear-gradient(135deg, #3D0A14 0%, var(--maroon) 50%, var(--maroon2) 100%); color: #fff; border: none; border-radius: 8px; font-family: 'Playfair Display', serif; font-size: 1rem; font-weight: 700; letter-spacing: 0.04em; cursor: pointer; transition: opacity 0.2s, box-shadow 0.2s; box-shadow: 0 4px 14px rgba(107,26,42,0.35); margin-top: 6px; }
        .btn-login:hover { opacity: 0.88; box-shadow: 0 6px 20px rgba(107,26,42,0.45); }

        .back-link { text-align: center; margin-top: 20px; font-size: 0.78rem; color: var(--muted); }
        .back-link a { color: var(--maroon2); font-weight: 600; text-decoration: none; }
        .back-link a:hover { color: var(--gold); }

        @media (max-width: 680px) {
            .login-wrap { grid-template-columns: 1fr; }
            .login-left { display: none; }
            nav { padding: 0 24px; }
        }
    </style>
</head>
<body>
<nav>
    <a href="index.php" class="nav-brand">
        <img src="basc-seal.png" alt="BASC" class="nav-seal" onerror="this.style.display='none'">
        <div class="nav-name">BASC<span>Merch</span></div>
    </a>
    <div style="display:flex;align-items:center;gap:14px;">
        <span class="nav-badge">Admin Portal</span>
        <a href="index.php" class="nav-back">← Student Login</a>
    </div>
</nav>

<div class="page">
    <div class="login-wrap">
        <div class="login-left">
            <div class="glow"></div><div class="glow2"></div>
            <div class="left-top">
                <img src="basc-seal.png" alt="BASC Seal" class="seal" onerror="this.style.display='none'">
                <div class="left-badge">Admin Access</div>
                <h1 class="left-title">BASCMerch<br><em>Admin</em><br>Panel</h1>
                <p class="left-sub">Manage products, monitor stock, and keep the BASC community gear-ready.</p>
            </div>
            <div class="left-bottom">
                <div class="left-divider"></div>
                <p class="left-note">
                    <strong>Authorized Personnel Only</strong><br>
                    This portal is restricted to Student Council administrators. Unauthorized access is strictly prohibited.
                </p>
            </div>
        </div>

        <div class="login-right">
            <div class="right-label">Restricted Access</div>
            <h2 class="right-title">Sign In</h2>
            <p class="right-sub">Enter your admin credentials to continue.</p>
            <div class="form-divider"></div>

            <?php if ($error): ?>
            <div class="error-box">⚠ <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="admin" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required autocomplete="username">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="••••••••••••" required autocomplete="current-password">
                </div>
                <button type="submit" class="btn-login">Sign In to Admin Panel →</button>
            </form>
            <p class="back-link"><a href="index.php">← Back to Student Portal</a></p>
        </div>
    </div>
</div>
</body>
</html>
