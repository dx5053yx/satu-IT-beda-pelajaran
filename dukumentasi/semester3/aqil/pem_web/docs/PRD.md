# Product Requirements Document (PRD) — TaskFlow

- **Produk:** TaskFlow
- **Jenis:** Aplikasi web manajemen tugas pribadi multi-user
- **Versi dokumen:** 1.0
- **Status:** Baseline untuk implementasi MVP
- **Target platform:** Browser desktop dan mobile, dijalankan lokal melalui XAMPP
- **Bahasa UI:** Bahasa Indonesia

## 1. Ringkasan produk

TaskFlow adalah aplikasi web sederhana untuk membantu pengguna mencatat, mengelompokkan, memprioritaskan, dan memantau tugas. Pengguna dapat mengelola tugas pribadi melalui dashboard, kategori, status pengerjaan, dan tenggat waktu. Admin mengelola akun pengguna serta memantau kondisi sistem melalui statistik agregat.

Aplikasi dibuat sebagai proyek mata kuliah Pemrograman Web dengan menerapkan operasi CRUD dan relasi database secara nyata. Seluruh implementasi menggunakan HTML, CSS, JavaScript vanilla, PHP native, dan MySQL/MariaDB tanpa framework.

## 2. Masalah yang ingin diselesaikan

- Tugas sering tersebar di catatan atau aplikasi yang berbeda.
- Pengguna kesulitan membedakan tugas yang belum dimulai, sedang dikerjakan, dan selesai.
- Tenggat waktu yang dekat atau terlewat mudah terlupakan.
- Pengelompokan tugas berdasarkan mata kuliah, pekerjaan, atau kebutuhan pribadi belum terpusat.

## 3. Tujuan produk

1. Menyediakan satu tempat untuk mengelola tugas pribadi.
2. Mempermudah pengguna mengetahui tugas yang perlu diprioritaskan.
3. Memberikan gambaran progres tugas melalui dashboard.
4. Mendukung beberapa akun dengan pemisahan data yang ketat.
5. Menunjukkan penerapan CRUD, autentikasi, otorisasi, validasi, dan relasi database menggunakan PHP native.

## 4. Indikator keberhasilan

- User dapat login dan hanya melihat data miliknya sendiri.
- User dapat membuat, membaca, mengubah, dan menghapus tugas serta kategori.
- Setiap tugas dapat dihubungkan ke kategori milik user yang sama.
- Dashboard menghitung total tugas, tugas aktif, selesai, dan terlambat secara benar.
- Admin dapat membuat, mengubah, menonaktifkan, mengaktifkan, dan mereset password akun user.
- Seluruh operasi mutasi dilindungi CSRF dan query menggunakan prepared statements.
- Aplikasi dapat dijalankan secara lokal tanpa internet dan tanpa framework.

## 5. Target pengguna dan peran

### 5.1 User

Pengguna utama yang mengelola tugas pribadi.

Hak akses:
- Melihat dashboard pribadi.
- CRUD tugas milik sendiri.
- CRUD kategori milik sendiri.
- Mencari, memfilter, mengurutkan, dan melakukan pagination daftar tugas.
- Mengubah status tugas.
- Mengubah profil dasar dan password sendiri.

Batasan:
- Tidak dapat melihat atau mengubah tugas/kategori pengguna lain.
- Tidak dapat mengelola akun atau mengubah role.
- Tidak dapat membuat akun sendiri melalui halaman registrasi publik.

### 5.2 Admin

Pengelola akun dan pemantau sistem.

Hak akses:
- Melihat dashboard statistik agregat.
- CRUD terbatas akun user: membuat, mengubah nama/email, mengaktifkan/menonaktifkan, dan mereset password.
- Melihat daftar pengguna dan status akun.

Batasan:
- Tidak melihat isi tugas pribadi user.
- Tidak mengubah tugas atau kategori milik user.
- Tidak boleh menonaktifkan akun admin yang sedang dipakai.
- Sistem harus mencegah penonaktifan admin aktif terakhir.

## 6. Ruang lingkup fitur

### 6.1 MVP — wajib

| ID | Fitur | Deskripsi | Prioritas |
|---|---|---|---|
| F-01 | Setup admin pertama | Membuat admin pertama hanya jika belum ada akun | Must |
| F-02 | Login/logout | Autentikasi session dan penutupan session | Must |
| F-03 | Role-based access | Memisahkan akses admin dan user | Must |
| F-04 | Dashboard user | Ringkasan total, aktif, selesai, terlambat, dan tugas mendatang | Must |
| F-05 | CRUD tugas | Membuat, melihat, mengubah, dan menghapus tugas pribadi | Must |
| F-06 | Status tugas | `todo`, `in_progress`, `completed` | Must |
| F-07 | Prioritas | `low`, `medium`, `high` | Must |
| F-08 | Kategori | CRUD kategori pribadi dan relasi kategori-tugas | Must |
| F-09 | Search/filter/sort | Pencarian judul dan filter status, prioritas, kategori | Must |
| F-10 | Pagination | Membatasi jumlah baris daftar tugas | Must |
| F-11 | Manajemen user | Admin membuat, mengubah, menonaktifkan, mengaktifkan user | Must |
| F-12 | Reset password | Admin memberi password sementara; user wajib mengganti saat login berikutnya | Must |
| F-13 | Profil/password | User mengubah nama dan password sendiri | Must |
| F-14 | Validasi dan keamanan | Validasi server, CSRF, escaping, prepared statements | Must |
| F-15 | Responsive UI | Layout dapat dipakai pada desktop dan mobile | Must |

