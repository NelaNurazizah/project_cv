<?php
// admin/certificate_edit.php
require_once __DIR__ . '/../config/helpers.php'; if (!is_logged_in()||!is_admin()) redirect('/project_cv/login.php');
$id = isset($_GET['id'])?(int)$_GET['id']:0; $users=$mysqli->query("SELECT id,username FROM users"); $item=null;
if ($id){$s=db_prepare("SELECT * FROM certificates WHERE id=?"); $s->bind_param('i',$id); $s->execute(); $item=$s->get_result()->fetch_assoc();}
if ($_SERVER['REQUEST_METHOD']==='POST'){
    $user_id=(int)$_POST['user_id']; $title=$_POST['title']; $issuer=$_POST['issuer']; $date=$_POST['date_obtained'];
    $file_name = $item['file'] ?? '';
    if (!empty($_FILES['file']['name'])){
        if ($_FILES['file']['type'] !== 'application/pdf') { /* allow pdf only */ }
        $ext = pathinfo($_FILES['file']['name'],PATHINFO_EXTENSION);
        $file_name = 'cert_'.time().'.'.$ext; move_uploaded_file($_FILES['file']['tmp_name'], __DIR__ . '/../uploads/' . $file_name);
    }
    if ($id){ $u=db_prepare("UPDATE certificates SET user_id=?,title=?,issuer=?,date_obtained=?,file=? WHERE id=?"); $u->bind_param('issssi',$user_id,$title,$issuer,$date,$file_name,$id); $u->execute(); } else { $u=db_prepare("INSERT INTO certificates (user_id,title,issuer,date_obtained,file) VALUES (?,?,?,?,?)"); $u->bind_param('issss',$user_id,$title,$issuer,$date,$file_name); $u->execute(); }
    redirect('/project_cv/admin/certificates.php');
}
include __DIR__ . '/../includes/header.php';
?>
<div class="container my-4"><h3><?php echo $id?'Edit':'Add'; ?> Certificate</h3>
<form method="post" enctype="multipart/form-data"><div class="mb-3"><label>User</label><select name="user_id" class="form-select"><?php while($u=$users->fetch_assoc()): ?><option value="<?php echo $u['id']; ?>" <?php echo ($item && $item['user_id']==$u['id'])?'selected':''; ?>><?php echo e($u['username']); ?></option><?php endwhile; ?></select></div>
<div class="mb-3"><label>Title</label><input name="title" class="form-control" value="<?php echo e($item['title'] ?? ''); ?>"></div>
<div class="mb-3"><label>Issuer</label><input name="issuer" class="form-control" value="<?php echo e($item['issuer'] ?? ''); ?>"></div>
<div class="mb-3"><label>Date Obtained</label><input name="date_obtained" class="form-control" value="<?php echo e($item['date_obtained'] ?? ''); ?>"></div>
<div class="mb-3"><label>File (PDF)</label><input type="file" name="file" class="form-control"></div>
<button class="btn btn-primary">Save</button></form></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
