# Acceptance Tests — TaskFlow

Gunakan checklist ini untuk memverifikasi MVP. Isi status aktual setelah pengujian; jangan menandai lulus hanya karena kode sudah ditulis.

Legenda: `[ ]` belum diuji, `[x]` lulus, `[!]` gagal/ada blocker.

## 1. Setup dan autentikasi

- [x] Akun demo admin dan user bisa login dengan kredensial yang ditampilkan pada localhost.
- [x] Kredensial demo tidak ditampilkan untuk request dengan Host non-lokal atau ketika akun DB tidak cocok dengan konfigurasi.
- [x] Pengunjung tanpa session melihat landing page pada URL akar; CTA masuk menuju alur login/setup.
- [x] Session admin dan user yang aktif dari URL akar tetap diarahkan ke dashboard sesuai role.
- [x] Setup admin berhasil ketika tabel `users` kosong.
- [x] Setup ditolak/ditutup ketika sudah ada minimal satu akun.
- [x] Password tersimpan sebagai hash, bukan plaintext.
- [x] Login dengan kredensial valid berhasil.
- [x] Kredensial login yang tidak cocok menampilkan pesan umum (diuji dengan email QA yang tidak terdaftar).
- [x] Login akun nonaktif ditolak.
- [x] Session ID berubah setelah login.
- [x] Logout mengakhiri session dan halaman terlindungi tidak dapat dibuka kembali tanpa login.
- [x] Admin dan user diarahkan ke dashboard sesuai role.
- [x] User dengan `must_change_password=1` hanya dapat membuka halaman ganti password/logout sampai password diganti.

## 2. Isolasi data multi-user

Persiapan: buat User A dan User B.

- [x] Daftar User A tidak menampilkan tugas milik User B.
- [x] Daftar User B tidak menampilkan tugas milik User A.
- [x] User tidak dapat membuka halaman edit tugas user lain dengan mengganti ID di URL.
- [x] User tidak dapat mengubah atau menghapus tugas user lain melalui POST langsung.
- [x] User A tidak dapat memilih kategori User B melalui manipulasi request.
- [x] Daftar tugas dan statistik dashboard A/B hanya memuat data pemilik masing-masing.
- [ ] Semua kombinasi search/filter/sort/pagination belum diuji lintas dua user.
- [x] Setelah User B dinonaktifkan, session User B ditolak pada request terlindungi berikutnya.

## 3. CRUD kategori

- [x] User dapat membuat kategori dengan nama valid.
- [x] Nama kategori kosong ditolak.
- [x] Nama kategori lebih dari 80 karakter ditolak.
- [x] Nama kategori duplikat untuk user yang sama ditolak.
- [x] Dua user boleh memiliki nama kategori yang sama.
- [x] User dapat mengubah nama dan warna kategori miliknya.
- [x] Format warna tidak valid ditolak.
- [x] User tidak dapat mengedit/menghapus kategori user lain.
- [x] Menghapus kategori tidak menghapus tugas terkait; kategori tugas menjadi kosong.

## 4. CRUD tugas

- [x] User dapat membuat tugas dengan judul valid.
- [x] Judul kosong ditolak.
- [x] Judul melebihi 160 karakter ditolak.
- [x] Deskripsi melebihi 5.000 karakter ditolak.
- [x] Tugas dapat dibuat tanpa kategori.
- [x] Tugas dapat dihubungkan ke kategori milik user yang sama.
- [x] Kategori milik user lain ditolak.
- [x] User dapat melihat dan mengedit tugas miliknya.
- [x] User dapat menghapus tugas miliknya menggunakan POST + CSRF.
- [x] User tidak dapat membuka, mengubah, atau menghapus tugas user lain melalui request langsung.
- [x] Nilai status/prioritas di luar allowlist ditolak.
- [x] Tanggal mulai setelah tenggat ditolak.
- [x] Status berubah menjadi `completed` mengisi `completed_at`.
- [x] Status berubah dari `completed` ke status lain mengosongkan `completed_at`.
- [x] Menghapus tugas tidak menghapus akun atau kategori milik user yang sama.

## 5. Dashboard dan daftar tugas

- [x] Total tugas sama dengan jumlah tugas milik user.
- [x] Hitungan setiap status sesuai data sebenarnya.
- [ ] Kasus completed dengan due date lampau belum diuji untuk memastikan tidak ikut dihitung sebagai terlambat.
- [x] Search judul mengembalikan hasil sesuai kata kunci.
- [x] Filter status, prioritas, dan kategori berfungsi.
- [x] Sorting hanya menerima kolom dan arah yang diizinkan.
- [x] Pagination tidak menggandakan atau melewatkan data secara tidak semestinya.
- [x] Filter/search tetap dipertahankan saat berpindah halaman.
- [x] Empty state tampil ketika belum ada data atau filter tidak menghasilkan data.

