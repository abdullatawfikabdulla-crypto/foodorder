<?php
$pageTitle = 'Manage Categories';
require_once '../config/database.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$conn = getDBConnection();

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $_SESSION['success'] = 'Category deleted successfully!';
    }
    redirect('categories.php');
}

// Handle add/edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $name = sanitize($_POST['name']);
    $nameAr = sanitize($_POST['name_ar']);
    $description = sanitize($_POST['description']);
    $status = sanitize($_POST['status']);
    
    if ($id > 0) {
        $stmt = $conn->prepare("UPDATE categories SET name=?, name_ar=?, description=?, status=? WHERE id=?");
        $stmt->bind_param("ssssi", $name, $nameAr, $description, $status, $id);
        $stmt->execute();
        $_SESSION['success'] = 'Category updated successfully!';
    } else {
        $stmt = $conn->prepare("INSERT INTO categories (name, name_ar, description, status) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $nameAr, $description, $status);
        $stmt->execute();
        $_SESSION['success'] = 'Category added successfully!';
    }
    redirect('categories.php');
}

// Get categories
$categories = $conn->query("SELECT c.*, (SELECT COUNT(*) FROM menu_items WHERE category_id = c.id) as items_count 
                            FROM categories c ORDER BY c.name");

// Edit mode
$editCat = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $editCat = $conn->query("SELECT * FROM categories WHERE id = $editId")->fetch_assoc();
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
                    <a class="nav-link" href="menu-items.php"><i class="bi bi-grid"></i> Menu Items</a>
                    <a class="nav-link active" href="categories.php"><i class="bi bi-tags"></i> Categories</a>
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
                
                <div class="row">
                    <!-- Add/Edit Form -->
                    <div class="col-lg-4 mb-4">
                        <div class="admin-form">
                            <h5 class="mb-4">
                                <i class="bi bi-plus-circle text-primary me-2"></i>
                                <?php echo $editCat ? 'Edit Category' : 'Add New Category'; ?>
                            </h5>
                            
                            <form method="POST">
                                <?php if ($editCat): ?>
                                <input type="hidden" name="id" value="<?php echo $editCat['id']; ?>">
                                <?php endif; ?>
                                
                                <div class="mb-3">
                                    <label class="form-label">Name (English) *</label>
                                    <input type="text" name="name" class="form-control" required
                                           value="<?php echo $editCat ? htmlspecialchars($editCat['name']) : ''; ?>">
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Name (Arabic)</label>
                                    <input type="text" name="name_ar" class="form-control" dir="rtl"
                                           value="<?php echo $editCat ? htmlspecialchars($editCat['name_ar']) : ''; ?>">
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control" rows="3"><?php echo $editCat ? htmlspecialchars($editCat['description']) : ''; ?></textarea>
                                </div>
                                
                                <div class="mb-4">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-select">
                                        <option value="active" <?php echo ($editCat && $editCat['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                                        <option value="inactive" <?php echo ($editCat && $editCat['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                                    </select>
                                </div>
                                
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary flex-fill">
                                        <i class="bi bi-check-circle me-2"></i>
                                        <?php echo $editCat ? 'Update' : 'Add Category'; ?>
                                    </button>
                                    <?php if ($editCat): ?>
                                    <a href="categories.php" class="btn btn-outline-secondary">Cancel</a>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Categories List -->
                    <div class="col-lg-8">
                        <div class="table-container">
                            <h5 class="mb-4">Categories (<?php echo $categories->num_rows; ?>)</h5>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Arabic Name</th>
                                            <th>Items</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($cat = $categories->fetch_assoc()): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($cat['name']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($cat['name_ar']); ?></td>
                                            <td><span class="badge bg-primary"><?php echo $cat['items_count']; ?> items</span></td>
                                            <td>
                                                <span class="<?php echo $cat['status'] == 'active' ? 'status-active' : 'status-inactive'; ?>">
                                                    <?php echo ucfirst($cat['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="categories.php?edit=<?php echo $cat['id']; ?>" class="btn btn-sm btn-outline-primary btn-action">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="categories.php?delete=<?php echo $cat['id']; ?>" 
                                                   class="btn btn-sm btn-outline-danger btn-action"
                                                   onclick="return confirm('This will also delete all items in this category. Continue?')">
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
