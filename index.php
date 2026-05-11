<?php
session_start();

$error = '';

$valid_email    = 'student@basc.edu.ph';
$valid_password = 'password123';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } elseif ($email !== $valid_email || $password !== $valid_password) {
        $error = 'Invalid email or password.';
    } else {
        $_SESSION['user'] = $email;
        header('Location: shop.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BASCMerch — Student Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,800;1,700&family=Source+Sans+3:wght@300;400;500;600&family=Source+Serif+4:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --maroon:  #6B1A2A; --maroon2: #8B2535; --maroon3: #A93048;
            --gold:    #C9A227; --gold2:   #E9C46A; --gold3:   #F4D58D;
            --cream:   #FAF5ED; --parch:   #F2EAD8; --card:    #FDFAF5;
            --ink:     #1A0A0F; --muted:   #7A5560; --border:  #DDD0C8;
        }

        html, body { height: 100%; }
        body {
            font-family: 'Source Sans 3', sans-serif;
            color: var(--ink);
            background: url('images\Background.png.jpg') center/cover fixed no-repeat;
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 100vh;
            height: 100vh;
            overflow: hidden;
        }

        /* Same diagonal stripe as shop.php */
        body::before {
            content: '';
            position: fixed; inset: 0;
            background-image: repeating-linear-gradient(
                45deg,
                rgba(107,26,42,0.025) 0px,
                rgba(107,26,42,0.025) 1px,
                transparent 1px,
                transparent 12px
            );
            pointer-events: none; z-index: 0; opacity: 0.4;
        }

        /* ── LEFT PANEL ── */
        .left {
            background:
                radial-gradient(ellipse at 20% 10%, rgba(169,48,72,0.45) 0%, transparent 50%),
                radial-gradient(ellipse at 85% 88%, rgba(201,162,39,0.18) 0%, transparent 45%),
                linear-gradient(160deg, #3D0A14 0%, var(--maroon) 50%, #4A1020 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 52px 56px;
            position: relative;
            overflow: hidden;
        }

        /* Double gold border inset — same as shop hero */
        .left::before {
            content: '';
            position: absolute; inset: 16px;
            border: 1px solid rgba(201,162,39,0.28);
            border-radius: 4px; pointer-events: none; z-index: 2;
        }
        .left::after {
            content: '';
            position: absolute; inset: 22px;
            border: 1px solid rgba(201,162,39,0.12);
            border-radius: 2px; pointer-events: none; z-index: 2;
        }

        /* Corner ornaments */
        .corner { position: absolute; width: 44px; height: 44px; z-index: 3; }
        .corner svg { width: 100%; height: 100%; }
        .c-tl { top: 10px; left: 10px; }
        .c-tr { top: 10px; right: 10px; transform: scaleX(-1); }
        .c-bl { bottom: 10px; left: 10px; transform: scaleY(-1); }
        .c-br { bottom: 10px; right: 10px; transform: scale(-1,-1); }

        /* Radial glows */
        .glow  { position: absolute; top: -80px; right: -80px; width: 340px; height: 340px; background: radial-gradient(circle, rgba(201,162,39,0.14) 0%, transparent 65%); pointer-events: none; z-index: 1; }
        .glow2 { position: absolute; bottom: -60px; left: -60px; width: 280px; height: 280px; background: radial-gradient(circle, rgba(201,162,39,0.09) 0%, transparent 65%); pointer-events: none; z-index: 1; }

        /* Decorative hills at bottom */
        .hills { position: absolute; bottom: 0; left: 0; right: 0; height: 180px; opacity: 0.18; z-index: 1; }

        .left-top    { position: relative; z-index: 3; animation: fadeUp 0.7s ease both; }
        .left-mid    { position: relative; z-index: 3; animation: fadeUp 0.7s 0.12s ease both; }
        .left-bottom { position: relative; z-index: 3; animation: fadeUp 0.7s 0.22s ease both; }

        .school-seal {
            width: 88px; height: 88px; border-radius: 50%;
            border: 2px solid rgba(201,162,39,0.6);
            box-shadow: 0 0 0 6px rgba(201,162,39,0.1), 0 8px 32px rgba(0,0,0,0.45);
            margin-bottom: 20px; display: block; object-fit: cover;
            background: rgba(255,255,255,0.08);
        }

        .school-label {
            font-family: 'Source Serif 4', serif;
            font-size: 0.67rem; font-style: italic;
            color: var(--gold2); letter-spacing: 0.22em;
            text-transform: uppercase; margin-bottom: 12px;
            display: flex; align-items: center; gap: 10px;
        }
        .school-label::after {
            content: ''; flex: 1; height: 1px;
            background: linear-gradient(to right, rgba(201,162,39,0.45), transparent);
        }

        .school-name {
            font-family: 'Playfair Display', serif;
            font-size: clamp(1.5rem, 2.3vw, 2.1rem);
            color: #fff; line-height: 1.18; font-weight: 800; letter-spacing: -0.01em;
        }
        .school-name .gold { color: var(--gold2); font-style: italic; }

        .school-tagline {
            margin-top: 14px; font-size: 0.79rem;
            color: rgba(255,255,255,0.4); line-height: 1.72;
            max-width: 310px; font-style: italic;
            font-family: 'Source Serif 4', serif;
        }

        /* Feature list */
        .feature-list { display: flex; flex-direction: column; gap: 14px; margin-bottom: 26px; }
        .feature-item { display: flex; align-items: flex-start; gap: 13px; }
        .feature-icon {
            width: 34px; height: 34px; border-radius: 7px;
            background: rgba(201,162,39,0.14); border: 1px solid rgba(201,162,39,0.3);
            display: flex; align-items: center; justify-content: center;
            font-size: 0.95rem; flex-shrink: 0;
        }
        .feature-text strong { display: block; color: #fff; font-size: 0.86rem; font-weight: 600; margin-bottom: 2px; }
        .feature-text span   { font-size: 0.74rem; color: rgba(255,255,255,0.38); }

        /* Institute tags */
        .institutes-row { display: flex; flex-wrap: wrap; gap: 6px; }
        .inst-tag {
            background: rgba(255,255,255,0.055); border: 1px solid rgba(255,255,255,0.1);
            color: rgba(255,255,255,0.5); padding: 5px 11px;
            border-radius: 3px; font-size: 0.67rem; font-weight: 500; letter-spacing: 0.03em;
        }
        .inst-tag.gold {
            background: rgba(201,162,39,0.15); border-color: rgba(201,162,39,0.35);
            color: var(--gold2);
        }

        .est-badge {
            display: inline-flex; align-items: center; gap: 10px;
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem; color: rgba(255,255,255,0.1); font-weight: 700;
        }
        .est-badge::before, .est-badge::after { content: '★'; color: var(--gold); font-size: 0.75rem; opacity: 0.7; }

        /* ── RIGHT PANEL ── */
        .right {
            background: var(--cream);
            display: flex; align-items: center; justify-content: center;
            padding: 44px 52px;
            position: relative; overflow-y: auto;
        }
        /* Subtle warm glow top-right */
        .right::before {
            content: '';
            position: absolute; top: -60px; right: -60px;
            width: 260px; height: 260px;
            background: radial-gradient(circle, rgba(201,162,39,0.07) 0%, transparent 65%);
            pointer-events: none;
        }

        .login-box {
            width: 100%; max-width: 390px;
            position: relative; z-index: 1;
            animation: fadeUp 0.65s 0.08s ease both;
        }

        /* Seal header row */
        .login-top-seal {
            display: flex; align-items: center; gap: 12px;
            margin-bottom: 26px; padding-bottom: 20px;
            border-bottom: 1px solid var(--border);
        }
        .login-seal-img {
            width: 46px; height: 46px; border-radius: 50%;
            border: 2px solid var(--gold); object-fit: cover;
            box-shadow: 0 0 0 3px rgba(201,162,39,0.15);
        }
        .login-seal-text .abbr {
            font-family: 'Playfair Display', serif; font-weight: 800;
            font-size: 1rem; color: var(--maroon); letter-spacing: 0.08em;
        }
        .login-seal-text .full { font-size: 0.68rem; color: var(--muted); margin-top: 1px; }

        /* Heading */
        .login-header { margin-bottom: 22px; }
        .login-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.85rem; font-weight: 800;
            color: var(--ink); line-height: 1.2;
        }
        .login-header h2 span { color: var(--maroon); font-style: italic; }
        .login-header p { color: var(--muted); font-size: 0.84rem; margin-top: 6px; line-height: 1.6; }

        /* Gold divider accent */
        .form-divider {
            height: 2px;
            background: linear-gradient(90deg, var(--gold), var(--gold2), transparent);
            border-radius: 2px; margin-bottom: 22px; width: 60px;
        }

        /* Demo credentials box */
        .demo-box {
            background: rgba(107,26,42,0.05);
            border: 1px solid rgba(107,26,42,0.13);
            border-left: 3px solid var(--maroon2);
            border-radius: 8px; padding: 12px 15px;
            font-size: 0.75rem; margin-bottom: 20px;
            color: var(--muted); font-family: 'Source Serif 4', serif;
            font-style: italic; line-height: 1.9;
        }
        .demo-box strong {
            color: var(--maroon); font-style: normal;
            font-family: 'Source Sans 3', sans-serif;
            font-size: 0.67rem; letter-spacing: 0.1em;
            text-transform: uppercase; display: block; margin-bottom: 3px;
        }

        /* Error box */
        .error-box {
            background: rgba(107,26,42,0.07);
            border: 1px solid rgba(107,26,42,0.2);
            border-left: 3px solid var(--maroon2);
            color: var(--maroon); border-radius: 8px;
            padding: 11px 14px; font-size: 0.82rem;
            margin-bottom: 16px; display: flex; align-items: center; gap: 8px;
        }

        /* Form */
        .form-group { margin-bottom: 17px; }
        .form-group label {
            display: block; font-size: 0.67rem; font-weight: 700;
            letter-spacing: 0.14em; text-transform: uppercase;
            color: var(--maroon2); margin-bottom: 7px;
            font-family: 'Source Serif 4', serif;
        }
        .form-group input {
            width: 100%; padding: 12px 15px; background: var(--card);
            border: 1.5px solid var(--border); border-radius: 8px;
            font-size: 0.91rem; font-family: 'Source Sans 3', sans-serif;
            color: var(--ink); transition: border-color 0.2s, box-shadow 0.2s; outline: none;
        }
        .form-group input:focus { border-color: var(--maroon2); box-shadow: 0 0 0 3px rgba(107,26,42,0.1); }
        .form-group input::placeholder { color: #B8A8A0; }

        .form-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .remember { display: flex; align-items: center; gap: 7px; font-size: 0.8rem; color: var(--muted); cursor: pointer; }
        .remember input[type=checkbox] { accent-color: var(--maroon2); width: 14px; height: 14px; }
        .forgot { font-size: 0.8rem; color: var(--maroon2); text-decoration: none; font-weight: 600; transition: color 0.2s; }
        .forgot:hover { color: var(--gold); }

        /* Submit button — maroon gradient matching shop CTA */
        .btn-login {
            width: 100%; padding: 13px;
            background: linear-gradient(135deg, #3D0A14 0%, var(--maroon) 50%, var(--maroon2) 100%);
            color: #fff; border: none; border-radius: 8px;
            font-family: 'Playfair Display', serif;
            font-size: 1rem; font-weight: 700; letter-spacing: 0.04em;
            cursor: pointer; transition: opacity 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 14px rgba(107,26,42,0.35);
        }
        .btn-login:hover { opacity: 0.88; box-shadow: 0 6px 20px rgba(107,26,42,0.45); }

        /* Or divider */
        .divider-or {
            display: flex; align-items: center; gap: 12px;
            margin: 18px 0; color: var(--muted); font-size: 0.74rem; letter-spacing: 0.1em;
        }
        .divider-or::before, .divider-or::after { content: ''; flex: 1; height: 1px; background: var(--border); }

        /* Guest button */
        .btn-guest {
            width: 100%; padding: 11px; background: transparent;
            color: var(--maroon); border: 1.5px solid var(--border);
            border-radius: 8px; font-family: 'Source Sans 3', sans-serif;
            font-size: 0.87rem; font-weight: 600; cursor: pointer;
            transition: all 0.2s; text-align: center; text-decoration: none; display: block;
        }
        .btn-guest:hover { border-color: var(--maroon2); background: rgba(107,26,42,0.05); }

        .footer-note { text-align: center; margin-top: 20px; font-size: 0.75rem; color: var(--muted); line-height: 1.6; }
        .footer-note a { color: var(--maroon2); font-weight: 600; text-decoration: none; }
        .footer-note a:hover { color: var(--gold); }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @media (max-height: 680px) { .right { align-items: flex-start; padding-top: 28px; } }
        @media (max-width: 680px) {
            body { grid-template-columns: 1fr; overflow-y: auto; height: auto; }
            .left { display: none; }
            .right { padding: 40px 28px 60px; }
        }
    </style>
</head>
<body>

<!-- ══ LEFT PANEL ══ -->
<div class="left">
    <div class="glow"></div>
    <div class="glow2"></div>

    <!-- Corner ornaments -->
    <div class="corner c-tl"><svg viewBox="0 0 44 44" fill="none"><path d="M4 40 L4 4 L40 4" stroke="rgba(201,162,39,0.55)" stroke-width="1.5"/><circle cx="4" cy="4" r="3" fill="rgba(201,162,39,0.65)"/></svg></div>
    <div class="corner c-tr"><svg viewBox="0 0 44 44" fill="none"><path d="M4 40 L4 4 L40 4" stroke="rgba(201,162,39,0.55)" stroke-width="1.5"/><circle cx="4" cy="4" r="3" fill="rgba(201,162,39,0.65)"/></svg></div>
    <div class="corner c-bl"><svg viewBox="0 0 44 44" fill="none"><path d="M4 40 L4 4 L40 4" stroke="rgba(201,162,39,0.55)" stroke-width="1.5"/><circle cx="4" cy="4" r="3" fill="rgba(201,162,39,0.65)"/></svg></div>
    <div class="corner c-br"><svg viewBox="0 0 44 44" fill="none"><path d="M4 40 L4 4 L40 4" stroke="rgba(201,162,39,0.55)" stroke-width="1.5"/><circle cx="4" cy="4" r="3" fill="rgba(201,162,39,0.65)"/></svg></div>

    <!-- Decorative hills -->
    <svg class="hills" viewBox="0 0 800 180" preserveAspectRatio="none">
        <path d="M0 140 Q100 95 210 118 Q320 142 430 100 Q540 58 670 98 Q745 128 800 82 L800 180 L0 180Z" fill="rgba(169,48,72,0.5)"/>
        <path d="M0 165 Q140 130 280 148 Q410 165 545 122 Q660 85 800 115 L800 180 L0 180Z" fill="rgba(61,10,20,0.85)"/>
        <ellipse cx="680" cy="92" rx="5" ry="5" fill="rgba(201,162,39,0.55)"/>
        <ellipse cx="130" cy="118" rx="4" ry="4" fill="rgba(201,162,39,0.45)"/>
        <ellipse cx="420" cy="98" rx="4" ry="4" fill="rgba(201,162,39,0.4)"/>
    </svg>

    <div class="left-top">
        <img src="basc-seal.png" alt="BASC Seal" class="school-seal" onerror="this.style.cssText='display:none';">
        <div class="school-label">Official Student Store</div>
        <h1 class="school-name">
            Bulacan Agricultural<br>
            State <span class="gold">College</span>
        </h1>
        <p class="school-tagline">
            "In the Service of God, Community, and Country" —<br>
            Proudly serving BASC students since 1952.
        </p>
    </div>

    <div class="left-mid">
        <div class="feature-list">
            <div class="feature-item">
                <div class="feature-icon">🎓</div>
                <div class="feature-text">
                    <strong>Official Merchandise</strong>
                    <span>Authentic BASC uniforms, insti shirts &amp; more</span>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🏫</div>
                <div class="feature-text">
                    <strong>All Colleges &amp; Institutes</strong>
                    <span>Shop by your department for the right gear</span>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">📦</div>
                <div class="feature-text">
                    <strong>Easy Campus Pickup</strong>
                    <span>Order online, claim at the Student Council Office</span>
                </div>
            </div>
        </div>
        <div class="institutes-row">
            <span class="inst-tag gold">Col. of Agriculture</span>
            <span class="inst-tag">Col. of Management</span>
            <span class="inst-tag">Col. of Education</span>
            <span class="inst-tag">Col. of Eng. &amp; Tech.</span>
            <span class="inst-tag gold">Inst. of Arts &amp; Sciences</span>
            <span class="inst-tag">Inst. of Vet. Medicine</span>
            <span class="inst-tag">Inst. of Computer Studies</span>
        </div>
    </div>

    <div class="left-bottom">
        <span class="est-badge">EST. 1952</span>
    </div>
</div>


<!-- ══ RIGHT PANEL ══ -->
<div class="right">
    <div class="login-box">

        <div class="login-top-seal">
            <img src="basc-seal.png" alt="BASC" class="login-seal-img" onerror="this.style.display='none'">
            <div class="login-seal-text">
                <div class="abbr">BASCMerch</div>
                <div class="full">Bulacan Agricultural State College</div>
            </div>
        </div>

        <div class="login-header">
            <h2>Student <span>Portal</span></h2>
            <p>Sign in with your BASC email to access the official merchandise store.</p>
        </div>

        <div class="form-divider"></div>

        <div class="demo-box">
            <strong>Demo Credentials</strong>
            📧 &nbsp;student@basc.edu.ph<br>
            🔑 &nbsp;password123
        </div>

        <?php if ($error): ?>
        <div class="error-box">⚠ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="index.php">
            <div class="form-group">
                <label>Student Email</label>
                <input type="email" name="email" placeholder="yourname@basc.edu.ph"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required autocomplete="email">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required autocomplete="current-password">
            </div>
            <div class="form-row">
                <label class="remember">
                    <input type="checkbox" name="remember"> Remember me
                </label>
                <a href="#" class="forgot">Forgot password?</a>
            </div>
            <button type="submit" class="btn-login">Sign In to Portal →</button>
        </form>

        <div class="divider-or">or</div>
        <a href="shop.php" class="btn-guest">🛍 Browse as Guest</a>

        <p class="footer-note">
            New student? <a href="#">Create an account</a><br>
            <span style="font-size:0.7rem;opacity:0.65;margin-top:5px;display:block;">
                © <?php echo date('Y'); ?> Bulacan Agricultural State College · All rights reserved.
            </span>
        </p>
    </div>
</div>

</body>
</html>
