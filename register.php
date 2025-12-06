<?php
$pageTitle = 'Register';
require_once 'includes/header.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('index.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = getDBConnection();
    
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];
    
    // Validation
    if (empty($name) || strlen($name) < 3) {
        $errors[] = 'Name must be at least 3 characters';
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email is required';
    }
    
    if (empty($password) || strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters';
    }
    
    if ($password !== $confirmPassword) {
        $errors[] = 'Passwords do not match';
    }
    
    // Check if email exists
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $errors[] = 'Email already registered';
        }
    }
    
    // Handle profile image upload
    $profileImage = 'default.png';
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $maxSize = 2 * 1024 * 1024; // 2MB
        
        if (!in_array($_FILES['profile_image']['type'], $allowedTypes)) {
            $errors[] = 'Only JPG, PNG and GIF images are allowed';
        } elseif ($_FILES['profile_image']['size'] > $maxSize) {
            $errors[] = 'Image size must be less than 2MB';
        } else {
            $ext = pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION);
            $profileImage = 'user_' . time() . '.' . $ext;
            $uploadPath = 'uploads/users/' . $profileImage;
            
            if (!move_uploaded_file($_FILES['profile_image']['tmp_name'], $uploadPath)) {
                $errors[] = 'Failed to upload image';
            }
        }
    }
    
    // Create user
    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $conn->prepare("INSERT INTO users (name, email, phone, password, profile_image) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $phone, $hashedPassword, $profileImage);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = 'Registration successful! Please login.';
            redirect('login.php');
        } else {
            $errors[] = 'Registration failed. Please try again.';
        }
    }
}
?>

<div class="auth-container">
    <div class="container">
        <div class="auth-card mx-auto" style="max-width: 500px;">
            <div class="text-center mb-4">
                <a href="index.php" class="navbar-brand fw-bold fs-3">
                    <i class="bi bi-shop text-primary"></i>
                    <span class="text-primary">Food</span><span class="text-dark">Express</span>
                </a>
            </div>
            
            <h2>Create Account</h2>
            <p class="text-muted text-center mb-4">Join us and start ordering your favorite food</p>
            
            <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                <!-- Profile Image -->
                <div class="text-center mb-4">
                    <div class="position-relative d-inline-block">
                        <img src="https://via.placeholder.com/100x100?text=Photo" 
                             id="profilePreview" 
                             class="rounded-circle" 
                             width="100" height="100" 
                             style="object-fit: cover; border: 3px solid var(--primary-100);">
                        <label for="profile_image" class="position-absolute bottom-0 end-0 bg-primary text-white rounded-circle p-2" 
                               style="cursor: pointer; line-height: 1;">
                            <i class="bi bi-camera"></i>
                        </label>
                        <input type="file" id="profile_image" name="profile_image" class="d-none" accept="image/*"
                               onchange="previewImage(this, 'profilePreview')">
                    </div>
                    <small class="text-muted d-block mt-2">Upload profile photo (optional)</small>
                </div>
                
                <div class="mb-3">
                    <label for="name" class="form-label">Full Name</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" class="form-control" id="name" name="name" 
                               value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>"
                               placeholder="Enter your full name" required minlength="3">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                               placeholder="Enter your email" required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="phone" class="form-label">Phone Number</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-phone"></i></span>
                        <input type="tel" class="form-control" id="phone" name="phone" 
                               value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>"
                               placeholder="Enter your phone number">
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control" id="password" name="password" 
                                   placeholder="Min 6 characters" required minlength="6">
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="confirm_password" class="form-label">Confirm Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                                   placeholder="Repeat password" required>
                        </div>
                    </div>
                </div>
                
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" id="terms" required>
                    <label class="form-check-label" for="terms">
                        I agree to the <a href="#" class="text-primary">Terms of Service</a> and 
                        <a href="#" class="text-primary">Privacy Policy</a>
                    </label>
                </div>
                
                <button type="submit" class="btn btn-primary w-100 btn-lg">
                    <i class="bi bi-person-plus me-2"></i>Create Account
                </button>
            </form>
            
            <div class="divider">
                <span>or sign up with</span>
            </div>
            
            <div class="d-flex gap-3">
                <button class="btn btn-outline-secondary flex-fill">
                    <i class="bi bi-google me-2"></i>Google
                </button>
                <button class="btn btn-outline-secondary flex-fill">
                    <i class="bi bi-facebook me-2"></i>Facebook
                </button>
            </div>
            
            <p class="text-center mt-4 mb-0">
                Already have an account? <a href="login.php" class="text-primary fw-bold">Sign In</a>
            </p>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
