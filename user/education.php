<?php
// user/education.php - user manages own education entries
require_once __DIR__ . '/../config/helpers.php';
if (!is_logged_in()) redirect('/project_cv/login.php');

$uid = current_user_id();

// delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // ensure belongs to user
    $d = db_prepare("DELETE FROM education WHERE id = ? AND user_id = ?");
    $d->bind_param('ii',$id,$uid); $d->execute();
    redirect('/project_cv/user/education.php');
}

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $school = $_POST['school']; $degree = $_POST['degree']; $start = $_POST['start_year']; $end = $_POST['end_year']; $desc = $_POST['description'];
    if (!empty($_POST['id'])) {
        $id = (int)$_POST['id'];
        $u = db_prepare("UPDATE education SET school=?, degree=?, start_year=?, end_year=?, description=? WHERE id=? AND user_id=?");
        $u->bind_param('ssssiii',$school,$degree,$start,$end,$desc,$id,$uid); $u->execute();
    } else {
        $u = db_prepare("INSERT INTO education (user_id, school, degree, start_year, end_year, description) VALUES (?,?,?,?,?,?)");
        $u->bind_param('isssss',$uid,$school,$degree,$start,$end,$desc); $u->execute();
    }
    redirect('/project_cv/user/education.php');
}

$res = db_prepare("SELECT * FROM education WHERE user_id = ? ORDER BY id DESC");
$res->bind_param('i',$uid); $res->execute(); $result = $res->get_result();

include __DIR__ . '/../includes/header.php';
?>
<div class="container my-4">
  <h3>My Education</h3>
  <button class="btn btn-success mb-3" data-bs-toggle="collapse" data-bs-target="#formAdd">Add Education</button>
  <div id="formAdd" class="collapse">
    <form method="post" class="card p-3 mb-3">
      <input type="hidden" name="id" value="">
      <div class="mb-3"><label>School</label><input name="school" class="form-control"></div>
      <div class="mb-3"><label>Degree</label><input name="degree" class="form-control"></div>
      <div class="row"><div class="col"><input name="start_year" class="form-control" placeholder="Start Year"></div><div class="col"><input name="end_year" class="form-control" placeholder="End Year"></div></div>
      <div class="mb-3"><label>Description</label><textarea name="description" class="form-control"></textarea></div>
      <button class="btn btn-primary">Save</button>
    </form>
  </div>
  <table class="table datatable">
    <thead><tr><th>ID</th><th>School</th><th>Degree</th><th>Years</th><th>Actions</th></tr></thead>
    <tbody>
      <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td><?php echo e($row['school']); ?></td>
          <td><?php echo e($row['degree']); ?></td>
          <td><?php echo e($row['start_year'].' - '.$row['end_year']); ?></td>
          <td>
            <a href="?delete=<?php echo $row['id']; ?>" data-href="?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger delete-btn">Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
