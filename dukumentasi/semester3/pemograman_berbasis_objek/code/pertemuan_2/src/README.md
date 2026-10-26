# Contoh Kode: Class & Object (ngikutin PPT OOP)

Implementasi lengkap dari materi "Class dan Object" di PPT lo, disusun jadi
project Java dengan folder structure + package, bukan cuma potongan kode
lepas-lepas kayak di slide.

## Struktur folder

```
oop-mahasiswa/
├── README.md
└── src/
    ├── Main.java              <- entry point, jalanin semua demo di bawah
    ├── model/                 <- package "model": class-class inti sistem akademik
    │   ├── Mahasiswa.java
    │   ├── Dosen.java
    │   ├── MataKuliah.java
    │   └── ProgramStudi.java  <- buat demo Aggregation
    └── composisi/              <- package terpisah: demo Composition
        ├── Rumah.java
        └── Ruangan.java
```

## Cara compile & run

Dari dalam folder `src/`:

```bash
javac Main.java model/*.java composisi/*.java
java Main
```

Atau kalau pakai VS Code/Cursor dengan Java extension, tinggal buka
`Main.java` dan klik Run.

## Kenapa strukturnya begini (bukan cuma 1 file)

PPT lo nunjukkin `Mahasiswa` dan `Main` sebagai potongan kode lepas tanpa
`package` sama sekali (artinya sebenernya keduanya diasumsikan ada di 1
folder yang sama / default package). Begitu kode dipecah ke beberapa
**folder** beneran (`model/`, `composisi/`), di Java itu otomatis jadi
**package** — dan supaya `Main.java` (di luar package `model`) tetap bisa
akses field kayak `mhs1.nim` langsung pakai titik (persis gaya di slide 6),
field-nya harus dikasih keyword `public`. Itu satu-satunya penyesuaian
teknis yang gw tambahin di luar apa yang ditulis di slide.

## Peta konsep -> file & slide

| Konsep di PPT | Ada di file | Slide |
|---|---|---|
| Class = blueprint | `model/Mahasiswa.java` (definisi class) | 5 |
| Object = instance dari class | `Main.java` (`new Mahasiswa(...)`) | 6-8 |
| State / attribute | Field `nim`, `nama`, `alamat`, `prodi`, `ipk` | 3 |
| Behavior / method | `tampilkanProfil()`, `tampilkanData()`, `hitungIPK()` | 3, 9-12 |
| Constructor | `Mahasiswa(String nim, ...)` | 13 |
| Keyword `this` | Dalam constructor tiap class | 14 |
| Pembuatan object (`new`) | `Main.java` | 15 |
| Association | `Mahasiswa.ambilMataKuliah()` <-> `MataKuliah` | 19-20 |
| Aggregation | `ProgramStudi.tambahDosen()` | 19 |
| Composition | `Rumah` bikin `Ruangan` di constructor-nya sendiri | 19 |
| Object interaction | `Dosen.mengajar()` motong balik ke `MataKuliah` | 18, 20-22 |

## Catatan tentang PPT-nya sendiri

Sekalian gw kasih tau, ada beberapa hal kecil yang agak gak konsisten di
PPT-nya (kemungkinan besar cuma typo dosen, bukan salah lo pas baca):

- **Slide 9 vs slide 11**: judulnya beda ("Attribute" vs "Method") tapi
  isinya identik (sama-sama ngejelasin Method / `tampilkanData()`). Slide
  9 sepertinya kecopy-paste dari slide 11 dan lupa diganti isinya jadi
  penjelasan Attribute yang sebenernya. Attribute sendiri sebenernya udah
  kejawab lewat konsep di slide 3 dan 5 (field `nim`, `nama`, dst).
- **`daftarKuliah()` (slide 3) vs `ambilMataKuliah()` (slide 20, 22)**:
  dua nama berbeda untuk aksi yang sama (mahasiswa "mengambil" matkul). Di
  kode gw pakai `ambilMataKuliah()` karena itu yang muncul di contoh
  konkretnya.
- PPT ini belum masuk ke **encapsulation** (field `private` + getter/setter)
  — semua field diakses langsung pakai titik, jadi kode di atas gw
  samain gayanya. Kemungkinan itu topik bab selanjutnya.

Output program ini kalau dijalanin udah gw cek, jalan tanpa error.
