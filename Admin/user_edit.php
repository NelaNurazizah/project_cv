<?php
// admin/user_edit.php - edit user details and change password
require_once __DIR__ . '/../config/helpers.php';
if (!is_logged_in() || !is_admin()) redirect('/project_cv/login.php');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) redirect('/project_cv/admin/users.php');

$stmt = db_prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $role = $_POST['role'] ?? 'user';
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $ustmt = db_prepare("UPDATE users SET email = ?, role = ?, is_active = ? WHERE id = ?");
    $ustmt->bind_param('ssii', $email, $role, $is_active, $id);
    $ustmt->execute();
    // change password if provided
    if (!empty($_POST['password'])) {
        $pw = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $pstmt = db_prepare("UPDATE users SET password = ? WHERE id = ?");
        $pstmt->bind_param('si', $pw, $id);
        $pstmt->execute();
    }
    $msg = 'User updated.';
    // refresh
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
}

include __DIR__ . '/../includes/header.php';
?>
<div class="container my-4">
  <h3>Edit User: <?php echo e($user['username']); ?></h3>
  <?php if($msg): ?><div class="alert alert-success"><?php echo e($msg); ?></div><?php endif; ?>
  <form method="post">
    <div class="mb-3"><label class="form-label">Email</label><input name="email" value="<?php echo e($user['email']); ?>" class="form-control"></div>
    <div class="mb-3"><label class="form-label">Role</label>
      <select name="role" class="form-select"><option value="user">User</option><option value="admin" <?php echo $user['role']=='admin'?'selected':''; ?>>Admin</option></select>
    </div>
    <div class="form-check mb-3"><input type="checkbox" name="is_active" class="form-check-input" <?php echo $user['is_active'] ? 'checked':''; ?>><label class="form-check-label">Active</label></div>
    <div class="mb-3"><label class="form-label">New Password (leave empty to keep)</label><input type="password" name="password" class="form-control"></div>
    <button class="btn btn-primary">Save</button>
  </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
