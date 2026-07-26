<?php
// user/skills.php - manage user's skills
require_once __DIR__ . '/../config/helpers.php'; if (!is_logged_in()) redirect('/project_cv/login.php');
$uid=current_user_id(); if (isset($_GET['delete'])&&is_numeric($_GET['delete'])){ $id=(int)$_GET['delete']; $d=db_prepare("DELETE FROM skills WHERE id=? AND user_id=?"); $d->bind_param('ii',$id,$uid); $d->execute(); redirect('/project_cv/user/skills.php'); }
if ($_SERVER['REQUEST_METHOD']==='POST'){ $name=$_POST['name']; $level=(int)$_POST['level']; if (!empty($_POST['id'])){ $id=(int)$_POST['id']; $u=db_prepare("UPDATE skills SET name=?,level=? WHERE id=? AND user_id=?"); $u->bind_param('siii',$name,$level,$id,$uid); $u->execute(); } else { $u=db_prepare("INSERT INTO skills (user_id,name,level) VALUES (?,?,?)"); $u->bind_param('isi',$uid,$name,$level); $u->execute(); } redirect('/project_cv/user/skills.php'); }
$res=db_prepare("SELECT * FROM skills WHERE user_id=? ORDER BY id DESC"); $res->bind_param('i',$uid); $res->execute(); $result=$res->get_result();
include __DIR__ . '/../includes/header.php';
?>
<div class="container my-4"><h3>My Skills</h3>
<button class="btn btn-success mb-3" data-bs-toggle="collapse" data-bs-target="#formAdd">Add Skill</button>
<div id="formAdd" class="collapse"><form method="post" class="card p-3 mb-3"><input type="hidden" name="id" value=""><div class="mb-3"><label>Name</label><input name="name" class="form-control"></div><div class="mb-3"><label>Level</label><input name="level" type="number" class="form-control" value="50"></div><button class="btn btn-primary">Save</button></form></div>
<table class="table datatable"><thead><tr><th>ID</th><th>Name</th><th>Level</th><th>Actions</th></tr></thead><tbody><?php while($r=$result->fetch_assoc()): ?><tr><td><?php echo $r['id']; ?></td><td><?php echo e($r['name']); ?></td><td><div class="progress"><div class="progress-bar" role="progressbar" style="width: <?php echo e($r['level']); ?>%"><?php echo e($r['level']); ?>%</div></div></td><td><a href="#" data-href="?delete=<?php echo $r['id']; ?>" class="btn btn-sm btn-danger delete-btn">Delete</a></td></tr><?php endwhile; ?></tbody></table></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
