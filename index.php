<?php
$pageTitle = 'Home';
require_once 'includes/header.php';

// Get featured items
$conn = getDBConnection();
$featuredItems = $conn->query("SELECT m.*, c.name as category_name FROM menu_items m 
                               JOIN categories c ON m.category_id = c.id 
                               WHERE m.is_featured = 1 AND m.is_available = 1 
                               LIMIT 6");

// Get categories
$categories = $conn->query("SELECT * FROM categories WHERE status = 'active' LIMIT 6");
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-7">
                <h1 class="display-4 fw-bold">Deliciously Crafted,<br>Delivered Fast</h1>
                <p class="lead mb-4">Experience the finest ingredients from the comfort of your home. Fresh, fast, and always delicious.</p>
                <div class="d-flex gap-3">
                    <a href="menu.php" class="btn btn-primary btn-lg px-5">
                        <i class="bi bi-grid me-2"></i>Order Now
                    </a>
                    <a href="#featured" class="btn btn-outline-light btn-lg px-4">
                        <i class="bi bi-arrow-down me-2"></i>Explore Menu
                    </a>
                </div>
                
                <!-- Stats -->
                <div class="row mt-5 pt-4">
                    <div class="col-4">
                        <h3 class="fw-bold mb-0">500+</h3>
                        <p class="mb-0 opacity-75">Happy Customers</p>
                    </div>
                    <div class="col-4">
                        <h3 class="fw-bold mb-0">50+</h3>
                        <p class="mb-0 opacity-75">Menu Items</p>
                    </div>
                    <div class="col-4">
                        <h3 class="fw-bold mb-0">30min</h3>
                        <p class="mb-0 opacity-75">Fast Delivery</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="section-padding bg-white">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="icon">
                        <i class="bi bi-truck"></i>
                    </div>
                    <h4>Fast Delivery</h4>
                    <p class="text-muted">Get your food delivered in 30 minutes or less.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h4>Fresh & Quality</h4>
                    <p class="text-muted">We use only the freshest ingredients.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="icon">
                        <i class="bi bi-credit-card"></i>
                    </div>
                    <h4>Easy Payment</h4>
                    <p class="text-muted">Multiple payment options available.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title d-inline-block">Browse Categories</h2>
            <p class="text-muted">Choose from our wide variety of food categories</p>
        </div>
        
        <div class="row g-4">
            <?php while ($category = $categories->fetch_assoc()): ?>
            <div class="col-6 col-md-4 col-lg-2">
                <a href="menu.php?category=<?php echo $category['id']; ?>" class="text-decoration-none">
                    <div class="category-card">
                        <img src="assets/images/categories/<?php echo $category['image']; ?>" 
                             alt="<?php echo htmlspecialchars($category['name']); ?>" 
                             class="mb-2"
                             onerror="this.src='assets/images/categories/default.jpg'">
                        <h6 class="mb-0"><?php echo htmlspecialchars($category['name']); ?></h6>
                        <small class="text-muted"><?php echo htmlspecialchars($category['name_ar']); ?></small>
                    </div>
                </a>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- Featured Items Section -->
<section id="featured" class="section-padding bg-white">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="section-title">Featured Dishes</h2>
                <p class="text-muted mb-0">Our most popular and loved dishes</p>
            </div>
            <a href="menu.php" class="btn btn-outline-primary">
                View All <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
        
        <div class="row g-4">
            <?php while ($item = $featuredItems->fetch_assoc()): ?>
            <div class="col-md-6 col-lg-4">
                <div class="food-card" data-category-id="<?php echo $item['category_id']; ?>">
                    <div class="card-img-wrapper">
                        <img src="assets/images/menu/<?php echo $item['image']; ?>" 
                             alt="<?php echo htmlspecialchars($item['name']); ?>"
                             onerror="this.src='assets/images/menu/default.jpg'">
                        <span class="badge-featured">
                            <i class="bi bi-star-fill me-1"></i>Featured
                        </span>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge-category"><?php echo htmlspecialchars($item['category_name']); ?></span>
                        </div>
                        <h5 class="card-title"><?php echo htmlspecialchars($item['name']); ?></h5>
                        <p class="card-text"><?php echo htmlspecialchars($item['description']); ?></p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="price"><?php echo formatPrice($item['price']); ?></span>
                            <button class="btn btn-primary btn-add-cart" 
                                    data-item-id="<?php echo $item['id']; ?>"
                                    data-item-name="<?php echo htmlspecialchars($item['name']); ?>"
                                    data-item-price="<?php echo $item['price']; ?>">
                                <i class="bi bi-cart-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title d-inline-block">How It Works</h2>
            <p class="text-muted">Order your favorite food in 3 simple steps</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="text-center">
                    <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px; font-size: 2rem;">
                        1
                    </div>
                    <h4>Choose Your Food</h4>
                    <p class="text-muted">Browse our menu and select your favorite dishes.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center">
                    <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px; font-size: 2rem;">
                        2
                    </div>
                    <h4>Place Your Order</h4>
                    <p class="text-muted">Add items to cart and complete checkout.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center">
                    <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px; font-size: 2rem;">
                        3
                    </div>
                    <h4>Enjoy Your Meal</h4>
                    <p class="text-muted">Receive fresh food delivered to your door.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="section-padding bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title d-inline-block">What Customers Say</h2>
            <p class="text-muted">Hear from our satisfied customers</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="testimonial-card">
                    <img src="https://via.placeholder.com/80x80?text=User1" alt="Customer">
                    <div class="stars">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>
                    <p class="mb-3">"Amazing food and super fast delivery! The burgers are absolutely delicious."</p>
                    <h6 class="mb-0">John Doe</h6>
                    <small class="text-muted">Regular Customer</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="testimonial-card">
                    <img src="https://via.placeholder.com/80x80?text=User2" alt="Customer">
                    <div class="stars">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>
                    <p class="mb-3">"Best pizza in town! I order from FoodExpress every weekend."</p>
                    <h6 class="mb-0">Sarah Smith</h6>
                    <small class="text-muted">Verified Buyer</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="testimonial-card">
                    <img src="https://via.placeholder.com/80x80?text=User3" alt="Customer">
                    <div class="stars">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-half"></i>
                    </div>
                    <p class="mb-3">"Great variety of food options and excellent customer service!"</p>
                    <h6 class="mb-0">Mike Johnson</h6>
                    <small class="text-muted">Food Lover</small>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter -->
<section class="section-padding bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h3 class="mb-2">Subscribe to Our Newsletter</h3>
                <p class="mb-0 opacity-75">Get exclusive offers and updates delivered to your inbox.</p>
            </div>
            <div class="col-lg-6">
                <form class="d-flex gap-2">
                    <input type="email" class="form-control form-control-lg" placeholder="Enter your email">
                    <button type="submit" class="btn btn-light btn-lg px-4">Subscribe</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