## 6. Manajemen admin

- [x] User biasa tidak dapat membuka halaman admin.
- [x] User biasa tidak dapat menjalankan endpoint aksi admin secara langsung.
- [x] Admin dapat membuat user dengan email unik.
- [x] Email invalid atau duplikat ditolak.
- [x] Admin dapat mengubah nama/email user.
- [x] Admin dapat menonaktifkan dan mengaktifkan user.
- [x] Admin tidak dapat menonaktifkan akun yang sedang digunakan.
- [ ] Sistem mencegah penonaktifan admin aktif terakhir.
- [x] Reset password menyimpan hash dan mengaktifkan flag wajib ganti password.
- [x] Dashboard admin hanya menampilkan agregasi, bukan isi tugas personal.

## 7. Keamanan request

- [x] File konfigurasi akun demo diabaikan Git dan akses browser ditolak.
- [x] Semua mutasi POST tanpa CSRF token ditolak.
- [x] Mutasi dengan CSRF token salah ditolak.
- [x] String HTML/script yang dimasukkan sebagai judul/deskripsi ditampilkan sebagai teks, bukan dieksekusi.
- [x] Input yang menyerupai SQL injection tidak mengubah struktur query.
- [x] Request GET tidak dapat menghapus atau mengubah data.
- [x] Parameter sorting yang tidak dikenal ditolak atau diganti ke default aman.
- [x] Folder config/includes/database tidak dapat dibaca langsung dari browser.
- [x] Error database tidak menampilkan password, query, atau stack trace kepada user.

## 8. UI dan kompatibilitas

- [x] Layout dapat dipakai pada desktop.
- [x] Layout dapat dipakai pada viewport mobile.
- [x] Menu mobile dapat dibuka dan ditutup.
- [x] Semua form memiliki label.
- [x] Focus keyboard terlihat.
- [ ] Pesan sukses/error terlihat dan mudah dipahami.
- [x] CRUD inti tetap dapat digunakan tanpa JavaScript.
- [x] Aplikasi bekerja tanpa koneksi internet.
- [x] Aplikasi berjalan pada versi PHP dan MariaDB XAMPP yang didokumentasikan.

## 9. Uji instalasi bersih

- [x] Database kosong dapat dibuat dan schema berhasil di-import.
- [x] Konfigurasi database dapat diisi sesuai XAMPP lokal.
- [x] Setup admin pertama berjalan.
- [x] Login pertama berhasil.
- [x] User dapat dibuat oleh admin.
- [x] User dapat membuat kategori dan tugas.
- [x] Tidak ada langkah yang membutuhkan Composer, npm, framework, CDN, atau koneksi internet.

## Catatan pemeriksaan — 20 November 2026

Pemeriksaan dilakukan terhadap XAMPP lokal, dua salinan QA untuk end-to-end, dan satu salinan QA untuk tampilan:

