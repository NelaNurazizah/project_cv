<?php
// index.php - front controller for CV public view
require_once __DIR__ . '/config/helpers.php';

$username = isset($_GET['u']) ? e($_GET['u']) : null;

function fetchRows($sql, $id) {
    global $mysqli;
    $stmt = db_prepare($sql);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

if ($username) {
    $stmt = db_prepare("SELECT u.id AS uid, u.username, p.* FROM users u LEFT JOIN profiles p ON u.id = p.user_id WHERE u.username = ? AND u.is_active = 1 LIMIT 1");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows === 0) {
        http_response_code(404);
        echo "<h1>404 - User not found</h1>";
        exit;
    }
    $profile = $res->fetch_assoc();
} else {
    $stmt = db_prepare("SELECT u.id AS uid, u.username, p.* FROM users u JOIN profiles p ON u.id = p.user_id WHERE p.is_default = 1 LIMIT 1");
    $stmt->execute();
    $res = $stmt->get_result();
    $profile = $res->fetch_assoc();
    if (!$profile) {
        echo "No default CV configured. Please ask admin to set default.";
        exit;
    }
}

$uid = $profile['uid'];
$education = fetchRows("SELECT * FROM education WHERE user_id = ? ORDER BY start_year DESC", $uid);
$experience = fetchRows("SELECT * FROM experience WHERE user_id = ? ORDER BY start_date DESC", $uid);
$skills = fetchRows("SELECT * FROM skills WHERE user_id = ? ORDER BY level DESC", $uid);
$certificates = fetchRows("SELECT * FROM certificates WHERE user_id = ? ORDER BY id DESC", $uid);
$portfolio = fetchRows("SELECT * FROM portfolio WHERE user_id = ? ORDER BY id DESC", $uid);
$contacts = fetchRows("SELECT * FROM contacts WHERE user_id = ? ORDER BY id DESC", $uid);
$social = fetchRows("SELECT * FROM social_media WHERE user_id = ? ORDER BY id DESC", $uid);

$photoUrl = !empty($profile['profile_photo']) ? "/project_cv/uploads/" . e($profile['profile_photo']) : "https://via.placeholder.com/240x240?text=Profile";
$cvDownload = !empty($profile['cv_file']) ? "/project_cv/uploads/" . e($profile['cv_file']) : '#';

include __DIR__ . '/includes/header.php';
?>
<nav class="navbar navbar-expand-lg sticky-top shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="/project_cv">CV Modern</a>
    <div class="d-flex align-items-center gap-2">
      <button class="btn btn-outline-secondary" id="darkModeToggle">Dark</button>
      <a href="/project_cv/login.php" class="btn btn-primary">Login</a>
    </div>
  </div>
</nav>

<section class="hero">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-5 text-center" data-aos="fade-right">
        <img src="<?php echo $photoUrl; ?>" alt="Profile Photo" class="profile-photo shadow-lg">
      </div>
      <div class="col-lg-7" data-aos="fade-left">
        <p class="text-white mb-2">Professional Curriculum Vitae</p>
        <h1><?php echo e($profile['full_name'] ?? 'Nama Belum Diisi'); ?></h1>
        <p class="lead text-white-75 mb-4"><?php echo e($profile['profession'] ?? 'Profesi yang diinginkan'); ?></p>
        <p class="text-white-75 mb-4"><?php echo nl2br(e($profile['summary'] ?? 'Ringkasan singkat belum diisi.')); ?></p>
        <div class="d-flex flex-wrap gap-2">
          <?php if(!empty($profile['cv_file'])): ?>
            <a href="<?php echo $cvDownload; ?>" class="btn btn-light" download><i class="fa fa-download me-2"></i>Download CV</a>
          <?php endif; ?>
          <a href="#contact" class="btn btn-outline-light">Hubungi Saya</a>
        </div>
      </div>
    </div>
  </div>
</section>

