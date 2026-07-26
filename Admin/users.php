<?php
// admin/users.php - list and manage users
require_once __DIR__ . '/../config/helpers.php';
if (!is_logged_in() || !is_admin()) redirect('/project_cv/login.php');

// handle activate/deactivate
if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $stmt = db_prepare("UPDATE users SET is_active = 1 - is_active WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    redirect('/project_cv/admin/users.php');
}

// handle set default CV (profiles.is_default)
if (isset($_GET['set_default']) && is_numeric($_GET['set_default'])) {
  $uid = (int)$_GET['set_default'];
  // unset all
  $u1 = db_prepare("UPDATE profiles SET is_default = 0");
  $u1->execute();
  // set selected if profile exists
  $u2 = db_prepare("UPDATE profiles SET is_default = 1 WHERE user_id = ?");
  $u2->bind_param('i', $uid);
  $u2->execute();
  redirect('/project_cv/admin/users.php');
}

// search & pagination simple
$q = isset($_GET['q']) ? "%" . $_GET['q'] . "%" : '%';
$page = isset($_GET['page']) ? max(1,(int)$_GET['page']) : 1;
$limit = 10;
$offset = ($page-1)*$limit;

$stmt = db_prepare("SELECT SQL_CALC_FOUND_ROWS * FROM users WHERE username LIKE ? OR email LIKE ? LIMIT ? OFFSET ?");
$stmt->bind_param('ssii', $q, $q, $limit, $offset);
$stmt->execute();
$res = $stmt->get_result();

$total = $mysqli->query("SELECT FOUND_ROWS() AS total")->fetch_assoc()['total'];

include __DIR__ . '/../includes/header.php';
?>
<div class="container my-4">
  <h3>Users</h3>
  <form class="mb-3 d-flex" method="get">
    <input name="q" class="form-control me-2" placeholder="search username or email">
    <button class="btn btn-outline-primary">Search</button>
  </form>
  <table class="table table-striped">
    <thead><tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Active</th><th>Actions</th></tr></thead>
    <tbody>
      <?php while($row = $res->fetch_assoc()): ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td>
            <?php echo e($row['username']); ?>
            <br>
            <a href="/project_cv/<?php echo e($row['username']); ?>" target="_blank">View CV</a>
          </td>
          <td><?php echo e($row['email']); ?></td>
          <td><?php echo e($row['role']); ?></td>
          <td><?php echo $row['is_active'] ? 'Yes':'No'; ?></td>
          <td>
            <a href="user_edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
            <a href="?toggle=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Toggle Active</a>
            <a href="?set_default=<?php echo $row['id']; ?>" class="btn btn-sm btn-info">Set Default CV</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <nav>
    <ul class="pagination">
      <?php for($p=1;$p<=ceil($total/$limit);$p++): ?>
        <li class="page-item <?php echo $p===$page?'active':'';?>"><a class="page-link" href="?page=<?php echo $p;?>"><?php echo $p;?></a></li>
      <?php endfor; ?>
    </ul>
  </nav>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
