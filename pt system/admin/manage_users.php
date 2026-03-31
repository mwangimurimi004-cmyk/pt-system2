<?php
/**
 * Manage Users - Admin creates Teacher and Parent accounts
 * Parent-Teacher Communication System - NIBS Technical College
 */
require_once __DIR__ . '/../config/config.php';
requireRole('admin');

$user = getCurrentUser();
$pdo = getDbConnection();
$success = '';
$error = '';

// Handle create user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'create') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? '';
        $phone = trim($_POST['phone'] ?? '');
        
        if (!$name || !$email || !$password || !in_array($role, ['teacher', 'parent'])) {
            $error = 'Please fill all required fields. Role must be Teacher or Parent.';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters.';
        } else {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = 'Email already registered.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, phone) VALUES (?, ?, ?, ?, ?)");
                if ($stmt->execute([$name, $email, $hash, $role, $phone ?: null])) {
                    $pdo->prepare("INSERT INTO logs (activity, user_id, user_role, details) VALUES (?, ?, ?, ?)")
                        ->execute(['User created', $user['id'], 'admin', "Created $role: $email"]);
                    $success = 'User created successfully!';
                    $_POST = [];
                } else {
                    $error = 'Failed to create user.';
                }
            }
        }
    } elseif ($_POST['action'] === 'toggle' && isset($_POST['user_id'])) {
        $uid = (int)$_POST['user_id'];
        $stmt = $pdo->prepare("UPDATE users SET is_active = NOT is_active WHERE id = ? AND role != 'admin'");
        $stmt->execute([$uid]);
        $success = 'User status updated.';
    }
}

// Fetch users
$stmt = $pdo->query("SELECT id, name, email, role, phone, is_active, created_at FROM users ORDER BY role, name");
$users = $stmt->fetchAll();

$pageTitle = 'Manage Users';
include __DIR__ . '/../includes/header.php';
?>

<div class="main-content">
    <div class="page-header">
        <h1 class="page-title">Manage Users</h1>
        <p>Create and manage Teacher and Parent accounts</p>
    </div>

    <?php if ($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

    <div class="table-container" style="max-width: 600px; margin-bottom: 2rem;">
        <h3>Create New User</h3>
        <form method="POST" style="padding: 1rem;">
            <input type="hidden" name="action" value="create">
            <div class="form-group">
                <label for="name">Full Name *</label>
                <input type="text" name="name" id="name" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" name="email" id="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="password">Password *</label>
                <input type="password" name="password" id="password" required minlength="6">
            </div>
            <div class="form-group">
                <label for="role">Role *</label>
                <select name="role" id="role" required>
                    <option value="">-- Select --</option>
                    <option value="teacher" <?php echo ($_POST['role'] ?? '') === 'teacher' ? 'selected' : ''; ?>>Teacher</option>
                    <option value="parent" <?php echo ($_POST['role'] ?? '') === 'parent' ? 'selected' : ''; ?>>Parent</option>
                </select>
            </div>
            <div class="form-group">
                <label for="phone">Phone</label>
                <input type="text" name="phone" id="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
            </div>
            <button type="submit" class="btn btn-primary">Create User</button>
        </form>
    </div>

    <div class="table-container">
        <h3>All Users</h3>
        <table class="data-table">
            <thead>
                <tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Created</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td><?php echo htmlspecialchars($u['name']); ?></td>
                    <td><?php echo htmlspecialchars($u['email']); ?></td>
                    <td><?php echo ucfirst($u['role']); ?></td>
                    <td><?php echo $u['is_active'] ? 'Active' : 'Inactive'; ?></td>
                    <td><?php echo date('M j, Y', strtotime($u['created_at'])); ?></td>
                    <td class="actions">
                        <?php if ($u['role'] !== 'admin'): ?>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="action" value="toggle">
                            <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                            <button type="submit" class="btn btn-sm <?php echo $u['is_active'] ? 'btn-danger' : 'btn-success'; ?>">
                                <?php echo $u['is_active'] ? 'Deactivate' : 'Activate'; ?>
                            </button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
