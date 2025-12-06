<?php
$pageTitle = 'Shopping Cart';
require_once 'includes/header.php';

$conn = getDBConnection();

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $itemId = (int)$_POST['item_id'];
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    
    // Get item details
    $stmt = $conn->prepare("SELECT * FROM menu_items WHERE id = ? AND is_available = 1");
    $stmt->bind_param("i", $itemId);
    $stmt->execute();
    $item = $stmt->get_result()->fetch_assoc();
    
    if ($item) {
        if (isset($_SESSION['cart'][$itemId])) {
            $_SESSION['cart'][$itemId]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$itemId] = [
                'id' => $item['id'],
                'name' => $item['name'],
                'price' => $item['price'],
                'image' => $item['image'],
                'quantity' => $quantity
            ];
        }
        $_SESSION['success'] = 'Item added to cart!';
    }
    redirect('cart.php');
}

// Handle update quantity
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $itemId => $qty) {
        $qty = (int)$qty;
        if ($qty > 0 && $qty <= 10) {
            $_SESSION['cart'][$itemId]['quantity'] = $qty;
        }
    }
    $_SESSION['success'] = 'Cart updated!';
    redirect('cart.php');
}

// Handle remove item
if (isset($_GET['remove'])) {
    $itemId = (int)$_GET['remove'];
    if (isset($_SESSION['cart'][$itemId])) {
        unset($_SESSION['cart'][$itemId]);
        $_SESSION['success'] = 'Item removed from cart!';
    }
    redirect('cart.php');
}

// Handle clear cart
if (isset($_GET['clear'])) {
    $_SESSION['cart'] = [];
    $_SESSION['success'] = 'Cart cleared!';
    redirect('cart.php');
}

// Calculate totals
$subtotal = 0;
$deliveryFee = 2.99;
foreach ($_SESSION['cart'] as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$total = $subtotal + ($subtotal > 0 ? $deliveryFee : 0);
?>

<!-- Page Header -->
<div class="bg-white py-4 border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="menu.php">Menu</a></li>
                <li class="breadcrumb-item active">Cart</li>
            </ol>
        </nav>
        <h2 class="mb-0"><i class="bi bi-cart3 text-primary me-2"></i>Shopping Cart</h2>
    </div>
</div>

<section class="section-padding">
    <div class="container">
        <?php if (empty($_SESSION['cart'])): ?>
        <!-- Empty Cart -->
        <div class="empty-state">
            <i class="bi bi-cart-x display-1"></i>
            <h4 class="mt-3">Your cart is empty</h4>
            <p class="text-muted">Looks like you haven't added any items to your cart yet.</p>
            <a href="menu.php" class="btn btn-primary btn-lg">
                <i class="bi bi-grid me-2"></i>Browse Menu
            </a>
        </div>
        <?php else: ?>
        <div class="row">
            <!-- Cart Items -->
            <div class="col-lg-8 mb-4">
                <form method="POST" id="cartForm">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="mb-0"><?php echo count($_SESSION['cart']); ?> items in cart</h5>
                        <a href="cart.php?clear=1" class="btn btn-outline-danger btn-sm" 
                           onclick="return confirm('Clear all items from cart?')">
                            <i class="bi bi-trash me-1"></i>Clear Cart
                        </a>
                    </div>
                    
                    <?php foreach ($_SESSION['cart'] as $itemId => $item): ?>
                    <div class="cart-item" id="cart-item-<?php echo $itemId; ?>">
                        <div class="row align-items-center">
                            <div class="col-md-2">
                                <img src="https://via.placeholder.com/80x80?text=<?php echo urlencode($item['name']); ?>" 
                                     alt="<?php echo htmlspecialchars($item['name']); ?>" 
                                     class="img-fluid rounded">
                            </div>
                            <div class="col-md-4">
                                <h6 class="mb-1"><?php echo htmlspecialchars($item['name']); ?></h6>
                                <p class="text-muted mb-0 small">Unit Price: <?php echo formatPrice($item['price']); ?></p>
                            </div>
                            <div class="col-md-3">
                                <div class="quantity-control">
                                    <button type="button" class="qty-decrease" data-item-id="<?php echo $itemId; ?>">
                                        <i class="bi bi-dash"></i>
                                    </button>
                                    <input type="number" name="quantity[<?php echo $itemId; ?>]" 
                                           value="<?php echo $item['quantity']; ?>" 
                                           min="1" max="10" class="form-control text-center qty-input" style="width: 60px;">
                                    <button type="button" class="qty-increase" data-item-id="<?php echo $itemId; ?>">
                                        <i class="bi bi-plus"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-2 text-end">
                                <span class="fw-bold text-primary" id="item-total-<?php echo $itemId; ?>">
                                    <?php echo formatPrice($item['price'] * $item['quantity']); ?>
                                </span>
                            </div>
                            <div class="col-md-1 text-end">
                                <a href="cart.php?remove=<?php echo $itemId; ?>" class="btn btn-outline-danger btn-sm"
                                   onclick="return confirm('Remove this item?')">
                                    <i class="bi bi-x-lg"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    
                    <div class="d-flex justify-content-between mt-4">
                        <a href="menu.php" class="btn btn-outline-primary">
                            <i class="bi bi-arrow-left me-2"></i>Continue Shopping
                        </a>
                        <button type="submit" name="update_cart" class="btn btn-secondary">
                            <i class="bi bi-arrow-clockwise me-2"></i>Update Cart
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Order Summary -->
            <div class="col-lg-4">
                <div class="order-summary">
                    <h4><i class="bi bi-receipt text-primary me-2"></i>Order Summary</h4>
                    
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span id="subtotal"><?php echo formatPrice($subtotal); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Delivery Fee</span>
                        <span><?php echo formatPrice($deliveryFee); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Tax (0%)</span>
                        <span>0.00 ر.س</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total</span>
                        <span id="total" class="text-primary"><?php echo formatPrice($total); ?></span>
                    </div>
                    
                    <hr>
                    
                    <!-- Promo Code -->
                    <div class="mb-4">
                        <label class="form-label">Promo Code</label>
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Enter code">
                            <button class="btn btn-outline-primary" type="button">Apply</button>
                        </div>
                    </div>
                    
                    <?php if (isLoggedIn()): ?>
                    <a href="checkout.php" class="btn btn-primary btn-lg w-100">
                        <i class="bi bi-credit-card me-2"></i>Proceed to Checkout
                    </a>
                    <?php else: ?>
                    <a href="login.php?redirect=checkout.php" class="btn btn-primary btn-lg w-100">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Login to Checkout
                    </a>
                    <p class="text-center mt-3 text-muted small">
                        Don't have an account? <a href="register.php">Sign up</a>
                    </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
