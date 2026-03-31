<?php
/**
 * Logout Handler
 * Parent-Teacher Communication System - NIBS Technical College
 * Destroys session and redirects to landing page
 */
require_once __DIR__ . '/config/db_connect.php';
require_once __DIR__ . '/includes/auth.php';

// Log the logout activity if user was logged in
if (isset($_SESSION['user_id'])) {
    $pdo = getDbConnection();
    if ($pdo) {
        $stmt = $pdo->prepare("INSERT INTO logs (activity, user_id, user_role) VALUES (?, ?, ?)");
        $stmt->execute(['User logout', $_SESSION['user_id'], $_SESSION['user_role'] ?? '']);
    }
}

logoutUser();
header('Location: index.php');
exit;
