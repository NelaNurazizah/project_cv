<?php
// admin/education.php - CRUD education (admin)
require_once __DIR__ . '/../config/helpers.php';
if (!is_logged_in() || !is_admin()) redirect('/project_cv/login.php');

// delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $d = db_prepare("DELETE FROM education WHERE id = ?");
    $d->bind_param('i',$id); $d->execute();
    redirect('/project_cv/admin/education.php');
}

$res = $mysqli->query("SELECT e.*, u.username FROM education e JOIN users u ON e.user_id = u.id ORDER BY e.id DESC");
include __DIR__ . '/../includes/header.php';
?>
<div class="container my-4">
  <h3>Education - Admin</h3>
  <a href="education_edit.php" class="btn btn-success mb-3">Add Education</a>
  <table class="table datatable">
    <thead><tr><th>ID</th><th>User</th><th>School</th><th>Degree</th><th>Years</th><th>Actions</th></tr></thead>
    <tbody>
      <?php while($row = $res->fetch_assoc()): ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td><?php echo e($row['username']); ?></td>
          <td><?php echo e($row['school']); ?></td>
          <td><?php echo e($row['degree']); ?></td>
          <td><?php echo e($row['start_year'].' - '.$row['end_year']); ?></td>
          <td>
            <a href="education_edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
            <a href="#" data-href="?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger delete-btn">Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
