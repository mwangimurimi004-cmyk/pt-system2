<?php
/**
 * System Settings - Admin configuration
 * Parent-Teacher Communication System - NIBS Technical College
 */
require_once __DIR__ . '/../config/config.php';
requireRole('admin');

$user = getCurrentUser();
$pdo = getDbConnection();
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $schoolName = trim($_POST['school_name'] ?? '');
    $schoolYear = trim($_POST['school_year'] ?? '');
    
    $stmt = $pdo->prepare("INSERT INTO system_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
    $stmt->execute(['school_name', $schoolName]);
    $stmt->execute(['school_year', $schoolYear]);
    $pdo->prepare("INSERT INTO logs (activity, user_id, user_role) VALUES (?, ?, ?)")
        ->execute(['Settings updated', $user['id'], 'admin']);
    $success = 'Settings saved.';
}

$stmt = $pdo->query("SELECT setting_key, setting_value FROM system_settings");
$settings = [];
while ($r = $stmt->fetch()) $settings[$r['setting_key']] = $r['setting_value'];

$pageTitle = 'Settings';
include __DIR__ . '/../includes/header.php';
?>

<div class="main-content">
    <div class="page-header">
        <h1 class="page-title">System Settings</h1>
        <p>Configure system parameters</p>
    </div>

    <?php if ($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

    <div class="table-container" style="max-width: 500px;">
        <form method="POST">
            <div class="modal-body">
                <div class="form-group">
                    <label for="school_name">School Name</label>
                    <input type="text" name="school_name" id="school_name" value="<?php echo htmlspecialchars($settings['school_name'] ?? 'NIBS Technical College'); ?>">
                </div>
                <div class="form-group">
                    <label for="school_year">Academic Year</label>
                    <input type="text" name="school_year" id="school_year" value="<?php echo htmlspecialchars($settings['school_year'] ?? date('Y') . '/' . (date('Y')+1)); ?>" placeholder="e.g. 2024/2025">
                </div>
            </div>
            <div class="modal-footer" style="border: none; padding: 1rem 0;">
                <button type="submit" class="btn btn-primary">Save Settings</button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
