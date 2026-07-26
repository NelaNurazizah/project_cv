<?php
// admin/portfolio.php
require_once __DIR__ . '/../config/helpers.php'; if (!is_logged_in()||!is_admin()) redirect('/project_cv/login.php');
if (isset($_GET['delete'])&&is_numeric($_GET['delete'])){ $id=(int)$_GET['delete']; $d=db_prepare("DELETE FROM portfolio WHERE id=?"); $d->bind_param('i',$id); $d->execute(); redirect('/project_cv/admin/portfolio.php'); }
$res=$mysqli->query("SELECT p.*, u.username FROM portfolio p JOIN users u ON p.user_id=u.id ORDER BY p.id DESC");
include __DIR__ . '/../includes/header.php';
?>
<div class="container my-4"><h3>Portfolio - Admin</h3><a href="portfolio_edit.php" class="btn btn-success mb-3">Add Portfolio</a>
<table class="table datatable"><thead><tr><th>ID</th><th>User</th><th>Title</th><th>Image</th><th>Link</th><th>Actions</th></tr></thead><tbody><?php while($r=$res->fetch_assoc()): ?><tr><td><?php echo $r['id']; ?></td><td><?php echo e($r['username']); ?></td><td><?php echo e($r['title']); ?></td><td><?php if($r['image']): ?><img src="/project_cv/uploads/<?php echo e($r['image']); ?>" style="width:80px"><?php endif; ?></td><td><?php echo e($r['link']); ?></td><td><a href="portfolio_edit.php?id=<?php echo $r['id']; ?>" class="btn btn-sm btn-primary">Edit</a> <a href="#" data-href="?delete=<?php echo $r['id']; ?>" class="btn btn-sm btn-danger delete-btn">Delete</a></td></tr><?php endwhile; ?></tbody></table></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
