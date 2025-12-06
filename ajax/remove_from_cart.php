<?php
require_once '../config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$itemId = isset($_POST['item_id']) ? (int)$_POST['item_id'] : 0;

if (!isset($_SESSION['cart'][$itemId])) {
    echo json_encode(['success' => false, 'message' => 'Item not in cart']);
    exit;
}

// Remove item
unset($_SESSION['cart'][$itemId]);

// Calculate totals
$subtotal = 0;
$deliveryFee = 2.99;
foreach ($_SESSION['cart'] as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$total = $subtotal + ($subtotal > 0 ? $deliveryFee : 0);
$cartCount = array_sum(array_column($_SESSION['cart'], 'quantity'));

echo json_encode([
    'success' => true,
    'subtotal' => number_format($subtotal, 2) . ' ر.س',
    'total' => number_format($total, 2) . ' ر.س',
    'cartCount' => $cartCount
]);
?>
