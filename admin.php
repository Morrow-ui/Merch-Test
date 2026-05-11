<?php
session_start();

// ── Admin credentials (change these!) ─────────────────────────────────────
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'basc2025');

// ── Products JSON file (shared with shop.php) ──────────────────────────────
define('PRODUCTS_FILE', __DIR__ . '/products.json');

// ── Default products (used if JSON file doesn't exist yet) ─────────────────
$defaultProducts = [
    ['id'=>1,'emoji'=>'👕','name'=>'BSIT Insti Shirt 2025','category'=>'Insti Shirt','price'=>450,'original'=>null,'badge'=>'new','colors'=>['#1A5CD4','#fff','#1A1209'],'stock'=>50,'description'=>'Official BSIT institute shirt for 2025.'],
    ['id'=>2,'emoji'=>'👔','name'=>'Male Uniform Set','category'=>'Uniform','price'=>1200,'original'=>1500,'badge'=>'sale','colors'=>['#fff','#1A1209'],'stock'=>30,'description'=>'Complete male uniform set.'],
    ['id'=>3,'emoji'=>'👗','name'=>'Female Uniform Set','category'=>'Uniform','price'=>1100,'original'=>1400,'badge'=>'sale','colors'=>['#fff','#B0C4DE'],'stock'=>30,'description'=>'Complete female uniform set.'],
    ['id'=>4,'emoji'=>'🎽','name'=>'PE Uniform Shirt','category'=>'PE Uniform','price'=>350,'original'=>null,'badge'=>'popular','colors'=>['#D4511A','#1A1209'],'stock'=>80,'description'=>'Standard PE shirt for all students.'],
    ['id'=>5,'emoji'=>'🧥','name'=>'Corpo Blazer — BSBA','category'=>'Corpo Attire','price'=>1800,'original'=>null,'badge'=>'new','colors'=>['#1A1209','#8A7D6B'],'stock'=>20,'description'=>'Official corporate blazer for BSBA students.'],
    ['id'=>6,'emoji'=>'🪢','name'=>'School ID Lace — Blue','category'=>'ID Lace','price'=>85,'original'=>null,'badge'=>null,'colors'=>['#1A5CD4','#D4511A','#2A7A4B'],'stock'=>200,'description'=>'Blue school ID lace with BASC logo.'],
    ['id'=>7,'emoji'=>'🪢','name'=>'School ID Lace — Red','category'=>'ID Lace','price'=>85,'original'=>null,'badge'=>null,'colors'=>['#D4511A','#1A1209'],'stock'=>200,'description'=>'Red school ID lace with BASC logo.'],
    ['id'=>8,'emoji'=>'👕','name'=>'Thesis Shirt — BSCS','category'=>'Thesis Shirt','price'=>500,'original'=>null,'badge'=>'new','colors'=>['#2A7A4B','#fff'],'stock'=>40,'description'=>'Official thesis shirt for BSCS graduates.'],
    ['id'=>9,'emoji'=>'👔','name'=>'Corpo Polo — Male','category'=>'Corpo Attire','price'=>650,'original'=>800,'badge'=>'sale','colors'=>['#fff','#1A5CD4'],'stock'=>35,'description'=>'Official male corporate polo.'],
    ['id'=>10,'emoji'=>'🎽','name'=>'PE Shorts','category'=>'PE Uniform','price'=>280,'original'=>null,'badge'=>null,'colors'=>['#1A1209','#1A5CD4'],'stock'=>90,'description'=>'Standard PE shorts for all students.'],
    ['id'=>11,'emoji'=>'👕','name'=>'BSCS Insti Shirt 2025','category'=>'Insti Shirt','price'=>450,'original'=>null,'badge'=>'popular','colors'=>['#2A7A4B','#fff'],'stock'=>50,'description'=>'Official BSCS institute shirt for 2025.'],
    ['id'=>12,'emoji'=>'🧥','name'=>'Corpo Blazer — BSIT','category'=>'Corpo Attire','price'=>1800,'original'=>null,'badge'=>null,'colors'=>['#1A1209'],'stock'=>18,'description'=>'Official corporate blazer for BSIT students.'],
];

// ── Helpers ────────────────────────────────────────────────────────────────
function loadProducts(): array {
    if (file_exists(PRODUCTS_FILE)) {
        $data = json_decode(file_get_contents(PRODUCTS_FILE), true);
        if (is_array($data)) return $data;
    }
    global $defaultProducts;
    saveProducts($defaultProducts);
    return $defaultProducts;
}

