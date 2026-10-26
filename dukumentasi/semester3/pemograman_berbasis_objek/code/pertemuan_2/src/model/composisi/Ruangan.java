package composisi;

/**
 * Class Ruangan
 * ----------------------------------------------------
 * Bagian dari Rumah -- lihat Rumah.java untuk penjelasan COMPOSITION
 * (PPT slide 19). Ruangan di sini gak dirancang untuk dibuat sendirian
 * di luar sebuah Rumah.
 */
public class Ruangan {
    public String namaRuangan;

    public Ruangan(String namaRuangan) {
        this.namaRuangan = namaRuangan;
    }
}
