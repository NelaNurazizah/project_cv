<?php
// user/social_media.php - manage user's social media links
require_once __DIR__ . '/../config/helpers.php'; if (!is_logged_in()) redirect('/project_cv/login.php');
$uid=current_user_id(); if (isset($_GET['delete'])&&is_numeric($_GET['delete'])){ $id=(int)$_GET['delete']; $d=db_prepare("DELETE FROM social_media WHERE id=? AND user_id=?"); $d->bind_param('ii',$id,$uid); $d->execute(); redirect('/project_cv/user/social_media.php'); }
if ($_SERVER['REQUEST_METHOD']==='POST'){ $platform=$_POST['platform']; $url=$_POST['url']; $icon=$_POST['icon']; $u=db_prepare("INSERT INTO social_media (user_id,platform,url,icon) VALUES (?,?,?,?)"); $u->bind_param('isss',$uid,$platform,$url,$icon); $u->execute(); redirect('/project_cv/user/social_media.php'); }
$res=db_prepare("SELECT * FROM social_media WHERE user_id=? ORDER BY id DESC"); $res->bind_param('i',$uid); $res->execute(); $result=$res->get_result();
include __DIR__ . '/../includes/header.php';
?>
<div class="container my-4"><h3>My Social Media</h3><button class="btn btn-success mb-3" data-bs-toggle="collapse" data-bs-target="#formAdd">Add Social Media</button>
<div id="formAdd" class="collapse"><form method="post" class="card p-3 mb-3"><div class="mb-3"><label>Platform</label><input name="platform" class="form-control"></div><div class="mb-3"><label>URL</label><input name="url" class="form-control"></div><div class="mb-3"><label>Icon (FontAwesome)</label><input name="icon" class="form-control"></div><button class="btn btn-primary">Save</button></form></div>
<table class="table datatable"><thead><tr><th>ID</th><th>Platform</th><th>URL</th><th>Icon</th><th>Actions</th></tr></thead><tbody><?php while($r=$result->fetch_assoc()): ?><tr><td><?php echo $r['id']; ?></td><td><?php echo e($r['platform']); ?></td><td><?php echo e($r['url']); ?></td><td><?php echo e($r['icon']); ?></td><td><a href="#" data-href="?delete=<?php echo $r['id']; ?>" class="btn btn-sm btn-danger delete-btn">Delete</a></td></tr><?php endwhile; ?></tbody></table></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
