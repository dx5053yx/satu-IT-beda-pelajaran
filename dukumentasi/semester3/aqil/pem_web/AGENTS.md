# AGENTS.md — Instruksi untuk Agen Coding

Dokumen ini menjadi kontrak kerja agen lokal saat membangun TaskFlow. Baca seluruh dokumen spesifikasi sebelum mengubah kode.

## 1. Misi

Bangun aplikasi **TaskFlow**, aplikasi manajemen tugas pribadi multi-user untuk kebutuhan proyek mata kuliah Pemrograman Web. Aplikasi wajib berjalan di XAMPP dan menggunakan PHP native, HTML, CSS, JavaScript vanilla, serta MySQL/MariaDB.

## 2. Batasan teknologi yang tidak boleh dilanggar

- Jangan gunakan framework backend atau frontend.
- Jangan gunakan Bootstrap, Tailwind, jQuery, React, Vue, Alpine, atau library UI pihak ketiga.
- Jangan gunakan Composer/npm atau dependency eksternal untuk fitur inti.
- Gunakan HTML semantik, CSS biasa, JavaScript vanilla, PHP native, dan PDO.
- Jangan memerlukan koneksi internet agar aplikasi berfungsi.
- Jangan mengganti XAMPP/MySQL dengan Docker, SQLite, Firebase, atau layanan cloud.
- Jangan membuat frontend terpisah dari backend PHP.

## 3. Sumber kebenaran

Ikuti dokumen berikut dengan urutan prioritas:

1. `docs/DECISIONS_AND_SCOPE.md` untuk keputusan produk yang sudah dikunci.
2. `docs/PRD.md` untuk kebutuhan fungsional dan nonfungsional.
3. `docs/DATABASE_DESIGN.md` untuk nama tabel, kolom, relasi, dan aturan data.
4. `docs/TECHNICAL_SPEC.md` untuk struktur dan konvensi kode.
5. `docs/USER_FLOWS.md`, `docs/UI_UX_GUIDELINES.md`, dan `docs/ACCEPTANCE_TESTS.md` untuk perilaku dan kualitas hasil.

Jangan diam-diam mengubah keputusan produk. Bila ada konflik, prioritaskan keputusan yang paling eksplisit dan catat perubahan di `docs/DECISIONS_AND_SCOPE.md`.

## 4. Cara bekerja

1. Inspeksi repository dan lingkungan yang tersedia sebelum membuat atau mengubah file.
2. Bila repository sudah berisi kode, pahami struktur dan pertahankan bagian yang masih benar. Jangan menimpa pekerjaan yang tidak terkait.
3. Buat rencana singkat untuk satu fase pengerjaan.
4. Kerjakan satu fase pada satu waktu. Jangan mengklaim fase selesai sebelum memeriksa file dan menjalankan pemeriksaan yang relevan.
5. Setelah setiap fase, ringkas file yang dibuat/diubah, pemeriksaan yang dijalankan, hasilnya, serta pekerjaan yang tersisa.
6. Jangan menghapus database, data pengguna, file konfigurasi lokal, atau pekerjaan yang ada tanpa persetujuan eksplisit.
7. Jangan mengarang hasil pengujian. Bila tidak dapat menjalankan Apache/MySQL atau browser, jelaskan pemeriksaan yang belum dilakukan dan berikan langkah manual.

## 5. Aturan keamanan wajib

- Simpan password menggunakan `password_hash()` dan verifikasi dengan `password_verify()`.
- Gunakan PDO prepared statements. Jangan menggabungkan input pengguna langsung ke SQL.
- Escape semua output dinamis HTML dengan `htmlspecialchars($value, ENT_QUOTES, 'UTF-8')` melalui helper konsisten.
- Lindungi seluruh aksi mutasi dengan token CSRF yang diverifikasi di server.
- Mutasi data menggunakan POST; jangan pernah menghapus/mengubah data melalui GET.
- Regenerasi session ID setelah login dan perubahan hak akses penting.
- Periksa status akun aktif serta role di server pada setiap request terlindungi.
- Batasi akses tugas dan kategori dengan `user_id` yang berasal dari session. Jangan percaya ID pemilik dari browser.
- Validasi kepemilikan kategori saat kategori dipasang ke tugas.
- Gunakan allowlist untuk nilai `status`, `priority`, kolom sorting, dan parameter filter.
- Pesan error untuk pengguna tidak boleh membocorkan SQL, password, kredensial database, atau stack trace.
- Jangan commit kredensial database atau password admin ke repository.
- Admin tidak boleh melihat isi tugas personal user; dashboard admin hanya menampilkan statistik agregat.
- Akun user dinonaktifkan, bukan dihapus permanen, agar relasi dan riwayat data tetap aman.

## 6. Aturan kualitas kode

- Pisahkan konfigurasi, helper, tampilan, dan handler mutasi.
- Hindari duplikasi koneksi database, pemeriksaan role, CSRF, flash message, dan escaping.
- Gunakan nama variabel/fungsi yang jelas dan konsisten.
- Gunakan transaksi database bila satu aksi melibatkan beberapa perubahan yang harus berhasil bersama.
- Tangani input kosong, ID tidak valid, data tidak ditemukan, dan kegagalan database.
- Terapkan validasi di server meskipun sudah ada validasi HTML/JavaScript.
- UI harus responsif, keyboard-accessible, dan tetap bisa digunakan ketika JavaScript nonaktif untuk proses CRUD inti.
- Jangan menambahkan fitur di luar MVP sebelum seluruh acceptance test MVP lolos.

## 7. Definition of Done per fitur

Sebuah fitur dinyatakan selesai hanya jika:

- Alur berhasil sesuai PRD dan user flow.
- Validasi server-side tersedia.
- Otorisasi dan pembatasan kepemilikan data diterapkan.
- Token CSRF diterapkan untuk mutasi.
- Output dinamis di-escape.
- Error state dan empty state ditangani.
- Tampilan desktop dan mobile diperiksa.
- Skenario pengujian terkait di `docs/ACCEPTANCE_TESTS.md` lulus atau diberi catatan yang jujur.

## 8. Tahap implementasi

Ikuti `docs/IMPLEMENTATION_PLAN.md` secara berurutan:

- Fase 0: inspeksi dan fondasi proyek.
- Fase 1: database, konfigurasi, dan autentikasi.
- Fase 2: layout dan dashboard.
- Fase 3: CRUD kategori.
- Fase 4: CRUD tugas, pencarian, filter, dan pagination.
- Fase 5: manajemen user oleh admin.
- Fase 6: hardening, pengujian, dan dokumentasi lokal.

Jangan melompat ke fitur lanjutan ketika fondasi keamanan dan relasi data belum benar.
