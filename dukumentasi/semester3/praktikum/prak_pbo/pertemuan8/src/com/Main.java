package com;

public class Main {
    public static void main(String[] args) throws Exception {
        kontrolTv tvku = new Televisi("SHARP");
        tvku.hidupkan(true);
        tvku.keraskanVolume(10);
        tvku.pelankanVolume(3);
        tvku.pindahChanel(5);
        tvku.hidupkan(false);
        tvku.konekInternet(true);

        Televisi GoogleTv = new Televisi("Google");
        GoogleTv.hidupkan(true);
        GoogleTv.konekInternet(true);
        GoogleTv.keraskanVolume(10);
        GoogleTv.hidupkan(false);
    }
}
