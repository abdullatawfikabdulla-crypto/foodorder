<?php
require_once '../config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$itemId = isset($_POST['item_id']) ? (int)$_POST['item_id'] : 0;
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

if ($itemId <= 0 || $quantity <= 0 || $quantity > 10) {
    echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
    exit;
}

if (!isset($_SESSION['cart'][$itemId])) {
    echo json_encode(['success' => false, 'message' => 'Item not in cart']);
    exit;
}

// Update quantity
$_SESSION['cart'][$itemId]['quantity'] = $quantity;

// Calculate totals
$subtotal = 0;
$deliveryFee = 2.99;
foreach ($_SESSION['cart'] as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$total = $subtotal + $deliveryFee;
$itemTotal = $_SESSION['cart'][$itemId]['price'] * $quantity;

echo json_encode([
    'success' => true,
    'subtotal' => number_format($subtotal, 2) . ' ر.س',
    'total' => number_format($total, 2) . ' ر.س',
    'itemTotal' => number_format($itemTotal, 2) . ' ر.س'
]);
?>
