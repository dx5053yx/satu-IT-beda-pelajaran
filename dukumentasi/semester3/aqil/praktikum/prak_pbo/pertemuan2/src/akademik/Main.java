package akademik;

public class Main {
    public static void main(String[] args) throws Exception {
        Mahasiswa mhs1= new Mahasiswa("Daplun","H1L009002");
        mhs1.cetakInfo();
        Mahasiswa mhs2  = new Mahasiswa ("Daplun", "H1L009002", "Purwokerto");

        System.out.println(mhs2.getNama());


        Televisi tvFlat = new Televisi("Sharp", "3Juta");
        tvFlat.informasiTv();
        tvFlat.nyalakanTv();
        tvFlat.setChanel(1);
        System.out.println("TV Berada di Chanel: "+tvFlat.getChannel());
        tvFlat.matikanTv();
    }
}
