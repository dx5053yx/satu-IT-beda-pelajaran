# UI/UX Guidelines — TaskFlow

## 1. Arah desain

**Kata kunci:** minimalis, clean, ringan, fokus, konsisten, dan responsif.

TaskFlow harus terasa seperti alat produktivitas yang tenang. Hindari dekorasi berlebihan, gradient mencolok, terlalu banyak kartu, dan penggunaan warna sebagai satu-satunya penanda status.

## 2. Prinsip visual

- Gunakan latar utama abu-abu sangat muda atau off-white.
- Gunakan surface putih untuk panel/kartu.
- Gunakan satu warna aksen utama (misalnya biru/indigo yang kalem).
- Gunakan warna semantik seperlunya: merah untuk terlambat/bahaya, amber untuk peringatan, hijau untuk selesai.
- Gunakan warna teks gelap untuk konten utama dan abu-abu untuk metadata.
- Gunakan border tipis dan bayangan sangat ringan; jangan memberi bayangan pada semua elemen.
- Gunakan font sistem agar aplikasi tidak memerlukan internet atau font CDN.

## 3. Design tokens awal

Nilai berikut merupakan titik awal dan boleh disesuaikan selama konsisten.

| Token | Nilai awal | Kegunaan |
|---|---|---|
| `--color-bg` | `#F7F8FA` | Background aplikasi |
| `--color-surface` | `#FFFFFF` | Kartu/panel |
| `--color-text` | `#172033` | Teks utama |
| `--color-muted` | `#667085` | Teks sekunder |
| `--color-border` | `#E6E9EF` | Border |
| `--color-primary` | `#4657D9` | Tombol/link utama |
| `--color-danger` | `#D92D20` | Hapus/error/terlambat |
| `--color-warning` | `#B54708` | Tenggat dekat |
| `--color-success` | `#027A48` | Selesai/sukses |
| `--radius-sm` | `8px` | Kontrol kecil |
| `--radius-md` | `12px` | Panel/kartu |
| `--radius-lg` | `16px` | Container besar |

Gunakan CSS custom properties supaya tema mudah diperbarui.

## 4. Layout aplikasi

### Desktop
- Sidebar kiri dengan lebar sekitar 230–250px.
- Area konten utama fleksibel dengan padding cukup.
- Header konten berisi judul halaman, deskripsi pendek, dan aksi utama bila ada.
- Lebar konten dibatasi secara wajar agar tabel/form mudah dibaca.

### Mobile
- Sidebar berubah menjadi drawer/menu yang dapat dibuka melalui tombol.
- Tabel dapat diganti menjadi list/card atau memiliki scroll horizontal yang terkontrol.
- Form satu kolom.
- Tombol aksi utama mudah dijangkau.
- Hindari elemen yang menyebabkan horizontal overflow seluruh halaman.

## 5. Struktur halaman

### Dashboard user
1. Greeting singkat dan tanggal hari ini.
2. Tombol utama “Tambah Tugas”.
3. Kartu statistik: Semua, Belum Dimulai, Dikerjakan, Selesai, Terlambat.
4. Bagian “Tugas Terdekat” dengan judul, kategori, prioritas, dan tenggat.
5. Empty state yang mengajak user membuat tugas pertama.

### Daftar tugas
1. Judul dan tombol “Tambah Tugas”.
2. Search bar.
3. Filter status, prioritas, kategori.
4. Tabel/list dengan kolom: Tugas, Kategori, Prioritas, Status, Tenggat, Aksi.
5. Pagination dan informasi jumlah data.
6. Empty state berbeda untuk belum ada tugas dan filter tanpa hasil.

### Form tugas
- Judul.
- Deskripsi.
- Kategori (opsional).
- Prioritas.
- Status.
- Tanggal mulai.
- Tenggat waktu.
- Tombol simpan dan batal.
- Pesan validasi ditempatkan dekat field terkait.

### Kategori
- List kategori dengan indikator warna.
- Tambah kategori.
- Edit nama/warna.
- Hapus dengan konfirmasi dan keterangan bahwa tugas terkait tidak ikut terhapus.

### Dashboard admin
- Statistik agregat.
- Tombol “Tambah Pengguna”.
- Ringkasan jumlah akun aktif/nonaktif.
- Jangan tampilkan konten tugas personal.

### Manajemen user
- Tabel nama, email, status, dibuat pada, dan aksi.
- Search berdasarkan nama/email.
- Aksi edit, aktif/nonaktif, reset password.
- Gunakan dialog/halaman konfirmasi untuk perubahan yang berdampak.

## 6. Komponen UI

- Button: primary, secondary, danger, ghost.
- Input: text, email, password, date, textarea, select.
- Badge: status dan prioritas dengan teks eksplisit.
- Card: statistik dan panel konten.
- Table/list: konsisten dengan header dan empty state.
- Alert/flash: success, error, warning, info.
- Modal/dialog: hanya untuk konfirmasi yang singkat; jangan menaruh form panjang di modal.
- Pagination: previous, nomor halaman, next.
- Sidebar dan topbar.

## 7. Status dan prioritas

Label antarmuka:

| Nilai database | Label UI | Gaya semantik |
|---|---|---|
| `todo` | Belum dimulai | Netral |
| `in_progress` | Dikerjakan | Biru |
| `completed` | Selesai | Hijau |
| `low` | Rendah | Netral |
| `medium` | Sedang | Amber lembut |
| `high` | Tinggi | Merah lembut |

Teks label wajib tampil bersama warna agar tetap jelas bagi pengguna dengan gangguan persepsi warna.

## 8. Interaksi dan feedback

- Tombol menampilkan state hover, focus, dan disabled.
- Setelah aksi berhasil, tampilkan flash message.
- Setelah error validasi, pertahankan nilai input yang aman agar user tidak perlu mengisi ulang semuanya.
- Tombol hapus memerlukan konfirmasi.
- Search/filter mempertahankan parameter saat berpindah halaman.
- Jangan gunakan animasi berlebihan; transisi singkat boleh digunakan untuk drawer/modal.

## 9. Aksesibilitas

- Setiap input memiliki `<label>` yang terhubung melalui `for` dan `id`.
- Gunakan heading secara hierarkis.
- Pastikan fokus keyboard terlihat.
- Tombol ikon memiliki accessible name/aria-label.
- Gunakan elemen button untuk aksi dan anchor untuk navigasi.
- Pesan error dapat dibaca screen reader melalui struktur HTML yang sesuai.
- Jangan menggunakan placeholder sebagai pengganti label.

## 10. Batasan aset

- Tidak perlu ilustrasi eksternal.
- Gunakan SVG inline sederhana atau ikon CSS bila diperlukan; jangan memakai icon CDN.
- Gunakan font sistem.
- Semua komponen visual harus tetap baik ketika jaringan internet tidak tersedia.
