<?php
// user/certificates.php - user manages certificates
require_once __DIR__ . '/../config/helpers.php';
require_login();
$uid = current_user_id();
$uploadDir = resolve_uploads_path();

$errors = [];
$success = '';
$title = '';
$issuer = '';
date_default_timezone_set('UTC');
$date_obtained = date('Y-m-d');

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = db_prepare("SELECT file FROM certificates WHERE id=? AND user_id=?");
    $stmt->bind_param('ii', $id, $uid);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    if ($result && !empty($result['file']) && file_exists($uploadDir . '/' . $result['file'])) {
        @unlink($uploadDir . '/' . $result['file']);
    }
    $d = db_prepare("DELETE FROM certificates WHERE id=? AND user_id=?");
    $d->bind_param('ii', $id, $uid);
    $d->execute();
    redirect('/project_cv/user/certificates.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $issuer = trim($_POST['issuer'] ?? '');
    $date_obtained = trim($_POST['date_obtained'] ?? '');

    if ($title === '') {
        $errors[] = 'Title is required.';
    }
    if ($issuer === '') {
        $errors[] = 'Issuer is required.';
    }
    if ($date_obtained === '') {
        $errors[] = 'Date is required.';
    }

    if (empty($_FILES['file']['name'])) {
        $errors[] = 'Certificate PDF is required.';
    } else {
        $fileError = '';
        if (!validate_pdf_upload($_FILES['file'], $fileError, 5 * 1024 * 1024)) {
            $errors[] = $fileError;
        }
    }

    if (empty($errors)) {
        $ext = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
        $fileName = safe_upload_name('cert', $uid, $ext);
        if (move_uploaded_file($_FILES['file']['tmp_name'], $uploadDir . '/' . $fileName)) {
            $u = db_prepare("INSERT INTO certificates (user_id,title,issuer,date_obtained,file) VALUES (?,?,?,?,?)");
            $u->bind_param('issss', $uid, $title, $issuer, $date_obtained, $fileName);
            $u->execute();
            $success = 'Certificate added successfully.';
            $title = $issuer = '';
            $date_obtained = date('Y-m-d');
        } else {
            $errors[] = 'Unable to save certificate file.';
        }
    }
}

$res = db_prepare("SELECT * FROM certificates WHERE user_id=? ORDER BY id DESC");
$res->bind_param('i', $uid);
$res->execute();
$result = $res->get_result();
include __DIR__ . '/../includes/header.php';
?>
<div class="container my-4">
  <h3>My Certificates</h3>
  <?php if ($success): ?><div class="alert alert-success"><?php echo e($success); ?></div><?php endif; ?>
  <?php if (!empty($errors)): ?><div class="alert alert-danger"><ul><?php foreach ($errors as $error): ?><li><?php echo e($error); ?></li><?php endforeach; ?></ul></div><?php endif; ?>
  <button class="btn btn-success mb-3" data-bs-toggle="collapse" data-bs-target="#formAdd">Add Certificate</button>
  <div id="formAdd" class="collapse<?php echo !empty($errors) ? ' show' : ''; ?>">
    <form method="post" enctype="multipart/form-data" class="card p-3 mb-3">
      <div class="mb-3"><label>Title</label><input name="title" class="form-control" value="<?php echo e($title); ?>"></div>
      <div class="mb-3"><label>Issuer</label><input name="issuer" class="form-control" value="<?php echo e($issuer); ?>"></div>
      <div class="mb-3"><label>Date</label><input name="date_obtained" type="date" class="form-control" value="<?php echo e($date_obtained); ?>"></div>
      <div class="mb-3"><label>File (PDF)</label><input type="file" name="file" class="form-control"></div>
      <button class="btn btn-primary">Save</button>
    </form>
  </div>
  <table class="table datatable"><thead><tr><th>ID</th><th>Title</th><th>Issuer</th><th>Date</th><th>File</th><th>Actions</th></tr></thead><tbody><?php while($r=$result->fetch_assoc()): ?><tr><td><?php echo $r['id']; ?></td><td><?php echo e($r['title']); ?></td><td><?php echo e($r['issuer']); ?></td><td><?php echo e($r['date_obtained']); ?></td><td><?php if($r['file']): ?><a href="/project_cv/uploads/<?php echo e($r['file']); ?>" target="_blank">View</a><?php endif; ?></td><td><a href="#" data-href="?delete=<?php echo $r['id']; ?>" class="btn btn-sm btn-danger delete-btn">Delete</a></td></tr><?php endwhile; ?></tbody></table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
