import composisi.Rumah;
import model.Dosen;
import model.Mahasiswa;
import model.MataKuliah;
import model.ProgramStudi;
package src;

/**
 * Class Main
 * ----------------------------------------------------
 * Titik masuk program (PPT slide 17). Di sinilah semua OBJECT benar-benar
 * dibuat dari CLASS-nya masing-masing pakai `new` (slide 6 & 15), lalu
 * saling berinteraksi (slide 18-22).
 */
public class Main {
    public static void main(String[] args) {

        System.out.println("=== BAGIAN 1: Class & Object dasar (slide 5-8) ===");
        // Satu class Mahasiswa -> tiga object berbeda, tiap object
        // punya data sendiri-sendiri walau strukturnya sama (slide 8).
        Mahasiswa budi  = new Mahasiswa("H1A023001", "Budi", "Purwokerto", "Informatika", 3.75);
        Mahasiswa ani   = new Mahasiswa("H1A023002", "Ani", "Purbalingga", "Informatika", 3.90);
        Mahasiswa citra = new Mahasiswa("H1A023003", "Citra", "Banyumas", "Informatika", 3.60);

        budi.tampilkanData();
        System.out.println();
        ani.tampilkanData();
        System.out.println();
        citra.tampilkanData();

        System.out.println("\n--- method lain milik Mahasiswa ---");
        budi.tampilkanProfil();
        System.out.println("Hasil hitungIPK(): " + budi.hitungIPK());

        System.out.println("\n=== BAGIAN 2: Object interaction & Association (slide 18-20, 22) ===");
        Dosen dosenAndi = new Dosen("D001", "Dr. Andi");
        MataKuliah oop = new MataKuliah("IF201", "Pemrograman Berorientasi Objek");

        budi.ambilMataKuliah(oop);
        dosenAndi.mengajar(oop);
        System.out.println(oop.nama + " diajar oleh " + oop.dosenPengampu.nama);

        System.out.println("\n=== BAGIAN 3: Aggregation (slide 19) ===");
        ProgramStudi informatika = new ProgramStudi("Informatika");
        informatika.tambahDosen(dosenAndi);
        // dosenAndi tetap object yang valid & bisa dipakai sendiri di sini,
        // walau ProgramStudi "informatika" seandainya dihapus -> ciri aggregation.

        System.out.println("\n=== BAGIAN 4: Composition (slide 19) ===");
        Rumah rumah = new Rumah(3);
        rumah.tampilkanRuangan();
        // Beda dari Dosen tadi: Ruangan di atas dibuat DI DALAM Rumah,
        // gak bisa dipakai lepas di luar object Rumah-nya -> ciri composition.
    }
}
