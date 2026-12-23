package model;

import java.util.ArrayList;
import java.util.List;

/**
 * Class Mahasiswa
 * ----------------------------------------------------
 * Ini BLUEPRINT untuk bikin object Mahasiswa (PPT slide 5).
 * Class ini sendiri belum jadi "mahasiswa tertentu" -- dia cuma
 * mendefinisikan apa saja yang dimiliki (state) dan apa saja yang
 * bisa dilakukan (behavior) oleh setiap object Mahasiswa nanti.
 */
public class Mahasiswa {

    // ============ STATE / ATTRIBUTE (PPT slide 3) ============
    // Field dibuat "public" (bukan default access) supaya bisa diakses
    // langsung pakai titik dari luar package "model", persis kayak
    // contoh mhs1.nim = "..." di slide 6 -- lihat catatan di README.
    public String nim;
    public String nama;
    public String alamat;
    public String prodi;
    public double ipk;

    // Dipakai untuk demo ASSOCIATION (slide 19): daftar matkul yang diambil
    public List<MataKuliah> daftarMataKuliah = new ArrayList<>();

    // ============ CONSTRUCTOR (PPT slide 13) ============
    // Dipanggil otomatis tiap kali object dibuat pakai `new` (slide 15).
    // Gunanya: isi semua attribute sekaligus, gak perlu assign satu-satu
    // kayak contoh manual di slide 6.
    public Mahasiswa(String nim, String nama, String alamat, String prodi, double ipk) {
        // `this` merujuk ke OBJECT yang sedang dibuat (PPT slide 14).
        // this.nim = field milik object ini; nim (kanan) = parameter constructor.
        this.nim = nim;
        this.nama = nama;
        this.alamat = alamat;
        this.prodi = prodi;
        this.ipk = ipk;
    }

    // ============ BEHAVIOR / METHOD (PPT slide 3 & 9-12) ============

    /** Nampilin profil lengkap (state daftarProfil() di slide 3). */
    public void tampilkanProfil() {
        System.out.println("NIM    : " + nim);
        System.out.println("Nama   : " + nama);
        System.out.println("Alamat : " + alamat);
        System.out.println("Prodi  : " + prodi);
    }

    /** Persis contoh tampilkanData() di slide 9-12 & 16-17. */
    public void tampilkanData() {
        System.out.println("NIM  : " + nim);
        System.out.println("Nama : " + nama);
        System.out.println("IPK  : " + ipk);
    }

    // Slide 3 nyebut hitungIPK() sebagai behavior. PPT belum masuk ke konsep
    // "daftar nilai per matkul", jadi di sini ipk dikasih langsung lewat
    // constructor dan method ini sekadar mengembalikan nilainya.
    public double hitungIPK() {
        return this.ipk;
    }

    // Slide 20 & 22 pakai nama ambilMataKuliah() untuk aksi yang sama
    // dengan daftarKuliah() di slide 3 -- gw pakai nama ini karena itu
    // yang muncul di contoh kode konkretnya.
    public void ambilMataKuliah(MataKuliah mk) {
        daftarMataKuliah.add(mk);
        System.out.println(nama + " mengambil mata kuliah " + mk.nama);
    }
}
