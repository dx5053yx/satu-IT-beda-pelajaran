package kuliah.compisisi;

public class ruangan {
    private String namaRuangan;
    private int kapasitas;

    public ruangan(String namaRuangan, int kapasitas) {
        this.namaRuangan = namaRuangan;
        this.kapasitas = kapasitas;
    }

    public String getNamaRuangan() {
        return namaRuangan;
    }

    public int getKapasitas() {
        return kapasitas;
    }
    
}
