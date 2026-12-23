package com;

public class MobilTruck extends Mobil {
    private int bakPasir;
    private int Gandengan;

    public MobilTruck(String Merek, int roda, int kursi, int transmisi, int bakPasir, int Gandengan){
        super(Merek, roda, kursi, transmisi);
        this.bakPasir = bakPasir;
        this.Gandengan = Gandengan;
    }

    public void tampilkanTruck(){
        System.out.println("mobil dengan merek : " + getMerek());
        System.out.println("mempunyai roda : " + getRoda());
        System.out.println("transmisi : " + getTransmisi());
        System.out.println("dilengkapi bak pasir : " + bakPasir);
        System.out.println("dilengkapi gandengan : " + Gandengan);
    }
}