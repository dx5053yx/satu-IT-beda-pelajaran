# Analisis Kebutuhan Sistem & Activity Diagram
## Studi Kasus: Sistem Informasi Terpadu Klinik (SITK)

### 1. Identifikasi Sistem
**Tujuan sistem:** mengintegrasikan pendaftaran, pemeriksaan awal, konsultasi, resep elektronik, farmasi, pembayaran, dan pelaporan agar proses pelayanan klinik lebih terstruktur dan tidak lagi bergantung pada kertas/spreadsheet terpisah.

**System boundary:** seluruh proses digital di dalam SITK. Pasien, petugas klinik, dan API BPJS berada sebagai entitas/aktor di luar boundary.

### 2. Aktor
| Aktor | Peran |
|---|---|
| Pasien | Mendaftar, melihat antrean, menerima obat dan bukti transaksi |
| Resepsionis | Konfirmasi data dan pendaftaran pasien |
| Perawat | Melakukan triase dan memasukkan tanda vital |
| Dokter | Melakukan konsultasi, diagnosis, dan e-prescription |
| Apoteker | Memproses resep dan menyerahkan obat |
| Kasir | Menyelesaikan pembayaran dan administrasi |
| Pemilik/Manajemen | Melihat dashboard dan laporan |
| API BPJS | Memverifikasi kepesertaan BPJS |

### 3. Daftar Use Case
1. **UC-01 – Pendaftaran Pasien**
2. **UC-02 – Verifikasi Kepesertaan BPJS**
3. **UC-03 – Triase & Input Tanda Vital**
4. **UC-04 – Konsultasi & E-Prescription**
5. **UC-05 – Proses Resep & Pemotongan Stok**
6. **UC-06 – Pembayaran & Administrasi**
7. **UC-07 – Lihat Dashboard & Laporan**

### 4. Kebutuhan Fungsional Utama
| ID | Kebutuhan |
|---|---|
| FR-01 | Sistem menerima pendaftaran pasien melalui web/kiosk dan menyimpan data identitas serta jenis pembiayaan. |
| FR-02 | Sistem memverifikasi status kepesertaan BPJS melalui API BPJS dan menyimpan hasil verifikasi. |
| FR-03 | Sistem menyediakan antrean dan memungkinkan perawat mencatat tanda vital pasien. |
| FR-04 | Sistem menyediakan input diagnosis berbasis ICD-10 dan e-prescription. |
| FR-05 | Sistem memeriksa ketersediaan obat dan memberi alert jika stok tidak mencukupi. |
| FR-06 | Sistem mengurangi stok obat secara otomatis setelah resep diproses/diambil. |
| FR-07 | Sistem mengonsolidasikan biaya konsultasi, tindakan, dan obat menjadi satu tagihan. |
| FR-08 | Sistem memisahkan biaya yang ditanggung BPJS dengan biaya mandiri/excess. |
| FR-09 | Sistem mencatat pembayaran dan menghasilkan bukti transaksi. |
| FR-10 | Sistem menyediakan dashboard harian, mingguan, dan bulanan untuk manajemen. |

### 5. Kebutuhan Non-Fungsional
- **Keamanan:** autentikasi berbasis akun dan hak akses per peran; data medis dan transaksi hanya dapat diakses sesuai otorisasi.
- **Kinerja:** perubahan data triase dan status resep harus tampil pada pengguna terkait secara cepat/real-time.
- **Ketersediaan:** sistem harus tetap dapat menjalankan fungsi inti ketika layanan eksternal seperti API BPJS mengalami gangguan, dengan status layanan yang jelas.
- **Usabilitas:** antarmuka harus sederhana dan dapat digunakan petugas dengan pelatihan singkat.
- **Auditabilitas:** perubahan data penting (diagnosis, resep, stok, pembayaran) dicatat beserta waktu dan pengguna yang melakukan perubahan.

### 6. Relasi Use Case
- **<<extend>>:** `Verifikasi Kepesertaan BPJS` memperluas `Pendaftaran Pasien` hanya ketika pasien memilih jenis pembiayaan BPJS.
- **<<include>>:** `Konsultasi & E-Prescription` selalu membutuhkan `Cek Ketersediaan Obat` sebelum resep dikirim.
- **<<include>>:** `Pembayaran & Administrasi` membutuhkan `Konsolidasi Tagihan` untuk membentuk total biaya.

### 7. Use Case Diagram
![Use Case Diagram](usecase_sitk.png)

## 8. Use Case Narrative Ringkas

### UC-01 – Pendaftaran Pasien
**Aktor:** Pasien, Resepsionis.

**Precondition:** pasien belum mempunyai antrean kunjungan aktif.

**Main flow:** pasien mengisi identitas dan memilih Umum/BPJS → sistem memvalidasi data → resepsionis melakukan konfirmasi → sistem menyimpan pendaftaran → sistem membuat nomor antrean → pasien menerima nomor antrean.

**Alternate flow:** data sudah pernah tersimpan → sistem menampilkan data yang dapat dikonfirmasi/edit.

**Exception flow:** data tidak lengkap → sistem meminta perbaikan dan pendaftaran belum disimpan.

**Postcondition:** data kunjungan dan nomor antrean tercatat.

### UC-02 – Verifikasi Kepesertaan BPJS
**Aktor:** Resepsionis, API BPJS.

**Precondition:** pendaftaran memilih BPJS.

**Main flow:** sistem mengirim data peserta ke API BPJS → API mengembalikan status → sistem menyimpan hasil verifikasi → sistem menampilkan status kepada petugas.

