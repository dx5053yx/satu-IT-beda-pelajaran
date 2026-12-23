package model;

import java.util.ArrayList;
import java.util.List;

/**
 * Class ProgramStudi
 * ----------------------------------------------------
 * Demo AGGREGATION (PPT slide 19): ProgramStudi o-- Dosen.
 *
 * Aggregation = hubungan whole-part, tapi "part"-nya (Dosen) tetap valid
 * dan bisa berdiri sendiri walaupun object ProgramStudi ini dihapus --
 * makanya Dosen dibuat TERPISAH lalu cuma "dititipkan" ke sini lewat
 * tambahDosen(), bukan dibuat di dalam constructor ProgramStudi.
 * Bandingkan dengan Rumah.java (composition) di package composisi.
 */
public class ProgramStudi {

    public String nama;
    public List<Dosen> daftarDosen = new ArrayList<>();

    public ProgramStudi(String nama) {
        this.nama = nama;
    }

    public void tambahDosen(Dosen dosen) {
        daftarDosen.add(dosen);
        System.out.println(dosen.nama + " bergabung ke Program Studi " + nama);
    }
}
