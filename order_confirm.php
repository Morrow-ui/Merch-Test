<?php
session_start();
if (!isset($_SESSION['last_order'])) {
    header('Location: shop.php');
    exit;
}
$o = $_SESSION['last_order'];
unset($_SESSION['last_order']); // clear after showing
$payLabels = ['student_council'=>'Pay at Student Council'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SchoolMerch — Order Confirmed!</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root { --bg: #F5F0E8; --card: #FDFAF5; --ink: #1A1209; --muted: #8A7D6B; --accent: #D4511A; --accent2: #1A5CD4; --border: #E0D8C8; --green: #2A7A4B; }
        body { background: url('your-background.jpg') center/cover fixed no-repeat; font-family: 'DM Sans', sans-serif; color: var(--ink); min-height: 100vh; }
        body::before { content: ''; position: fixed; inset: 0; background-image: linear-gradient(rgba(26,18,9,0.03) 1px, transparent 1px), linear-gradient(90deg, rgba(26,18,9,0.03) 1px, transparent 1px); background-size: 40px 40px; pointer-events: none; z-index: 0; opacity: 0.3; }

        nav { position: sticky; top: 0; background: rgba(245,240,232,0.92); backdrop-filter: blur(12px); border-bottom: 1px solid var(--border); z-index: 100; padding: 0 48px; display: flex; align-items: center; height: 64px; }
        .nav-brand { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .nav-icon { width: 36px; height: 36px; background: var(--ink); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1rem; }
        .nav-name { font-family: 'Bebas Neue', sans-serif; font-size: 1.4rem; color: var(--ink); letter-spacing: 0.05em; }
        .nav-name span { color: var(--accent); }

        .page { max-width: 720px; margin: 0 auto; padding: 48px 32px 80px; position: relative; z-index: 1; }

        .confetti-wrap { text-align: center; margin-bottom: 32px; }
        .confetti-icon { font-size: 4rem; display: block; animation: bounce 0.6s ease-out; }
        @keyframes bounce { 0%{transform:scale(0.5);opacity:0} 70%{transform:scale(1.15)} 100%{transform:scale(1);opacity:1} }

        .confirm-card { background: var(--card); border: 1px solid var(--border); border-radius: 20px; overflow: hidden; }
        .confirm-top { background: var(--green); padding: 32px 40px; text-align: center; position: relative; overflow: hidden; }
        .confirm-top::before { content: ''; position: absolute; inset: 0; background: repeating-linear-gradient(45deg, transparent, transparent 20px, rgba(255,255,255,0.04) 20px, rgba(255,255,255,0.04) 40px); }
        .confirm-top h1 { font-family: 'Bebas Neue', sans-serif; font-size: 2.2rem; color: #fff; letter-spacing: 0.05em; position: relative; }
        .confirm-top p { color: rgba(255,255,255,0.75); font-size: 0.9rem; margin-top: 6px; position: relative; }
        .order-num { display: inline-block; background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.3); color: #fff; border-radius: 99px; padding: 6px 20px; font-family: 'DM Mono', monospace; font-size: 0.9rem; letter-spacing: 0.1em; margin-top: 14px; position: relative; }

        .confirm-body { padding: 32px 40px; }
        .section-title { font-family: 'DM Mono', monospace; font-size: 0.65rem; letter-spacing: 0.2em; text-transform: uppercase; color: var(--muted); margin-bottom: 14px; }
        .detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 28px; }
        .detail-item { }
        .detail-label { font-size: 0.72rem; color: var(--muted); font-family: 'DM Mono', monospace; letter-spacing: 0.06em; margin-bottom: 3px; }
        .detail-value { font-weight: 600; font-size: 0.92rem; }

        .divider { height: 1px; background: var(--border); margin: 24px 0; }

        .items-list { display: flex; flex-direction: column; gap: 10px; margin-bottom: 24px; }
        .order-item { display: flex; align-items: center; gap: 14px; padding: 12px 16px; background: var(--bg); border-radius: 10px; border: 1px solid var(--border); }
        .order-item-img { width: 48px; height: 48px; background: var(--card); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; flex-shrink: 0; border: 1px solid var(--border); }
        .order-item-info { flex: 1; }
        .order-item-name { font-weight: 600; font-size: 0.9rem; }
        .order-item-meta { font-size: 0.75rem; color: var(--muted); font-family: 'DM Mono', monospace; margin-top: 2px; }
        .order-item-price { font-family: 'DM Mono', monospace; font-weight: 500; font-size: 0.9rem; }

        .total-final { display: flex; justify-content: space-between; align-items: center; padding: 16px 20px; background: var(--ink); border-radius: 10px; margin-bottom: 24px; }
        .total-final .label { color: rgba(255,255,255,0.6); font-size: 0.88rem; }
        .total-final .amount { font-family: 'Bebas Neue', sans-serif; font-size: 1.8rem; color: var(--accent); }

        .payment-banner { background: rgba(26,92,212,0.08); border: 1px solid rgba(26,92,212,0.2); border-radius: 10px; padding: 16px 20px; margin-bottom: 24px; }
        .payment-banner h4 { font-size: 0.9rem; font-weight: 600; color: var(--accent2); margin-bottom: 6px; }
        .payment-banner p { font-size: 0.82rem; color: var(--muted); line-height: 1.6; }

        .pickup-banner { background: rgba(42,122,75,0.08); border: 1px solid rgba(42,122,75,0.2); border-radius: 10px; padding: 16px 20px; margin-bottom: 28px; }
        .pickup-banner h4 { font-size: 0.9rem; font-weight: 600; color: var(--green); margin-bottom: 6px; }
        .pickup-banner p { font-size: 0.82rem; color: var(--muted); line-height: 1.6; }

        .actions { display: flex; gap: 12px; }
        .btn-shop { flex: 1; padding: 14px; background: var(--ink); color: #fff; border: none; border-radius: 10px; font-family: 'Bebas Neue', sans-serif; font-size: 1.05rem; letter-spacing: 0.08em; cursor: pointer; text-align: center; text-decoration: none; display: flex; align-items: center; justify-content: center; transition: background 0.2s; }
        .btn-shop:hover { background: var(--accent); }
        .btn-print { padding: 14px 20px; background: transparent; color: var(--ink); border: 1.5px solid var(--border); border-radius: 10px; font-family: 'DM Sans', sans-serif; font-size: 0.9rem; font-weight: 600; cursor: pointer; transition: all 0.2s; }
        .btn-print:hover { border-color: var(--ink); }

        @media print { nav, .actions { display: none; } body::before { display: none; } }
    </style>
</head>
<body>
<nav>
    <a href="shop.php" class="nav-brand">
        <div class="nav-icon">🎓</div>
        <div class="nav-name">School<span>Merch</span></div>
    </a>
</nav>

<div class="page">
    <div class="confetti-wrap">
        <span class="confetti-icon">🎉</span>
    </div>

    <div class="confirm-card">
        <div class="confirm-top">
            <h1>Order Confirmed!</h1>
            <p>Thank you, <?= htmlspecialchars($o['fname']) ?>! Your order has been received.</p>
            <div class="order-num"><?= $o['order_num'] ?></div>
        </div>

        <div class="confirm-body">
            <div class="section-title">Order Details</div>
            <div class="detail-grid">
                <div class="detail-item"><div class="detail-label">Full Name</div><div class="detail-value"><?= htmlspecialchars($o['fname'] . ' ' . $o['lname']) ?></div></div>
                <div class="detail-item"><div class="detail-label">Student ID</div><div class="detail-value"><?= htmlspecialchars($o['student_id']) ?></div></div>
                <div class="detail-item"><div class="detail-label">Email</div><div class="detail-value"><?= htmlspecialchars($o['email']) ?></div></div>
                <div class="detail-item"><div class="detail-label">Course</div><div class="detail-value"><?= htmlspecialchars($o['course']) . ($o['year'] ? ' · ' . $o['year'] : '') ?></div></div>
                <div class="detail-item"><div class="detail-label">Order Date</div><div class="detail-value"><?= $o['date'] ?></div></div>
                <div class="detail-item"><div class="detail-label">Payment Method</div><div class="detail-value"><?= $payLabels[$o['payment']] ?? $o['payment'] ?></div></div>
            </div>

            <div class="divider"></div>
            <div class="section-title">Items Ordered</div>
            <div class="items-list">
                <?php foreach ($o['cart'] as $item): ?>
                <div class="order-item">
                    <div class="order-item-img"><?= $item['emoji'] ?></div>
                    <div class="order-item-info">
                        <div class="order-item-name"><?= htmlspecialchars($item['name']) ?></div>
                        <div class="order-item-meta">Size: <?= $item['size'] ?> · Qty: <?= $item['qty'] ?></div>
                    </div>
                    <div class="order-item-price">₱<?= number_format($item['price'] * $item['qty']) ?></div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="total-final">
                <span class="label">Total Amount Due</span>
                <span class="amount">₱<?= number_format($o['total']) ?></span>
            </div>

            <div class="payment-banner" style="background:rgba(42,122,75,0.08);border-color:rgba(42,122,75,0.2);">
                <h4 style="color:var(--green);">🏫 Pay at Student Council</h4>
                <p>Bring exact cash (₱<?= number_format($o['total']) ?>) when you claim your order at the <strong>Student Council Office</strong>. Prepare your Student ID for verification. Reference: <strong><?= $o['order_num'] ?></strong></p>
            </div>

            <div class="pickup-banner">
                <h4>📍 Pickup Information</h4>
                <p><strong>Schedule:</strong> <?= htmlspecialchars($o['pickup']) ?><br>
                <strong>Location:</strong> Student Council Office, Building A — Ground Floor<br>
                <strong>Bring:</strong> Your Student ID and this Order Number: <strong><?= $o['order_num'] ?></strong><?= $o['notes'] ? '<br><strong>Your note:</strong> ' . htmlspecialchars($o['notes']) : '' ?></p>
            </div>

            <div class="actions">
                <a href="shop.php" class="btn-shop">← Continue Shopping</a>
                <button class="btn-print" onclick="window.print()">🖨 Print Receipt</button>
            </div>
        </div>
    </div>
</div>
</body>
</html>
