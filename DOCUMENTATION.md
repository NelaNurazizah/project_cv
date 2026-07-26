# Documentation - Project CV

Ringkasan struktur dan fungsi file/folder utama:

- `index.php` : Front controller untuk menampilkan CV publik. Menerima parameter `?u=username` (atau via `.htaccess`) untuk menampilkan CV user. Jika tidak ada username, menampilkan CV default (`profiles.is_default`).
- `login.php` / `logout.php` : Autentikasi umum untuk admin dan user. Menggunakan `password_verify`.
- `setup.php` : Script sekali jalan untuk membuat akun awal (admin & demo) dan profil default.

- `config/database.php` : Koneksi MySQLi global dan helper `db_prepare()`.
- `config/helpers.php` : Helper sanitasi `e()`, session helpers, redirect.

- `includes/header.php` & `includes/footer.php` : HTML head/footer, memuat Bootstrap, Font Awesome, DataTables, SweetAlert2, Chart.js.

- `admin/` : Panel admin (dashboard, users, education, experience, skills, certificates, portfolio, contacts, social_media). Setiap modul memiliki halaman listing dan edit/add. Admin bisa mengatur user aktif/nonaktif dan memilih user mana yang menjadi default CV.
- `user/` : Area pengguna untuk mengelola profil, pendidikan, pengalaman, skill, sertifikat, portofolio, kontak, sosial media, serta upload foto dan CV.

- `assets/css/style.css` : Variabel tema dan beberapa utilitas visual (glassmorphism, card-modern).
- `assets/js/main.js` : Dark mode toggle dan global interaksi kecil; `includes/footer.php` memuat DataTables & SweetAlert2 init.

Database utama:
- Lihat `database/db.sql` untuk skema (tables: `users`, `profiles`, `education`, `experience`, `skills`, `certificates`, `portfolio`, `contacts`, `social_media`, `settings`).

Routing:
- `.htaccess` di root mengarahkan `/project_cv/<username>` ke `index.php?u=<username>` dan `/project_cv/admin` ke folder `admin/`.

Validasi & keamanan:
- Input utama disanitasi via `e()` saat output.
- Semua query memakai prepared statements.
- Upload dibatasi untuk tipe file tertentu (image/pdf).

Perluasan berikutnya (opsional):
- Lengkapi front-end CV dengan timeline, animasi scroll, hover effects, dan tema warna penuh.
- Tambah unit tests, penanganan error lebih lengkap, dan role-based middleware yang lebih ketat.
