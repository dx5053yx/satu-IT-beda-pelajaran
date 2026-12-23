# Database Design — TaskFlow

## 1. Database

- Nama database: `taskflow_db`
- Engine: InnoDB
- Charset/collation: `utf8mb4` / `utf8mb4_unicode_ci` (atau collation `utf8mb4` yang kompatibel dengan versi MariaDB XAMPP)
- Tabel MVP: `users`, `categories`, `tasks`

## 2. ERD

```mermaid
erDiagram
    USERS ||--o{ CATEGORIES : owns
    USERS ||--o{ TASKS : creates
    CATEGORIES o|--o{ TASKS : groups

    USERS {
        int id PK
        varchar name
        varchar email UK
        varchar password_hash
        enum role
        enum status
        boolean must_change_password
        datetime last_login_at
        datetime created_at
        datetime updated_at
    }
    CATEGORIES {
        int id PK
        int user_id FK
        varchar name
        char color
        datetime created_at
        datetime updated_at
    }
    TASKS {
        int id PK
        int user_id FK
        int category_id FK
        varchar title
        text description
        enum priority
        enum status
        date start_date
        date due_date
        datetime completed_at
        datetime created_at
        datetime updated_at
    }
```

## 3. Tabel `users`

| Kolom | Tipe | Null | Default/aturan | Keterangan |
|---|---|---:|---|---|
| `id` | INT UNSIGNED | No | AUTO_INCREMENT, PK | ID akun |
| `name` | VARCHAR(100) | No | — | Nama tampilan |
| `email` | VARCHAR(190) | No | UNIQUE | Email untuk login |
| `password_hash` | VARCHAR(255) | No | — | Hasil `password_hash()` |
| `role` | ENUM('admin','user') | No | 'user' | Hak akses |
| `status` | ENUM('active','inactive') | No | 'active' | Status akun |
| `must_change_password` | TINYINT(1) | No | 0 | Wajib ganti password |
| `last_login_at` | DATETIME | Yes | NULL | Login terakhir |
| `created_at` | DATETIME | No | CURRENT_TIMESTAMP | Dibuat |
| `updated_at` | DATETIME | No | CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP | Diperbarui |

Indeks dan constraint:
- Primary key `id`.
- Unique index `email`.
- Index gabungan `(role, status)` untuk ringkasan admin.

Aturan:
- Email dinormalisasi ke lowercase dan di-trim sebelum penyimpanan.
- Password asli tidak pernah disimpan.
- Akun dinonaktifkan menggunakan `status='inactive'`, bukan dihapus.
- `role` hanya dapat diubah melalui proses admin yang terlindungi; MVP tidak menyediakan fitur ubah role setelah akun dibuat.

## 4. Tabel `categories`

| Kolom | Tipe | Null | Default/aturan | Keterangan |
|---|---|---:|---|---|
| `id` | INT UNSIGNED | No | AUTO_INCREMENT, PK | ID kategori |
| `user_id` | INT UNSIGNED | No | FK ke users.id | Pemilik kategori |
| `name` | VARCHAR(80) | No | — | Nama kategori |
| `color` | CHAR(7) | No | '#64748B' | Warna hex `#RRGGBB` |
| `created_at` | DATETIME | No | CURRENT_TIMESTAMP | Dibuat |
| `updated_at` | DATETIME | No | CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP | Diperbarui |

Indeks dan constraint:
- Foreign key `user_id` → `users.id`, `ON DELETE RESTRICT`, `ON UPDATE CASCADE`.
- Unique gabungan `(user_id, name)` agar satu user tidak memiliki nama kategori duplikat.
- Index `(user_id)`.

Aturan:
- Nama kategori 1–80 karakter setelah trim.
- Validasi `color` di server sebagai format hex enam digit.
- Setiap user memiliki daftar kategori sendiri.

## 5. Tabel `tasks`

