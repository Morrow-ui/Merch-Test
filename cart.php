<?php
session_start();

// Initialize cart in session
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle AJAX actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    $action = $_POST['action'];

    if ($action === 'add') {
        $name     = trim($_POST['name'] ?? '');
        $price    = (int)($_POST['price'] ?? 0);
        $emoji    = trim($_POST['emoji'] ?? '');
        $size     = trim($_POST['size'] ?? 'M');
        $category = trim($_POST['category'] ?? '');

        if ($name) {
            $key = $name . '|' . $size;
            $found = false;
            foreach ($_SESSION['cart'] as &$item) {
                if ($item['key'] === $key) {
                    $item['qty']++;
                    $found = true;
                    break;
                }
            }
            unset($item);
            if (!$found) {
                $_SESSION['cart'][] = [
                    'key'      => $key,
                    'name'     => $name,
                    'price'    => $price,
                    'emoji'    => $emoji,
                    'size'     => $size,
                    'category' => $category,
                    'qty'      => 1,
                ];
            }
        }
    }

    if ($action === 'remove') {
        $key = $_POST['key'] ?? '';
        $_SESSION['cart'] = array_values(array_filter($_SESSION['cart'], fn($i) => $i['key'] !== $key));
    }

    if ($action === 'update') {
        $key = $_POST['key'] ?? '';
        $qty = max(1, (int)($_POST['qty'] ?? 1));
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['key'] === $key) {
                $item['qty'] = $qty;
                break;
            }
        }
        unset($item);
    }

    if ($action === 'clear') {
        $_SESSION['cart'] = [];
    }

    $total = array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $_SESSION['cart']));
    $count = array_sum(array_column($_SESSION['cart'], 'qty'));
    echo json_encode([
        'success' => true,
        'cart'    => $_SESSION['cart'],
        'total'   => $total,
        'count'   => $count,
    ]);
    exit;
}

// GET: return cart as JSON
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['json'])) {
    header('Content-Type: application/json');
    $total = array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $_SESSION['cart']));
    $count = array_sum(array_column($_SESSION['cart'], 'qty'));
    echo json_encode(['cart' => $_SESSION['cart'], 'total' => $total, 'count' => $count]);
    exit;
}
?>
