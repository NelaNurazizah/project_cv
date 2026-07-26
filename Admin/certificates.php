<?php
// admin/certificates.php
require_once __DIR__ . '/../config/helpers.php'; if (!is_logged_in()||!is_admin()) redirect('/project_cv/login.php');
if (isset($_GET['delete'])&&is_numeric($_GET['delete'])){ $id=(int)$_GET['delete']; $d=db_prepare("DELETE FROM certificates WHERE id=?"); $d->bind_param('i',$id); $d->execute(); redirect('/project_cv/admin/certificates.php'); }
$res = $mysqli->query("SELECT c.*, u.username FROM certificates c JOIN users u ON c.user_id=u.id ORDER BY c.id DESC");
include __DIR__ . '/../includes/header.php';
?>
<div class="container my-4"><h3>Certificates - Admin</h3><a href="certificate_edit.php" class="btn btn-success mb-3">Add Certificate</a>
<table class="table datatable"><thead><tr><th>ID</th><th>User</th><th>Title</th><th>Issuer</th><th>Date</th><th>File</th><th>Actions</th></tr></thead><tbody><?php while($r=$res->fetch_assoc()): ?><tr><td><?php echo $r['id']; ?></td><td><?php echo e($r['username']); ?></td><td><?php echo e($r['title']); ?></td><td><?php echo e($r['issuer']); ?></td><td><?php echo e($r['date_obtained']); ?></td><td><?php if($r['file']): ?><a href="/project_cv/uploads/<?php echo e($r['file']); ?>" target="_blank">View</a><?php endif; ?></td><td><a href="certificate_edit.php?id=<?php echo $r['id']; ?>" class="btn btn-sm btn-primary">Edit</a> <a href="#" data-href="?delete=<?php echo $r['id']; ?>" class="btn btn-sm btn-danger delete-btn">Delete</a></td></tr><?php endwhile; ?></tbody></table></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
