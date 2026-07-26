<?php
// user/experience.php - user manages own experience
require_once __DIR__ . '/../config/helpers.php'; if (!is_logged_in()) redirect('/project_cv/login.php');
$uid = current_user_id();
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) { $id=(int)$_GET['delete']; $d=db_prepare("DELETE FROM experience WHERE id=? AND user_id=?"); $d->bind_param('ii',$id,$uid); $d->execute(); redirect('/project_cv/user/experience.php'); }
if ($_SERVER['REQUEST_METHOD']==='POST') {
	$company=$_POST['company'];
	$position=$_POST['position'];
	$start=$_POST['start_date'];
	$end=$_POST['end_date'];
	$desc=$_POST['description'];
	if (!empty($_POST['id'])){
		$id=(int)$_POST['id'];
		$u=db_prepare("UPDATE experience SET company=?,position=?,start_date=?,end_date=?,description=? WHERE id=? AND user_id=?");
		$u->bind_param('sssssii',$company,$position,$start,$end,$desc,$id,$uid);
		$u->execute();
	} else {
		$u=db_prepare("INSERT INTO experience (user_id,company,position,start_date,end_date,description) VALUES (?,?,?,?,?,?)");
		$u->bind_param('isssss',$uid,$company,$position,$start,$end,$desc);
		$u->execute();
	}
	redirect('/project_cv/user/experience.php');
}
$res = db_prepare("SELECT * FROM experience WHERE user_id=? ORDER BY id DESC"); $res->bind_param('i',$uid); $res->execute(); $result=$res->get_result();
include __DIR__ . '/../includes/header.php';
?>
<div class="container my-4"><h3>My Experience</h3>
<button class="btn btn-success mb-3" data-bs-toggle="collapse" data-bs-target="#formAdd">Add Experience</button>
<div id="formAdd" class="collapse"><form method="post" class="card p-3 mb-3"><input type="hidden" name="id" value=""><div class="mb-3"><label>Company</label><input name="company" class="form-control"></div><div class="mb-3"><label>Position</label><input name="position" class="form-control"></div><div class="row"><div class="col"><input name="start_date" class="form-control" placeholder="Start"></div><div class="col"><input name="end_date" class="form-control" placeholder="End"></div></div><div class="mb-3"><label>Description</label><textarea name="description" class="form-control"></textarea></div><button class="btn btn-primary">Save</button></form></div>
<table class="table datatable"><thead><tr><th>ID</th><th>Company</th><th>Position</th><th>Period</th><th>Actions</th></tr></thead><tbody><?php while($r=$result->fetch_assoc()): ?><tr><td><?php echo $r['id']; ?></td><td><?php echo e($r['company']); ?></td><td><?php echo e($r['position']); ?></td><td><?php echo e($r['start_date'].' - '.$r['end_date']); ?></td><td><a href="#" data-href="?delete=<?php echo $r['id']; ?>" class="btn btn-sm btn-danger delete-btn">Delete</a></td></tr><?php endwhile; ?></tbody></table></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
