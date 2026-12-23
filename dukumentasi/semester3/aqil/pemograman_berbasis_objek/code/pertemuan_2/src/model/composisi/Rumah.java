package composisi;

import java.util.ArrayList;
import java.util.List;

/**
 * Class Rumah
 * ----------------------------------------------------
 * Demo COMPOSITION (PPT slide 19): Rumah <>-- Ruangan.
 *
 * Composition = hubungan whole-part yang lebih "kuat" dari aggregation:
 * tiap Ruangan di sini DIBUAT DI DALAM constructor Rumah sendiri (bukan
 * dikasih dari luar kayak Dosen ke ProgramStudi di package model), jadi
 * kalau object Rumah-nya hilang, seluruh Ruangan di dalamnya ikut hilang.
 * Itu bedanya sama aggregation di ProgramStudi.java.
 */
public class Rumah {
    public List<Ruangan> daftarRuangan = new ArrayList<>();

    public Rumah(int jumlahRuangan) {
        for (int i = 1; i <= jumlahRuangan; i++) {
            daftarRuangan.add(new Ruangan("Ruangan " + i));
        }
    }

    public void tampilkanRuangan() {
        System.out.println("Rumah ini punya " + daftarRuangan.size() + " ruangan:");
        for (Ruangan r : daftarRuangan) {
            System.out.println("- " + r.namaRuangan);
        }
    }
}
