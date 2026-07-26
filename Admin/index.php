<?php
// admin/index.php - Admin dashboard
require_once __DIR__ . '/../config/helpers.php';
require_admin();

// statistics
$total_users = $mysqli->query("SELECT COUNT(*) AS c FROM users")->fetch_assoc()['c'];
$total_portfolio = $mysqli->query("SELECT COUNT(*) AS c FROM portfolio")->fetch_assoc()['c'];
$total_cert = $mysqli->query("SELECT COUNT(*) AS c FROM certificates")->fetch_assoc()['c'];
$total_skills = $mysqli->query("SELECT COUNT(*) AS c FROM skills")->fetch_assoc()['c'];

include __DIR__ . '/../includes/header.php';
?>
<nav class="navbar navbar-expand-lg sticky-top bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="/project_cv/admin/">Admin Dashboard</a>
    <a href="/project_cv/logout.php" class="btn btn-outline-secondary">Logout</a>
  </div>
</nav>

<div class="container my-4">
  <div class="row">
    <div class="col-md-3">
      <div class="card p-3 card-modern">
        <h5>Users</h5>
        <h2><?php echo $total_users; ?></h2>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-3 card-modern">
        <h5>Portfolio</h5>
        <h2><?php echo $total_portfolio; ?></h2>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-3 card-modern">
        <h5>Certificates</h5>
        <h2><?php echo $total_cert; ?></h2>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-3 card-modern">
        <h5>Skills</h5>
        <h2><?php echo $total_skills; ?></h2>
      </div>
    </div>
  </div>

  <div class="mt-4">
    <div class="row g-3">
      <div class="col-md-3"><a href="users.php" class="btn btn-primary w-100">Manage Users</a></div>
      <div class="col-md-3"><a href="education.php" class="btn btn-outline-primary w-100">Education</a></div>
      <div class="col-md-3"><a href="experience.php" class="btn btn-outline-primary w-100">Experience</a></div>
      <div class="col-md-3"><a href="skills.php" class="btn btn-outline-primary w-100">Skills</a></div>
      <div class="col-md-3"><a href="certificates.php" class="btn btn-outline-primary w-100">Certificates</a></div>
      <div class="col-md-3"><a href="portfolio.php" class="btn btn-outline-primary w-100">Portfolio</a></div>
      <div class="col-md-3"><a href="contacts.php" class="btn btn-outline-primary w-100">Contacts</a></div>
      <div class="col-md-3"><a href="social_media.php" class="btn btn-outline-primary w-100">Social Media</a></div>
    </div>
  </div>
  <div class="mt-4 card p-3">
    <h5>Statistics Chart</h5>
    <canvas id="statsChart" height="80"></canvas>
  </div>
</div>
<script>
  const ctx = document.getElementById('statsChart').getContext('2d');
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: ['Users','Portfolio','Certificates','Skills'],
      datasets: [{label:'Count',backgroundColor:['#2563EB','#0F172A','#38BDF8','#60A5FA'],data:[<?php echo $total_users;?>,<?php echo $total_portfolio;?>,<?php echo $total_cert;?>,<?php echo $total_skills;?>]}]
    },
    options: {responsive:true}
  });
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
