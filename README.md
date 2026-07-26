# Project CV (PHP Native)

Singkat: Aplikasi Curriculum Vitae (CV) multi-user build dengan PHP Native, MySQLi, Bootstrap 5, dan Font Awesome.

Setup cepat:
1. Pastikan XAMPP berjalan (Apache + MySQL).
2. Tempatkan folder `project_cv` di `htdocs` (sudah pada `c:\xampp\htdocs\project_cv`).
3. Import SQL: buka phpMyAdmin → import file `database/db.sql` atau jalankan SQL di sana untuk membuat tabel.
4. Jalankan `http://localhost/project_cv/setup.php` sekali untuk membuat akun awal (admin & demo).
5. Buka `http://localhost/project_cv/login.php` untuk login.

Akun awal:
- Admin: `admin` / `admin123`
- User demo: `demo` / `demo123`

Folder penting:
- `config/` — konfigurasi database dan helper.
- `includes/` — header & footer.
- `admin/` — panel admin CRUD.
- `user/` — area user CRUD.
- `assets/` — css, js, images.
- `uploads/` — tempat file hasil upload (pastikan writable).

Catatan keamanan:
- Semua query menggunakan prepared statements.
- Password disimpan dengan `password_hash`.
- File upload dibatasi tipe untuk foto (jpg/png) dan CV/sertifikat (pdf).

Jika perlu, saya bisa melengkapi dokumentasi file-by-file atau menambahkan instalasi otomatis.
