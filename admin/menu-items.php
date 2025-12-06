<?php
$pageTitle = 'Manage Menu Items';
require_once '../config/database.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$conn = getDBConnection();
$errors = [];

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM menu_items WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $_SESSION['success'] = 'Item deleted successfully!';
    }
    redirect('menu-items.php');
}

// Handle add/edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $categoryId = (int)$_POST['category_id'];
    $name = sanitize($_POST['name']);
    $nameAr = sanitize($_POST['name_ar']);
    $description = sanitize($_POST['description']);
    $descriptionAr = sanitize($_POST['description_ar']);
    $price = (float)$_POST['price'];
    $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
    $isAvailable = isset($_POST['is_available']) ? 1 : 0;
    
    // Validation
    if (empty($name)) $errors[] = 'Name is required';
    if ($price <= 0) $errors[] = 'Valid price is required';
    if ($categoryId <= 0) $errors[] = 'Category is required';
    
    // Handle image upload
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (in_array($_FILES['image']['type'], $allowedTypes)) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $image = 'item_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/menu/' . $image);
        }
    }
    
    if (empty($errors)) {
        if ($id > 0) {
            // Update
            $sql = "UPDATE menu_items SET category_id=?, name=?, name_ar=?, description=?, description_ar=?, price=?, is_featured=?, is_available=?";
            $params = [$categoryId, $name, $nameAr, $description, $descriptionAr, $price, $isFeatured, $isAvailable];
            $types = "issssdii";
            
            if (!empty($image)) {
                $sql .= ", image=?";
                $params[] = $image;
                $types .= "s";
            }
            
            $sql .= " WHERE id=?";
            $params[] = $id;
            $types .= "i";
            
            $stmt = $conn->prepare($sql);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            $_SESSION['success'] = 'Item updated successfully!';
        } else {
            // Insert
            $stmt = $conn->prepare("INSERT INTO menu_items (category_id, name, name_ar, description, description_ar, price, image, is_featured, is_available) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("issssdsii", $categoryId, $name, $nameAr, $description, $descriptionAr, $price, $image, $isFeatured, $isAvailable);
            $stmt->execute();
            $_SESSION['success'] = 'Item added successfully!';
        }
        redirect('menu-items.php');
    }
}

// Get categories
$categories = $conn->query("SELECT * FROM categories WHERE status = 'active' ORDER BY name");

