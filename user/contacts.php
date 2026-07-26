<?php
// user/contacts.php - manage user's contacts
require_once __DIR__ . '/../config/helpers.php'; if (!is_logged_in()) redirect('/project_cv/login.php');
$uid=current_user_id(); if (isset($_GET['delete'])&&is_numeric($_GET['delete'])){ $id=(int)$_GET['delete']; $d=db_prepare("DELETE FROM contacts WHERE id=? AND user_id=?"); $d->bind_param('ii',$id,$uid); $d->execute(); redirect('/project_cv/user/contacts.php'); }
if ($_SERVER['REQUEST_METHOD']==='POST'){ $type=$_POST['type']; $value=$_POST['value']; $u=db_prepare("INSERT INTO contacts (user_id,type,value) VALUES (?,?,?)"); $u->bind_param('iss',$uid,$type,$value); $u->execute(); redirect('/project_cv/user/contacts.php'); }
$res=db_prepare("SELECT * FROM contacts WHERE user_id=? ORDER BY id DESC"); $res->bind_param('i',$uid); $res->execute(); $result=$res->get_result();
include __DIR__ . '/../includes/header.php';
?>
<div class="container my-4"><h3>My Contacts</h3><button class="btn btn-success mb-3" data-bs-toggle="collapse" data-bs-target="#formAdd">Add Contact</button>
<div id="formAdd" class="collapse"><form method="post" class="card p-3 mb-3"><div class="mb-3"><label>Type</label><input name="type" class="form-control"></div><div class="mb-3"><label>Value</label><input name="value" class="form-control"></div><button class="btn btn-primary">Save</button></form></div>
<table class="table datatable"><thead><tr><th>ID</th><th>Type</th><th>Value</th><th>Actions</th></tr></thead><tbody><?php while($r=$result->fetch_assoc()): ?><tr><td><?php echo $r['id']; ?></td><td><?php echo e($r['type']); ?></td><td><?php echo e($r['value']); ?></td><td><a href="#" data-href="?delete=<?php echo $r['id']; ?>" class="btn btn-sm btn-danger delete-btn">Delete</a></td></tr><?php endwhile; ?></tbody></table></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
