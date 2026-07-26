<?php
// user/index.php - simple user dashboard
require_once __DIR__ . '/../config/helpers.php';
require_login();

$uid = current_user_id();

// load profile
$stmt = db_prepare("SELECT p.* FROM profiles p WHERE p.user_id = ? LIMIT 1");
$stmt->bind_param('i', $uid);
$stmt->execute();
$profile = $stmt->get_result()->fetch_assoc();

include __DIR__ . '/../includes/header.php';
?>
<nav class="navbar navbar-expand-lg sticky-top bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="/project_cv/user/">User Dashboard</a>
    <a href="/project_cv/logout.php" class="btn btn-outline-secondary">Logout</a>
  </div>
</nav>

<div class="container my-4">
  <h3>Welcome, <?php echo e($_SESSION['username']); ?></h3>
  <p>Use the links below to edit your CV content.</p>
  <a href="profile.php" class="btn btn-primary">Edit Profile</a>
  <a href="edit_password.php" class="btn btn-secondary">Change Password</a>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
