<?php
/**
 * Landing Page
 * Parent-Teacher Communication System - NIBS Technical College
 * Redirects logged-in users to their dashboard
 */
require_once __DIR__ . '/config/db_connect.php';
require_once __DIR__ . '/includes/auth.php';

// Redirect authenticated users to their dashboard
if (isLoggedIn()) {
    header('Location: ' . getDashboardUrl($_SESSION['user_role']));
    exit;
}

$pageTitle = 'Home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parent-Teacher Communication System </title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="landing-body">
    <header class="landing-header">
        <div class="container">
            <h1>Study International colledge</h1>
            <p class="tagline">System for Improving Parent-Teacher Communication</p>
        </div>
    </header>

    <main class="landing-main">
        <section class="hero">
            <div class="hero-content">
                <h2>Bridging the Gap Between School and Home</h2>
                <p>Real-time communication, academic monitoring, and seamless collaboration for better student outcomes.</p>
                <div class="hero-features">
                    <div class="feature-card">
                        <span class="feature-icon">✉️</span>
                        <h3>Private Messaging</h3>
                        <p>Direct communication between teachers and parents</p>
                    </div>
                    <div class="feature-card">
                        <span class="feature-icon">📢</span>
                        <h3>Announcements</h3>
                        <p>Class-wide broadcasts and important updates</p>
                    </div>
                    <div class="feature-card">
                        <span class="feature-icon">📊</span>
                        <h3>Progress Tracking</h3>
                        <p>Monitor grades and digital portfolios</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="cta-section">
            <a href="login.php" class="btn btn-primary">Login to Portal</a>
        </section>

        <section class="about-section">
            <h3>About This System</h3>
            <p>A comprehensive web-based platform designed to replace fragmented communication channels (emails, SMS, phone calls) with a unified, secure system. Built as a case study for NIBS Technical College to improve parent-teacher engagement and student success.</p>
        </section>
    </main>

    <footer class="landing-footer">
        <p>&copy; <?php echo date('Y'); ?> NIBS Technical College. Parent-Teacher Communication System.</p>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>
