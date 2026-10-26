package kuliah.akademik;


public class Mahasiswa {
    private String nama;
    private String nim;
    private ProgramStudi programStudi;

    public Mahasiswa(String nama, String nim, ProgramStudi programStudi) {
        this.nama = nama;
        this.nim = nim;
        this.programStudi = programStudi;
    }

    public String getNama() {
        return nama;
    }

    public String getNim() {
        return nim;
    }

    public ProgramStudi getProgramStudi() {
        return programStudi;
    }
    
}
