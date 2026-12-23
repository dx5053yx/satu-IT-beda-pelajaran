package com;

public class Hewan {
    private String nama;
    private int umur;


    public void makan() {
        System.out.println(nama + " sedang makan.");
    }

    public String getNama() {
        return nama;
    }

    public int getUmur() {
        return umur;
    }

    public void setNama(String nama) {
        this.nama = nama;
    }
    public void setUmur(int umur) {
        this.umur = umur;
    }

}
