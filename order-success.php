<?php
$pageTitle = 'Order Successful';
require_once 'includes/header.php';

if (!isLoggedIn() || !isset($_GET['id'])) {
    redirect('index.php');
}

$conn = getDBConnection();
$orderId = (int)$_GET['id'];

// Get order
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $orderId, $_SESSION['user_id']);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    redirect('orders.php');
}

// Get order items
$stmt = $conn->prepare("SELECT oi.*, m.name FROM order_items oi JOIN menu_items m ON oi.menu_item_id = m.id WHERE oi.order_id = ?");
$stmt->bind_param("i", $orderId);
$stmt->execute();
$items = $stmt->get_result();
?>

<section class="section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="text-center mb-5">
                    <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-4" 
                         style="width: 100px; height: 100px;">
                        <i class="bi bi-check-lg display-4"></i>
                    </div>
                    <h2 class="text-success">Order Placed Successfully!</h2>
                    <p class="text-muted">Thank you for your order. We'll start preparing your food shortly.</p>
                </div>
                
                <div class="bg-white rounded-3 shadow-sm p-4 mb-4">
                    <div class="text-center mb-4">
                        <h5 class="text-muted mb-1">Order Number</h5>
                        <h2 class="text-primary">#<?php echo $order['id']; ?></h2>
                    </div>
                    
                    <hr>
                    
                    <h6 class="mb-3">Order Summary</h6>
                    <?php while ($item = $items->fetch_assoc()): ?>
                    <div class="d-flex justify-content-between mb-2">
                        <span><?php echo htmlspecialchars($item['name']); ?> x<?php echo $item['quantity']; ?></span>
                        <span><?php echo formatPrice($item['price'] * $item['quantity']); ?></span>
                    </div>
                    <?php endwhile; ?>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between">
                        <strong>Total</strong>
                        <strong class="text-primary"><?php echo formatPrice($order['total_amount']); ?></strong>
                    </div>
                    
                    <hr>
                    
                    <div class="mb-3">
                        <small class="text-muted">Delivery Address</small>
                        <p class="mb-0"><?php echo htmlspecialchars($order['delivery_address']); ?></p>
                    </div>
                    
                    <div>
                        <small class="text-muted">Estimated Delivery</small>
                        <p class="mb-0 fw-bold text-success">30-45 minutes</p>
                    </div>
                </div>
                
                <div class="d-flex gap-3">
                    <a href="orders.php" class="btn btn-outline-primary flex-fill">
                        <i class="bi bi-bag me-2"></i>View Orders
                    </a>
                    <a href="menu.php" class="btn btn-primary flex-fill">
                        <i class="bi bi-grid me-2"></i>Order More
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
