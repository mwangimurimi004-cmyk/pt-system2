<?php
/**
 * User Registration (Admin Only)
 * Parent-Teacher Communication System - NIBS Technical College
 * Admin creates Teacher and Parent accounts - public page shows message
 */
require_once __DIR__ . '/config/config.php';

// Only admin can create accounts - redirect others
if (isLoggedIn()) {
    if ($_SESSION['user_role'] === 'admin') {
        header('Location: ' . url('admin/manage_users.php?action=create'));
        exit;
    }
    header('Location: ' . getDashboardUrl($_SESSION['user_role']));
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration - NIBS Technical College</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-body">
    <div class="auth-container">
        <div class="auth-card">
            <h1>Account Registration</h1>
            <p class="auth-subtitle">NIBS Technical College - Parent-Teacher Portal</p>
            
            <div class="alert alert-info">
                <strong>Admin Creates Accounts</strong><br>
                Teacher and Parent accounts are created by the Administrator. 
                Please contact your school administrator to get an account, or login if you already have credentials.
            </div>
            
            <div class="auth-actions">
                <a href="login.php" class="btn btn-primary">Go to Login</a>
                <a href="index.php" class="btn btn-secondary">Back to Home</a>
            </div>
        </div>
    </div>
</body>
</html>
