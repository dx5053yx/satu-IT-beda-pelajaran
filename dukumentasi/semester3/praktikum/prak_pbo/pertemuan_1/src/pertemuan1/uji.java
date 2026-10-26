package pertemuan1;

public class uji {
    public static void main(String[] args) {
        int x;
        bujurSangkar bujurSangkar1 = new bujurSangkar();
        x = bujurSangkar1.hitungluas(4);
        System.out.println("luas bujur sangkar: " + x);
        x = bujurSangkar1.hitungkeliling(5);
        System.out.println("keliling bujur sangkar: " + x);
        persegi perssegipanjang = new persegi();
        x = perssegipanjang.hitungluass(6, 4);
        System.out.println("luas persegi panjang: " + x);
        x = perssegipanjang.hitungkeliling(6, 4);
        System.out.println("keliling persegi panjang: " + x);
    }
    
}