function saveProducts(array $products): void {
    file_put_contents(PRODUCTS_FILE, json_encode(array_values($products), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function nextId(array $products): int {
    return $products ? max(array_column($products, 'id')) + 1 : 1;
}

// ── Auth ───────────────────────────────────────────────────────────────────
$authError = '';
if (isset($_POST['admin_login'])) {
    if ($_POST['admin_user'] === ADMIN_USER && $_POST['admin_pass'] === ADMIN_PASS) {
        $_SESSION['admin'] = true;
    } else {
        $authError = 'Invalid credentials.';
    }
}
if (isset($_POST['admin_logout'])) {
    unset($_SESSION['admin']);
}

// ── AJAX / POST actions (only when logged in) ──────────────────────────────
$ajaxMsg = '';
if (!empty($_SESSION['admin']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add' || $action === 'edit') {
        $products = loadProducts();

        $name        = trim($_POST['name'] ?? '');
        $category    = trim($_POST['category'] ?? '');
        $emoji       = trim($_POST['emoji'] ?? '👕');
        $price       = max(1, (int)($_POST['price'] ?? 0));
        $original    = $_POST['original'] !== '' ? (int)$_POST['original'] : null;
        $badge       = in_array($_POST['badge'] ?? '', ['new','sale','popular','']) ? ($_POST['badge'] ?: null) : null;
        $stock       = max(0, (int)($_POST['stock'] ?? 0));
        $description = trim($_POST['description'] ?? '');
        // colors: simple comma-separated hex list
        $colorsRaw   = array_filter(array_map('trim', explode(',', $_POST['colors'] ?? '')));
        $colors      = $colorsRaw ?: ['#1B4332'];

        if (!$name || !$category) {
            $ajaxMsg = 'error|Name and category are required.';
        } else {
            if ($action === 'add') {
                $products[] = compact('emoji','name','category','price','original','badge','colors','stock','description') + ['id' => nextId($products)];
                $ajaxMsg = 'success|Product added successfully.';
            } else {
                $id = (int)($_POST['id'] ?? 0);
                foreach ($products as &$p) {
                    if ($p['id'] === $id) {
                        $p = compact('id','emoji','name','category','price','original','badge','colors','stock','description');
                        break;
                    }
                }
                unset($p);
                $ajaxMsg = 'success|Product updated successfully.';
            }
            saveProducts($products);
        }
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $products = loadProducts();
        $products = array_values(array_filter($products, fn($p) => $p['id'] !== $id));
        saveProducts($products);
        $ajaxMsg = 'success|Product removed.';
    }
}

// ── Load products for display ──────────────────────────────────────────────
$products = loadProducts();
$categories = array_unique(array_column($products, 'category'));
sort($categories);

[$msgType, $msgText] = $ajaxMsg ? explode('|', $ajaxMsg, 2) : ['', ''];

// ── Orders ─────────────────────────────────────────────────────────────────
define('ORDERS_FILE', __DIR__ . '/orders.json');

function loadOrders(): array {
    if (file_exists(ORDERS_FILE)) {
        $data = json_decode(file_get_contents(ORDERS_FILE), true);
        if (is_array($data)) return $data;
    }
    return [];
}

function saveOrders(array $orders): void {
    file_put_contents(ORDERS_FILE, json_encode(array_values($orders), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

if (!empty($_SESSION['admin']) && isset($_POST['action']) && $_POST['action'] === 'update_order_status') {
    $orders = loadOrders();
    $onum   = $_POST['order_num'] ?? '';
    $status = $_POST['status'] ?? 'pending';
    foreach ($orders as &$o) {
        if ($o['order_num'] === $onum) { $o['status'] = $status; break; }
    }
    unset($o);
    saveOrders($orders);
    header('Location: admin.php?tab=orders&updated=1');
    exit;
}

$orders    = loadOrders();
$activeTab = $_GET['tab'] ?? 'products';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BASCMerch — Admin Panel</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Source+Sans+3:wght@300;400;500;600&family=Source+Serif+4:ital,wght@0,400;1,400&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
:root {
    --maroon:  #6B1A2A; --maroon2: #8B2535; --maroon3: #A93048;
    --gold:    #C9A227; --gold2:   #E9C46A; --gold3:   #F4D58D;
    --bg:      #FAF5ED; --card:    #FDFAF5;
    --ink:     #1A0A0F; --muted:   #7A5560;
    --border:  #DDD0C8;
    --danger:  #C0392B; --danger2: #E74C3C;
    --success: #2A7A4B; --success2: #3A9A5C;
    /* Legacy aliases so existing selectors still work */
    --forest:  #6B1A2A; --forest2: #8B2535; --forest3: #A93048;
}
body { background: var(--bg); font-family: 'Source Sans 3', sans-serif; color: var(--ink); min-height: 100vh; }
body::before {
    content: ''; position: fixed; inset: 0;
    background-image: repeating-linear-gradient(45deg, rgba(107,26,42,0.025) 0px, rgba(107,26,42,0.025) 1px, transparent 1px, transparent 12px);
    pointer-events: none; z-index: 0;
}

/* ── NAV ── */
nav {
    position: sticky; top: 0;
    background: linear-gradient(135deg, #3D0A14 0%, var(--maroon) 50%, #4A1020 100%);
    backdrop-filter: blur(12px);
    border-bottom: 3px solid var(--gold);
    z-index: 200; padding: 0 48px;
    display: flex; align-items: center; justify-content: space-between; height: 66px;
    box-shadow: 0 4px 24px rgba(107,26,42,0.4);
}
nav::after { content: ''; position: absolute; bottom: -6px; left: 0; right: 0; height: 3px; background: linear-gradient(90deg, transparent, rgba(201,162,39,0.3), transparent); }
.nav-brand { display: flex; align-items: center; gap: 10px; text-decoration: none; }
.nav-name { font-family: 'Playfair Display', serif; font-size: 1.25rem; color: #fff; font-weight: 700; }
.nav-name span { color: var(--gold2); }
.nav-badge { background: rgba(201,162,39,0.22); border: 1px solid rgba(201,162,39,0.4); color: var(--gold2); border-radius: 4px; padding: 3px 10px; font-size: 0.68rem; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; margin-left: 6px; }
.nav-right { display: flex; align-items: center; gap: 16px; }
.nav-link { color: rgba(255,255,255,0.55); font-size: 0.85rem; text-decoration: none; transition: color 0.2s; }
.nav-link:hover { color: var(--gold2); }
.btn-nav { background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: rgba(255,255,255,0.75); padding: 7px 16px; border-radius: 6px; font-size: 0.82rem; cursor: pointer; font-family: 'Source Sans 3',sans-serif; transition: all 0.2s; }
.btn-nav:hover { background: rgba(255,255,255,0.18); color: #fff; }

/* ── LOGIN ── */
.login-wrap { min-height: calc(100vh - 66px); display: flex; align-items: center; justify-content: center; padding: 40px; position: relative; z-index: 1; }
.login-card { background: var(--card); border: 1px solid var(--border); border-radius: 16px; padding: 48px 44px; width: 100%; max-width: 400px; box-shadow: 0 24px 64px rgba(27,67,50,0.12); }
.login-card h2 { font-family: 'Playfair Display', serif; font-size: 1.8rem; color: var(--maroon); margin-bottom: 6px; }
.login-card p { color: var(--muted); font-size: 0.84rem; margin-bottom: 28px; font-style: italic; }
.form-group { margin-bottom: 16px; }
.form-group label { display: block; font-size: 0.68rem; font-weight: 700; letter-spacing: 0.13em; text-transform: uppercase; color: var(--maroon2); margin-bottom: 7px; font-family: 'Source Serif 4', serif; }
.form-group input, .form-group select, .form-group textarea {
    width: 100%; padding: 11px 14px;
    background: var(--bg); border: 1.5px solid var(--border);
    border-radius: 8px; font-size: 0.9rem;
    font-family: 'Source Sans 3', sans-serif;
    color: var(--ink); outline: none; transition: border-color 0.2s, box-shadow 0.2s;
}
.form-group input:focus, .form-group select:focus, .form-group textarea:focus {
    border-color: var(--maroon2); box-shadow: 0 0 0 3px rgba(107,26,42,0.1);
}
.form-group select { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%236B6B52' d='M6 8L1 3h10z'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 12px center; }
.form-group textarea { resize: vertical; min-height: 72px; line-height: 1.5; }
.error-box { background: rgba(192,57,43,0.08); border: 1px solid rgba(192,57,43,0.25); color: var(--danger); border-radius: 8px; padding: 11px 14px; font-size: 0.84rem; margin-bottom: 18px; display: flex; align-items: center; gap: 8px; }
.btn-primary { width: 100%; padding: 12px; background: linear-gradient(135deg, #3D0A14 0%, var(--maroon) 50%, var(--maroon2) 100%); color: #fff; border: none; border-radius: 8px; font-family: 'Playfair Display', serif; font-size: 1rem; font-weight: 700; cursor: pointer; transition: opacity 0.2s; letter-spacing: 0.03em; }
.btn-primary:hover { opacity: 0.88; }
.demo-hint { text-align: center; margin-top: 18px; font-size: 0.74rem; color: var(--muted); font-style: italic; }

/* ── MAIN LAYOUT ── */
.admin-wrap { max-width: 1300px; margin: 0 auto; padding: 32px 48px 64px; position: relative; z-index: 1; }

/* ── PAGE HEADER ── */
.page-header { display: flex; align-items: flex-end; justify-content: space-between; margin-bottom: 28px; }
.page-header h1 { font-family: 'Playfair Display', serif; font-size: 2rem; color: var(--maroon); font-weight: 800; }
.page-header p { color: var(--muted); font-size: 0.84rem; margin-top: 4px; font-style: italic; }
.btn-add { display: flex; align-items: center; gap: 8px; background: var(--maroon); color: #fff; border: none; border-radius: 8px; padding: 11px 22px; font-family: 'Source Sans 3', sans-serif; font-size: 0.9rem; font-weight: 600; cursor: pointer; transition: background 0.2s; }
.btn-add:hover { background: var(--gold); color: var(--ink); }

/* ── STATS ROW ── */
.stats-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 28px; }
.stat-card { background: var(--card); border: 1px solid var(--border); border-radius: 12px; padding: 20px 24px; }
.stat-card .label { font-size: 0.64rem; letter-spacing: 0.15em; text-transform: uppercase; color: var(--muted); font-style: italic; font-family: 'Source Serif 4', serif; margin-bottom: 6px; }
.stat-card .num { font-family: 'Playfair Display', serif; font-size: 2rem; color: var(--maroon); font-weight: 800; line-height: 1; }
.stat-card.gold .num { color: var(--gold); }

/* ── FLASH MESSAGE ── */
.flash { padding: 13px 18px; border-radius: 8px; font-size: 0.88rem; margin-bottom: 20px; display: flex; align-items: center; gap: 9px; font-weight: 500; }
.flash.success { background: rgba(42,122,75,0.1); border: 1px solid rgba(42,122,75,0.3); color: var(--success2); }
.flash.error   { background: rgba(192,57,43,0.08); border: 1px solid rgba(192,57,43,0.25); color: var(--danger); }

/* ── TOOLBAR ── */
.toolbar { display: flex; align-items: center; gap: 12px; margin-bottom: 20px; flex-wrap: wrap; }
.search-input { flex: 1; min-width: 200px; padding: 9px 14px; background: var(--card); border: 1.5px solid var(--border); border-radius: 8px; font-family: 'Source Sans 3', sans-serif; font-size: 0.88rem; color: var(--ink); outline: none; transition: border-color 0.2s; }
.search-input:focus { border-color: var(--maroon2); }
.filter-select { padding: 9px 32px 9px 14px; background: var(--card); border: 1.5px solid var(--border); border-radius: 8px; font-family: 'Source Sans 3', sans-serif; font-size: 0.86rem; color: var(--ink); appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%236B6B52' d='M6 8L1 3h10z'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 10px center; outline: none; cursor: pointer; }

/* ── PRODUCT TABLE ── */
.table-wrap { background: var(--card); border: 1px solid var(--border); border-radius: 14px; overflow: hidden; }
.product-table { width: 100%; border-collapse: collapse; }
.product-table thead { background: linear-gradient(135deg, #3D0A14 0%, var(--maroon) 100%); }
.product-table thead th { padding: 13px 16px; text-align: left; font-size: 0.65rem; letter-spacing: 0.15em; text-transform: uppercase; color: rgba(255,255,255,0.7); font-weight: 600; font-family: 'Source Serif 4', serif; }
.product-table tbody tr { border-bottom: 1px solid var(--border); transition: background 0.15s; }
.product-table tbody tr:last-child { border-bottom: none; }
.product-table tbody tr:hover { background: rgba(27,67,50,0.04); }
.product-table td { padding: 14px 16px; vertical-align: middle; font-size: 0.88rem; }
.product-emoji { font-size: 1.6rem; line-height: 1; }
.product-name-cell .name { font-weight: 600; font-size: 0.9rem; }
.product-name-cell .desc { font-size: 0.74rem; color: var(--muted); margin-top: 2px; font-style: italic; max-width: 280px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.badge { display: inline-block; padding: 3px 9px; border-radius: 3px; font-size: 0.62rem; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; }
.badge-new     { background: rgba(201,162,39,0.18);  color: var(--gold); border: 1px solid rgba(201,162,39,0.35); }
.badge-sale    { background: rgba(45,106,79,0.15);   color: var(--forest2); border: 1px solid rgba(45,106,79,0.3); }
.badge-popular { background: rgba(91,58,138,0.12);   color: #5B3A8A; border: 1px solid rgba(91,58,138,0.25); }
.badge-none    { background: var(--bg); color: var(--muted); border: 1px solid var(--border); }
.price-cell { font-family: 'Source Serif 4', serif; font-size: 0.95rem; font-weight: 600; color: var(--maroon); }
.price-cell .original-price { font-size: 0.74rem; color: var(--muted); text-decoration: line-through; display: block; }
.stock-cell { font-family: 'Source Serif 4', serif; }
.stock-low { color: var(--danger2); font-weight: 600; }
.colors-cell { display: flex; gap: 4px; align-items: center; }
.color-dot { width: 16px; height: 16px; border-radius: 50%; border: 2px solid rgba(0,0,0,0.1); flex-shrink: 0; }
.actions-cell { display: flex; gap: 8px; align-items: center; }
.btn-edit { padding: 6px 14px; background: rgba(107,26,42,0.08); border: 1px solid rgba(107,26,42,0.22); color: var(--maroon); border-radius: 6px; font-size: 0.8rem; font-weight: 600; cursor: pointer; transition: all 0.15s; font-family: 'Source Sans 3', sans-serif; }
.btn-edit:hover { background: var(--maroon); color: #fff; }
.btn-delete { padding: 6px 14px; background: rgba(192,57,43,0.08); border: 1px solid rgba(192,57,43,0.22); color: var(--danger); border-radius: 6px; font-size: 0.8rem; font-weight: 600; cursor: pointer; transition: all 0.15s; font-family: 'Source Sans 3', sans-serif; }
.btn-delete:hover { background: var(--danger); color: #fff; }
.no-results { text-align: center; padding: 52px 20px; color: var(--muted); font-style: italic; }

/* ── TABS ── */
.tabs { display: flex; gap: 4px; margin-bottom: 28px; background: var(--card); border: 1px solid var(--border); border-radius: 10px; padding: 5px; width: fit-content; }
.tab-btn { padding: 9px 24px; border-radius: 7px; border: none; background: transparent; font-family: 'Source Sans 3', sans-serif; font-size: 0.88rem; font-weight: 600; color: var(--muted); cursor: pointer; transition: all 0.2s; }
.tab-btn.active { background: var(--maroon); color: #fff; box-shadow: 0 2px 8px rgba(107,26,42,0.3); }
.tab-btn:hover:not(.active) { background: rgba(107,26,42,0.08); color: var(--maroon); }
.tab-panel { display: none; }
.tab-panel.active { display: block; }
.status-badge { display: inline-block; padding: 3px 10px; border-radius: 99px; font-size: 0.68rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; }
.status-pending   { background: rgba(201,162,39,0.15); color: #8a6a00; border: 1px solid rgba(201,162,39,0.4); }
.status-preparing { background: rgba(26,92,212,0.12);  color: #1A5CD4;  border: 1px solid rgba(26,92,212,0.3); }
.status-ready     { background: rgba(42,122,75,0.12);  color: var(--success); border: 1px solid rgba(42,122,75,0.3); }
.status-claimed   { background: rgba(107,26,42,0.1);   color: var(--maroon);  border: 1px solid rgba(107,26,42,0.25); }
.order-expand-btn { background: rgba(107,26,42,0.08); border: 1px solid rgba(107,26,42,0.2); color: var(--maroon); padding: 5px 12px; border-radius: 6px; font-size: 0.78rem; font-weight: 600; cursor: pointer; transition: all 0.15s; font-family: 'Source Sans 3', sans-serif; }
.order-expand-btn:hover { background: var(--maroon); color: #fff; }
.order-detail-row { display: none; background: rgba(107,26,42,0.03); }
.order-detail-row.open { display: table-row; }
.order-detail-inner { padding: 20px 24px; border-top: 1px dashed var(--border); }
.order-detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
.order-info-block h4 { font-size: 0.65rem; letter-spacing: 0.15em; text-transform: uppercase; color: var(--muted); font-family: 'Source Serif 4', serif; margin-bottom: 10px; }
.order-info-row { display: flex; justify-content: space-between; padding: 5px 0; border-bottom: 1px solid var(--border); font-size: 0.84rem; }
.order-info-row:last-child { border-bottom: none; }
.order-info-row .lbl { color: var(--muted); }
.order-info-row .val { font-weight: 600; }
.order-items-list { margin-top: 14px; }
.order-item-row { display: flex; align-items: center; gap: 12px; padding: 9px 12px; background: var(--card); border: 1px solid var(--border); border-radius: 8px; margin-bottom: 6px; }
.order-item-emoji { font-size: 1.4rem; width: 36px; text-align: center; }
.order-item-details { flex: 1; }
.order-item-details .iname { font-weight: 600; font-size: 0.88rem; }
.order-item-details .imeta { font-size: 0.74rem; color: var(--muted); margin-top: 1px; }
.order-item-price { font-family: 'Source Serif 4', serif; font-weight: 600; color: var(--maroon); font-size: 0.9rem; }
.order-total-bar { display: flex; justify-content: space-between; align-items: center; margin-top: 12px; padding: 12px 16px; background: var(--maroon); border-radius: 8px; color: #fff; }
.order-total-bar .tlbl { font-size: 0.82rem; opacity: 0.75; }
.order-total-bar .tamt { font-family: 'Playfair Display', serif; font-size: 1.3rem; font-weight: 800; color: var(--gold2); }
.status-form { display: flex; align-items: center; gap: 8px; }
.status-select { padding: 6px 28px 6px 10px; background: var(--card); border: 1.5px solid var(--border); border-radius: 6px; font-size: 0.82rem; font-family: 'Source Sans 3', sans-serif; color: var(--ink); appearance: none; cursor: pointer; outline: none; }
.btn-status-save { padding: 6px 14px; background: var(--maroon); color: #fff; border: none; border-radius: 6px; font-size: 0.8rem; font-weight: 600; cursor: pointer; font-family: 'Source Sans 3', sans-serif; transition: opacity 0.2s; }
.btn-status-save:hover { opacity: 0.85; }
.orders-empty { text-align: center; padding: 60px 20px; color: var(--muted); font-style: italic; }

/* ── MODAL ── */
.modal-overlay { position: fixed; inset: 0; background: rgba(61,10,20,0.6); z-index: 300; opacity: 0; pointer-events: none; transition: opacity 0.25s; }
.modal-overlay.open { opacity: 1; pointer-events: all; }
.modal { position: fixed; top: 50%; left: 50%; transform: translate(-50%, -54%) scale(0.95); width: min(620px, 92vw); max-height: 92vh; overflow-y: auto; background: var(--card); border: 1px solid var(--border); border-radius: 18px; z-index: 301; opacity: 0; pointer-events: none; transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1); box-shadow: 0 32px 80px rgba(13,43,31,0.25); }
.modal.open { opacity: 1; pointer-events: all; transform: translate(-50%, -50%) scale(1); }
.modal-header { padding: 26px 32px 20px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; background: linear-gradient(135deg, #3D0A14 0%, var(--maroon) 100%); border-radius: 18px 18px 0 0; }
.modal-header h3 { font-family: 'Playfair Display', serif; font-size: 1.35rem; color: #fff; font-weight: 700; }
.modal-close { background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); width: 30px; height: 30px; border-radius: 50%; cursor: pointer; color: rgba(255,255,255,0.7); font-size: 0.9rem; display: flex; align-items: center; justify-content: center; transition: all 0.15s; }
.modal-close:hover { background: rgba(255,255,255,0.2); color: #fff; }
.modal-body { padding: 28px 32px 32px; }
.form-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
.form-hint { font-size: 0.72rem; color: var(--muted); margin-top: 5px; font-style: italic; }
.emoji-preview { font-size: 2.2rem; width: 52px; height: 52px; background: var(--bg); border-radius: 10px; display: flex; align-items: center; justify-content: center; border: 1.5px solid var(--border); cursor: default; }
.emoji-row { display: flex; align-items: center; gap: 10px; }
.emoji-picker { display: flex; flex-wrap: wrap; gap: 6px; padding: 10px; background: var(--bg); border: 1.5px solid var(--border); border-radius: 8px; }
.emoji-pick { font-size: 1.3rem; cursor: pointer; padding: 4px; border-radius: 6px; transition: background 0.15s; line-height: 1; }
.emoji-pick:hover { background: rgba(27,67,50,0.12); }
.modal-actions { display: flex; gap: 12px; margin-top: 24px; }
.btn-submit { flex: 1; padding: 12px; background: linear-gradient(135deg, #3D0A14 0%, var(--maroon) 50%, var(--maroon2) 100%); color: #fff; border: none; border-radius: 8px; font-family: 'Playfair Display', serif; font-size: 1rem; font-weight: 700; cursor: pointer; transition: opacity 0.2s; letter-spacing: 0.03em; }
.btn-submit:hover { opacity: 0.88; }
.btn-cancel { padding: 12px 20px; background: transparent; color: var(--muted); border: 1.5px solid var(--border); border-radius: 8px; font-family: 'Source Sans 3', sans-serif; font-size: 0.9rem; font-weight: 600; cursor: pointer; transition: all 0.2s; }
.btn-cancel:hover { border-color: var(--ink); color: var(--ink); }

/* ── DELETE CONFIRM MODAL ── */
.del-modal { width: min(440px, 92vw); }
.del-modal .modal-header { background: var(--danger); }
.del-modal-body { padding: 28px 32px 32px; text-align: center; }
.del-modal-body .del-icon { font-size: 3rem; margin-bottom: 12px; }
.del-modal-body h4 { font-family: 'Playfair Display', serif; font-size: 1.2rem; color: var(--ink); margin-bottom: 8px; }
.del-modal-body p { color: var(--muted); font-size: 0.88rem; line-height: 1.6; }
.del-actions { display: flex; gap: 12px; margin-top: 24px; justify-content: center; }
.btn-danger { flex: 1; max-width: 180px; padding: 12px; background: var(--danger); color: #fff; border: none; border-radius: 8px; font-family: 'Source Sans 3', sans-serif; font-size: 0.9rem; font-weight: 700; cursor: pointer; transition: background 0.2s; }
.btn-danger:hover { background: var(--danger2); }
</style>
</head>
<body>

<!-- ══ NAV ══ -->
<nav>
    <a href="admin.php" class="nav-brand">
        <div class="nav-name">BASC<span>Merch</span> <span class="nav-badge">Admin</span></div>
    </a>
    <div class="nav-right">
        <a href="shop.php" class="nav-link" target="_blank">View Shop ↗</a>
        <?php if (!empty($_SESSION['admin'])): ?>
        <form method="POST" style="display:inline">
            <button name="admin_logout" value="1" class="btn-nav">Sign Out</button>
        </form>
        <?php endif; ?>
    </div>
</nav>

<?php if (empty($_SESSION['admin'])): ?>
<!-- ══ LOGIN SCREEN ══ -->
<div class="login-wrap">
    <div class="login-card">
        <h2>Admin Portal</h2>
        <p>Sign in to manage BASCMerch products.</p>
        <?php if ($authError): ?>
        <div class="error-box">⚠ <?= htmlspecialchars($authError) ?></div>
        <?php endif; ?>
        <form method="POST" action="admin.php">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="admin_user" placeholder="admin" autocomplete="username" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="admin_pass" placeholder="••••••••" autocomplete="current-password" required>
            </div>
            <button type="submit" name="admin_login" value="1" class="btn-primary">Sign In →</button>
        </form>
        <p class="demo-hint">Default: admin / basc2025 — change in admin.php</p>
    </div>
</div>

<?php else: ?>
<!-- ══ ADMIN DASHBOARD ══ -->
<div class="admin-wrap">

    <!-- Page header -->
    <div class="page-header">
        <div>
            <h1>BASCMerch Admin</h1>
            <p>Manage products and pre-orders from the BASCMerch store.</p>
        </div>
    </div>

    <!-- Stats -->
    <?php
    $totalStock   = array_sum(array_column($products, 'stock'));
    $onSale       = count(array_filter($products, fn($p) => $p['badge'] === 'sale'));
    $cats         = count(array_unique(array_column($products, 'category')));
    $pendingOrders= count(array_filter($orders, fn($o) => ($o['status'] ?? 'pending') === 'pending'));
    $readyOrders  = count(array_filter($orders, fn($o) => ($o['status'] ?? '') === 'ready'));
    ?>
    <div class="stats-row">
        <div class="stat-card">
            <div class="label">Total Products</div>
            <div class="num"><?= count($products) ?></div>
        </div>
        <div class="stat-card gold">
            <div class="label">Total Stock</div>
            <div class="num"><?= $totalStock ?></div>
        </div>
        <div class="stat-card">
            <div class="label">Total Orders</div>
            <div class="num"><?= count($orders) ?></div>
        </div>
        <div class="stat-card">
            <div class="label">Pending Orders</div>
            <div class="num" style="color:var(--gold)"><?= $pendingOrders ?></div>
        </div>
    </div>

    <!-- Flash -->
    <?php if ($msgText): ?>
    <div class="flash <?= $msgType ?>"><?= $msgType === 'success' ? '✓' : '⚠' ?> <?= htmlspecialchars($msgText) ?></div>
    <?php endif; ?>
    <?php if (isset($_GET['updated'])): ?>
    <div class="flash success">✓ Order status updated successfully.</div>
    <?php endif; ?>

    <!-- Tabs -->
    <div class="tabs">
        <button class="tab-btn <?= $activeTab === 'products' ? 'active' : '' ?>" onclick="switchTab('products')">🛍 Products</button>
        <button class="tab-btn <?= $activeTab === 'orders' ? 'active' : '' ?>" onclick="switchTab('orders')">📋 Pre-Orders <?php if($pendingOrders): ?><span style="background:var(--gold);color:#fff;border-radius:99px;padding:1px 7px;font-size:0.7rem;margin-left:4px;"><?= $pendingOrders ?></span><?php endif; ?></button>
    </div>

    <!-- ══ PRODUCTS TAB ══ -->
    <div class="tab-panel <?= $activeTab === 'products' ? 'active' : '' ?>" id="tab-products">
        <div style="display:flex;justify-content:flex-end;margin-bottom:16px;">
            <button class="btn-add" onclick="openAddModal()">＋ Add Product</button>
        </div>
        <!-- Toolbar -->
        <div class="toolbar">
            <input type="text" class="search-input" id="searchInput" placeholder="Search products…" oninput="filterTable()">
            <select class="filter-select" id="catFilter" onchange="filterTable()">
                <option value="">All Categories</option>
                <?php foreach ($categories as $c): ?>
                <option value="<?= htmlspecialchars($c) ?>"><?= htmlspecialchars($c) ?></option>
                <?php endforeach; ?>
            </select>
            <select class="filter-select" id="badgeFilter" onchange="filterTable()">
                <option value="">All Badges</option>
                <option value="new">New</option>
                <option value="sale">Sale</option>
                <option value="popular">Popular</option>
                <option value="">No Badge</option>
            </select>
        </div>
        <!-- Table -->
        <div class="table-wrap">
            <table class="product-table" id="productTable">
                <thead>
                    <tr>
                        <th></th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Badge</th>
                        <th>Colors</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                <?php foreach ($products as $p): ?>
                <tr data-name="<?= strtolower(htmlspecialchars($p['name'])) ?>"
                    data-category="<?= htmlspecialchars($p['category']) ?>"
                    data-badge="<?= $p['badge'] ?? '' ?>">
                    <td class="product-emoji"><?= $p['emoji'] ?></td>
                    <td class="product-name-cell">
                        <div class="name"><?= htmlspecialchars($p['name']) ?></div>
                        <div class="desc"><?= htmlspecialchars($p['description'] ?? '') ?></div>
                    </td>
                    <td><?= htmlspecialchars($p['category']) ?></td>
                    <td class="price-cell">
                        <?php if ($p['original']): ?>
                        <span class="original-price">₱<?= number_format($p['original']) ?></span>
                        <?php endif; ?>
                        ₱<?= number_format($p['price']) ?>
                    </td>
                    <td class="stock-cell <?= ($p['stock'] <= 5) ? 'stock-low' : '' ?>"><?= $p['stock'] ?></td>
                    <td>
                        <?php if ($p['badge']): ?>
                        <span class="badge badge-<?= $p['badge'] ?>"><?= strtoupper($p['badge']) ?></span>
                        <?php else: ?>
                        <span class="badge badge-none">—</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="colors-cell">
                            <?php foreach (array_slice($p['colors'], 0, 4) as $c): ?>
                            <div class="color-dot" style="background:<?= htmlspecialchars($c) ?>;" title="<?= htmlspecialchars($c) ?>"></div>
                            <?php endforeach; ?>
                        </div>
                    </td>
                    <td class="actions-cell">
                        <button class="btn-edit"
                            onclick="openEditModal(<?= htmlspecialchars(json_encode($p), ENT_QUOTES) ?>)">
                            ✏ Edit
                        </button>
                        <button class="btn-delete"
                            onclick="openDeleteModal(<?= $p['id'] ?>, '<?= htmlspecialchars(addslashes($p['name'])) ?>')">
                            🗑 Remove
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <div class="no-results" id="noResults" style="display:none;">No products match your search.</div>
        </div>
    </div>

    <!-- ══ ORDERS TAB ══ -->
    <div class="tab-panel <?= $activeTab === 'orders' ? 'active' : '' ?>" id="tab-orders">
        <div class="toolbar" style="margin-bottom:18px;">
            <input type="text" class="search-input" id="orderSearch" placeholder="Search by name, order #, or course…" oninput="filterOrders()">
            <select class="filter-select" id="statusFilter" onchange="filterOrders()">
                <option value="">All Statuses</option>
                <option value="pending">Pending</option>
                <option value="preparing">Preparing</option>
                <option value="ready">Ready for Pickup</option>
                <option value="claimed">Claimed</option>
            </select>
        </div>

        <?php if (empty($orders)): ?>
        <div class="table-wrap orders-empty">
            <p>📭 No pre-orders yet. Orders placed by students will appear here.</p>
        </div>
        <?php else: ?>
        <div class="table-wrap">
            <table class="product-table" id="ordersTable">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Student</th>
                        <th>Course / Year</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Pickup</th>
                        <th>Status</th>
                        <th>Details</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach (array_reverse($orders) as $idx => $o):
                    $status = $o['status'] ?? 'pending';
                    $itemCount = array_sum(array_column($o['cart'] ?? [], 'qty'));
                ?>
                <tr class="order-main-row"
                    data-search="<?= strtolower(htmlspecialchars(($o['fname']??'').' '.($o['lname']??'').' '.($o['order_num']??'').' '.($o['course']??''))) ?>"
                    data-status="<?= $status ?>">
                    <td><strong style="font-family:'Source Serif 4',serif;font-size:0.85rem;"><?= htmlspecialchars($o['order_num'] ?? '—') ?></strong><br><span style="font-size:0.72rem;color:var(--muted);"><?= $o['date'] ?? '' ?></span></td>
                    <td>
                        <div style="font-weight:600;"><?= htmlspecialchars(($o['fname']??'').' '.($o['lname']??'')) ?></div>
                        <div style="font-size:0.75rem;color:var(--muted);"><?= htmlspecialchars($o['email'] ?? '') ?></div>
                        <div style="font-size:0.75rem;color:var(--muted);">ID: <?= htmlspecialchars($o['student_id'] ?? '') ?></div>
                    </td>
                    <td><?= htmlspecialchars($o['course'] ?? '—') ?><br><span style="font-size:0.75rem;color:var(--muted);"><?= htmlspecialchars($o['year'] ?? '') ?></span></td>
                    <td style="font-weight:600;"><?= $itemCount ?> item<?= $itemCount !== 1 ? 's' : '' ?></td>
                    <td class="price-cell">₱<?= number_format($o['total'] ?? 0) ?></td>
                    <td style="font-size:0.8rem;max-width:140px;"><?= htmlspecialchars($o['pickup'] ?? '—') ?></td>
                    <td><span class="status-badge status-<?= $status ?>"><?= ucfirst($status) ?></span></td>
                    <td><button class="order-expand-btn" onclick="toggleOrderDetail(this, 'order-detail-<?= $idx ?>')">▼ View</button></td>
                </tr>
                <tr class="order-detail-row" id="order-detail-<?= $idx ?>">
                    <td colspan="8">
                        <div class="order-detail-inner">
                            <div class="order-detail-grid">
                                <!-- Student Info -->
                                <div class="order-info-block">
                                    <h4>👤 Student Information</h4>
                                    <div class="order-info-row"><span class="lbl">Full Name</span><span class="val"><?= htmlspecialchars(($o['fname']??'').' '.($o['lname']??'')) ?></span></div>
                                    <div class="order-info-row"><span class="lbl">Student ID</span><span class="val"><?= htmlspecialchars($o['student_id'] ?? '—') ?></span></div>
                                    <div class="order-info-row"><span class="lbl">Email</span><span class="val"><?= htmlspecialchars($o['email'] ?? '—') ?></span></div>
                                    <div class="order-info-row"><span class="lbl">Course</span><span class="val"><?= htmlspecialchars($o['course'] ?? '—') ?></span></div>
                                    <div class="order-info-row"><span class="lbl">Year</span><span class="val"><?= htmlspecialchars($o['year'] ?? '—') ?></span></div>
                                    <div class="order-info-row"><span class="lbl">Pickup Schedule</span><span class="val"><?= htmlspecialchars($o['pickup'] ?? '—') ?></span></div>
                                    <div class="order-info-row"><span class="lbl">Payment</span><span class="val">Pay at Student Council</span></div>
                                    <?php if (!empty($o['notes'])): ?>
                                    <div class="order-info-row"><span class="lbl">Notes</span><span class="val"><?= htmlspecialchars($o['notes']) ?></span></div>
                                    <?php endif; ?>
                                </div>
                                <!-- Order Items -->
                                <div class="order-info-block">
                                    <h4>🛍 Items Ordered</h4>
                                    <div class="order-items-list">
                                        <?php foreach ($o['cart'] ?? [] as $item): ?>
                                        <div class="order-item-row">
                                            <div class="order-item-emoji"><?= $item['emoji'] ?? '📦' ?></div>
                                            <div class="order-item-details">
                                                <div class="iname"><?= htmlspecialchars($item['name'] ?? '') ?></div>
                                                <div class="imeta">Size: <?= htmlspecialchars($item['size'] ?? '—') ?> &nbsp;·&nbsp; Qty: <?= $item['qty'] ?? 1 ?></div>
                                            </div>
                                            <div class="order-item-price">₱<?= number_format(($item['price'] ?? 0) * ($item['qty'] ?? 1)) ?></div>
                                        </div>
                                        <?php endforeach; ?>
                                        <div class="order-total-bar">
                                            <span class="tlbl">Total Amount Due</span>
                                            <span class="tamt">₱<?= number_format($o['total'] ?? 0) ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Status Update -->
                            <div style="margin-top:18px;padding-top:16px;border-top:1px solid var(--border);display:flex;align-items:center;gap:12px;">
                                <strong style="font-size:0.84rem;">Update Status:</strong>
                                <form method="POST" action="admin.php?tab=orders" class="status-form">
                                    <input type="hidden" name="action" value="update_order_status">
                                    <input type="hidden" name="order_num" value="<?= htmlspecialchars($o['order_num']) ?>">
                                    <select name="status" class="status-select">
                                        <option value="pending"   <?= $status === 'pending'   ? 'selected' : '' ?>>Pending</option>
                                        <option value="preparing" <?= $status === 'preparing' ? 'selected' : '' ?>>Preparing</option>
                                        <option value="ready"     <?= $status === 'ready'     ? 'selected' : '' ?>>Ready for Pickup</option>
                                        <option value="claimed"   <?= $status === 'claimed'   ? 'selected' : '' ?>>Claimed</option>
                                    </select>
                                    <button type="submit" class="btn-status-save">Save</button>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>

</div>

<!-- ══ ADD / EDIT MODAL ══ -->
<div class="modal-overlay" id="modalOverlay" onclick="closeModal()"></div>
<div class="modal" id="productModal">
    <div class="modal-header">
        <h3 id="modalTitle">Add Product</h3>
        <button class="modal-close" onclick="closeModal()">✕</button>
    </div>
    <div class="modal-body">
        <form method="POST" action="admin.php" id="productForm">
            <input type="hidden" name="action" id="formAction" value="add">
            <input type="hidden" name="id" id="formId" value="">

            <!-- Emoji picker -->
            <div class="form-group">
                <label>Emoji Icon</label>
                <div class="emoji-row">
                    <div class="emoji-preview" id="emojiPreview">👕</div>
                    <input type="hidden" name="emoji" id="formEmoji" value="👕">
                    <div class="emoji-picker">
                        <?php foreach (['👕','👔','👗','🎽','🧥','🪢','👖','🎒','🎓','👟','🧢','📚'] as $e): ?>
                        <span class="emoji-pick" onclick="selectEmoji('<?= $e ?>')"><?= $e ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Name + Category -->
            <div class="form-row-2">
                <div class="form-group">
                    <label>Product Name *</label>
                    <input type="text" name="name" id="formName" placeholder="e.g. BSIT Insti Shirt 2025" required>
                </div>
                <div class="form-group">
                    <label>Category *</label>
                    <input type="text" name="category" id="formCategory" placeholder="e.g. Insti Shirt" list="catList" required>
                    <datalist id="catList">
                        <?php foreach ($categories as $c): ?>
                        <option value="<?= htmlspecialchars($c) ?>">
                        <?php endforeach; ?>
                    </datalist>
                </div>
            </div>

            <!-- Price + Original -->
            <div class="form-row-2">
                <div class="form-group">
                    <label>Price (₱) *</label>
                    <input type="number" name="price" id="formPrice" min="1" placeholder="450" required>
                </div>
                <div class="form-group">
                    <label>Original Price (₱) <span style="font-weight:400;text-transform:none;letter-spacing:0;">— for strikethrough</span></label>
                    <input type="number" name="original" id="formOriginal" min="0" placeholder="Leave blank if none">
                </div>
            </div>

            <!-- Stock + Badge -->
            <div class="form-row-2">
                <div class="form-group">
                    <label>Stock Quantity</label>
                    <input type="number" name="stock" id="formStock" min="0" placeholder="50">
                </div>
                <div class="form-group">
                    <label>Badge</label>
                    <select name="badge" id="formBadge">
                        <option value="">No Badge</option>
                        <option value="new">New</option>
                        <option value="sale">Sale</option>
                        <option value="popular">Popular</option>
                    </select>
                </div>
            </div>

            <!-- Colors -->
            <div class="form-group">
                <label>Colors (hex codes, comma-separated)</label>
                <input type="text" name="colors" id="formColors" placeholder="#1A5CD4, #fff, #1A1209">
                <p class="form-hint">e.g. <code>#1A5CD4, #fff</code> — these appear as variant dots on the shop card.</p>
            </div>

            <!-- Description -->
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" id="formDescription" placeholder="Short product description…"></textarea>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
                <button type="submit" class="btn-submit" id="submitBtn">Add Product</button>
            </div>
        </form>
    </div>
</div>

<!-- ══ DELETE CONFIRM MODAL ══ -->
<div class="modal-overlay" id="delOverlay" onclick="closeDeleteModal()"></div>
<div class="modal del-modal" id="deleteModal">
    <div class="modal-header">
        <h3>Remove Product</h3>
        <button class="modal-close" onclick="closeDeleteModal()">✕</button>
    </div>
    <div class="del-modal-body">
        <div class="del-icon">🗑️</div>
        <h4>Remove "<span id="delProductName"></span>"?</h4>
        <p>This product will be permanently removed from the store and will no longer appear in the shop. This cannot be undone.</p>
        <form method="POST" action="admin.php">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" id="delProductId" value="">
            <div class="del-actions">
                <button type="button" class="btn-cancel" onclick="closeDeleteModal()">Cancel</button>
                <button type="submit" class="btn-danger">Yes, Remove</button>
            </div>
        </form>
    </div>
</div>

<?php endif; ?>

<script>
// ── Table filter ────────────────────────────────────────────────────────────
function filterTable() {
    const q     = document.getElementById('searchInput')?.value.toLowerCase() || '';
    const cat   = document.getElementById('catFilter')?.value || '';
    const badge = document.getElementById('badgeFilter')?.value || '';
    const rows  = document.querySelectorAll('#tableBody tr');
    let visible = 0;
    rows.forEach(row => {
        const nameMatch  = row.dataset.name?.includes(q);
        const catMatch   = !cat   || row.dataset.category === cat;
        const badgeMatch = !badge || row.dataset.badge === badge;
        const show = nameMatch && catMatch && badgeMatch;
        row.style.display = show ? '' : 'none';
        if (show) visible++;
    });
    document.getElementById('noResults').style.display = visible ? 'none' : 'block';
}

// ── Emoji picker ────────────────────────────────────────────────────────────
function selectEmoji(e) {
    document.getElementById('formEmoji').value = e;
    document.getElementById('emojiPreview').textContent = e;
}

// ── Add modal ───────────────────────────────────────────────────────────────
function openAddModal() {
    document.getElementById('modalTitle').textContent  = 'Add Product';
    document.getElementById('submitBtn').textContent   = 'Add Product';
    document.getElementById('formAction').value = 'add';
    document.getElementById('formId').value     = '';
    document.getElementById('productForm').reset();
    document.getElementById('emojiPreview').textContent = '👕';
    document.getElementById('formEmoji').value = '👕';
    openModal();
}

// ── Edit modal ──────────────────────────────────────────────────────────────
function openEditModal(p) {
    document.getElementById('modalTitle').textContent = 'Edit Product';
    document.getElementById('submitBtn').textContent  = 'Save Changes';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('formId').value     = p.id;
    document.getElementById('formName').value       = p.name;
    document.getElementById('formCategory').value   = p.category;
    document.getElementById('formPrice').value      = p.price;
    document.getElementById('formOriginal').value   = p.original || '';
    document.getElementById('formStock').value      = p.stock ?? 0;
    document.getElementById('formBadge').value      = p.badge || '';
    document.getElementById('formColors').value     = (p.colors || []).join(', ');
    document.getElementById('formDescription').value= p.description || '';
    document.getElementById('formEmoji').value      = p.emoji || '👕';
    document.getElementById('emojiPreview').textContent = p.emoji || '👕';
    openModal();
}

function openModal() {
    document.getElementById('modalOverlay').classList.add('open');
    document.getElementById('productModal').classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeModal() {
    document.getElementById('modalOverlay').classList.remove('open');
    document.getElementById('productModal').classList.remove('open');
    document.body.style.overflow = '';
}

// ── Delete modal ─────────────────────────────────────────────────────────────
function openDeleteModal(id, name) {
    document.getElementById('delProductId').value = id;
    document.getElementById('delProductName').textContent = name;
    document.getElementById('delOverlay').classList.add('open');
    document.getElementById('deleteModal').classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeDeleteModal() {
    document.getElementById('delOverlay').classList.remove('open');
    document.getElementById('deleteModal').classList.remove('open');
    document.body.style.overflow = '';
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') { closeModal(); closeDeleteModal(); } });

// ── TABS ────────────────────────────────────────────────────────────────────
function switchTab(tab) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    document.querySelector('#tab-' + tab).classList.add('active');
    document.querySelectorAll('.tab-btn').forEach(b => {
        if (b.textContent.toLowerCase().includes(tab === 'products' ? 'product' : 'order')) b.classList.add('active');
    });
    history.replaceState(null, '', '?tab=' + tab);
}

// ── ORDER DETAIL TOGGLE ──────────────────────────────────────────────────────
function toggleOrderDetail(btn, rowId) {
    const row = document.getElementById(rowId);
    const isOpen = row.classList.contains('open');
    // close all first
    document.querySelectorAll('.order-detail-row.open').forEach(r => {
        r.classList.remove('open');
        r.previousElementSibling.querySelector('.order-expand-btn').textContent = '▼ View';
    });
    if (!isOpen) {
        row.classList.add('open');
        btn.textContent = '▲ Hide';
    }
}

// ── ORDER FILTER ─────────────────────────────────────────────────────────────
function filterOrders() {
    const q      = (document.getElementById('orderSearch')?.value || '').toLowerCase();
    const status = document.getElementById('statusFilter')?.value || '';
    document.querySelectorAll('.order-main-row').forEach(row => {
        const searchMatch  = !q      || row.dataset.search.includes(q);
        const statusMatch  = !status || row.dataset.status === status;
        const show = searchMatch && statusMatch;
        row.style.display = show ? '' : 'none';
        // also hide detail row when parent is hidden
        const next = row.nextElementSibling;
        if (next && next.classList.contains('order-detail-row')) {
            if (!show) next.classList.remove('open');
        }
    });
}
</script>
</body>
</html>
