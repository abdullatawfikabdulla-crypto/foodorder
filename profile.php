<?php
$pageTitle = 'My Profile';
require_once 'includes/header.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$conn = getDBConnection();
$errors = [];
$success = false;

// Get user info
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    
    if (empty($name) || strlen($name) < 3) {
        $errors[] = 'Name must be at least 3 characters';
    }
    
    // Handle profile image upload
    $profileImage = $user['profile_image'];
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $maxSize = 2 * 1024 * 1024;
        
        if (!in_array($_FILES['profile_image']['type'], $allowedTypes)) {
            $errors[] = 'Only JPG, PNG and GIF images are allowed';
        } elseif ($_FILES['profile_image']['size'] > $maxSize) {
            $errors[] = 'Image size must be less than 2MB';
        } else {
            $ext = pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION);
            $profileImage = 'user_' . $_SESSION['user_id'] . '_' . time() . '.' . $ext;
            $uploadPath = 'uploads/users/' . $profileImage;
            
            if (!move_uploaded_file($_FILES['profile_image']['tmp_name'], $uploadPath)) {
                $errors[] = 'Failed to upload image';
            }
        }
    }
    
    // Handle password change
    if (!empty($_POST['new_password'])) {
        if (empty($_POST['current_password'])) {
            $errors[] = 'Current password is required';
        } elseif (!password_verify($_POST['current_password'], $user['password'])) {
            $errors[] = 'Current password is incorrect';
        } elseif (strlen($_POST['new_password']) < 6) {
            $errors[] = 'New password must be at least 6 characters';
        } elseif ($_POST['new_password'] !== $_POST['confirm_password']) {
            $errors[] = 'New passwords do not match';
        }
    }
    
    if (empty($errors)) {
        $sql = "UPDATE users SET name = ?, phone = ?, address = ?, profile_image = ?";
        $params = [$name, $phone, $address, $profileImage];
        $types = "ssss";
        
        if (!empty($_POST['new_password'])) {
            $sql .= ", password = ?";
            $params[] = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
            $types .= "s";
        }
        
        $sql .= " WHERE id = ?";
        $params[] = $_SESSION['user_id'];
        $types .= "i";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        
        if ($stmt->execute()) {
            $_SESSION['user_name'] = $name;
            $_SESSION['profile_image'] = $profileImage;
            $_SESSION['success'] = 'Profile updated successfully!';
            redirect('profile.php');
        } else {
            $errors[] = 'Failed to update profile';
        }
    }
}

// Get order stats
$statsStmt = $conn->prepare("SELECT COUNT(*) as total_orders, SUM(total_amount) as total_spent FROM orders WHERE user_id = ?");
$statsStmt->bind_param("i", $_SESSION['user_id']);
$statsStmt->execute();
$stats = $statsStmt->get_result()->fetch_assoc();
?>

<!-- Profile Header -->
<div class="profile-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="d-flex align-items-center gap-4">
                    <img src="<?php echo $user['profile_image'] !== 'default.png' ? 'uploads/users/' . $user['profile_image'] : 'assets/images/users/default.png'; ?>" 
                         alt="Profile" class="profile-avatar">
                    <div>
                        <h2 class="mb-1"><?php echo htmlspecialchars($user['name']); ?></h2>
                        <p class="mb-0 opacity-75">
                            <i class="bi bi-envelope me-2"></i><?php echo htmlspecialchars($user['email']); ?>
                        </p>
                        <p class="mb-0 opacity-75">
                            <i class="bi bi-calendar me-2"></i>Member since <?php echo date('M Y', strtotime($user['created_at'])); ?>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <div class="d-flex justify-content-md-end gap-4">
                    <div class="text-center">
                        <h4 class="mb-0"><?php echo $stats['total_orders'] ?? 0; ?></h4>
                        <small class="opacity-75">Orders</small>
                    </div>
                    <div class="text-center">
                        <h4 class="mb-0"><?php echo formatPrice($stats['total_spent'] ?? 0); ?></h4>
                        <small class="opacity-75">Total Spent</small>
                    </div>
                </div>
            </div>
        </div>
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
        
        <div class="row">
            <div class="col-lg-8">
                <div class="bg-white rounded-3 shadow-sm p-4 mb-4">
                    <h5 class="mb-4"><i class="bi bi-person text-primary me-2"></i>Personal Information</h5>
                    
                    <form method="POST" enctype="multipart/form-data">
                        <!-- Profile Image -->
                        <div class="mb-4">
                            <label class="form-label">Profile Photo</label>
                            <div class="d-flex align-items-center gap-3">
                                <img src="<?php echo $user['profile_image'] !== 'default.png' ? 'uploads/users/' . $user['profile_image'] : 'assets/images/users/default.png'; ?>" 
                                     id="profilePreview" class="rounded-circle" width="80" height="80" style="object-fit: cover;">
                                <div>
                                    <input type="file" id="profile_image" name="profile_image" class="form-control" accept="image/*"
                                           onchange="previewImage(this, 'profilePreview')">
                                    <small class="text-muted">Max 2MB. JPG, PNG or GIF</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       value="<?php echo htmlspecialchars($user['name']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
                                <small class="text-muted">Email cannot be changed</small>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="phone" name="phone" 
                                   value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                        </div>
                        
                        <div class="mb-4">
                            <label for="address" class="form-label">Delivery Address</label>
                            <textarea class="form-control" id="address" name="address" rows="3"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                        </div>
                        
                        <hr class="my-4">
                        
                        <h5 class="mb-4"><i class="bi bi-lock text-primary me-2"></i>Change Password</h5>
                        
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Current Password</label>
                            <input type="password" class="form-control" id="current_password" name="current_password">
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="new_password" class="form-label">New Password</label>
                                <input type="password" class="form-control" id="new_password" name="new_password">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="confirm_password" class="form-label">Confirm New Password</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-end gap-3">
                            <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="bg-white rounded-3 shadow-sm p-4 mb-4">
                    <h6 class="mb-3">Quick Links</h6>
                    <div class="list-group list-group-flush">
                        <a href="orders.php" class="list-group-item list-group-item-action d-flex align-items-center">
                            <i class="bi bi-bag text-primary me-3"></i>My Orders
                        </a>
                        <a href="cart.php" class="list-group-item list-group-item-action d-flex align-items-center">
                            <i class="bi bi-cart text-primary me-3"></i>Shopping Cart
                        </a>
                        <a href="menu.php" class="list-group-item list-group-item-action d-flex align-items-center">
                            <i class="bi bi-grid text-primary me-3"></i>Browse Menu
                        </a>
                    </div>
                </div>
                
                <div class="bg-white rounded-3 shadow-sm p-4">
                    <h6 class="mb-3">Account Actions</h6>
                    <a href="logout.php" class="btn btn-outline-danger w-100">
                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
