<?php
$pageTitle = 'My Orders';
require_once 'includes/header.php';

// Must be logged in
if (!isLoggedIn()) {
    $_SESSION['error'] = 'Please login to view your orders';
    redirect('login.php');
}

$conn = getDBConnection();

// Get user orders
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$orders = $stmt->get_result();
?>

<!-- Page Header -->
<div class="bg-white py-4 border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">My Orders</li>
            </ol>
        </nav>
        <h2 class="mb-0"><i class="bi bi-bag-check text-primary me-2"></i>My Orders</h2>
    </div>
</div>

<section class="section-padding">
    <div class="container">
        <?php if ($orders->num_rows === 0): ?>
        <div class="empty-state">
            <i class="bi bi-bag-x display-1"></i>
            <h4 class="mt-3">No orders yet</h4>
            <p class="text-muted">You haven't placed any orders yet.</p>
            <a href="menu.php" class="btn btn-primary btn-lg">
                <i class="bi bi-grid me-2"></i>Start Ordering
            </a>
        </div>
        <?php else: ?>
        
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <?php while ($order = $orders->fetch_assoc()): ?>
                <?php
                // Get order items
                $stmtItems = $conn->prepare("SELECT oi.*, m.name, m.image FROM order_items oi 
                                             JOIN menu_items m ON oi.menu_item_id = m.id 
                                             WHERE oi.order_id = ?");
                $stmtItems->bind_param("i", $order['id']);
                $stmtItems->execute();
                $orderItems = $stmtItems->get_result();
                ?>
                
                <div class="bg-white rounded-3 shadow-sm mb-4 overflow-hidden">
                    <!-- Order Header -->
                    <div class="p-4 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div>
                            <h5 class="mb-1">Order #<?php echo $order['id']; ?></h5>
                            <small class="text-muted">
                                <i class="bi bi-calendar me-1"></i>
                                <?php echo date('M d, Y - h:i A', strtotime($order['created_at'])); ?>
                            </small>
                        </div>
                        <span class="order-status <?php echo $order['status']; ?>">
                            <?php 
                            $statusIcons = [
                                'pending' => 'bi-clock',
                                'confirmed' => 'bi-check-circle',
                                'preparing' => 'bi-fire',
                                'delivered' => 'bi-check-all',
                                'cancelled' => 'bi-x-circle'
                            ];
                            echo '<i class="bi ' . $statusIcons[$order['status']] . ' me-1"></i>';
                            echo ucfirst($order['status']); 
                            ?>
                        </span>
                    </div>
                    
                    <!-- Order Items -->
                    <div class="p-4">
                        <?php while ($item = $orderItems->fetch_assoc()): ?>
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <img src="https://via.placeholder.com/60x60?text=<?php echo urlencode($item['name']); ?>" 
                                 alt="<?php echo htmlspecialchars($item['name']); ?>"
                                 class="rounded" width="60" height="60" style="object-fit: cover;">
                            <div class="flex-grow-1">
                                <h6 class="mb-0"><?php echo htmlspecialchars($item['name']); ?></h6>
                                <small class="text-muted">Qty: <?php echo $item['quantity']; ?></small>
                            </div>
                            <span class="fw-bold"><?php echo formatPrice($item['price'] * $item['quantity']); ?></span>
                        </div>
                        <?php endwhile; ?>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted d-block">
                                    <i class="bi bi-geo-alt me-1"></i>
                                    <?php echo htmlspecialchars($order['delivery_address']); ?>
                                </small>
                            </div>
                            <div class="text-end">
                                <small class="text-muted">Total</small>
                                <h5 class="text-primary mb-0"><?php echo formatPrice($order['total_amount']); ?></h5>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Order Actions -->
                    <div class="bg-light p-3 d-flex justify-content-between align-items-center">
                        <a href="order-details.php?id=<?php echo $order['id']; ?>" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-eye me-1"></i>View Details
                        </a>
                        <?php if ($order['status'] === 'pending'): ?>
                        <a href="cancel-order.php?id=<?php echo $order['id']; ?>" class="btn btn-outline-danger btn-sm"
                           onclick="return confirm('Are you sure you want to cancel this order?')">
                            <i class="bi bi-x-circle me-1"></i>Cancel Order
                        </a>
                        <?php elseif ($order['status'] === 'delivered'): ?>
                        <a href="reorder.php?id=<?php echo $order['id']; ?>" class="btn btn-primary btn-sm">
                            <i class="bi bi-arrow-repeat me-1"></i>Reorder
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
