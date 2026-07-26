<?php
// setup.php
// Jalankan sekali untuk memasukkan akun awal (admin & demo) menggunakan password_hash
require_once __DIR__ . '/config/database.php';

// cek jika sudah ada admin
$check = db_prepare("SELECT id FROM users WHERE username = ?");
$u = 'admin';
$check->bind_param('s', $u);
$check->execute();
$check->store_result();
if ($check->num_rows > 0) {
    echo "Initial users already exist.\n";
    exit;
}

// buat admin
$insert = db_prepare("INSERT INTO users (username, email, password, role, is_active) VALUES (?, ?, ?, ?, ?)");
$pw_admin = password_hash('admin123', PASSWORD_DEFAULT);
$role_admin = 'admin';
$active = 1;
$email_admin = 'admin@local';
$insert->bind_param('ssssi', $u, $email_admin, $pw_admin, $role_admin, $active);
$insert->execute();
$admin_id = $insert->insert_id;

// buat demo user
$u2 = 'demo';
$email_demo = 'demo@local';
$pw_demo = password_hash('demo123', PASSWORD_DEFAULT);
$role_user = 'user';
$insert->bind_param('ssssi', $u2, $email_demo, $pw_demo, $role_user, $active);
$insert->execute();
$demo_id = $insert->insert_id;

// buat profiles
$pstmt = db_prepare("INSERT INTO profiles (user_id, full_name, profession, summary, is_default) VALUES (?, ?, ?, ?, ?)");
$summary = 'Ini adalah profil demo. Silakan edit via dashboard user.';
$fullname = 'Demo User';
$profession = 'Web Developer';
$is_default = 1; // set demo as default
$pstmt->bind_param('isssi', $demo_id, $fullname, $profession, $summary, $is_default);
$pstmt->execute();

echo "Setup selesai. Admin dan Demo user telah dibuat.\n";
echo "Admin: username=admin password=admin123\n";
echo "User: username=demo password=demo123\n";

?>
