<?php
/**
 * Application Configuration
 * Parent-Teacher Communication System - NIBS Technical College
 */

// Base path for URLs - works when app is in root or subdirectory
$scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
if (preg_match('#/(teacher|parent|admin)/#', $scriptPath)) {
    $basePath = dirname(dirname($scriptPath));
} else {
    $basePath = dirname($scriptPath);
}
define('BASE_PATH', ($basePath === '.' || $basePath === '/') ? '' : rtrim($basePath, '/') . '/');

// Include database and auth
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/../includes/auth.php';

/**
 * Get full base URL
 */
function baseUrl($path = '') {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $base = rtrim($protocol . '://' . $host . '/' . BASE_PATH, '/');
    return $base . '/' . ltrim($path, '/');
}

/**
 * Get path for internal links (works from root and subfolders teacher/, parent/, admin/)
 */
function url($path) {
    $script = $_SERVER['SCRIPT_NAME'] ?? '';
    $inSubfolder = (strpos($script, '/teacher/') !== false || strpos($script, '\\teacher\\') !== false ||
                    strpos($script, '/parent/') !== false || strpos($script, '\\parent\\') !== false ||
                    strpos($script, '/admin/') !== false || strpos($script, '\\admin\\') !== false);
    $prefix = $inSubfolder ? '../' : '';
    return $prefix . ltrim($path, '/');
}
