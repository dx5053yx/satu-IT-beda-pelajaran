package pertemuan1;


class tesr {
    private int x;


    void getX() {
        System.out.println("nilai x: " + x);
    }
    void setX(int x) {
        this.x = x;
    }
}

public class Main {
    public static void main(String[] args) throws Exception {

        // orang
        Orang orang1 = new Orang();
        orang1.hitungUmur();

        // bujur sangkar
        bujurSangkar bujurSangkar1 = new bujurSangkar();
        System.out.println("luas bujur sangkar: " + bujurSangkar1.hitungluas(4));
        System.out.println("keliling bujur sangkar: " + bujurSangkar1.hitungkeliling(5));

        // persegi
        persegi persegi1 = new persegi();
        System.out.println("luas persegi panjang: " + persegi1.hitungluass(6, 4));
        System.out.println("keliling persegi panjang: " + persegi1.hitungkeliling(6, 4));

        // final word
        finalWord finalWord1 = new finalWord();
        // finalWord1.phi = 3.17; 
        System.out.println("Keliling= " + finalWord1.kelilingLingkaran(2));
        System.out.println("Luas= " + finalWord1.luasLingkaran(3));

        // geter x
        tesr tesr1 = new tesr();
        tesr1.setX(5);
        tesr1.getX();
    }
}