<main class="container my-5">
  <section class="mb-5" id="about" data-aos="fade-up">
    <div class="section-title">About Me</div>
    <div class="card card-modern p-4 glass">
      <p class="mb-0"><?php echo nl2br(e($profile['summary'] ?? 'Deskripsi singkat pada profil belum ditambahkan.')); ?></p>
    </div>
  </section>

  <section class="row gy-4 mb-5">
    <div class="col-lg-7" data-aos="fade-up">
      <div class="section-title">Education</div>
      <div class="card card-modern p-4 glass">
        <?php if($education): ?>
          <?php foreach($education as $item): ?>
            <div class="timeline-item">
              <h5><?php echo e($item['school']); ?></h5>
              <p class="mb-1 text-muted"><?php echo e($item['degree']); ?></p>
              <small class="text-muted"><?php echo e($item['start_year']); ?> - <?php echo e($item['end_year']); ?></small>
              <p class="mt-2"><?php echo nl2br(e($item['description'])); ?></p>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p class="text-muted">Education data belum tersedia.</p>
        <?php endif; ?>
      </div>
    </div>
    <div class="col-lg-5" data-aos="fade-up" data-aos-delay="100">
      <div class="section-title">Experience</div>
      <div class="card card-modern p-4 glass">
        <?php if($experience): ?>
          <?php foreach($experience as $item): ?>
            <div class="timeline-item">
              <h5><?php echo e($item['position']); ?></h5>
              <p class="mb-1 text-muted"><?php echo e($item['company']); ?></p>
              <small class="text-muted"><?php echo e($item['start_date']); ?> - <?php echo e($item['end_date']); ?></small>
              <p class="mt-2"><?php echo nl2br(e($item['description'])); ?></p>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p class="text-muted">Experience data belum tersedia.</p>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <section class="row gy-4 mb-5">
    <div class="col-lg-7" data-aos="fade-up">
      <div class="section-title">Skills</div>
      <div class="card card-modern p-4 glass">
        <?php if($skills): ?>
          <?php foreach($skills as $item): ?>
            <div class="skill-bar mb-3">
              <div class="d-flex justify-content-between align-items-center mb-1"><span><?php echo e($item['name']); ?></span><span><?php echo e($item['level']); ?>%</span></div>
              <div class="progress"><div class="progress-bar" role="progressbar" style="width: <?php echo e($item['level']); ?>%;" aria-valuenow="<?php echo e($item['level']); ?>" aria-valuemin="0" aria-valuemax="100"></div></div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p class="text-muted">No skill data available yet.</p>
        <?php endif; ?>
      </div>
    </div>
    <div class="col-lg-5" data-aos="fade-up" data-aos-delay="100">
      <div class="section-title">Certificates</div>
      <div class="row row-cols-1 g-3">
        <?php if($certificates): ?>
          <?php foreach($certificates as $item): ?>
            <div class="col"><div class="card cert-card p-3 h-100"><h6><?php echo e($item['title']); ?></h6><p class="mb-1 text-muted"><?php echo e($item['issuer']); ?></p><small class="text-muted"><?php echo e($item['date_obtained']); ?></small>
              <?php if(!empty($item['file'])): ?><div class="mt-3"><a href="/project_cv/uploads/<?php echo e($item['file']); ?>" target="_blank" class="btn btn-sm btn-outline-primary">View cert</a></div><?php endif; ?></div></div>
          <?php endforeach; ?>
        <?php else: ?>
          <p class="text-muted">No certificates yet.</p>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <section class="mb-5" data-aos="fade-up">
    <div class="section-title">Portfolio</div>
    <div class="row row-cols-1 row-cols-md-2 g-4 portfolio-grid">
      <?php if($portfolio): ?>
        <?php foreach($portfolio as $item): ?>
          <div class="col"><div class="card card-modern overflow-hidden h-100"><img src="<?php echo !empty($item['image']) ? '/project_cv/uploads/' . e($item['image']) : 'https://via.placeholder.com/600x400?text=Portfolio'; ?>" class="card-img-top" alt="<?php echo e($item['title']); ?>"><div class="card-body"><h5><?php echo e($item['title']); ?></h5><p class="card-text"><?php echo nl2br(e($item['description'])); ?></p><?php if(!empty($item['link'])): ?><a href="<?php echo e($item['link']); ?>" target="_blank" class="btn btn-outline-primary btn-sm">View Project</a><?php endif; ?></div></div></div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col"><div class="card card-modern p-4 glass"><p class="text-muted">Portfolio items are not available yet.</p></div></div>
      <?php endif; ?>
    </div>
  </section>

  <section class="row gy-4 mb-5">
    <div class="col-lg-6" data-aos="fade-up">
      <div class="section-title">Contact</div>
      <div class="card card-modern p-4 contact-card">
        <?php if($contacts): ?>
          <?php foreach($contacts as $item): ?>
            <p class="mb-2"><strong><?php echo e($item['type']); ?>:</strong> <?php echo e($item['value']); ?></p>
          <?php endforeach; ?>
        <?php else: ?>
          <p class="text-muted">Contact details belum tersedia.</p>
        <?php endif; ?>
      </div>
    </div>
    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
      <div class="section-title">Social Media</div>
      <div class="card card-modern p-4 glass">
        <div class="d-flex flex-wrap gap-3">
          <?php if($social): ?>
            <?php foreach($social as $item): ?>
              <a href="<?php echo e($item['url']); ?>" target="_blank" class="btn btn-outline-secondary btn-sm"><i class="fa <?php echo e($item['icon'] ?: 'fa-link'); ?> me-2"></i><?php echo e($item['platform']); ?></a>
            <?php endforeach; ?>
          <?php else: ?>
            <p class="text-muted">Social media links not added yet.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>
</main>

<footer class="py-5 bg-white border-top">
  <div class="container text-center text-muted">&copy; <?php echo date('Y'); ?> <?php echo e($profile['full_name'] ?? 'My CV'); ?>. All rights reserved.</div>
</footer>

<?php include __DIR__ . '/includes/footer.php'; ?>
