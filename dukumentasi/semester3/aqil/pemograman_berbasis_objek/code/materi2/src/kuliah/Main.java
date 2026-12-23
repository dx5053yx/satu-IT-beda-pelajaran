package kuliah;
import kuliah.akademik.Mahasiswa;
import kuliah.akademik.ProgramStudi;
import kuliah.compisisi.*;
import kuliah.akademik.Matakuliah;


public class Main {
    public static void main(String[] args) throws Exception {
        ProgramStudi programStudi = new ProgramStudi("Teknik Informatika");
        Mahasiswa mahasiswa = new Mahasiswa("John Doe", "123456789", programStudi);
        Matakuliah matakuliah = new Matakuliah("Pemrograman Berbasis Objek", 3);
        ruangan ruangan = new ruangan("Lab Komputer", 30);

        System.out.println("Nama Mahasiswa: " + mahasiswa.getNama());
        System.out.println("NIM: " + mahasiswa.getNim());
        System.out.println("Program Studi: " + mahasiswa.getProgramStudi().getNamaProgramStudi());
        System.out.println("Mata Kuliah: " + matakuliah.getNamaMatakuliah());
        System.out.println("SKS: " + matakuliah.getSks());
        System.out.println("Nama Ruangan: " + ruangan.getNamaRuangan());
        System.out.println("Kapasitas Ruangan: " + ruangan.getKapasitas());
    }
}
