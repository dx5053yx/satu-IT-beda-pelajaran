package com;

public class Main {
    public static void main(String[] args) throws Exception {
        SepedaGunung Poligon = new SepedaGunung();
        Poligon.gear = 1;
        Poligon.pedal = 2;
        Poligon.kecepatan = 40;
        Poligon.setLampu(1);
        Poligon.setShockbreaker(2);
        Poligon.setTempatMinum(1);
        System.out.println("jumlah gear : " + Poligon.gear+
                "\njumlah pedal : " + Poligon.pedal+
                "\njumlah kecepatan : " + Poligon.kecepatan+
                "\njumlah lampu : " + Poligon.getLampu()+
                "\njumlah shockbreaker : " + Poligon.getShockbreaker()+
                "\njumlah tempat minum : " + Poligon.getTempatMinum());

        MobilTruck Hino = new MobilTruck("Hino", 4, 2, 5, 1, 1);
        Hino.tampilkanTruck();
    }
}
