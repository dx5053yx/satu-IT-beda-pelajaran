package com;

public class Hewan {
    private String nama;

    public Hewan(String nama) {
        this.nama = nama;
    }


    // ngambil private variabel
    public String getNama() {
        return nama;
    }

    public void setNama(String nama) {
        this.nama = nama;
    }
}
