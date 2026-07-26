<?php
// admin/contacts_edit.php
require_once __DIR__ . '/../config/helpers.php'; if (!is_logged_in()||!is_admin()) redirect('/project_cv/login.php');
$id = isset($_GET['id'])?(int)$_GET['id']:0; $users=$mysqli->query("SELECT id,username FROM users"); $item=null;
if ($id){$s=db_prepare("SELECT * FROM contacts WHERE id=?"); $s->bind_param('i',$id); $s->execute(); $item=$s->get_result()->fetch_assoc();}
if ($_SERVER['REQUEST_METHOD']==='POST'){ $user_id=(int)$_POST['user_id']; $type=$_POST['type']; $value=$_POST['value']; if ($id){ $u=db_prepare("UPDATE contacts SET user_id=?,type=?,value=? WHERE id=?"); $u->bind_param('issi',$user_id,$type,$value,$id); $u->execute(); } else { $u=db_prepare("INSERT INTO contacts (user_id,type,value) VALUES (?,?,?)"); $u->bind_param('iss',$user_id,$type,$value); $u->execute(); } redirect('/project_cv/admin/contacts.php'); }
include __DIR__ . '/../includes/header.php';
?>
<div class="container my-4"><h3><?php echo $id?'Edit':'Add'; ?> Contact</h3><form method="post"><div class="mb-3"><label>User</label><select name="user_id" class="form-select"><?php while($u=$users->fetch_assoc()): ?><option value="<?php echo $u['id']; ?>" <?php echo ($item && $item['user_id']==$u['id'])?'selected':''; ?>><?php echo e($u['username']); ?></option><?php endwhile; ?></select></div><div class="mb-3"><label>Type (e.g., Phone, Email)</label><input name="type" class="form-control" value="<?php echo e($item['type'] ?? ''); ?>"></div><div class="mb-3"><label>Value</label><input name="value" class="form-control" value="<?php echo e($item['value'] ?? ''); ?>"></div><button class="btn btn-primary">Save</button></form></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
