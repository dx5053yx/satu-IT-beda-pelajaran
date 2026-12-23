package kuliah.akademik;


public class Matakuliah {
    private String namaMatakuliah;
    private int sks;

    public Matakuliah(String namaMatakuliah, int sks) {
        this.namaMatakuliah = namaMatakuliah;
        this.sks = sks;
    }

    public String getNamaMatakuliah() {
        return namaMatakuliah;
    }

    public int getSks() {
        return sks;
    }
    
}
