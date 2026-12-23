# User Flows — TaskFlow

Dokumen ini menjelaskan alur pengguna utama. Diagram menggunakan Mermaid dan dapat dirender di editor Markdown yang mendukung Mermaid.

## 1. Alur setup admin pertama

```mermaid
flowchart TD
    A[Pengguna membuka setup.php] --> B{Sudah ada akun?}
    B -- Ya --> C[Setup ditutup, arahkan ke login]
    B -- Tidak --> D[Tampilkan form admin pertama]
    D --> E[Validasi nama, email, password]
    E --> F{Valid?}
    F -- Tidak --> D
    F -- Ya --> G[Hash password dan simpan role admin]
    G --> H[Redirect ke login]
```

Aturan: setup harus memeriksa kondisi tabel `users` di server. Jangan hanya menyembunyikan tautan setup di UI.

## 2. Alur login dan pengarahan berdasarkan role

```mermaid
flowchart TD
    A[Buka halaman login] --> B[Isi email dan password]
    B --> C[Server verifikasi kredensial]
    C --> D{Akun valid dan aktif?}
    D -- Tidak --> E[Tampilkan pesan umum: kredensial tidak valid]
    D -- Ya --> F[Regenerasi session ID]
    F --> G{Wajib ganti password?}
    G -- Ya --> H[Halaman ganti password]
    H --> I[Password diganti, flag dihapus]
    I --> J{Role}
    G -- Tidak --> J{Role}
    J -- Admin --> K[Dashboard admin]
    J -- User --> L[Dashboard user]
```

Logout menghapus data session dan cookie session bila digunakan, lalu mengarahkan ke login.

## 3. Alur user mengelola tugas

```mermaid
flowchart TD
    A[Dashboard user] --> B[Buka daftar tugas]
    B --> C{Aksi}
    C -- Tambah --> D[Form tugas baru]
    C -- Lihat/edit --> E[Pilih tugas milik sendiri]
    C -- Hapus --> F[Konfirmasi hapus]
    D --> G[Validasi server dan simpan]
    E --> H[Form edit berisi data tugas]
    H --> I[Validasi server dan update]
    F --> J[POST dengan CSRF token]
    J --> K[Hapus hanya bila task user_id cocok]
    G --> L[Redirect ke daftar tugas]
    I --> L
    K --> L
    L --> M[Tampilkan flash message]
```

### Alur perubahan status

1. User memilih status baru pada form edit atau kontrol status.
2. Browser mengirim request POST dengan CSRF token.
3. Server memastikan tugas dimiliki user yang sedang login.
4. Server memvalidasi nilai status memakai allowlist.
5. Jika status menjadi `completed`, isi `completed_at` dengan waktu saat ini.
6. Jika status berubah dari `completed` ke status lain, kosongkan `completed_at`.
7. Simpan dan redirect.

## 4. Alur pencarian dan filter tugas

```mermaid
flowchart TD
    A[Daftar tugas] --> B[Masukkan kata kunci / pilih filter]
    B --> C[Kirim parameter GET]
    C --> D[Validasi parameter filter dan sorting]
    D --> E[Query dibatasi user_id session]
    E --> F[Tampilkan hasil + pagination]
    F --> G{Ada hasil?}
    G -- Ya --> H[Tampilkan daftar]
    G -- Tidak --> I[Empty state + tombol reset filter]
```

Parameter yang didukung: `q`, `status`, `priority`, `category_id`, `sort`, `direction`, dan `page`. Nilai `sort` dan `direction` harus divalidasi dengan allowlist.

## 5. Alur user mengelola kategori

1. User membuka halaman kategori.
2. User dapat menambah, mengubah nama/warna, atau menghapus kategori.
3. Server memastikan kategori dimiliki user yang sedang login.
4. Saat kategori dihapus, tugas yang menggunakan kategori itu tetap tersimpan; `category_id` menjadi `NULL` melalui foreign key `ON DELETE SET NULL`.

## 6. Alur admin mengelola akun

```mermaid
flowchart TD
    A[Dashboard admin] --> B[Daftar pengguna]
    B --> C{Aksi admin}
    C -- Buat --> D[Form akun user]
    C -- Edit --> E[Ubah nama/email]
    C -- Nonaktifkan/aktifkan --> F[Konfirmasi status]
    C -- Reset password --> G[Masukkan password sementara]
    D --> H[Validasi email unik dan simpan]
    E --> I[Validasi dan simpan]
    F --> J[Cek aturan admin terakhir]
    G --> K[Hash password dan wajib ganti saat login]
    H --> L[Redirect + flash message]
    I --> L
    J --> L
    K --> L
```

Admin tidak mendapatkan tautan atau endpoint untuk membuka isi tugas personal user.

## 7. Alur ganti password wajib

1. Admin membuat akun atau reset password user dan mengaktifkan `must_change_password`.
2. User login dengan password sementara.
3. Server mengarahkan user ke halaman ganti password dan membatasi akses ke halaman lain.
4. User memasukkan password sementara saat ini, password baru, dan konfirmasi password.
5. Server memverifikasi password saat ini, kebijakan password, dan CSRF token.
6. Server menyimpan hash password baru dan menghapus flag `must_change_password`.
7. User diarahkan ke dashboard sesuai role.

## 8. Navigasi utama

### User

```text
Dashboard
Tugas
  - Semua Tugas
  - Tambah Tugas
Kategori
Profil
Keluar
```

### Admin

```text
Dashboard Admin
Pengguna
Profil
Keluar
```

Navigasi harus menyembunyikan menu yang tidak relevan, tetapi pemeriksaan akses tetap wajib dilakukan di server.