| Kolom | Tipe | Null | Default/aturan | Keterangan |
|---|---|---:|---|---|
| `id` | INT UNSIGNED | No | AUTO_INCREMENT, PK | ID tugas |
| `user_id` | INT UNSIGNED | No | FK ke users.id | Pemilik tugas |
| `category_id` | INT UNSIGNED | Yes | NULL | Kategori opsional |
| `title` | VARCHAR(160) | No | — | Judul tugas |
| `description` | TEXT | Yes | NULL | Deskripsi |
| `priority` | ENUM('low','medium','high') | No | 'medium' | Prioritas |
| `status` | ENUM('todo','in_progress','completed') | No | 'todo' | Status tugas |
| `start_date` | DATE | Yes | NULL | Tanggal mulai |
| `due_date` | DATE | Yes | NULL | Tenggat waktu |
| `completed_at` | DATETIME | Yes | NULL | Waktu diselesaikan |
| `created_at` | DATETIME | No | CURRENT_TIMESTAMP | Dibuat |
| `updated_at` | DATETIME | No | CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP | Diperbarui |

Indeks dan constraint:
- Foreign key `user_id` → `users.id`, `ON DELETE RESTRICT`, `ON UPDATE CASCADE`.
- Foreign key `category_id` → `categories.id`, `ON DELETE SET NULL`, `ON UPDATE CASCADE`.
- Index `(user_id, status)`.
- Index `(user_id, due_date)`.
- Index `(user_id, category_id)`.

**Catatan integritas penting:** Foreign key `category_id` saja tidak menjamin kategori berasal dari user pemilik tugas. Karena itu setiap operasi create/update tugas wajib memvalidasi bahwa kategori yang dipilih memiliki `categories.user_id` yang sama dengan `tasks.user_id`. Jangan mengandalkan dropdown HTML.

## 6. Relasi

- `users` 1:N `tasks`: seorang user dapat memiliki banyak tugas.
- `users` 1:N `categories`: seorang user dapat memiliki banyak kategori.
- `categories` 1:N `tasks`: satu kategori dapat digunakan banyak tugas; sebuah tugas memiliki nol atau satu kategori.

## 7. Aturan query dan transaksi

- Seluruh query tugas user selalu memiliki filter `WHERE user_id = :current_user_id`.
- Seluruh query kategori user selalu memiliki filter `WHERE user_id = :current_user_id`.
- `:current_user_id` berasal dari session server yang tervalidasi, bukan parameter form.
- Admin hanya mengambil agregasi statistik; jangan mengambil isi tugas untuk ditampilkan di dashboard admin.
- Gunakan transaksi untuk operasi yang terdiri dari beberapa query yang harus berhasil sebagai satu unit.
- Sorting dinamis tidak dapat diamankan hanya dengan bind parameter; gunakan allowlist nama kolom dan arah sorting.

## 8. Rumus statistik dashboard

Untuk user yang sedang login:
- Semua tugas: `COUNT(*)` dengan `user_id` saat ini.
- Belum dimulai: `status = 'todo'`.
- Sedang dikerjakan: `status = 'in_progress'`.
- Selesai: `status = 'completed'`.
- Terlambat: `due_date < CURDATE()` dan `status <> 'completed'`.

Untuk admin:
- Total akun user: `role='user'`.
- Akun aktif/nonaktif: gabungkan filter role user dan status.
- Total tugas: agregasi `COUNT(*)` pada tabel tasks.
- Tugas selesai/aktif: agregasi berdasarkan status.
- Jangan sertakan judul atau deskripsi tugas di hasil dashboard admin.

## 9. Bootstrap database

Agen harus membuat `database/schema.sql` yang:
1. Membuat database `taskflow_db` bila diperlukan, atau memberikan instruksi membuatnya melalui phpMyAdmin.
2. Membuat ketiga tabel sesuai spesifikasi.
3. Menggunakan InnoDB dan utf8mb4.
4. Membuat foreign key dan index yang telah ditentukan.
5. Tidak menyertakan password admin default atau kredensial sensitif.

Admin pertama dibuat lewat `setup.php` setelah schema di-import. Setup hanya boleh berjalan jika `users` benar-benar kosong.
