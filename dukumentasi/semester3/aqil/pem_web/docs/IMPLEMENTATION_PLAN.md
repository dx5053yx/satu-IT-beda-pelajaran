
# Implementation Plan — TaskFlow

Urutan ini dirancang agar agen lokal dapat mengerjakan aplikasi bertahap dan mudah diverifikasi.

## Fase 0 — Inspeksi dan fondasi

**Tujuan:** menyiapkan repository tanpa mengunci keputusan yang belum diperiksa.

Pekerjaan:
- Periksa isi repository, versi PHP, Apache, dan MySQL/MariaDB yang tersedia bila dapat diakses.
- Buat struktur direktori dasar.
- Buat `.gitignore` untuk konfigurasi lokal, log, dan file sementara.
- Buat README instalasi XAMPP.
- Pastikan folder internal tidak terbuka melalui HTTP.

Kriteria selesai:
- Aplikasi dapat dibuka di `http://localhost/taskflow/` tanpa error fatal.
- Tidak ada framework/dependency eksternal.
- Konfigurasi lokal tidak masuk version control.

## Fase 1 — Database, konfigurasi, dan autentikasi

Pekerjaan:
- Implementasikan `database/schema.sql` sesuai ERD.
- Implementasikan koneksi PDO.
- Implementasikan helper bootstrap, session, auth, role, CSRF, escaping, flash, dan validasi.
- Buat halaman setup admin pertama yang hanya aktif ketika belum ada user.
- Buat login, logout, dan ganti password wajib.
- Tambahkan pemeriksaan akun aktif pada request terlindungi.

Kriteria selesai:
- Setup hanya berhasil sekali.
- Password disimpan sebagai hash.
- Login admin/user mengarah ke dashboard yang sesuai.
- User nonaktif tidak dapat login.
- Endpoint terlindungi menolak user yang belum login atau role tidak sesuai.

## Fase 2 — Layout dan dashboard

Pekerjaan:
- Implementasikan layout sidebar, header, footer, flash message, dan komponen form.
- Implementasikan dashboard user dengan statistik dan tugas terdekat.
- Implementasikan dashboard admin dengan statistik agregat.
- Buat responsive sidebar.

Kriteria selesai:
- UI konsisten pada desktop dan mobile.
- Angka statistik sesuai database.
- Dashboard admin tidak menampilkan isi tugas user.

## Fase 3 — CRUD kategori

Pekerjaan:
- Daftar kategori user.
- Tambah kategori.
- Edit kategori.
- Hapus kategori.
- Validasi nama unik per user dan format warna.

Kriteria selesai:
- User tidak dapat membaca atau mengubah kategori user lain.
- Penghapusan kategori tidak menghapus tugas; FK membuat `category_id` menjadi NULL.

## Fase 4 — CRUD tugas dan fitur produktivitas

Pekerjaan:
- Daftar tugas dengan search, filter, sort, dan pagination.
- Tambah, detail bila diperlukan, edit, dan hapus tugas.
- Relasi ke kategori.
- Pengelolaan status, prioritas, tanggal mulai, dan tenggat.
- Perhitungan `completed_at`.
- Dashboard tugas terdekat/terlambat.

Kriteria selesai:
- Semua operasi CRUD berfungsi.
- Setiap query tugas dibatasi pemilik.
- Kategori lintas user ditolak.
- Search/filter/sort/page tidak membuka data user lain.

## Fase 5 — Manajemen user oleh admin

Pekerjaan:
- Daftar user dengan search dan pagination.
- Buat user.
- Edit nama/email.
- Aktif/nonaktif user.
- Reset password sementara dan paksa ganti password saat login.
- Proteksi admin aktif terakhir dan admin yang sedang login.

Kriteria selesai:
- Hanya admin dapat mengakses halaman/aksi manajemen user.
- User tidak dapat mengubah role sendiri.
- Akun nonaktif tidak dapat login.

## Fase 6 — Hardening dan pengujian

Pekerjaan:
- Jalankan semua acceptance tests.
- Uji akses lintas-user dengan mengganti ID pada URL/form secara manual.
- Uji CSRF, XSS, SQL injection, input invalid, dan session.
- Periksa tampilan desktop/mobile dan keyboard.
- Periksa error log PHP/Apache.
- Lengkapi README dengan instalasi dan troubleshooting.
- Catat versi PHP dan MariaDB yang berhasil diuji.

Kriteria selesai:
- Semua test Must pada `docs/ACCEPTANCE_TESTS.md` lulus atau blocker didokumentasikan.
- Tidak ada error fatal atau kredensial yang terekspos.
- Instalasi ulang dari database kosong dapat dilakukan dengan mengikuti README.

## Urutan prioritas jika waktu terbatas

1. Autentikasi dan pemisahan data.
2. CRUD kategori dan tugas.
3. Relasi database yang benar.
4. Dashboard dan fitur search/filter.
5. Manajemen akun admin.
6. Penyempurnaan visual dan fitur tambahan.

Jangan mengorbankan keamanan isolasi data untuk mengejar tampilan.
