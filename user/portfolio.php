<?php
// user/portfolio.php - user manages portfolio items
require_once __DIR__ . '/../config/helpers.php';
require_login();
$uid = current_user_id();
$uploadDir = resolve_uploads_path();

$errors = [];
$success = '';
$title = '';
$desc = '';
$link = '';

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = db_prepare("SELECT image FROM portfolio WHERE id=? AND user_id=?");
    $stmt->bind_param('ii', $id, $uid);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    if ($result && !empty($result['image']) && file_exists($uploadDir . '/' . $result['image'])) {
        @unlink($uploadDir . '/' . $result['image']);
    }
    $d = db_prepare("DELETE FROM portfolio WHERE id=? AND user_id=?");
    $d->bind_param('ii', $id, $uid);
    $d->execute();
    redirect('/project_cv/user/portfolio.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $link = trim($_POST['link'] ?? '');

    if ($title === '') {
        $errors[] = 'Title is required.';
    }
    if ($desc === '') {
        $errors[] = 'Description is required.';
    }
    if (empty($_FILES['image']['name'])) {
        $errors[] = 'Portfolio image is required.';
    } else {
        $fileError = '';
        if (!validate_image_upload($_FILES['image'], $fileError, 3 * 1024 * 1024)) {
            $errors[] = $fileError;
        }
    }

    if (empty($errors)) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $img = safe_upload_name('port', $uid, $ext);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . '/' . $img)) {
            $u = db_prepare("INSERT INTO portfolio (user_id,title,description,image,link) VALUES (?,?,?,?,?)");
            $u->bind_param('issss', $uid, $title, $desc, $img, $link);
            $u->execute();
            $success = 'Portfolio item added successfully.';
            $title = $desc = $link = '';
        } else {
            $errors[] = 'Unable to save portfolio image.';
        }
    }
}

$res = db_prepare("SELECT * FROM portfolio WHERE user_id=? ORDER BY id DESC");
$res->bind_param('i', $uid);
$res->execute();
$result = $res->get_result();
include __DIR__ . '/../includes/header.php';
?>
<div class="container my-4">
  <h3>My Portfolio</h3>
  <?php if ($success): ?><div class="alert alert-success"><?php echo e($success); ?></div><?php endif; ?>
  <?php if (!empty($errors)): ?><div class="alert alert-danger"><ul><?php foreach ($errors as $error): ?><li><?php echo e($error); ?></li><?php endforeach; ?></ul></div><?php endif; ?>
  <button class="btn btn-success mb-3" data-bs-toggle="collapse" data-bs-target="#formAdd">Add Portfolio</button>
  <div id="formAdd" class="collapse<?php echo !empty($errors) ? ' show' : ''; ?>">
    <form method="post" enctype="multipart/form-data" class="card p-3 mb-3">
      <div class="mb-3"><label>Title</label><input name="title" class="form-control" value="<?php echo e($title); ?>"></div>
      <div class="mb-3"><label>Description</label><textarea name="description" class="form-control"><?php echo e($desc); ?></textarea></div>
      <div class="mb-3"><label>Image</label><input type="file" name="image" class="form-control"></div>
      <div class="mb-3"><label>Link</label><input name="link" class="form-control" value="<?php echo e($link); ?>"></div>
      <button class="btn btn-primary">Save</button>
    </form>
  </div>
  <table class="table datatable"><thead><tr><th>ID</th><th>Title</th><th>Image</th><th>Link</th><th>Actions</th></tr></thead><tbody><?php while($r=$result->fetch_assoc()): ?><tr><td><?php echo $r['id']; ?></td><td><?php echo e($r['title']); ?></td><td><?php if($r['image']): ?><img src="/project_cv/uploads/<?php echo e($r['image']); ?>" style="width:80px"><?php endif; ?></td><td><?php echo e($r['link']); ?></td><td><a href="#" data-href="?delete=<?php echo $r['id']; ?>" class="btn btn-sm btn-danger delete-btn">Delete</a></td></tr><?php endwhile; ?></tbody></table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
