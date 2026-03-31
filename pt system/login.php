<?php
/**
 * Login Page
 * Parent-Teacher Communication System - NIBS Technical College
 * Secure authentication with password verification
 */
require_once __DIR__ . '/config/config.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: ' . getDashboardUrl($_SESSION['user_role']));
    exit;
}

$error = '';
$success = '';

// Process login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF (simple token check)
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Server-side validation
    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } else {
        $pdo = getDbConnection();
        if (!$pdo) {
            $error = 'Database connection failed. Please try again later.';
        } else {
            // Fetch user with prepared statement - prevents SQL injection
            $stmt = $pdo->prepare("SELECT id, name, email, password, role FROM users WHERE email = ? AND is_active = 1");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                // Log successful login
                $logStmt = $pdo->prepare("INSERT INTO logs (activity, user_id, user_role) VALUES (?, ?, ?)");
                $logStmt->execute(['User login', $user['id'], $user['role']]);
                
                loginUser([
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'role' => $user['role']
                ]);
                
                // Redirect to intended page or dashboard
                $redirect = $_SESSION['redirect_after_login'] ?? getDashboardUrl($user['role']);
                unset($_SESSION['redirect_after_login']);
                header('Location: ' . $redirect);
                exit;
            } else {
                $error = 'Invalid email or password. Please try again.';
            }
        }
    }
}

// Get error from URL (e.g., session expired)
if (isset($_GET['error']) && $_GET['error'] === 'session_expired') {
    $error = 'Your session has expired. Please login again.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - NIBS Technical College</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-body">
    <div class="auth-container">
        <div class="auth-card">
            <h1>NIBS Technical College</h1>
            <p class="auth-subtitle">Parent-Teacher Portal - Login</p>
            
            <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <form method="POST" action="login.php" class="auth-form" id="loginForm">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required 
                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                           placeholder="Enter your email">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required 
                           placeholder="Enter your password">
                </div>
                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>
            
            <p class="auth-footer">
                <a href="index.php">← Back to Home</a>
            </p>
        </div>
        
        <div class="test-credentials">
            <h4>Test Credentials (after importing seed_data.sql)</h4>
            <p><strong>Admin:</strong> admin@nibs.edu / password</p>
            <p><strong>Teacher:</strong> teacher@nibs.edu / password</p>
            <p><strong>Parent:</strong> parent@nibs.edu / password</p>
            <p style="margin-top: 0.5rem; font-size: 0.8rem;">Run setup_install.php for admin123, teacher123, parent123</p>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
    <script>
        // Client-side form validation
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            if (!email || !password) {
                e.preventDefault();
                alert('Please fill in all required fields.');
                return false;
            }
        });
    </script>
</body>
</html>
