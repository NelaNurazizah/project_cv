<?php
// admin/education_edit.php - add/edit education
require_once __DIR__ . '/../config/helpers.php';
if (!is_logged_in() || !is_admin()) redirect('/project_cv/login.php');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$users = $mysqli->query("SELECT id, username FROM users ORDER BY username");
$profile = null;
if ($id) {
    $stmt = db_prepare("SELECT * FROM education WHERE id = ? LIMIT 1");
    $stmt->bind_param('i',$id); $stmt->execute(); $profile = $stmt->get_result()->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $user_id = (int)$_POST['user_id'];
    $school = $_POST['school'];
    $degree = $_POST['degree'];
    $start = $_POST['start_year'];
    $end = $_POST['end_year'];
    $desc = $_POST['description'];
    if ($id) {
        $u = db_prepare("UPDATE education SET user_id=?, school=?, degree=?, start_year=?, end_year=?, description=? WHERE id=?");
        $u->bind_param('isssssi',$user_id,$school,$degree,$start,$end,$desc,$id);
        $u->execute();
    } else {
        $u = db_prepare("INSERT INTO education (user_id, school, degree, start_year, end_year, description) VALUES (?,?,?,?,?,?)");
        $u->bind_param('isssss',$user_id,$school,$degree,$start,$end,$desc);
        $u->execute();
    }
    redirect('/project_cv/admin/education.php');
}

include __DIR__ . '/../includes/header.php';
?>
<div class="container my-4">
  <h3><?php echo $id? 'Edit':'Add'; ?> Education</h3>
  <form method="post">
    <div class="mb-3"><label>User</label><select name="user_id" class="form-select">
      <?php while($u = $users->fetch_assoc()): ?>
        <option value="<?php echo $u['id']; ?>" <?php echo ($profile && $profile['user_id']==$u['id'])?'selected':''; ?>><?php echo e($u['username']); ?></option>
      <?php endwhile; ?></select></div>
    <div class="mb-3"><label>School</label><input name="school" class="form-control" value="<?php echo e($profile['school'] ?? ''); ?>"></div>
    <div class="mb-3"><label>Degree</label><input name="degree" class="form-control" value="<?php echo e($profile['degree'] ?? ''); ?>"></div>
    <div class="row">
      <div class="col"><div class="mb-3"><label>Start Year</label><input name="start_year" class="form-control" value="<?php echo e($profile['start_year'] ?? ''); ?>"></div></div>
      <div class="col"><div class="mb-3"><label>End Year</label><input name="end_year" class="form-control" value="<?php echo e($profile['end_year'] ?? ''); ?>"></div></div>
    </div>
    <div class="mb-3"><label>Description</label><textarea name="description" class="form-control"><?php echo e($profile['description'] ?? ''); ?></textarea></div>
    <button class="btn btn-primary">Save</button>
  </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
