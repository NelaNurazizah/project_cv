<?php
// login.php - login for admin and user
require_once __DIR__ . '/config/helpers.php';

// jika sudah login redirect
if (is_logged_in()) {
    if (is_admin()) redirect('/project_cv/admin/');
    redirect('/project_cv/user/');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';

    $stmt = db_prepare("SELECT id, username, password, role, is_active FROM users WHERE username = ? LIMIT 1");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows === 1) {
        $u = $res->fetch_assoc();
        if (!$u['is_active']) {
          $error = 'Account is disabled.';
        } elseif (password_verify($password, $u['password'])) {
          // regenerate session id to prevent fixation
          session_regenerate_id(true);
          // set session
          $_SESSION['user_id'] = $u['id'];
          $_SESSION['username'] = $u['username'];
          $_SESSION['role'] = $u['role'];
          // optional: set last_login (not required)
          $upd = db_prepare("UPDATE users SET created_at = created_at WHERE id = ?");
          $upd->bind_param('i', $u['id']); $upd->execute();
          if ($u['role'] === 'admin') redirect('/project_cv/Admin/');
          redirect('/project_cv/user/');
        } else {
          $error = 'Invalid credentials.';
        }
    } else {
        $error = 'Invalid credentials.';
    }
}

include __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card p-4 card-modern">
        <h3>Login</h3>
        <?php if($error): ?>
          <div class="alert alert-danger"><?php echo e($error); ?></div>
        <?php endif; ?>
        <form method="post">
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input name="username" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <button class="btn btn-primary">Login</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
