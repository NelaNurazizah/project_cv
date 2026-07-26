<?php
// admin/social_media.php
require_once __DIR__ . '/../config/helpers.php'; if (!is_logged_in()||!is_admin()) redirect('/project_cv/login.php');
if (isset($_GET['delete'])&&is_numeric($_GET['delete'])){ $id=(int)$_GET['delete']; $d=db_prepare("DELETE FROM social_media WHERE id=?"); $d->bind_param('i',$id); $d->execute(); redirect('/project_cv/admin/social_media.php'); }
$res=$mysqli->query("SELECT s.*, u.username FROM social_media s JOIN users u ON s.user_id=u.id ORDER BY s.id DESC");
include __DIR__ . '/../includes/header.php';
?>
<div class="container my-4"><h3>Social Media - Admin</h3><a href="social_media_edit.php" class="btn btn-success mb-3">Add Social Media</a>
<table class="table datatable"><thead><tr><th>ID</th><th>User</th><th>Platform</th><th>URL</th><th>Icon</th><th>Actions</th></tr></thead><tbody><?php while($r=$res->fetch_assoc()): ?><tr><td><?php echo $r['id']; ?></td><td><?php echo e($r['username']); ?></td><td><?php echo e($r['platform']); ?></td><td><?php echo e($r['url']); ?></td><td><?php echo e($r['icon']); ?></td><td><a href="social_media_edit.php?id=<?php echo $r['id']; ?>" class="btn btn-sm btn-primary">Edit</a> <a href="#" data-href="?delete=<?php echo $r['id']; ?>" class="btn btn-sm btn-danger delete-btn">Delete</a></td></tr><?php endwhile; ?></tbody></table></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
