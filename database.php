<?php
/**
 * Database Configuration
 * Food Ordering System
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'food_ordering_db');

// Site settings
define('SITE_NAME', 'FoodExpress');
define('SITE_URL', 'http://localhost/food_ordering_system');
define('UPLOAD_PATH', __DIR__ . '/../uploads/');

$host = "sql100.infinityfree.com"; // اسم الخادم
$db = "if0_40599801_aboodbase";  // اسم قاعدة البيانات بالبادئة التلقائية
$user = "if0_40599801";           // اسم المستخدم للقاعدة
$pass = "NxDiPZSOhV4YwW";
// Create database connection
function getDBConnection() {
    static $conn = null;
    
    if ($conn === null) {
        try {
            $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            
            if ($conn->connect_error) {
                throw new Exception("Connection failed: " . $conn->connect_error);
            }
            
            $conn->set_charset("utf8mb4");
        } catch (Exception $e) {
            die("Database connection error: " . $e->getMessage());
        }
    }
    
    return $conn;
}

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper functions
function sanitize($data) {
    $conn = getDBConnection();
    return htmlspecialchars(strip_tags($conn->real_escape_string(trim($data))));
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function formatPrice($price) {
    return number_format($price, 2) . ' ر.س';
}
?>
