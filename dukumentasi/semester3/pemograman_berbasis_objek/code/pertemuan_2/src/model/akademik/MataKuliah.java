package model;

/**
 * Class MataKuliah
 * ----------------------------------------------------
 * Blueprint untuk object MataKuliah (PPT slide 21-22).
 */
public class MataKuliah {

    public String kode;
    public String nama;

    // Diisi lewat Dosen.mengajar(). Ini gambaran ASSOCIATION (slide 19):
    // MataKuliah "tahu" siapa dosenPengampu-nya, tapi kedua object tetap
    // berdiri sendiri-sendiri.
    public Dosen dosenPengampu;

    public MataKuliah(String kode, String nama) {
        this.kode = kode;
        this.nama = nama;
    }
}
