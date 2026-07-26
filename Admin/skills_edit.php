<?php
// admin/skills_edit.php
require_once __DIR__ . '/../config/helpers.php'; if (!is_logged_in()||!is_admin()) redirect('/project_cv/login.php');
$id = isset($_GET['id'])?(int)$_GET['id']:0; $users=$mysqli->query("SELECT id,username FROM users"); $item=null;
if ($id){$s=db_prepare("SELECT * FROM skills WHERE id=?"); $s->bind_param('i',$id); $s->execute(); $item=$s->get_result()->fetch_assoc();}
if ($_SERVER['REQUEST_METHOD']==='POST'){ $user_id=(int)$_POST['user_id']; $name=$_POST['name']; $level=(int)$_POST['level']; if ($id){ $u=db_prepare("UPDATE skills SET user_id=?,name=?,level=? WHERE id=?"); $u->bind_param('isii',$user_id,$name,$level,$id); $u->execute(); } else { $u=db_prepare("INSERT INTO skills (user_id,name,level) VALUES (?,?,?)"); $u->bind_param('isi',$user_id,$name,$level); $u->execute(); } redirect('/project_cv/admin/skills.php'); }
include __DIR__ . '/../includes/header.php';
?>
<div class="container my-4"><h3><?php echo $id?'Edit':'Add'; ?> Skill</h3><form method="post"><div class="mb-3"><label>User</label><select name="user_id" class="form-select"><?php while($u=$users->fetch_assoc()): ?><option value="<?php echo $u['id']; ?>" <?php echo ($item && $item['user_id']==$u['id'])?'selected':''; ?>><?php echo e($u['username']); ?></option><?php endwhile; ?></select></div><div class="mb-3"><label>Name</label><input name="name" class="form-control" value="<?php echo e($item['name'] ?? ''); ?>"></div><div class="mb-3"><label>Level (0-100)</label><input name="level" type="number" class="form-control" value="<?php echo e($item['level'] ?? 50); ?>"></div><button class="btn btn-primary">Save</button></form></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
