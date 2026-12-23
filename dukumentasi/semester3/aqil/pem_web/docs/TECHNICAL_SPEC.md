# Technical Specification — TaskFlow

## 1. Stack dan batasan

| Lapisan | Teknologi |
|---|---|
| Markup | HTML5 semantik |
| Styling | CSS3 native |
| Interaksi browser | JavaScript vanilla |
| Backend | PHP native 8.1+ |
| Database | MySQL/MariaDB melalui XAMPP |
| Koneksi database | PDO |
| Server lokal | Apache dari XAMPP |

Tidak ada framework, UI toolkit, library JavaScript, package manager, CDN, atau layanan cloud.

## 2. Arsitektur aplikasi

Gunakan pendekatan server-rendered PHP. Browser meminta halaman PHP, PHP memeriksa session dan mengambil data dari database, lalu menghasilkan HTML. Form mengirim mutasi melalui POST dan server melakukan redirect setelah berhasil (Post/Redirect/Get).

JavaScript digunakan untuk peningkatan interaksi seperti toggle password, sidebar mobile, konfirmasi hapus, dan validasi kenyamanan. JavaScript bukan sumber kebenaran untuk autentikasi, role, kepemilikan, maupun validasi data.

## 3. Usulan struktur direktori

```text
taskflow/
├── AGENTS.md
├── README.md
├── index.php
├── setup.php
├── login.php
├── logout.php
├── config/
│   ├── database.example.php
│   └── database.php              # lokal, jangan commit kredensial
├── includes/
│   ├── bootstrap.php
│   ├── auth.php
│   ├── database.php
│   ├── csrf.php
│   ├── helpers.php
│   ├── validation.php
│   ├── flash.php
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
├── actions/
│   ├── auth/
│   │   ├── login.php
│   │   └── logout.php
│   ├── tasks/
│   │   ├── store.php
│   │   ├── update.php
│   │   └── delete.php
│   ├── categories/
│   │   ├── store.php
│   │   ├── update.php
│   │   └── delete.php
│   ├── admin/
│   │   ├── users-store.php
│   │   ├── users-update.php
│   │   ├── users-status.php
│   │   └── users-reset-password.php
│   └── profile/
│       ├── update.php
│       └── change-password.php
├── dashboard/
│   └── index.php
├── tasks/
│   ├── index.php
│   ├── create.php
│   └── edit.php
├── categories/
│   ├── index.php
│   ├── create.php
│   └── edit.php
├── admin/
│   ├── index.php
│   └── users/
│       ├── index.php
│       ├── create.php
│       └── edit.php
├── profile/
│   ├── index.php
│   └── password.php
├── assets/
│   ├── css/
│   │   ├── style.css
│   │   ├── components.css
│   │   └── responsive.css
│   ├── js/
│   │   └── app.js
│   └── img/
├── database/
│   └── schema.sql
└── docs/
    └── ...
```

Struktur ini usulan, bukan kewajiban nama file. Agen boleh menyederhanakan tanpa mengubah batas tanggung jawab dan keamanan. Pastikan folder `config`, `includes`, dan `database` tidak dapat diakses langsung melalui HTTP; gunakan `.htaccess` yang sesuai dengan Apache XAMPP atau letakkan source sensitif di luar document root bila konfigurasi lokal memungkinkan.

## 4. Konvensi konfigurasi

- Buat `config/database.example.php` sebagai contoh yang aman untuk dicopy menjadi `config/database.php`.
- `config/database.php` berisi host, nama database, username, dan password lokal.
- Tambahkan `config/database.php` ke `.gitignore`.
- Default XAMPP sering menggunakan `root` tanpa password, tetapi konfigurasi harus dapat diubah sesuai instalasi pengguna.
- Jangan menampilkan kredensial atau detail exception database ke browser.

## 5. Koneksi PDO

Konfigurasi PDO harus:
- Menggunakan DSN `mysql:host=...;dbname=taskflow_db;charset=utf8mb4`.
- Mengaktifkan `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION`.
- Mengaktifkan `PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC`.
- Menonaktifkan emulasi prepared statements jika driver mendukungnya.
- Menggunakan prepared statements untuk semua nilai input.

## 6. Autentikasi dan otorisasi

### Autentikasi
- Login menggunakan email dan password.
- Normalisasi email dengan trim dan lowercase.
- Verifikasi hash menggunakan `password_verify()`.
- Pesan gagal login bersifat umum agar tidak mengungkap apakah email terdaftar.
- Setelah berhasil login, jalankan `session_regenerate_id(true)`.
- Simpan minimal `user_id`, `name`, `role`, dan waktu login di session.
- Set cookie session dengan `HttpOnly`; gunakan `SameSite=Lax`; aktifkan `Secure` ketika aplikasi berjalan melalui HTTPS.
- Periksa kembali akun aktif pada request terlindungi. Jangan mengandalkan role/status yang tersimpan lama di session saja.

