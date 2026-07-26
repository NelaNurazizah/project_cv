<?php
// user/edit_password.php - change own password
require_once __DIR__ . '/../config/helpers.php';
if (!is_logged_in()) redirect('/project_cv/login.php');

$uid = current_user_id();
$msg='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $old = $_POST['old'] ?? '';
    $new = $_POST['new'] ?? '';
    $stmt = db_prepare("SELECT password FROM users WHERE id = ? LIMIT 1");
    $stmt->bind_param('i', $uid);
    $stmt->execute();
    $pw = $stmt->get_result()->fetch_assoc()['password'];
    if (!password_verify($old, $pw)) {
        $msg = 'Old password incorrect.';
    } else {
        $h = password_hash($new, PASSWORD_DEFAULT);
        $ust = db_prepare("UPDATE users SET password = ? WHERE id = ?");
        $ust->bind_param('si', $h, $uid);
        $ust->execute();
        $msg = 'Password changed.';
    }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="container my-4">
  <h3>Change Password</h3>
  <?php if($msg): ?><div class="alert alert-info"><?php echo e($msg); ?></div><?php endif; ?>
  <form method="post">
    <div class="mb-3"><label class="form-label">Old Password</label><input type="password" name="old" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">New Password</label><input type="password" name="new" class="form-control" required></div>
    <button class="btn btn-primary">Change</button>
  </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
