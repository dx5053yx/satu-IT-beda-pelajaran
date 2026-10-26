package com;

public class Main {
    public static void main(String[] args) throws Exception {
        Dasar a = new Dasar(10);
        a.tampilkanformasi();
        Turunan b = new Turunan(20, 30);
        b.tampilkanformasi();

        BujurSangkar kotak = new BujurSangkar(4);
        PersegiPanjang kotakpanjang = new PersegiPanjang(4, 2);
        kotak.cetakLuas();
        kotak.cetakKeliling();
        kotakpanjang.cetakLuas();
        kotakpanjang.cetakKeliling();
    }
}
