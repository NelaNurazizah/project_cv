<?php
// admin/experience_edit.php
require_once __DIR__ . '/../config/helpers.php'; if (!is_logged_in()||!is_admin()) redirect('/project_cv/login.php');
$id = isset($_GET['id'])?(int)$_GET['id']:0; $users = $mysqli->query("SELECT id,username FROM users"); $item=null;
if ($id) { $s=db_prepare("SELECT * FROM experience WHERE id=? LIMIT 1"); $s->bind_param('i',$id); $s->execute(); $item=$s->get_result()->fetch_assoc(); }
if ($_SERVER['REQUEST_METHOD']==='POST') { $user_id=(int)$_POST['user_id']; $company=$_POST['company']; $position=$_POST['position']; $start=$_POST['start_date']; $end=$_POST['end_date']; $desc=$_POST['description']; if ($id){$u=db_prepare("UPDATE experience SET user_id=?,company=?,position=?,start_date=?,end_date=?,description=? WHERE id=?"); $u->bind_param('isssssi',$user_id,$company,$position,$start,$end,$desc,$id); $u->execute(); } else { $u=db_prepare("INSERT INTO experience (user_id,company,position,start_date,end_date,description) VALUES (?,?,?,?,?,?)"); $u->bind_param('isssss',$user_id,$company,$position,$start,$end,$desc); $u->execute(); } redirect('/project_cv/admin/experience.php'); }
include __DIR__ . '/../includes/header.php';
?>
<div class="container my-4"><h3><?php echo $id?'Edit':'Add'; ?> Experience</h3><form method="post">
<div class="mb-3"><label>User</label><select name="user_id" class="form-select"><?php while($u=$users->fetch_assoc()): ?><option value="<?php echo $u['id'];?>" <?php echo ($item && $item['user_id']==$u['id'])?'selected':''; ?>><?php echo e($u['username']);?></option><?php endwhile;?></select></div>
<div class="mb-3"><label>Company</label><input name="company" class="form-control" value="<?php echo e($item['company'] ?? ''); ?>"></div>
<div class="mb-3"><label>Position</label><input name="position" class="form-control" value="<?php echo e($item['position'] ?? ''); ?>"></div>
<div class="row"><div class="col"><input name="start_date" class="form-control" placeholder="Start" value="<?php echo e($item['start_date'] ?? ''); ?>"></div><div class="col"><input name="end_date" class="form-control" placeholder="End" value="<?php echo e($item['end_date'] ?? ''); ?>"></div></div>
<div class="mb-3"><label>Description</label><textarea name="description" class="form-control"><?php echo e($item['description'] ?? ''); ?></textarea></div>
<button class="btn btn-primary">Save</button></form></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
