<?php
// admin/social_media_edit.php
require_once __DIR__ . '/../config/helpers.php'; if (!is_logged_in()||!is_admin()) redirect('/project_cv/login.php');
$id = isset($_GET['id'])?(int)$_GET['id']:0; $users=$mysqli->query("SELECT id,username FROM users"); $item=null;
if ($id){$s=db_prepare("SELECT * FROM social_media WHERE id=?"); $s->bind_param('i',$id); $s->execute(); $item=$s->get_result()->fetch_assoc();}
if ($_SERVER['REQUEST_METHOD']==='POST'){ $user_id=(int)$_POST['user_id']; $platform=$_POST['platform']; $url=$_POST['url']; $icon=$_POST['icon']; if ($id){ $u=db_prepare("UPDATE social_media SET user_id=?,platform=?,url=?,icon=? WHERE id=?"); $u->bind_param('isssi',$user_id,$platform,$url,$icon,$id); $u->execute(); } else { $u=db_prepare("INSERT INTO social_media (user_id,platform,url,icon) VALUES (?,?,?,?)"); $u->bind_param('isss',$user_id,$platform,$url,$icon); $u->execute(); } redirect('/project_cv/admin/social_media.php'); }
include __DIR__ . '/../includes/header.php';
?>
<div class="container my-4"><h3><?php echo $id?'Edit':'Add'; ?> Social Media</h3><form method="post"><div class="mb-3"><label>User</label><select name="user_id" class="form-select"><?php while($u=$users->fetch_assoc()): ?><option value="<?php echo $u['id']; ?>" <?php echo ($item && $item['user_id']==$u['id'])?'selected':''; ?>><?php echo e($u['username']); ?></option><?php endwhile; ?></select></div><div class="mb-3"><label>Platform</label><input name="platform" class="form-control" value="<?php echo e($item['platform'] ?? ''); ?>"></div><div class="mb-3"><label>URL</label><input name="url" class="form-control" value="<?php echo e($item['url'] ?? ''); ?>"></div><div class="mb-3"><label>Icon (FontAwesome class)</label><input name="icon" class="form-control" value="<?php echo e($item['icon'] ?? ''); ?>"></div><button class="btn btn-primary">Save</button></form></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
