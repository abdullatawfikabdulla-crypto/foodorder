<?php
$pageTitle = 'Checkout';
require_once 'includes/header.php';

// Must be logged in
if (!isLoggedIn()) {
    $_SESSION['error'] = 'Please login to checkout';
    redirect('login.php?redirect=checkout.php');
}

// Cart must not be empty
if (empty($_SESSION['cart'])) {
    redirect('cart.php');
}

$conn = getDBConnection();
$errors = [];

// Get user info
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Calculate totals
$subtotal = 0;
$deliveryFee = 2.99;
foreach ($_SESSION['cart'] as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$total = $subtotal + $deliveryFee;

// Handle checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = sanitize($_POST['address']);
    $phone = sanitize($_POST['phone']);
    $notes = sanitize($_POST['notes']);
    
    if (empty($address)) {
        $errors[] = 'Delivery address is required';
    }
    if (empty($phone)) {
        $errors[] = 'Phone number is required';
    }
    
    if (empty($errors)) {
        // Create order
        $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, delivery_address, phone, notes) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("idsss", $_SESSION['user_id'], $total, $address, $phone, $notes);
        
        if ($stmt->execute()) {
            $orderId = $conn->insert_id;
            
            // Insert order items
            $stmtItem = $conn->prepare("INSERT INTO order_items (order_id, menu_item_id, quantity, price) VALUES (?, ?, ?, ?)");
            
            foreach ($_SESSION['cart'] as $itemId => $item) {
                $stmtItem->bind_param("iiid", $orderId, $itemId, $item['quantity'], $item['price']);
                $stmtItem->execute();
            }
            
            // Clear cart
            $_SESSION['cart'] = [];
            
            // Redirect to success
            $_SESSION['success'] = 'Order placed successfully! Order #' . $orderId;
            redirect('order-success.php?id=' . $orderId);
        } else {
            $errors[] = 'Failed to place order. Please try again.';
        }
    }
}
?>

<!-- Page Header -->
<div class="bg-white py-4 border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="cart.php">Cart</a></li>
                <li class="breadcrumb-item active">Checkout</li>
            </ol>
        </nav>
        <h2 class="mb-0"><i class="bi bi-credit-card text-primary me-2"></i>Checkout</h2>
    </div>
</div>

<section class="section-padding">
    <div class="container">
        <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="row">
                <!-- Delivery Information -->
                <div class="col-lg-8 mb-4">
                    <div class="bg-white rounded-3 p-4 shadow-sm mb-4">
                        <h5 class="mb-4"><i class="bi bi-geo-alt text-primary me-2"></i>Delivery Information</h5>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone Number *</label>
                            <input type="tel" class="form-control" id="phone" name="phone" 
                                   value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="address" class="form-label">Delivery Address *</label>
                            <textarea class="form-control" id="address" name="address" rows="3" 
                                      placeholder="Enter your full delivery address" required><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="notes" class="form-label">Order Notes (Optional)</label>
                            <textarea class="form-control" id="notes" name="notes" rows="2" 
                                      placeholder="Any special instructions for your order"></textarea>
                        </div>
                    </div>
                    
                    <!-- Payment Method -->
                    <div class="bg-white rounded-3 p-4 shadow-sm">
                        <h5 class="mb-4"><i class="bi bi-wallet2 text-primary me-2"></i>Payment Method</h5>
                        
                        <div class="form-check mb-3 p-3 border rounded">
                            <input class="form-check-input" type="radio" name="payment" id="cod" value="cod" checked>
                            <label class="form-check-label w-100" for="cod">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>Cash on Delivery</strong>
                                        <p class="text-muted mb-0 small">Pay when you receive your order</p>
                                    </div>
                                    <i class="bi bi-cash-coin fs-4 text-success"></i>
                                </div>
                            </label>
                        </div>
                        
                        <div class="form-check mb-3 p-3 border rounded">
                            <input class="form-check-input" type="radio" name="payment" id="card" value="card">
                            <label class="form-check-label w-100" for="card">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>Credit/Debit Card</strong>
                                        <p class="text-muted mb-0 small">Secure online payment</p>
                                    </div>
                                    <i class="bi bi-credit-card fs-4 text-primary"></i>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="col-lg-4">
                    <div class="order-summary">
                        <h4><i class="bi bi-receipt text-primary me-2"></i>Order Summary</h4>
                        
                        <!-- Cart Items -->
                        <div class="mb-4">
                            <?php foreach ($_SESSION['cart'] as $item): ?>
                            <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                                <div>
                                    <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                                    <small class="text-muted d-block">x<?php echo $item['quantity']; ?></small>
                                </div>
                                <span><?php echo formatPrice($item['price'] * $item['quantity']); ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span><?php echo formatPrice($subtotal); ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Delivery Fee</span>
                            <span><?php echo formatPrice($deliveryFee); ?></span>
                        </div>
                        <div class="summary-row total">
                            <span>Total</span>
                            <span class="text-primary"><?php echo formatPrice($total); ?></span>
                        </div>
                        
                        <hr>
                        
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="bi bi-check-circle me-2"></i>Place Order
                        </button>
                        
                        <p class="text-center text-muted small mt-3">
                            <i class="bi bi-shield-check"></i>
                            Your payment information is secure
                        </p>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