### 6.2 Rincian data tugas

Setiap tugas memiliki:
- Judul (wajib, 1–160 karakter).
- Deskripsi (opsional, maksimal 5.000 karakter).
- Kategori (opsional, hanya kategori milik user tersebut).
- Prioritas (`low`, `medium`, `high`); default `medium`.
- Status (`todo`, `in_progress`, `completed`); default `todo`.
- Tanggal mulai (opsional).
- Tenggat waktu (opsional).
- Waktu dibuat dan diperbarui.
- Waktu selesai, otomatis terisi saat status menjadi `completed` dan dikosongkan kembali saat status berubah ke status lain.

Validasi tanggal: bila tanggal mulai dan tenggat waktu sama-sama diisi, tanggal mulai tidak boleh melewati tenggat waktu.

### 6.3 Dashboard user

Tampilkan kartu ringkasan:
- Semua tugas.
- Belum dimulai.
- Sedang dikerjakan.
- Selesai.
- Terlambat.

Tampilkan daftar singkat tugas mendatang/terdekat. Tugas dianggap terlambat bila `due_date < tanggal hari ini` dan status bukan `completed`.

### 6.4 Dashboard admin

Tampilkan statistik agregat saja:
- Total akun user.
- Akun aktif dan nonaktif.
- Total tugas di seluruh sistem.
- Total tugas yang belum selesai dan selesai.

Dashboard admin tidak menampilkan judul, deskripsi, kategori, maupun isi tugas individual.

## 7. Aturan bisnis utama

1. Satu akun memiliki role `admin` atau `user`.
2. Akun user dibuat oleh admin; tidak ada registrasi publik.
3. User hanya boleh mengakses tugas dengan `tasks.user_id` yang sama dengan ID user pada session.
4. User hanya boleh memakai kategori dengan `categories.user_id` yang sama dengan ID user pada session.
5. Kategori boleh tidak dipilih pada tugas.
6. Jika kategori dihapus, tugas terkait tetap ada dan `category_id` menjadi `NULL`.
7. Jika tugas dihapus, penghapusan dilakukan melalui POST dan konfirmasi UI.
8. Tugas yang selesai memiliki `completed_at`; tugas yang belum selesai memiliki `completed_at = NULL`.
9. User nonaktif tidak dapat login. Session user yang kemudian dinonaktifkan harus ditolak pada request terlindungi berikutnya.
10. Akun user tidak dihapus permanen dari antarmuka admin; gunakan status aktif/nonaktif.
11. Admin tidak boleh menonaktifkan dirinya sendiri atau admin aktif terakhir.
12. Semua perubahan data harus mendapat validasi dan otorisasi dari server.

## 8. Kebutuhan nonfungsional

### Keamanan
- Password disimpan dengan `password_hash()` dan diverifikasi memakai `password_verify()`.
- Gunakan PDO prepared statements.
- Semua output dinamis di-escape.
- Semua aksi mutasi memakai CSRF token.
- Role dan kepemilikan data diperiksa pada server.
- Session ID diregenerasi setelah login.

### Kinerja
- Pagination digunakan pada daftar tugas dan user.
- Tambahkan index pada kolom foreign key dan kolom yang sering difilter.
- Hindari memuat semua data sekaligus untuk tabel panjang.

### Kompatibilitas
- Target PHP 8.1+ dan MySQL/MariaDB yang tersedia pada instalasi XAMPP.
- Antarmuka mendukung browser modern.
- Aplikasi inti tidak memerlukan internet.

### Kegunaan dan aksesibilitas
- Navigasi konsisten.
- Form memiliki label yang jelas dan pesan error dekat dengan field terkait.
- Status tidak dibedakan hanya dengan warna; sertakan teks.
- Kontras teks cukup dan kontrol dapat digunakan dengan keyboard.

## 9. Kebutuhan halaman

| Halaman | Role | Tujuan |
|---|---|---|
| Setup admin | Belum ada akun | Membuat admin pertama |
| Login | Semua | Masuk ke aplikasi |
| Dashboard | User | Ringkasan tugas pribadi |
| Daftar tugas | User | Melihat, mencari, memfilter, mengurutkan tugas |
| Form tugas | User | Tambah/edit tugas |
| Daftar kategori | User | CRUD kategori pribadi |
| Profil | User/Admin | Ubah nama dan password sendiri |
| Dashboard admin | Admin | Statistik agregat sistem |
| Daftar user | Admin | Melihat dan mencari akun |
| Form user | Admin | Membuat/edit akun user |

## 10. Di luar ruang lingkup MVP

- Kolaborasi tim dan pembagian tugas antar-user.
- Komentar, lampiran file, dan notifikasi email/push.
- Kalender drag-and-drop.
- Tugas berulang/recurring.
- Aplikasi mobile native.
- API publik, sinkronisasi cloud, dan multi-tenant workspace.
- Integrasi OAuth/Google login.
- Mode offline dan sinkronisasi lintas perangkat.

## 11. Asumsi dan risiko

- Aplikasi dipakai pada lingkungan lokal untuk demonstrasi dan penilaian, bukan langsung sebagai layanan publik di internet.
- Admin pertama dibuat melalui setup satu kali.
- Database menggunakan MySQL/MariaDB dari XAMPP.
- Aplikasi tetap harus menerapkan keamanan dasar karena data dapat dimanipulasi melalui browser atau request langsung.
- Perbedaan versi PHP/MariaDB di komputer pengembang dapat memengaruhi kompatibilitas; agen harus mencatat versi yang diuji.
