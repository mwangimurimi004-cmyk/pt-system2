<?php
/**
 * One-time Setup Script - Creates admin user with custom password
 * Run this after importing schema.sql to set proper test credentials
 * DELETE THIS FILE after installation for security
 * 
 * Test credentials after running this script:
 * Admin: admin@nibs.edu / admin123
 * Teacher: teacher@nibs.edu / teacher123  
 * Parent: parent@nibs.edu / parent123
 */
require_once __DIR__ . '/config/db_connect.php';

$pdo = getDbConnection();
if (!$pdo) {
    die('Database connection failed. Check config/db_connect.php');
}

$updates = [
    ['admin@nibs.edu', password_hash('admin123', PASSWORD_DEFAULT)],
    ['teacher@nibs.edu', password_hash('teacher123', PASSWORD_DEFAULT)],
    ['parent@nibs.edu', password_hash('parent123', PASSWORD_DEFAULT)],
];

$stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
foreach ($updates as $u) {
    $stmt->execute([$u[1], $u[0]]);
}

echo "Setup complete! Test credentials:\n";
echo "Admin: admin@nibs.edu / admin123\n";
echo "Teacher: teacher@nibs.edu / teacher123\n";
echo "Parent: parent@nibs.edu / parent123\n";
echo "\nIMPORTANT: Delete this setup_install.php file for security.\n";