// Get menu items
$menuItems = $conn->query("SELECT m.*, c.name as category_name FROM menu_items m 
                           JOIN categories c ON m.category_id = c.id 
                           ORDER BY m.created_at DESC");

// Edit mode
$editItem = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $editItem = $conn->query("SELECT * FROM menu_items WHERE id = $editId")->fetch_assoc();
}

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
            <a href="../logout.php" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </nav>
    
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 admin-sidebar">
                <nav class="nav flex-column py-4">
                    <a class="nav-link" href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
                    <a class="nav-link" href="orders.php">
                        <i class="bi bi-bag"></i> Orders
                        <?php if ($pendingOrders > 0): ?>
                        <span class="badge bg-danger ms-2"><?php echo $pendingOrders; ?></span>
                        <?php endif; ?>
                    </a>
                    <a class="nav-link active" href="menu-items.php"><i class="bi bi-grid"></i> Menu Items</a>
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
                
                <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>
                
                <div class="row">
                    <!-- Add/Edit Form -->
                    <div class="col-lg-4 mb-4">
                        <div class="admin-form">
                            <h5 class="mb-4">
                                <i class="bi bi-plus-circle text-primary me-2"></i>
                                <?php echo $editItem ? 'Edit Item' : 'Add New Item'; ?>
                            </h5>
                            
                            <form method="POST" enctype="multipart/form-data">
                                <?php if ($editItem): ?>
                                <input type="hidden" name="id" value="<?php echo $editItem['id']; ?>">
                                <?php endif; ?>
                                
                                <div class="mb-3">
                                    <label class="form-label">Category *</label>
                                    <select name="category_id" class="form-select" required>
                                        <option value="">Select Category</option>
                                        <?php 
                                        $categories->data_seek(0);
                                        while ($cat = $categories->fetch_assoc()): 
                                        ?>
                                        <option value="<?php echo $cat['id']; ?>" 
                                            <?php echo ($editItem && $editItem['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($cat['name']); ?>
                                        </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Name (English) *</label>
                                    <input type="text" name="name" class="form-control" required
                                           value="<?php echo $editItem ? htmlspecialchars($editItem['name']) : ''; ?>">
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Name (Arabic)</label>
                                    <input type="text" name="name_ar" class="form-control" dir="rtl"
                                           value="<?php echo $editItem ? htmlspecialchars($editItem['name_ar']) : ''; ?>">
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control" rows="2"><?php echo $editItem ? htmlspecialchars($editItem['description']) : ''; ?></textarea>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Description (Arabic)</label>
                                    <textarea name="description_ar" class="form-control" rows="2" dir="rtl"><?php echo $editItem ? htmlspecialchars($editItem['description_ar']) : ''; ?></textarea>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Price (ر.س) *</label>
                                    <input type="number" name="price" class="form-control" step="0.01" min="0" required
                                           value="<?php echo $editItem ? $editItem['price'] : ''; ?>">
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Image</label>
                                    <input type="file" name="image" class="form-control" accept="image/*">
                                    <?php if ($editItem && $editItem['image']): ?>
                                    <img src="../uploads/menu/<?php echo $editItem['image']; ?>" class="img-preview mt-2">
                                    <?php endif; ?>
                                </div>
                                
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured"
                                               <?php echo ($editItem && $editItem['is_featured']) ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="is_featured">Featured Item</label>
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="is_available" id="is_available"
                                               <?php echo (!$editItem || $editItem['is_available']) ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="is_available">Available</label>
                                    </div>
                                </div>
                                
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary flex-fill">
                                        <i class="bi bi-check-circle me-2"></i>
                                        <?php echo $editItem ? 'Update' : 'Add Item'; ?>
                                    </button>
                                    <?php if ($editItem): ?>
                                    <a href="menu-items.php" class="btn btn-outline-secondary">Cancel</a>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Items List -->
                    <div class="col-lg-8">
                        <div class="table-container">
                            <h5 class="mb-4">Menu Items (<?php echo $menuItems->num_rows; ?>)</h5>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Image</th>
                                            <th>Name</th>
                                            <th>Category</th>
                                            <th>Price</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($item = $menuItems->fetch_assoc()): ?>
                                        <tr>
                                            <td>
                                                <img src="assets/images/menu/<?php echo $item['image']; ?>" 
                                                     class="rounded" width="50" height="50" style="object-fit: cover;"
                                                     onerror="this.src='assets/images/menu/default.jpg'">
                                            </td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                                                <?php if ($item['is_featured']): ?>
                                                <span class="badge bg-warning ms-1">Featured</span>
                                                <?php endif; ?>
                                                <small class="d-block text-muted"><?php echo htmlspecialchars($item['name_ar']); ?></small>
                                            </td>
                                            <td><?php echo htmlspecialchars($item['category_name']); ?></td>
                                            <td><strong><?php echo formatPrice($item['price']); ?></strong></td>
                                            <td>
                                                <span class="<?php echo $item['is_available'] ? 'status-active' : 'status-inactive'; ?>">
                                                    <?php echo $item['is_available'] ? 'Available' : 'Unavailable'; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="menu-items.php?edit=<?php echo $item['id']; ?>" class="btn btn-sm btn-outline-primary btn-action">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="menu-items.php?delete=<?php echo $item['id']; ?>" 
                                                   class="btn btn-sm btn-outline-danger btn-action"
                                                   onclick="return confirm('Are you sure you want to delete this item?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
