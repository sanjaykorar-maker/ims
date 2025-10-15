<?php
// Sanjay Computer Academy - Security Functions
// Input validation, CSRF protection, and security measures

// Function to validate email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Function to validate phone number (Indian format)
function validatePhone($phone) {
    return preg_match('/^[6-9]\d{9}$/', $phone);
}

// Function to validate password strength
function validatePassword($password) {
    return strlen($password) >= 6;
}

// Function to validate amount (decimal)
function validateAmount($amount) {
    return is_numeric($amount) && $amount > 0 && $amount <= 999999.99;
}

// Function to validate date
function validateDate($date) {
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
}

// Function to validate file upload
function validateFileUpload($file) {
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    $maxSize = 5 * 1024 * 1024; // 5MB

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return 'Upload error occurred.';
    }

    if (!in_array($file['type'], $allowedTypes)) {
        return 'Only JPG, PNG, and GIF files are allowed.';
    }

    if ($file['size'] > $maxSize) {
        return 'File size must be less than 5MB.';
    }

    return true;
}

// Function to sanitize all POST data
function sanitizePostData() {
    $sanitized = [];
    foreach ($_POST as $key => $value) {
        $sanitized[$key] = sanitize($value);
    }
    return $sanitized;
}

// Function to check if request is POST
function isPost() {
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

// Function to check if request is GET
function isGet() {
    return $_SERVER['REQUEST_METHOD'] === 'GET';
}

// Function to check if request is AJAX
function isAjax() {
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

// CSRF Token Functions
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Function to check if user has permission for action
function hasPermission($action, $resource = null) {
    // Define permissions based on user role
    $permissions = [
        'admin' => [
            'manage_students' => true,
            'manage_teachers' => true,
            'manage_courses' => true,
            'view_reports' => true,
            'manage_notices' => true,
            'manage_settings' => true,
        ],
        'teacher' => [
            'view_students' => true,
            'add_marks' => true,
            'add_fee' => true,
            'view_reports' => true,
        ],
        'student' => [
            'view_profile' => true,
            'view_results' => true,
            'view_fees' => true,
            'download_pdfs' => true,
        ]
    ];

    $userRole = $_SESSION['user_role'] ?? '';
    return isset($permissions[$userRole][$action]) && $permissions[$userRole][$action];
}

// Function to log security events
function logSecurityEvent($event, $details = '') {
    $logFile = '../logs/security.log';
    $timestamp = date('Y-m-d H:i:s');
    $userId = $_SESSION['user_id'] ?? 'unknown';
    $userRole = $_SESSION['user_role'] ?? 'unknown';
    $ipAddress = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

    $logEntry = "[$timestamp] [$userRole:$userId] [$ipAddress] $event";
    if ($details) {
        $logEntry .= " - $details";
    }
    $logEntry .= PHP_EOL;

    // Create logs directory if it doesn't exist
    if (!file_exists('../logs')) {
        mkdir('../logs', 0755, true);
    }

    file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
}

// Function to rate limit login attempts
function checkLoginRateLimit() {
    $maxAttempts = 5;
    $lockoutTime = 15 * 60; // 15 minutes

    $attemptsKey = 'login_attempts_' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    $lockoutKey = 'login_lockout_' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown');

    // Check if currently locked out
    if (isset($_SESSION[$lockoutKey]) && $_SESSION[$lockoutKey] > time()) {
        return false;
    }

    // Get current attempts
    $attempts = $_SESSION[$attemptsKey] ?? 0;

    if ($attempts >= $maxAttempts) {
        $_SESSION[$lockoutKey] = time() + $lockoutTime;
        unset($_SESSION[$attemptsKey]);
        logSecurityEvent('LOGIN_LOCKOUT', 'Too many failed attempts');
        return false;
    }

    return true;
}

// Function to record failed login attempt
function recordFailedLogin() {
    $attemptsKey = 'login_attempts_' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    $_SESSION[$attemptsKey] = ($_SESSION[$attemptsKey] ?? 0) + 1;
    logSecurityEvent('FAILED_LOGIN', 'Invalid credentials provided');
}

// Function to clear login attempts on successful login
function clearLoginAttempts() {
    $attemptsKey = 'login_attempts_' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    $lockoutKey = 'login_lockout_' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    unset($_SESSION[$attemptsKey]);
    unset($_SESSION[$lockoutKey]);
}

// Function to check if IP is blacklisted (basic implementation)
function isIPBlacklisted() {
    $blacklistedIPs = ['192.168.1.100']; // Add suspicious IPs here
    $currentIP = $_SERVER['REMOTE_ADDR'] ?? '';

    return in_array($currentIP, $blacklistedIPs);
}

// Function to validate session
function validateSession() {
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
        return false;
    }

    // Check if session is too old (24 hours)
    if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time']) > 86400) {
        session_destroy();
        return false;
    }

    return true;
}

// Function to regenerate session ID periodically
function regenerateSession() {
    if (!isset($_SESSION['last_regeneration']) ||
        (time() - $_SESSION['last_regeneration']) > 1800) { // 30 minutes
        session_regenerate_id(true);
        $_SESSION['last_regeneration'] = time();
    }
}

// Function to escape HTML for safe output
function escapeHtml($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// Function to check if user owns the resource
function userOwnsResource($resourceType, $resourceId) {
    global $pdo;

    if (!isset($_SESSION['user_id'])) {
        return false;
    }

    $userId = $_SESSION['user_id'];
    $userRole = $_SESSION['user_role'];

    try {
        switch ($resourceType) {
            case 'student':
                if ($userRole === 'student') {
                    $stmt = $pdo->prepare("SELECT id FROM students WHERE id = ? AND id = ?");
                    $stmt->execute([$resourceId, $userId]);
                    return $stmt->fetch() !== false;
                } elseif ($userRole === 'teacher') {
                    // Teachers can access their assigned students
                    $stmt = $pdo->prepare("SELECT s.id FROM students s JOIN teachers t ON s.course_id = t.assigned_course_id WHERE s.id = ? AND t.id = ?");
                    $stmt->execute([$resourceId, $userId]);
                    return $stmt->fetch() !== false;
                }
                return $userRole === 'admin';

            case 'test':
                if ($userRole === 'student') {
                    $stmt = $pdo->prepare("SELECT id FROM tests WHERE id = ? AND student_id = ?");
                    $stmt->execute([$resourceId, $userId]);
                    return $stmt->fetch() !== false;
                }
                return $userRole === 'admin' || $userRole === 'teacher';

            case 'fee':
                if ($userRole === 'student') {
                    $stmt = $pdo->prepare("SELECT id FROM fee_transactions WHERE id = ? AND student_id = ?");
                    $stmt->execute([$resourceId, $userId]);
                    return $stmt->fetch() !== false;
                }
                return $userRole === 'admin' || $userRole === 'teacher';

            default:
                return $userRole === 'admin';
        }
    } catch(PDOException $e) {
        return false;
    }
}

// Initialize security measures
function initSecurity() {
    // Check if IP is blacklisted
    if (isIPBlacklisted()) {
        logSecurityEvent('BLOCKED_IP_ACCESS', 'Blacklisted IP attempted access');
        http_response_code(403);
        die('Access denied.');
    }

    // Validate session if user is logged in
    if (isset($_SESSION['user_id'])) {
        if (!validateSession()) {
            session_destroy();
            header('Location: index.php');
            exit();
        }
        regenerateSession();
    }
}

// Call security initialization
initSecurity();
?>
