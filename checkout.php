<?php
session_start();
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: shop.php');
    exit;
}

$cart  = $_SESSION['cart'];
$total = array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $cart));
$count = array_sum(array_column($cart, 'qty'));
$user  = $_SESSION['user'] ?? null;

// Handle order submission
$success = false;
$orderNum = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = [];
    $fname   = trim($_POST['fname'] ?? '');
    $lname   = trim($_POST['lname'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $student_id = trim($_POST['student_id'] ?? '');
    $course  = trim($_POST['course'] ?? '');
    $year    = trim($_POST['year'] ?? '');
    $payment = trim($_POST['payment'] ?? '');
    $pickup  = trim($_POST['pickup'] ?? '');
    $notes   = trim($_POST['notes'] ?? '');

    if (!$fname || !$lname) $errors[] = 'Full name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if (!$student_id) $errors[] = 'Student ID is required.';
    if (!$course) $errors[] = 'Institute / College is required.';
    if (!$payment) $payment = 'student_council'; // default
    if (!$pickup) $errors[] = 'Please select a pickup schedule.';

    if (empty($errors)) {
        $orderNum = 'SM-' . strtoupper(substr(md5(uniqid()), 0, 6));
        $orderData = [
            'order_num'   => $orderNum,
            'fname'       => $fname,
            'lname'       => $lname,
            'email'       => $email,
            'student_id'  => $student_id,
            'course'      => $course,
            'year'        => $year,
            'payment'     => $payment,
            'pickup'      => $pickup,
            'notes'       => $notes,
            'cart'        => $cart,
            'total'       => $total,
            'date'        => date('F j, Y'),
            'status'      => 'pending',
            'received_at' => date('Y-m-d H:i:s'),
        ];
        // Store for confirmation page
        $_SESSION['last_order'] = $orderData;
        // Save to orders.json for admin panel
        $ordersFile = __DIR__ . '/orders.json';
        $allOrders  = [];
        if (file_exists($ordersFile)) {
            $decoded = json_decode(file_get_contents($ordersFile), true);
            if (is_array($decoded)) $allOrders = $decoded;
        }
        $allOrders[] = $orderData;
        file_put_contents($ordersFile, json_encode(array_values($allOrders), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        $_SESSION['cart'] = [];
        header('Location: order_confirm.php');
        exit;
    }
}

$courses = ['College of Agriculture','College of Management','College of Education','College of Engineering and Technology','Institute of Arts and Sciences','Institute of Veterinary Medicine','Institute of Computer Studies'];
$years   = ['1st Year','2nd Year','3rd Year','4th Year','5th Year','Alumni'];
$pickups = ['Monday 8:00 AM – 12:00 PM','Monday 1:00 PM – 5:00 PM','Wednesday 8:00 AM – 12:00 PM','Wednesday 1:00 PM – 5:00 PM','Friday 8:00 AM – 12:00 PM','Friday 1:00 PM – 5:00 PM'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SchoolMerch — Checkout</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root { --bg: #F5F0E8; --card: #FDFAF5; --ink: #1A1209; --muted: #8A7D6B; --accent: #D4511A; --accent2: #1A5CD4; --border: #E0D8C8; --green: #2A7A4B; }
        body { background-image: url('bg.jpg'); background-size: cover; background-position: center; background-attachment: fixed; background-repeat: no-repeat; font-family: 'DM Sans', sans-serif; color: var(--ink); min-height: 100vh; }
        body::before { content: ''; position: fixed; inset: 0; background: rgba(0,0,0,0.5); pointer-events: none; z-index: 0; }

        nav { position: sticky; top: 0; background: rgba(245,240,232,0.92); backdrop-filter: blur(12px); border-bottom: 1px solid var(--border); z-index: 100; padding: 0 48px; display: flex; align-items: center; justify-content: space-between; height: 64px; }
        .nav-brand { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .nav-icon { width: 36px; height: 36px; background: var(--ink); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1rem; }
        .nav-name { font-family: 'Bebas Neue', sans-serif; font-size: 1.4rem; color: var(--ink); letter-spacing: 0.05em; }
        .nav-name span { color: var(--accent); }
        .nav-back { display: flex; align-items: center; gap: 8px; text-decoration: none; color: var(--muted); font-size: 0.88rem; font-weight: 500; transition: color 0.2s; }
        .nav-back:hover { color: var(--ink); }

        .breadcrumb { padding: 20px 48px 0; font-size: 0.78rem; color: var(--muted); font-family: 'DM Mono', monospace; display: flex; align-items: center; gap: 8px; position: relative; z-index: 1; }
        .breadcrumb a { color: var(--muted); text-decoration: none; } .breadcrumb a:hover { color: var(--accent); }
        .breadcrumb .sep { opacity: 0.4; }
        .breadcrumb .current { color: var(--ink); font-weight: 500; }

        .page-wrap { max-width: 1100px; margin: 0 auto; padding: 32px 48px 64px; position: relative; z-index: 1; }
        .page-title { font-family: 'Bebas Neue', sans-serif; font-size: 2.4rem; letter-spacing: 0.03em; margin-bottom: 8px; }
        .page-sub { color: var(--muted); font-size: 0.88rem; margin-bottom: 32px; }

        .checkout-grid { display: grid; grid-template-columns: 1fr 380px; gap: 32px; align-items: start; }

        /* FORM */
        .form-card { background: var(--card); border: 1px solid var(--border); border-radius: 16px; overflow: hidden; }
        .form-section { padding: 28px 32px; border-bottom: 1px solid var(--border); }
        .form-section:last-child { border-bottom: none; }
        .form-section-title { font-family: 'Bebas Neue', sans-serif; font-size: 1.2rem; letter-spacing: 0.05em; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        .form-section-title .step-badge { width: 28px; height: 28px; background: var(--accent); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; font-weight: 700; flex-shrink: 0; font-family: 'DM Sans', sans-serif; }

        .form-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-group { margin-bottom: 16px; }
        .form-group:last-child { margin-bottom: 0; }
        label { display: block; font-size: 0.72rem; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; color: var(--muted); margin-bottom: 7px; font-family: 'DM Mono', monospace; }
        input[type=text], input[type=email], select, textarea { width: 100%; padding: 12px 14px; background: var(--bg); border: 1.5px solid var(--border); border-radius: 10px; font-size: 0.9rem; font-family: 'DM Sans', sans-serif; color: var(--ink); transition: border-color 0.2s, box-shadow 0.2s; outline: none; }
        input[type=text]:focus, input[type=email]:focus, select:focus, textarea:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(212,81,26,0.1); }
        textarea { resize: vertical; min-height: 80px; }
        select { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%238A7D6B' d='M6 8L1 3h10z'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 14px center; }

        .payment-options { display: flex; flex-direction: column; gap: 10px; }
        .payment-opt { display: flex; align-items: center; gap: 14px; padding: 14px 16px; border: 1.5px solid var(--border); border-radius: 10px; cursor: pointer; transition: all 0.2s; background: var(--bg); }
        .payment-opt:has(input:checked) { border-color: var(--accent); background: rgba(212,81,26,0.05); }
        .payment-opt input[type=radio] { accent-color: var(--accent); width: 16px; height: 16px; flex-shrink: 0; }
        .payment-opt-icon { font-size: 1.4rem; }
        .payment-opt-info { flex: 1; }
        .payment-opt-name { font-weight: 600; font-size: 0.9rem; }
        .payment-opt-desc { font-size: 0.78rem; color: var(--muted); margin-top: 2px; }

        .pickup-options { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .pickup-opt { display: flex; align-items: flex-start; gap: 10px; padding: 12px 14px; border: 1.5px solid var(--border); border-radius: 10px; cursor: pointer; transition: all 0.2s; background: var(--bg); }
        .pickup-opt:has(input:checked) { border-color: var(--accent2); background: rgba(26,92,212,0.05); }
        .pickup-opt input[type=radio] { accent-color: var(--accent2); width: 14px; height: 14px; flex-shrink: 0; margin-top: 3px; }
        .pickup-opt-text { font-size: 0.82rem; font-weight: 500; }

        .error-list { background: rgba(212,81,26,0.08); border: 1px solid rgba(212,81,26,0.25); border-radius: 10px; padding: 14px 18px; margin-bottom: 24px; }
        .error-list p { font-size: 0.84rem; color: var(--accent); display: flex; align-items: center; gap: 6px; margin-bottom: 4px; }
        .error-list p:last-child { margin-bottom: 0; }

        /* SUMMARY */
        .summary-card { background: var(--card); border: 1px solid var(--border); border-radius: 16px; overflow: hidden; position: sticky; top: 80px; }
        .summary-header { padding: 20px 24px; border-bottom: 1px solid var(--border); background: var(--ink); }
        .summary-header h3 { font-family: 'Bebas Neue', sans-serif; font-size: 1.3rem; color: #fff; letter-spacing: 0.05em; }
        .summary-header p { color: rgba(255,255,255,0.45); font-size: 0.78rem; font-family: 'DM Mono', monospace; margin-top: 2px; }
        .summary-items { padding: 16px 24px; max-height: 320px; overflow-y: auto; }
        .s-item { display: flex; align-items: center; gap: 12px; padding: 10px 0; border-bottom: 1px solid var(--border); }
        .s-item:last-child { border-bottom: none; }
        .s-item-img { width: 48px; height: 48px; background: var(--bg); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; border: 1px solid var(--border); flex-shrink: 0; }
        .s-item-info { flex: 1; min-width: 0; }
        .s-item-name { font-weight: 600; font-size: 0.84rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .s-item-meta { font-size: 0.72rem; color: var(--muted); font-family: 'DM Mono', monospace; margin-top: 2px; }
        .s-item-price { font-family: 'DM Mono', monospace; font-size: 0.9rem; font-weight: 500; flex-shrink: 0; }
        .summary-totals { padding: 16px 24px; border-top: 1px solid var(--border); }
        .total-row { display: flex; justify-content: space-between; align-items: center; font-size: 0.85rem; color: var(--muted); margin-bottom: 8px; }
        .total-row.grand { font-size: 1rem; font-weight: 700; color: var(--ink); margin-bottom: 0; margin-top: 12px; padding-top: 12px; border-top: 1px solid var(--border); }
        .total-row.grand .amount { font-family: 'Bebas Neue', sans-serif; font-size: 1.6rem; color: var(--accent); }

        .btn-place { display: block; width: 100%; margin: 16px 24px 24px; width: calc(100% - 48px); padding: 15px; background: var(--ink); color: #fff; border: none; border-radius: 12px; font-family: 'Bebas Neue', sans-serif; font-size: 1.15rem; letter-spacing: 0.1em; cursor: pointer; transition: background 0.2s; text-align: center; }
        .btn-place:hover { background: var(--accent); }
        .secure-note { text-align: center; font-size: 0.72rem; color: var(--muted); padding: 0 24px 20px; display: flex; align-items: center; justify-content: center; gap: 6px; }
    </style>
</head>
<body>
<nav>
    <a href="shop.php" class="nav-brand">
        <div class="nav-icon">🎓</div>
        <div class="nav-name">School<span>Merch</span></div>
    </a>
    <a href="shop.php" class="nav-back">← Back to Shop</a>
</nav>

<div class="breadcrumb">
    <a href="shop.php">Shop</a><span class="sep">›</span>
    <span class="current">Checkout</span>
</div>

<div class="page-wrap">
    <h1 class="page-title">Checkout</h1>
    <p class="page-sub"><?= $count ?> item<?= $count !== 1 ? 's' : '' ?> · Total ₱<?= number_format($total) ?></p>

    <?php if (!empty($errors)): ?>
    <div class="error-list">
        <?php foreach ($errors as $e): ?>
        <p>⚠ <?= htmlspecialchars($e) ?></p>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="checkout.php">
    <div class="checkout-grid">
        <!-- LEFT: FORM -->
        <div>
            <div class="form-card">
                <!-- STUDENT INFO -->
                <div class="form-section">
                    <div class="form-section-title"><span class="step-badge">1</span> Student Information</div>
                    <div class="form-row-2">
                        <div class="form-group">
                            <label>First Name</label>
                            <input type="text" name="fname" placeholder="Juan" value="<?= htmlspecialchars($_POST['fname'] ?? '') ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Last Name</label>
                            <input type="text" name="lname" placeholder="Dela Cruz" value="<?= htmlspecialchars($_POST['lname'] ?? '') ?>" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" placeholder="yourname@school.edu.ph" value="<?= htmlspecialchars($_POST['email'] ?? $user ?? '') ?>" required>
                    </div>
                    <div class="form-row-2">
                        <div class="form-group">
                            <label>Student ID</label>
                            <input type="text" name="student_id" placeholder="2025-XXXXX" value="<?= htmlspecialchars($_POST['student_id'] ?? '') ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Year Level</label>
                            <select name="year">
                                <option value="">Select year...</option>
                                <?php foreach ($years as $y): ?>
                                <option value="<?= $y ?>" <?= ($_POST['year'] ?? '') === $y ? 'selected' : '' ?>><?= $y ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Institute / College</label>
                        <select name="course" required>
                            <option value="">Select institute...</option>
                            <?php foreach ($courses as $c): ?>
                            <option value="<?= $c ?>" <?= ($_POST['course'] ?? '') === $c ? 'selected' : '' ?>><?= $c ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- PAYMENT -->
                <div class="form-section">
                    <div class="form-section-title"><span class="step-badge">2</span> Payment Method</div>
                    <div class="payment-options">
                        <label class="payment-opt">
                            <input type="radio" name="payment" value="student_council" checked required>
                            <span class="payment-opt-icon">🏫</span>
                            <div class="payment-opt-info">
                                <div class="payment-opt-name">Pay at Student Council</div>
                                <div class="payment-opt-desc">Pay in full when you pick up your order at the Student Council Office</div>
                            </div>
                        </label>
                    </div>
                    </div>
                </div>

                <!-- PICKUP -->
                <div class="form-section">
                    <div class="form-section-title"><span class="step-badge">3</span> Pickup Schedule</div>
                    <p style="font-size:0.82rem;color:var(--muted);margin-bottom:14px;">📍 Orders are picked up at the Student Council Office, Building A. Select your preferred schedule:</p>
                    <div class="pickup-options">
                        <?php foreach ($pickups as $slot):
                            $checked = ($_POST['pickup'] ?? '') === $slot ? 'checked' : '';
                        ?>
                        <label class="pickup-opt">
                            <input type="radio" name="pickup" value="<?= $slot ?>" <?= $checked ?> required>
                            <span class="pickup-opt-text"><?= $slot ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- NOTES -->
                <div class="form-section">
                    <div class="form-section-title"><span class="step-badge">4</span> Special Notes <span style="font-size:0.8rem;font-family:'DM Sans',sans-serif;color:var(--muted);font-weight:400;letter-spacing:0;">(Optional)</span></div>
                    <div class="form-group">
                        <textarea name="notes" placeholder="e.g. Rush order, specific color preference, customization requests..."><?= htmlspecialchars($_POST['notes'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT: SUMMARY -->
        <div>
            <div class="summary-card">
                <div class="summary-header">
                    <h3>Order Summary</h3>
                    <p><?= $count ?> item<?= $count !== 1 ? 's' : '' ?></p>
                </div>
                <div class="summary-items">
                    <?php foreach ($cart as $item): ?>
                    <div class="s-item">
                        <div class="s-item-img"><?= $item['emoji'] ?></div>
                        <div class="s-item-info">
                            <div class="s-item-name"><?= htmlspecialchars($item['name']) ?></div>
                            <div class="s-item-meta">Size: <?= $item['size'] ?> · Qty: <?= $item['qty'] ?></div>
                        </div>
                        <div class="s-item-price">₱<?= number_format($item['price'] * $item['qty']) ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="summary-totals">
                    <div class="total-row"><span>Subtotal</span><span>₱<?= number_format($total) ?></span></div>
                    <div class="total-row"><span>Processing Fee</span><span>Free</span></div>
                    <div class="total-row"><span>Delivery</span><span>Pickup Only</span></div>
                    <div class="total-row grand"><span>Total</span><span class="amount">₱<?= number_format($total) ?></span></div>
                </div>
                <button type="submit" class="btn-place">Place Order →</button>
                <p class="secure-note">🔒 Your order is processed securely</p>
            </div>
        </div>
    </div>
    </form>
</div>
</body>
</html>
