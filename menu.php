<?php
$pageTitle = 'Menu';
require_once 'includes/header.php';

$conn = getDBConnection();

// Get categories
$categories = $conn->query("SELECT * FROM categories WHERE status = 'active' ORDER BY name");

// Get selected category
$selectedCategory = isset($_GET['category']) ? (int)$_GET['category'] : 0;

// Build query for menu items
$sql = "SELECT m.*, c.name as category_name FROM menu_items m 
        JOIN categories c ON m.category_id = c.id 
        WHERE m.is_available = 1";

if ($selectedCategory > 0) {
    $sql .= " AND m.category_id = $selectedCategory";
}

// Search functionality
$searchQuery = '';
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $searchQuery = sanitize($_GET['search']);
    $sql .= " AND (m.name LIKE '%$searchQuery%' OR m.description LIKE '%$searchQuery%')";
}

$sql .= " ORDER BY m.is_featured DESC, m.name ASC";
$menuItems = $conn->query($sql);
?>

<!-- Page Header -->
<div class="bg-white py-4 border-bottom">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-2">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active">Menu</li>
                    </ol>
                </nav>
                <h2 class="mb-0">Our Menu</h2>
            </div>
            <div class="col-md-6">
                <form method="GET" class="d-flex gap-2">
                    <div class="search-box flex-grow-1">
                        <i class="bi bi-search"></i>
                        <input type="text" name="search" id="searchInput" class="form-control" 
                               placeholder="Search for food..." value="<?php echo htmlspecialchars($searchQuery); ?>">
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<section class="section-padding">
    <div class="container">
        <div class="row">
            <!-- Sidebar Filters -->
            <div class="col-lg-3 mb-4">
                <div class="bg-white rounded-3 p-4 shadow-sm sticky-top" style="top: 100px;">
                    <h5 class="mb-3">
                        <i class="bi bi-funnel text-primary me-2"></i>Categories
                    </h5>
                    
                    <div class="list-group list-group-flush">
                        <a href="menu.php" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?php echo $selectedCategory == 0 ? 'active' : ''; ?>">
                            All Items
                            <span class="badge bg-primary rounded-pill"><?php echo $menuItems->num_rows; ?></span>
                        </a>
                        <?php while ($cat = $categories->fetch_assoc()): ?>
                        <a href="menu.php?category=<?php echo $cat['id']; ?>" 
                           class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?php echo $selectedCategory == $cat['id'] ? 'active' : ''; ?>">
                            <?php echo htmlspecialchars($cat['name']); ?>
                            <small class="text-muted"><?php echo htmlspecialchars($cat['name_ar']); ?></small>
                        </a>
                        <?php endwhile; ?>
                    </div>
                    
                    <hr class="my-4">
                    
                    <!-- Price Filter -->
                    <h5 class="mb-3">
                        <i class="bi bi-cash text-primary me-2"></i>Price Range
                    </h5>
                    <div class="mb-3">
                        <input type="range" class="form-range price-range" min="0" max="50" step="5" id="priceRange">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">0 ر.س</span>
                            <span class="text-muted" id="priceValue">50 ر.س</span>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <!-- Special Filters -->
                    <h5 class="mb-3">
                        <i class="bi bi-star text-primary me-2"></i>Special
                    </h5>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="featuredOnly">
                        <label class="form-check-label" for="featuredOnly">Featured Only</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="offers">
                        <label class="form-check-label" for="offers">On Sale</label>
                    </div>
                </div>
            </div>
            
            <!-- Menu Items Grid -->
            <div class="col-lg-9">
                <?php if ($menuItems->num_rows > 0): ?>
                <div class="row g-4" id="menuGrid">
                    <?php while ($item = $menuItems->fetch_assoc()): ?>
                    <div class="col-md-6 col-xl-4">
                        <div class="food-card" data-category-id="<?php echo $item['category_id']; ?>">
                            <div class="card-img-wrapper">
                                <img src="assets/images/menu/<?php echo $item['image']; ?>" 
                                     alt="<?php echo htmlspecialchars($item['name']); ?>" 
                                     onerror="this.src='assets/images/menu/default.jpg'">
                                <?php if ($item['is_featured']): ?>
                                <span class="badge-featured">
                                    <i class="bi bi-star-fill me-1"></i>Featured
                                </span>
                                <?php endif; ?>
                            </div>
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge-category"><?php echo htmlspecialchars($item['category_name']); ?></span>
                                </div>
                                <h5 class="card-title"><?php echo htmlspecialchars($item['name']); ?></h5>
                                <p class="card-text text-muted small"><?php echo htmlspecialchars($item['name_ar']); ?></p>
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
                <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-search display-1"></i>
                    <h4 class="mt-3">No items found</h4>
                    <p class="text-muted">Try adjusting your search or filter criteria.</p>
                    <a href="menu.php" class="btn btn-primary">View All Menu</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<script>
// Price range filter
document.getElementById('priceRange').addEventListener('input', function() {
    document.getElementById('priceValue').textContent = this.value + ' ر.س';
});
</script>

<?php require_once 'includes/footer.php'; ?>
