package akademik;

public class Televisi {
    private String Merek;
    private String Harga;
    private boolean Status;
    private int Chenel;

    public Televisi(String Merek, String Harga){
        this.Merek = Merek;
        this.Harga = Harga;
    }

    public void informasiTv(){
        System.out.println("Merek TV : "+Merek);
        System.out.println("Harga TV : "+Harga);
    }

    public void nyalakanTv(){
        Status = true;
        System.out.println("TV Menyala");
    }

    public void setChanel(int chanel){
        if (Status == true){
            this.Chenel = chanel;
            System.out.println("TV Berpindah ke Chanel "+Chenel);
        }else{
            System.out.println("TV Mati, Tidak Bisa Ganti Chanel");
        }
    }

    public void matikanTv(){
        Status = false;
        System.out.println("TV Mati");
    }

    public int getChannel(){
        return Chenel;
    }

}