- PHP XAMPP 8.2.12 berhasil melint seluruh file PHP. Ekstensi `pdo_mysql` dan `mbstring` tersedia; MariaDB melaporkan versi 10.4.32. Query read-only `SELECT 1` berhasil.
- Rekaman menunjukkan aplikasi dibuka di `/tasklist`, sedangkan `base_url()` lama menganggap direktori script saat ini sebagai akar dan mengunci nama `/taskflow`. Itu membuat stylesheet/JavaScript tidak ditemukan dan tautan dari halaman admin menggandakan segmen `/admin`. Helper kini menentukan akar dari `SCRIPT_FILENAME` terhadap `BASE_PATH`.
- Smoke test setelah perbaikan pada XAMPP: `/tasklist/login.php` merespons HTTP 200, aset CSS dan JavaScript di `/tasklist/assets/` masing-masing HTTP 200, dan halaman admin tanpa session kembali ke `/tasklist/login.php`. Simulasi route root, admin, dan admin/users juga menghasilkan URL aset yang tetap di akar `/tasklist` atau `/taskflow`.
- Uji error database pada salinan terpisah dengan nama database yang sengaja tidak tersedia menghasilkan HTTP 500 dan pesan koneksi umum; body tidak berisi `SQLSTATE`, nama database, `PDOException`, atau stack trace. Detail kegagalan tercatat di log server, bukan respons browser.
- Chrome headless menampilkan dashboard user/admin pada 1365×900, serta dashboard dan daftar tugas user pada 390×844. Layout muat di viewport, filter daftar tugas tersusun vertikal pada mobile, dan klik menu mobile mengubah status `aria-expanded`/sidebar; overlay menutup menu kembali. Tombol Tab pada halaman login berpindah dari email ke password dan tombol Masuk; indikator fokus terlihat pada setiap elemen.
- Smoke test pada aplikasi lokal: login admin berhasil, session ID berubah, dashboard/list admin merespons, logout mengakhiri session, setup setelah akun tersedia ditutup, folder `config/`, `includes/`, dan `database/` menghasilkan HTTP 403. Form pengguna menolak input invalid/duplikat, request tanpa token CSRF ditolak HTTP 400, dan GET ke handler status ditolak HTTP 405.
- Pemeriksaan aplikasi lokal juga mengonfirmasi token salah ditolak, input HTML di-escape, input SQL-like pada pencarian tetap diproses sebagai nilai, dan admin yang sedang dipakai tidak dapat menonaktifkan dirinya. Login normal memperbarui `last_login_at`; tidak ada akun atau tugas uji yang ditambahkan ke database aplikasi.
- Acceptance test end-to-end pada dua salinan dengan database QA kosong lulus 266 pemeriksaan. Tes mencakup setup dan hash password, login/session, manajemen/reset user, password wajib, login/akses akun nonaktif, CRUD dan kepemilikan kategori/tugas, batas input, `completed_at`, statistik dashboard per user, tugas mendatang/terlambat, semua filter, SQL-like search, pagination/sort, XSS, CSRF, dan penolakan akses lintas-user melalui GET serta POST.
- Semua salinan QA memakai file konfigurasi dan database sementara terpisah dari `taskflow_db`. Setelah tes, server dihentikan, seluruh database QA dihapus, dan direktori sementara dibersihkan. Database aplikasi serta akun di dalamnya tidak disentuh oleh pengujian QA.
- Audit statis menemukan 14 form POST dengan field CSRF dan 13 file handler mutasi yang memanggil `require_post()` serta `verify_csrf()`. Field input yang terlihat memiliki label, form CRUD menggunakan POST native, dan fokus keyboard memiliki style `:focus-visible`. Tidak ditemukan manifest Composer/npm atau pemanggilan aset dari CDN; stylesheet dan JavaScript aplikasi dimuat dari aset lokal. Breakpoint mobile tersedia di CSS.
- Pemeriksaan validator PHP langsung juga mencakup batas judul/deskripsi, allowlist status, rentang/format tanggal, serta password sementara. Log aplikasi tidak menunjukkan error pada smoke test normal; uji kegagalan terkontrol hanya mencatat error koneksi yang memang dipicu di log server. Log error MariaDB tidak dapat dibaca dari lingkungan pemeriksaan. README juga dilengkapi instruksi setup dan troubleshooting.

Tampilan pesan sukses/error belum diperiksa langsung di browser. Pemeriksaan visual dan Tab memakai Chrome headless; perangkat fisik belum diuji. Kondisi penonaktifan admin aktif terakhir belum bisa diuji melalui alur HTTP yang didukung: halaman manajemen hanya mengubah akun ber-role user dan admin yang sedang login tidak dapat menonaktifkan dirinya sendiri. Cabang pengaman tersebut ada di handler, tetapi belum diuji runtime. Kasus completed dengan due date lampau dan kombinasi setiap filter/sort/pagination lintas dua akun masih belum diverifikasi; checklist terkait tetap kosong.

## Catatan landing page — 22 November 2026

- Halaman akar `/tasklist/` menampilkan landing saat anonim; link Masuk/CTA menuju `/tasklist/login.php`. Tidak ada link registrasi publik. CSS lokal merespons HTTP 200.
- Session admin dari akar diarahkan ke `/admin/index.php`, session user ke `/dashboard/index.php`. Akses langsung `landing.php` ketika login juga mengarah ke dashboard sesuai role.
- Chrome headless menampilkan landing pada viewport 1365×900 dan 390×844; konten menumpuk pada mobile tanpa horizontal overflow yang terlihat.

## Catatan akun demo — 24 November 2026

- Seeder membuat satu akun demo admin dan satu akun demo user; menjalankannya ulang mengenali akun yang cocok tanpa mengubahnya.
- Login keduanya berhasil dan masing-masing diarahkan ke dashboard sesuai role. Password diverifikasi melalui alur login aplikasi dan disimpan oleh seeder dengan `password_hash()`.
- Kredensial muncul di halaman login localhost, tetapi tidak pada request dengan Host non-lokal. File `config/demo-accounts.php` tidak bisa dibaca melalui Apache (HTTP 403) dan terdaftar pada `.gitignore`.
- Tampilan blok kredensial diperiksa dengan Chrome headless pada 1365×900 dan 390×844.
