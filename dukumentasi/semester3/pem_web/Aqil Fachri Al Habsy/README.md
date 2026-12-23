# TaskFlow

Aplikasi manajemen tugas pribadi multi-user. Dibangun dengan PHP native, MySQL/MariaDB, HTML, CSS, dan JavaScript vanilla — tanpa framework.

## Persyaratan

- **XAMPP** (PHP 8.1+ dan MariaDB/MySQL)
- Browser modern (Chrome, Firefox, Edge, Safari)
- Tidak memerlukan koneksi internet

## Instalasi

### 1. Siapkan XAMPP

Pastikan XAMPP sudah terinstal dan Apache serta MySQL berjalan.

**Linux:**
```bash
sudo /opt/lampp/lampp start
```

**Windows:**
Buka XAMPP Control Panel dan klik Start pada Apache dan MySQL.

### 2. Letakkan file proyek

Salin/symlink folder proyek ke dalam `htdocs` XAMPP:

**Linux:**
```bash
sudo ln -s /path/ke/projek /opt/lampp/htdocs/taskflow
```

**Windows:**
Salin folder proyek ke `C:\xampp\htdocs\taskflow\`

### 3. Buat database

Buka phpMyAdmin di `http://localhost/phpmyadmin/` dan:

1. Buat database baru dengan nama **`taskflow_db`**
2. Pilih collation **`utf8mb4_unicode_ci`**
3. Import file `database/schema.sql` melalui tab **Import**

Atau melalui terminal:
```bash
/opt/lampp/bin/mysql -u root -e "CREATE DATABASE IF NOT EXISTS taskflow_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
/opt/lampp/bin/mysql -u root taskflow_db < database/schema.sql
```

### 4. Konfigurasi database

```bash
cp config/database.example.php config/database.php
```

Edit `config/database.php` sesuai instalasi XAMPP Anda. Default XAMPP biasanya:
- Host: `127.0.0.1`
- Port: `3306`
- Username: `root`
- Password: *(kosong)*

Jika MySQL XAMPP hanya menerima koneksi melalui Unix socket, isi `socket` di `config/database.php`, misalnya `/opt/lampp/var/mysql/mysql.sock`. Kosongkan `socket` untuk memakai koneksi TCP.

### 5. Buka aplikasi

Buka browser dan akses: `http://localhost/taskflow/`

Jika folder di `htdocs` memakai nama lain, gunakan nama folder itu pada URL, misalnya `http://localhost/tasklist/`. Tautan dan aset internal mengikuti akar aplikasi secara otomatis.

Pengunjung yang belum login akan melihat landing page. Tombol **Masuk ke TaskFlow** menuju login; bila belum ada akun, aplikasi mengarahkan ke setup admin pertama. Pendaftaran user tetap dikelola admin dan tidak tersedia untuk publik.

Jika tabel `users` masih kosong, Anda akan diarahkan ke **Setup Admin Pertama**. Setelah akun dibuat, setup ditutup dan login digunakan untuk akses berikutnya. Jika database sudah memiliki akun, buka halaman login.

Setelah login sebagai admin, buka menu **Pengguna** untuk membuat akun user. Admin menetapkan password sementara dan memberikannya kepada pengguna melalui jalur terpisah. Pengguna wajib mengganti password tersebut saat login pertama.

### Akun demo lokal (opsional)

Untuk demonstrasi lokal, salin `config/demo-accounts.example.php` menjadi `config/demo-accounts.php`, isi email/password demo, lalu ubah `enabled` menjadi `true`. Jalankan seeder dari root proyek:

```bash
/opt/lampp/bin/php database/seed_demo_accounts.php
```

Seeder meminta akun admin aktif sudah tersedia, membuat akun demo tanpa menimpa email yang sudah digunakan, dan menyimpan password dalam bentuk hash. Jika kedua akun cocok dan aktif, kredensialnya tampil di halaman login hanya untuk koneksi loopback (`localhost`). `config/demo-accounts.php` diabaikan Git dan tidak boleh di-commit. Akun demo memberi akses admin kepada siapa pun yang melihat halaman login lokal, jadi jangan aktifkan di server yang dapat diakses publik.

Untuk mengisi data contoh hanya pada user demo (tiga kategori dan enam tugas dengan status/prioritas beragam), jalankan:

```bash
/opt/lampp/bin/php database/seed_demo_user_data.php
```

Seeder memverifikasi email, role, status, dan password user demo, hanya menambahkan data yang belum ada, serta aman dijalankan ulang.

## Troubleshooting

| Masalah | Solusi |
|---|---|
| Halaman tidak ditemukan (404) | Pastikan folder proyek ada di `htdocs` dan URL memakai nama folder yang benar |
| Halaman tampil tanpa CSS | Buka aplikasi dari URL akar folder proyek, lalu muat ulang halaman. Tautan CSS dan JavaScript memakai akar folder yang terdeteksi aplikasi |
| Gagal konek database | Pastikan MySQL berjalan dan kredensial di `config/database.php` benar |
| Port MySQL berbeda | Ubah `port` di `config/database.php` |
| Error `pdo_mysql` | Pastikan ekstensi `pdo_mysql` aktif di `php.ini` |
| Apache tidak berjalan | Cek apakah port 80 digunakan proses lain |
| Setup tidak muncul | Setup hanya tersedia saat tabel `users` kosong; login dengan akun yang sudah ada |
| Folder internal mengembalikan 403 | Ini perilaku yang diharapkan untuk `config/`, `includes/`, dan `database/`; buka aplikasi melalui halaman PHP publik |

## Versi yang Diuji

- XAMPP 8.2.12 (Linux)
- PHP 8.2.12
- MariaDB 10.4.32
- Arch Linux

## Struktur Proyek

```
taskflow/
├── index.php              # Entry point
├── setup.php              # Setup admin pertama
├── login.php              # Halaman login
├── logout.php             # Proses logout
├── config/                # Konfigurasi (database.php lokal, dilindungi .htaccess)
├── includes/              # Helper dan komponen (dilindungi .htaccess)
├── dashboard/             # Dashboard user
├── tasks/                 # Halaman dan form CRUD tugas
├── categories/            # Halaman dan form CRUD kategori
├── admin/                 # Dashboard dan manajemen akun admin
│   └── users/              # Daftar, buat, edit, status, dan reset password
├── profile/               # Halaman profil
├── assets/                # CSS, JS, gambar
├── database/              # Schema SQL (dilindungi .htaccess)
└── docs/                  # Dokumentasi
```

Formulir mutasi mengirim POST ke halaman PHP terkait dan dilindungi token CSRF. Aplikasi tidak memerlukan Composer, npm, CDN, atau koneksi internet.
