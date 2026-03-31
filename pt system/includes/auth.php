<?php
/**
 * Authentication & Authorization Module
 * Parent-Teacher Communication System - NIBS Technical College
 * 
 * Handles session management, role-based access control,
 * and protects pages from unauthorized access
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Session timeout - 1 hour (3600 seconds)
define('SESSION_TIMEOUT', 3600);

/**
 * Check if user is logged in and session is valid
 * @return bool
 */
function isLoggedIn() {
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
        return false;
    }
    
    // Check session timeout
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)) {
        session_unset();
        session_destroy();
        return false;
    }
    
    $_SESSION['last_activity'] = time();
    return true;
}

/**
 * Require login - redirect to login page if not authenticated
 */
function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'] ?? 'index.php';
        header('Location: ' . getBaseUrl() . 'login.php?error=session_expired');
        exit;
    }
}

/**
 * Require specific role - redirect to appropriate dashboard if wrong role
 * @param string|array $allowedRoles Role(s) allowed (e.g., 'admin' or ['admin', 'teacher'])
 */
function requireRole($allowedRoles) {
    requireLogin();
    
    $roles = is_array($allowedRoles) ? $allowedRoles : [$allowedRoles];
    
    if (!in_array($_SESSION['user_role'], $roles)) {
        header('Location: ' . getDashboardUrl($_SESSION['user_role']));
        exit;
    }
}

/**
 * Get dashboard URL based on user role
 * @param string $role
 * @return string
 */
function getDashboardUrl($role) {
    $base = getBaseUrl();
    switch ($role) {
        case 'admin': return $base . 'admin/dashboard.php';
        case 'teacher': return $base . 'teacher/dashboard.php';
        case 'parent': return $base . 'parent/dashboard.php';
        default: return $base . 'index.php';
    }
}

/**
 * Get base URL for the application
 * @return string
 */
function getBaseUrl() {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $script = dirname($_SERVER['SCRIPT_NAME']);
    // Remove subdirectory from path for root
    $basePath = str_replace('\\', '/', $script);
    if (strpos($basePath, '/teacher') !== false || strpos($basePath, '/parent') !== false || strpos($basePath, '/admin') !== false) {
        $basePath = dirname(dirname($basePath));
    }
    $basePath = rtrim($basePath, '/');
    return $protocol . '://' . $host . $basePath . '/';
}

/**
 * Get current user data from session
 * @return array|null
 */
function getCurrentUser() {
    if (!isLoggedIn()) return null;
    
    return [
        'id' => $_SESSION['user_id'],
        'name' => $_SESSION['user_name'] ?? '',
        'email' => $_SESSION['user_email'] ?? '',
        'role' => $_SESSION['user_role'] ?? ''
    ];
}

/**
 * Login user and set session
 * @param array $user User data
 */
function loginUser($user) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['last_activity'] = time();
}

/**
 * Logout and destroy session
 */
function logoutUser() {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params["path"], $params["domain"]);
    }
    session_destroy();
}