**Alternate flow:** API BPJS sedang tidak tersedia → sistem menandai verifikasi tertunda dan mengaktifkan prosedur fallback petugas.

**Exception flow:** kepesertaan tidak aktif/tidak ditemukan → sistem memberi status dan meminta penanganan petugas sesuai kebijakan klinik.

**Postcondition:** status verifikasi tercatat.

### UC-03 – Triase & Input Tanda Vital
**Aktor:** Perawat.

**Precondition:** pasien sudah terdaftar dan masuk antrean.

**Main flow:** perawat memanggil pasien → mengambil data pasien → mengukur tanda vital → menginput data → sistem memvalidasi → sistem menyimpan → data tampil pada antarmuka dokter.

**Alternate flow:** hasil perlu koreksi → perawat mengedit lalu menyimpan kembali.

**Exception flow:** nilai tidak valid/tidak lengkap → sistem menolak penyimpanan dan menampilkan pesan validasi.

**Postcondition:** tanda vital tersimpan dan tersedia untuk dokter.

### UC-04 – Konsultasi & E-Prescription
**Aktor:** Dokter.

**Precondition:** data pasien dan tanda vital tersedia.

**Main flow:** dokter membuka data → melakukan konsultasi → menginput diagnosis ICD-10 → memilih obat → sistem cek stok → resep disimpan → resep masuk antrean farmasi.

**Alternate flow:** dokter tidak memberikan obat → konsultasi disimpan tanpa resep.

**Exception flow:** obat kosong → sistem memberi alert dan dokter mengganti obat atau menghapus item.

**Postcondition:** catatan konsultasi tersimpan dan resep elektronik terkirim bila ada.

### UC-05 – Proses Resep & Pemotongan Stok
**Aktor:** Apoteker.

**Precondition:** ada resep elektronik yang dapat diproses.

**Main flow:** apoteker membuka antrean resep → memeriksa detail → sistem cek stok → obat tersedia → stok dikurangi → obat disiapkan → tagihan diperbarui → status obat siap.

**Alternate flow:** sebagian item tersedia → item yang tersedia diproses sesuai kebijakan klinik.

**Exception flow:** item kosong → sistem menandai item dan mengirim notifikasi untuk penanganan/resep pengganti.

**Postcondition:** status resep dan inventaris tercatat.

### UC-06 – Pembayaran & Administrasi
**Aktor:** Kasir, Pasien.

**Precondition:** tagihan sudah terbentuk dan layanan/obat tercatat.

**Main flow:** kasir membuka tagihan → sistem menentukan Umum/BPJS → sistem menghitung biaya → pasien membayar excess/biaya mandiri bila ada → sistem memvalidasi pelunasan → transaksi disimpan → bukti pembayaran dicetak/dikirim.

**Alternate flow:** pasien BPJS tidak memiliki excess → tidak ada pembayaran mandiri.

**Exception flow:** pembayaran belum lunas → sistem menampilkan kekurangan dan transaksi belum ditutup.

**Postcondition:** status administrasi selesai setelah pembayaran tervalidasi.

## 9. Activity Diagram

### UC-01 – Pendaftaran Pasien
![Activity UC-01](activity_uc01_pendaftaran.png)

### UC-02 – Verifikasi Kepesertaan BPJS
![Activity UC-02](activity_uc02_bpjs.png)

Pada diagram UC-01, percabangan **“Apakah BPJS?”** menunjukkan titik pemicu UC-02. Alur tersebut menunjukkan hubungan `<<extend>>` pada level use case sekaligus perilaku prosesnya.

### UC-03 – Triase & Input Tanda Vital
![Activity UC-03](activity_uc02_triase.png)

### UC-04 – Konsultasi & E-Prescription
![Activity UC-04](activity_uc03_eprescription.png)

### UC-05 – Proses Resep & Pemotongan Stok
![Activity UC-05](activity_uc04_farmasi.png)

### UC-06 – Pembayaran & Administrasi
![Activity UC-06](activity_uc05_pembayaran.png)

## 10. Risiko dan Mitigasi
**Risiko 1 – API BPJS tidak tersedia.**  
Mitigasi: sistem memberi status gangguan secara jelas, menyimpan data pendaftaran sementara, dan menyediakan prosedur verifikasi/fallback oleh petugas sesuai aturan operasional klinik.

**Risiko 2 – Ketidaksesuaian stok akibat transaksi bersamaan.**  
Mitigasi: gunakan validasi stok saat konfirmasi pengambilan, pencatatan transaksi atomik, dan audit log perubahan inventaris.

## 11. Traceability Ringkas
| Requirement | Use Case | Activity |
|---|---|---|
| FR-01/FR-02 | UC-01/UC-02 | Activity UC-01 |
| FR-03 | UC-03 | Activity UC-03 |
| FR-04/FR-05 | UC-04 | Activity UC-04 |
| FR-06 | UC-05 | Activity UC-05 |
| FR-07/FR-08/FR-09 | UC-06 | Activity UC-06 |
| FR-10 | UC-07 | Dashboard/Laporan |

### Kesimpulan
SITK menghubungkan kebutuhan dari pendaftaran sampai administrasi melalui use case dan activity diagram yang konsisten. Activity diagram memperlihatkan aktor, urutan aktivitas, decision, jalur alternatif, dan kondisi gagal sehingga kebutuhan sistem dapat ditelusuri ke perilaku yang harus disediakan sistem.
