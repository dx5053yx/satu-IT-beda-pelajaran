package com;

public class Main {
    public static void main(String[] args) throws Exception {
        kucing kucing1 = new kucing();
        kucing1.setNama("Kitty");
        kucing1.setUmur(2);
        kucing1.makan();
        kucing1.suara();
        
        AnakKucing anakKucing1 = new AnakKucing();
        anakKucing1.setNama("Kitten");
        anakKucing1.setUmur(0);
        anakKucing1.makan();
        anakKucing1.suara();
    }
}