### Otorisasi
Sediakan helper terpusat seperti:
- `require_login()` — menolak pengguna yang belum login.
- `require_role('admin')` — hanya admin.
- `require_role('user')` — hanya user.
- `current_user_id()` — mengambil ID dari session tervalidasi.

Jangan hanya menyembunyikan menu. Setiap halaman dan endpoint aksi harus memeriksa role.

### Isolasi data
Contoh pola query yang benar:

```php
$sql = 'SELECT * FROM tasks WHERE id = :task_id AND user_id = :user_id';
$stmt = $pdo->prepare($sql);
$stmt->execute([
    'task_id' => $taskId,
    'user_id' => current_user_id(),
]);
```

Contoh ini menunjukkan prinsip kepemilikan; sesuaikan penanganan hasil dan error pada implementasi.

## 7. CSRF, XSS, SQL injection, dan validasi

### CSRF
- Buat token acak menggunakan `random_bytes()` dan simpan di session.
- Sertakan token sebagai hidden input pada setiap form POST yang mengubah data.
- Verifikasi token dengan `hash_equals()` di server.
- Request tanpa token atau token salah harus ditolak.

### XSS
- Buat helper escaping HTML yang menggunakan `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
- Escape semua data yang berasal dari database/user ketika dirender ke HTML.
- Jangan memasukkan input pengguna langsung ke `innerHTML`; gunakan `textContent` bila JavaScript perlu menampilkan teks.

### SQL injection
- Gunakan PDO prepared statements.
- Nama kolom dan `ASC`/`DESC` untuk sorting harus berasal dari allowlist karena identifier tidak dapat diperlakukan seperti nilai bind biasa.

### Validasi server-side
- Judul tugas wajib, trim, maksimal 160 karakter.
- Deskripsi maksimal 5.000 karakter.
- Nama kategori wajib, maksimal 80 karakter.
- Prioritas dan status harus termasuk nilai yang diizinkan.
- Tanggal harus memiliki format valid; tanggal mulai tidak boleh setelah tenggat.
- Kategori harus dimiliki user aktif yang melakukan aksi.
- Email harus valid dan unik, dinormalisasi lowercase.
- Password minimal 10 karakter sebagai baseline; terapkan pesan validasi yang jelas.
- Validasi warna kategori ke pola `^#[0-9A-Fa-f]{6}$`.

## 8. Pola request

- GET hanya untuk membaca halaman, pencarian, filter, sorting, dan pagination.
- POST untuk login, logout bila memakai form, create, update, delete, perubahan status, reset password, dan update profil.
- Endpoint aksi menolak method selain POST.
- Setelah aksi berhasil, simpan flash message dan redirect (PRG).
- Hapus data harus memiliki halaman/konfirmasi atau dialog konfirmasi, tetapi otorisasi dan CSRF tetap dilakukan server-side.

## 9. Search, filter, sort, pagination

- Pencarian MVP dilakukan pada judul tugas; deskripsi dapat ditambahkan bila performa masih baik.
- Filter status: `todo`, `in_progress`, `completed`.
- Filter prioritas: `low`, `medium`, `high`.
- Filter kategori: ID kategori milik user saat ini.
- Default sorting: tenggat terdekat lebih dulu, dengan tugas tanpa tenggat di bagian akhir bila memungkinkan.
- Sorting yang diizinkan: `created_at`, `updated_at`, `due_date`, `title`, `priority`, `status`.
- Arah sorting hanya `asc` atau `desc`.
- Pagination default 10 item/halaman; nilai `per_page` tidak boleh bebas dari browser (gunakan pilihan tetap seperti 10/20/50 bila dibuat).
- Query count dan query data sama-sama harus membatasi `user_id`.

## 10. Penanganan error

- Gunakan halaman 403 untuk akses tidak diizinkan, 404 untuk data tidak ditemukan, dan 419/400 untuk CSRF atau request tidak valid.
- Untuk user, tampilkan pesan yang bisa ditindaklanjuti tanpa detail internal.
- Catat detail teknis ke log lokal di luar direktori publik bila memungkinkan.
- Jangan menampilkan stack trace atau query SQL di production-like mode.

## 11. Kompatibilitas XAMPP

- Target minimum PHP 8.1.
- Pastikan ekstensi `pdo_mysql` aktif.
- Database dapat dibuat melalui phpMyAdmin.
- Hindari fitur SQL yang hanya ada pada versi server terbaru tanpa fallback.
- Sertakan instruksi URL lokal dan solusi umum: Apache/MySQL belum berjalan, nama database salah, port MySQL berbeda, atau kredensial salah.

## 12. Kriteria struktur selesai

- Halaman publik dan terlindungi terpisah jelas.
- Helper autentikasi, role, CSRF, escaping, validasi, flash, dan koneksi database tidak diduplikasi.
- Semua query yang menyentuh data personal dibatasi dengan pemilik.
- Folder konfigurasi dan source internal tidak dapat diakses langsung melalui browser.
- Tidak ada dependency eksternal.
