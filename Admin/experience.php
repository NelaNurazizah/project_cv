<?php
// admin/experience.php
require_once __DIR__ . '/../config/helpers.php';
if (!is_logged_in() || !is_admin()) redirect('/project_cv/login.php');
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) { $id=(int)$_GET['delete']; $d=db_prepare("DELETE FROM experience WHERE id=?"); $d->bind_param('i',$id); $d->execute(); redirect('/project_cv/admin/experience.php'); }
$res = $mysqli->query("SELECT ex.*, u.username FROM experience ex JOIN users u ON ex.user_id = u.id ORDER BY ex.id DESC");
include __DIR__ . '/../includes/header.php';
?>
<div class="container my-4">
  <h3>Experience - Admin</h3>
  <a href="experience_edit.php" class="btn btn-success mb-3">Add Experience</a>
  <table class="table datatable"><thead><tr><th>ID</th><th>User</th><th>Company</th><th>Position</th><th>Period</th><th>Actions</th></tr></thead><tbody>
  <?php while($r=$res->fetch_assoc()): ?>
  <tr><td><?php echo $r['id']; ?></td><td><?php echo e($r['username']); ?></td><td><?php echo e($r['company']); ?></td><td><?php echo e($r['position']); ?></td><td><?php echo e($r['start_date'].' - '.$r['end_date']); ?></td><td><a href="experience_edit.php?id=<?php echo $r['id']; ?>" class="btn btn-sm btn-primary">Edit</a> <a href="#" data-href="?delete=<?php echo $r['id']; ?>" class="btn btn-sm btn-danger delete-btn">Delete</a></td></tr>
  <?php endwhile; ?>
  </tbody></table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
