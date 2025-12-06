<?php
$pageTitle = 'Manage Orders';
require_once '../config/database.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$conn = getDBConnection();

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $orderId = (int)$_POST['order_id'];
    $status = sanitize($_POST['status']);
    
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $orderId);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = 'Order status updated successfully!';
    } else {
        $_SESSION['error'] = 'Failed to update order status';
    }
    redirect('orders.php');
}

// Filter
$statusFilter = isset($_GET['status']) ? sanitize($_GET['status']) : '';
$sql = "SELECT o.*, u.name as user_name, u.email as user_email FROM orders o 
        JOIN users u ON o.user_id = u.id";

if (!empty($statusFilter)) {
    $sql .= " WHERE o.status = '$statusFilter'";
}

$sql .= " ORDER BY o.created_at DESC";
$orders = $conn->query($sql);

$pendingOrders = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status = 'pending'")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle . ' - ' . SITE_NAME; ?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold" href="dashboard.php">
                <i class="bi bi-speedometer2 text-primary"></i> Admin Panel
            </a>
            <div class="d-flex align-items-center gap-3">
                <a href="../index.php" class="btn btn-outline-light btn-sm" target="_blank">
                    <i class="bi bi-eye me-1"></i> View Site
                </a>
                <a href="../logout.php" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-box-arrow-right"></i>
                </a>
            </div>
        </div>
    </nav>
    
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 admin-sidebar">
                <nav class="nav flex-column py-4">
                    <a class="nav-link" href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
                    <a class="nav-link active" href="orders.php">
                        <i class="bi bi-bag"></i> Orders
                        <?php if ($pendingOrders > 0): ?>
                        <span class="badge bg-danger ms-2"><?php echo $pendingOrders; ?></span>
                        <?php endif; ?>
                    </a>
                    <a class="nav-link" href="menu-items.php"><i class="bi bi-grid"></i> Menu Items</a>
                    <a class="nav-link" href="categories.php"><i class="bi bi-tags"></i> Categories</a>
                    <a class="nav-link" href="users.php"><i class="bi bi-people"></i> Users</a>
                </nav>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 py-4 px-4">
                <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="mb-0">Manage Orders</h3>
                    
                    <!-- Filter -->
                    <div class="d-flex gap-2">
                        <a href="orders.php" class="btn btn-sm <?php echo empty($statusFilter) ? 'btn-primary' : 'btn-outline-primary'; ?>">All</a>
                        <a href="orders.php?status=pending" class="btn btn-sm <?php echo $statusFilter === 'pending' ? 'btn-warning' : 'btn-outline-warning'; ?>">Pending</a>
                        <a href="orders.php?status=confirmed" class="btn btn-sm <?php echo $statusFilter === 'confirmed' ? 'btn-info' : 'btn-outline-info'; ?>">Confirmed</a>
                        <a href="orders.php?status=preparing" class="btn btn-sm <?php echo $statusFilter === 'preparing' ? 'btn-primary' : 'btn-outline-primary'; ?>">Preparing</a>
                        <a href="orders.php?status=delivered" class="btn btn-sm <?php echo $statusFilter === 'delivered' ? 'btn-success' : 'btn-outline-success'; ?>">Delivered</a>
                        <a href="orders.php?status=cancelled" class="btn btn-sm <?php echo $statusFilter === 'cancelled' ? 'btn-danger' : 'btn-outline-danger'; ?>">Cancelled</a>
                    </div>
                </div>
                
                <div class="table-container">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Items</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($order = $orders->fetch_assoc()): ?>
                                <?php
                                // Get order items count
                                $itemsCount = $conn->query("SELECT SUM(quantity) as count FROM order_items WHERE order_id = " . $order['id'])->fetch_assoc()['count'];
                                ?>
                                <tr>
                                    <td><strong>#<?php echo $order['id']; ?></strong></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($order['user_name']); ?></strong>
                                        <small class="d-block text-muted"><?php echo htmlspecialchars($order['user_email']); ?></small>
                                    </td>
                                    <td><?php echo $itemsCount; ?> items</td>
                                    <td><strong><?php echo formatPrice($order['total_amount']); ?></strong></td>
                                    <td>
                                        <span class="order-status <?php echo $order['status']; ?>">
                                            <?php echo ucfirst($order['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y h:i A', strtotime($order['created_at'])); ?></td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <button type="button" class="btn btn-sm btn-outline-primary" 
                                                    data-bs-toggle="modal" data-bs-target="#orderModal<?php echo $order['id']; ?>">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                    Update
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <form method="POST" class="d-inline">
                                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                            <input type="hidden" name="status" value="confirmed">
                                                            <button type="submit" name="update_status" class="dropdown-item">
                                                                <i class="bi bi-check-circle text-info me-2"></i>Confirmed
                                                            </button>
                                                        </form>
                                                    </li>
                                                    <li>
                                                        <form method="POST" class="d-inline">
                                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                            <input type="hidden" name="status" value="preparing">
                                                            <button type="submit" name="update_status" class="dropdown-item">
                                                                <i class="bi bi-fire text-warning me-2"></i>Preparing
                                                            </button>
                                                        </form>
                                                    </li>
                                                    <li>
                                                        <form method="POST" class="d-inline">
                                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                            <input type="hidden" name="status" value="delivered">
                                                            <button type="submit" name="update_status" class="dropdown-item">
                                                                <i class="bi bi-check-all text-success me-2"></i>Delivered
                                                            </button>
                                                        </form>
                                                    </li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <form method="POST" class="d-inline">
                                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                            <input type="hidden" name="status" value="cancelled">
                                                            <button type="submit" name="update_status" class="dropdown-item text-danger">
                                                                <i class="bi bi-x-circle me-2"></i>Cancelled
                                                            </button>
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                
                                <!-- Order Modal -->
                                <div class="modal fade" id="orderModal<?php echo $order['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Order #<?php echo $order['id']; ?> Details</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row mb-4">
                                                    <div class="col-md-6">
                                                        <h6>Customer Info</h6>
                                                        <p class="mb-1"><strong><?php echo htmlspecialchars($order['user_name']); ?></strong></p>
                                                        <p class="mb-1"><?php echo htmlspecialchars($order['user_email']); ?></p>
                                                        <p class="mb-1"><?php echo htmlspecialchars($order['phone']); ?></p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <h6>Delivery Address</h6>
                                                        <p><?php echo htmlspecialchars($order['delivery_address']); ?></p>
                                                    </div>
                                                </div>
                                                
                                                <h6>Order Items</h6>
                                                <table class="table table-sm">
                                                    <thead>
                                                        <tr>
                                                            <th>Item</th>
                                                            <th>Price</th>
                                                            <th>Qty</th>
                                                            <th>Total</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $items = $conn->query("SELECT oi.*, m.name FROM order_items oi 
                                                                              JOIN menu_items m ON oi.menu_item_id = m.id 
                                                                              WHERE oi.order_id = " . $order['id']);
                                                        while ($item = $items->fetch_assoc()):
                                                        ?>
                                                        <tr>
                                                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                                                            <td><?php echo formatPrice($item['price']); ?></td>
                                                            <td><?php echo $item['quantity']; ?></td>
                                                            <td><?php echo formatPrice($item['price'] * $item['quantity']); ?></td>
                                                        </tr>
                                                        <?php endwhile; ?>
                                                    </tbody>
                                                    <tfoot>
                                                        <tr>
                                                            <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                                            <td><strong><?php echo formatPrice($order['total_amount']); ?></strong></td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                                
                                                <?php if (!empty($order['notes'])): ?>
                                                <h6>Notes</h6>
                                                <p class="text-muted"><?php echo htmlspecialchars($order['notes']); ?></p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
