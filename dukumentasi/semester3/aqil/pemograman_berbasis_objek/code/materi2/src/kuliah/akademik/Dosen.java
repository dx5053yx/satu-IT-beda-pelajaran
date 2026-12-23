package kuliah.akademik;

public class Dosen {
    private String nama;
    private String nidn;
    private ProgramStudi programStudi;

    public Dosen(String nama, String nidn, ProgramStudi programStudi) {
        this.nama = nama;
        this.nidn = nidn;
        this.programStudi = programStudi;
    }

    public String getNama() {
        return nama;
    }

    public String getNidn() {
        return nidn;
    }

    public ProgramStudi getProgramStudi() {
        return programStudi;
    }
}
