# Decisions and Scope — TaskFlow

Dokumen ini mencatat keputusan baseline agar agen coding tidak perlu menebak-nebak.

## 1. Keputusan yang sudah dikunci

| Area | Keputusan |
|---|---|
| Nama produk | TaskFlow |
| Jenis aplikasi | Manajemen tugas pribadi multi-user |
| Kompleksitas | CRUD + relasi database + fitur tambahan |
| Role | Admin dan User |
| Gaya visual | Minimalis dan clean |
| Bahasa UI | Bahasa Indonesia |
| Backend | PHP native |
| Frontend | HTML, CSS, JavaScript vanilla |
| Database | MySQL/MariaDB |
| Server lokal | XAMPP |
| Framework | Tidak boleh menggunakan framework apa pun |
| Registrasi | Tidak ada registrasi publik; akun dibuat admin |
| Pemisahan data | User hanya mengakses tugas/kategori miliknya |
| Akses admin | Kelola akun dan statistik agregat; tidak melihat isi tugas pribadi |
| Penghapusan akun | Nonaktifkan akun, bukan hard delete |
| Kategori | Dimiliki masing-masing user |
| Kategori pada tugas | Opsional; jika kategori dihapus, tugas tetap ada |
| Status tugas | todo, in_progress, completed |
| Prioritas | low, medium, high |
| Pencarian | Search judul, filter status/prioritas/kategori |
| Pagination | Default 10 item per halaman |

## 2. Definisi peran

### Admin

Mengelola akun user dan memantau statistik agregat sistem. Tidak memiliki akses ke isi tugas pribadi user.

### User

Mengelola tugas dan kategori pribadi, serta profil sendiri.

## 3. Mengapa akun dibuat admin?

Agar ruang lingkup autentikasi tetap sederhana dan cocok untuk proyek lokal/mata kuliah. Admin pertama dibuat lewat setup satu kali. Setelah itu admin membuat akun user. Ini menghindari risiko pendaftaran publik yang tidak diperlukan untuk MVP.

## 4. Mengapa kategori dimiliki user?

Setiap user dapat menyesuaikan kategori tugasnya sendiri. Relasi user-kategori-tugas juga menunjukkan penerapan foreign key dan pemeriksaan kepemilikan data secara jelas.

## 5. Keputusan privasi admin

Admin hanya melihat statistik agregat, tidak membaca judul/deskripsi tugas pribadi. Keputusan ini membatasi akses yang tidak diperlukan dan membuat batas peran lebih jelas.

## 6. Fitur yang sengaja tidak masuk MVP

- Pembagian tugas ke user lain.
- Workspace/organisasi.
- Komentar dan lampiran.
- Notifikasi email/push.
- Kalender visual.
- Tugas berulang.
- Registrasi publik dan OAuth.
- API publik.

Fitur tersebut dapat dipertimbangkan sebagai pengembangan lanjutan setelah acceptance tests MVP selesai.

## 7. Perubahan keputusan

Bila pemilik proyek menyetujui perubahan, catat:
- Keputusan lama.
- Keputusan baru.
- Alasan perubahan.
- Dampak pada PRD, user flow, database, dan acceptance tests.

Agen tidak boleh mengubah scope secara diam-diam.

## 8. Tambahan yang disetujui — 22 November 2026

- Pemilik meminta landing page publik TaskFlow.
- URL akar menampilkan halaman pengenal saat pengunjung belum login; session aktif tetap diarahkan ke dashboard sesuai role.
- Landing page hanya menjelaskan fitur dan menyediakan tautan masuk. Registrasi publik tetap tidak tersedia; akun pertama dibuat melalui setup admin dan akun user dibuat oleh admin.
- Landing page tidak membaca atau menampilkan data pengguna, dan tetap menggunakan PHP native, HTML/CSS, serta aset lokal.

## 9. Tambahan yang disetujui — 24 November 2026

- Pemilik meminta satu akun demo admin dan satu akun demo user untuk presentasi lokal.
- Kredensial demo ditampilkan pada halaman login hanya melalui loopback (`localhost`/`127.0.0.1`) dan hanya saat kedua akun aktif cocok dengan konfigurasi lokal.
- Password disimpan dengan `password_hash()`. Nilai password disimpan pada `config/demo-accounts.php` yang diabaikan Git; seeder CLI tidak menimpa akun yang emailnya sudah digunakan.
- Akun demo sengaja memiliki akses admin yang diketahui publik di localhost dan tidak boleh diaktifkan pada server publik.
