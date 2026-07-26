<?php
// user/profile.php - edit profile, upload photo and CV
require_once __DIR__ . '/../config/helpers.php';
require_login();

$uid = current_user_id();
$uploadDir = resolve_uploads_path();

$stmt = db_prepare("SELECT * FROM profiles WHERE user_id = ? LIMIT 1");
$stmt->bind_param('i', $uid);
$stmt->execute();
$profile = $stmt->get_result()->fetch_assoc();

$errors = [];
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $profession = trim($_POST['profession'] ?? '');
    $summary = trim($_POST['summary'] ?? '');

    $photo_name = $profile['profile_photo'] ?? '';
    $cv_name = $profile['cv_file'] ?? '';
    $maxPhotoSize = 2 * 1024 * 1024; // 2MB
    $maxCvSize = 5 * 1024 * 1024; // 5MB

    if (!empty($_FILES['photo']['name'])) {
        $photoError = '';
        if (validate_image_upload($_FILES['photo'], $photoError, $maxPhotoSize)) {
            $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            $newPhoto = safe_upload_name('photo', $uid, $ext);
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . '/' . $newPhoto)) {
                if (!empty($photo_name) && file_exists($uploadDir . '/' . $photo_name)) {
                    @unlink($uploadDir . '/' . $photo_name);
                }
                $photo_name = $newPhoto;
            } else {
                $errors[] = 'Unable to save profile photo.';
            }
        } else {
            $errors[] = $photoError;
        }
    }

    if (!empty($_FILES['cv']['name'])) {
        $cvError = '';
        if (validate_pdf_upload($_FILES['cv'], $cvError, $maxCvSize)) {
            $newCv = safe_upload_name('cv', $uid, 'pdf');
            if (move_uploaded_file($_FILES['cv']['tmp_name'], $uploadDir . '/' . $newCv)) {
                if (!empty($cv_name) && file_exists($uploadDir . '/' . $cv_name)) {
                    @unlink($uploadDir . '/' . $cv_name);
                }
                $cv_name = $newCv;
            } else {
                $errors[] = 'Unable to save CV file.';
            }
        } else {
            $errors[] = $cvError;
        }
    }

    if (empty($errors)) {
        if ($profile) {
            $ust = db_prepare("UPDATE profiles SET full_name = ?, profession = ?, summary = ?, profile_photo = ?, cv_file = ? WHERE user_id = ?");
            $ust->bind_param('sssssi', $full_name, $profession, $summary, $photo_name, $cv_name, $uid);
            $ust->execute();
        } else {
            $ust = db_prepare("INSERT INTO profiles (user_id, full_name, profession, summary, profile_photo, cv_file) VALUES (?,?,?,?,?,?)");
            $ust->bind_param('isssss', $uid, $full_name, $profession, $summary, $photo_name, $cv_name);
            $ust->execute();
        }
        $success = 'Profile successfully updated.';
        $stmt->execute();
        $profile = $stmt->get_result()->fetch_assoc();
    }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="container my-4">
  <div class="row">
    <div class="col-md-8">
      <div class="card card-modern p-4 glass">
        <h3>Edit Profile</h3>
        <?php if($success): ?><div class="alert alert-success"><?php echo e($success); ?></div><?php endif; ?>
        <?php if(!empty($errors)): ?>
          <div class="alert alert-danger"><ul><?php foreach($errors as $error): ?><li><?php echo e($error); ?></li><?php endforeach; ?></ul></div>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data">
          <div class="mb-3"><label class="form-label">Full Name</label><input name="full_name" class="form-control" value="<?php echo e($profile['full_name'] ?? ''); ?>"></div>
          <div class="mb-3"><label class="form-label">Profession</label><input name="profession" class="form-control" value="<?php echo e($profile['profession'] ?? ''); ?>"></div>
          <div class="mb-3"><label class="form-label">Summary</label><textarea name="summary" class="form-control" rows="5"><?php echo e($profile['summary'] ?? ''); ?></textarea></div>
          <div class="mb-3"><label class="form-label">Current Photo</label><div>
            <?php if(!empty($profile['profile_photo']) && file_exists($uploadDir . '/' . $profile['profile_photo'])): ?>
              <img src="/project_cv/uploads/<?php echo e($profile['profile_photo']); ?>" alt="Profile" class="img-fluid rounded-3 mb-2" style="max-width:180px;">
            <?php else: ?>
              <div class="text-muted">No photo uploaded yet.</div>
            <?php endif; ?>
          </div></div>
          <div class="mb-3"><label class="form-label">Profile Photo (jpg/png, max 2MB)</label><input type="file" name="photo" class="form-control"></div>
          <div class="mb-3"><label class="form-label">Current CV</label><div>
            <?php if(!empty($profile['cv_file']) && file_exists($uploadDir . '/' . $profile['cv_file'])): ?>
              <a href="/project_cv/uploads/<?php echo e($profile['cv_file']); ?>" target="_blank" class="btn btn-sm btn-outline-primary">View Current CV</a>
            <?php else: ?>
              <div class="text-muted">No CV uploaded yet.</div>
            <?php endif; ?>
          </div></div>
          <div class="mb-3"><label class="form-label">CV File (PDF, max 5MB)</label><input type="file" name="cv" class="form-control"></div>
          <button class="btn btn-primary">Save Profile</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
