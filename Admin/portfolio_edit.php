<?php
// admin/portfolio_edit.php
require_once __DIR__ . '/../config/helpers.php'; if (!is_logged_in()||!is_admin()) redirect('/project_cv/login.php');
$id = isset($_GET['id'])?(int)$_GET['id']:0; $users=$mysqli->query("SELECT id,username FROM users"); $item=null;
if ($id){$s=db_prepare("SELECT * FROM portfolio WHERE id=?"); $s->bind_param('i',$id); $s->execute(); $item=$s->get_result()->fetch_assoc();}
if ($_SERVER['REQUEST_METHOD']==='POST'){ $user_id=(int)$_POST['user_id']; $title=$_POST['title']; $desc=$_POST['description']; $link=$_POST['link']; $img=$item['image'] ?? '';
    if (!empty($_FILES['image']['name'])){ $ext=pathinfo($_FILES['image']['name'],PATHINFO_EXTENSION); $img='port_'.time().'.'.$ext; move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../uploads/' . $img); }
    if ($id){ $u=db_prepare("UPDATE portfolio SET user_id=?,title=?,description=?,image=?,link=? WHERE id=?"); $u->bind_param('issssi',$user_id,$title,$desc,$img,$link,$id); $u->execute(); } else { $u=db_prepare("INSERT INTO portfolio (user_id,title,description,image,link) VALUES (?,?,?,?,?)"); $u->bind_param('issss',$user_id,$title,$desc,$img,$link); $u->execute(); }
    redirect('/project_cv/admin/portfolio.php'); }
include __DIR__ . '/../includes/header.php';
?>
<div class="container my-4"><h3><?php echo $id?'Edit':'Add'; ?> Portfolio</h3><form method="post" enctype="multipart/form-data"><div class="mb-3"><label>User</label><select name="user_id" class="form-select"><?php while($u=$users->fetch_assoc()): ?><option value="<?php echo $u['id']; ?>" <?php echo ($item && $item['user_id']==$u['id'])?'selected':''; ?>><?php echo e($u['username']); ?></option><?php endwhile; ?></select></div><div class="mb-3"><label>Title</label><input name="title" class="form-control" value="<?php echo e($item['title'] ?? ''); ?>"></div><div class="mb-3"><label>Description</label><textarea name="description" class="form-control"><?php echo e($item['description'] ?? ''); ?></textarea></div><div class="mb-3"><label>Image</label><input type="file" name="image" class="form-control"></div><div class="mb-3"><label>Link</label><input name="link" class="form-control" value="<?php echo e($item['link'] ?? ''); ?>"></div><button class="btn btn-primary">Save</button></form></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
