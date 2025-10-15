<?php
// Sanjay Computer Academy - Database Configuration
// PDO Database Connection

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'sanjay_computer_academy');
define('DB_USER', 'root');
define('DB_PASS', '');

// Site configuration
define('SITE_NAME', 'Sanjay Computer Academy');
define('SITE_URL', 'http://localhost/sanjay-computer-academy/');
define('UPLOAD_PATH', 'uploads/');

// Create PDO connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Function to sanitize input data
function sanitize($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Function to generate receipt number
function generateReceiptNo() {
    $year = date('Y');
    $prefix = 'SCA-' . $year . '-';

    // Get the last receipt number for this year
    global $pdo;
    $stmt = $pdo->prepare("SELECT receipt_no FROM fee_transactions WHERE receipt_no LIKE ? ORDER BY id DESC LIMIT 1");
    $stmt->execute([$prefix . '%']);

    $lastReceipt = $stmt->fetch();
    if ($lastReceipt) {
        $lastNumber = intval(substr($lastReceipt['receipt_no'], -3));
        $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
    } else {
        $newNumber = '001';
    }

    return $prefix . $newNumber;
}

// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_role']);
}

// Function to check if current user has specific role
function hasRole($role) {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === $role;
}

// Function to redirect if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: index.php');
        exit();
    }
}

// Function to redirect based on role
function redirectByRole() {
    if (!isLoggedIn()) {
        header('Location: index.php');
        exit();
    }

    $role = $_SESSION['user_role'];
    switch ($role) {
        case 'admin':
            header('Location: admin/dashboard.php');
            break;
        case 'teacher':
            header('Location: teacher/dashboard.php');
            break;
        case 'student':
            header('Location: student/dashboard.php');
            break;
        default:
            header('Location: index.php');
    }
    exit();
}

// Function to get user data by ID and role
function getUserData($userId, $role) {
    global $pdo;

    switch ($role) {
        case 'admin':
            $stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
            break;
        case 'teacher':
            $stmt = $pdo->prepare("SELECT t.*, c.course_name FROM teachers t LEFT JOIN courses c ON t.assigned_course_id = c.id WHERE t.id = ?");
            break;
        case 'student':
            $stmt = $pdo->prepare("SELECT s.*, c.course_name FROM students s LEFT JOIN courses c ON s.course_id = c.id WHERE s.id = ?");
            break;
        default:
            return false;
    }

    $stmt->execute([$userId]);
    return $stmt->fetch();
}

// Function to upload file
function uploadFile($file, $targetDir = 'uploads/') {
    $targetFile = $targetDir . basename($file["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    // Check if image file is a actual image or fake image
    $check = getimagesize($file["tmp_name"]);
    if ($check === false) {
        return ['error' => 'File is not an image.'];
    }

    // Check file size (5MB limit)
    if ($file["size"] > 5000000) {
        return ['error' => 'Sorry, your file is too large.'];
    }

    // Allow certain file formats
    if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
        return ['error' => 'Sorry, only JPG, JPEG, PNG & GIF files are allowed.'];
    }

    // Generate unique filename
    $newFileName = uniqid() . '.' . $imageFileType;
    $targetFile = $targetDir . $newFileName;

    if (move_uploaded_file($file["tmp_name"], $targetFile)) {
        return ['success' => true, 'filename' => $newFileName];
    } else {
        return ['error' => 'Sorry, there was an error uploading your file.'];
    }
}

// Function to get dashboard statistics
function getDashboardStats() {
    global $pdo;

    $stats = [];

    // Total students
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM students");
    $stats['total_students'] = $stmt->fetch()['total'];

    // Total teachers
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM teachers");
    $stats['total_teachers'] = $stmt->fetch()['total'];

    // Total courses
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM courses");
    $stats['total_courses'] = $stmt->fetch()['total'];

    // Pending fee (sum of balance_fee from students)
    $stmt = $pdo->query("SELECT SUM(balance_fee) as total FROM students");
    $stats['pending_fee'] = $stmt->fetch()['total'] ?? 0;

    // Recent notices
    $stmt = $pdo->query("SELECT * FROM notices ORDER BY date DESC LIMIT 5");
    $stats['recent_notices'] = $stmt->fetchAll();

    return $stats;
}

// Function to format currency
function formatCurrency($amount) {
    return '₹' . number_format($amount, 2);
}

// Function to format date
function formatDate($date) {
    return date('d M Y', strtotime($date));
}

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
