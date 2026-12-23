package com;

public class Televisi implements kontrolTv,komputer {
    private String merek;
    private boolean hidup;
    private String[] saluran={"RCTI", "SCTV", "INDOSIAR", "TPI", "ANTV","TRANS TV", "TRANS 7"};
    private int volume=0;

    public Televisi(String merek){
        this.merek=merek;
    }

    public void konekInternet(boolean konek){
        if(konek){
            System.out.println("TV terkoneksi ke internet");
        }else{
            System.out.println("TV tidak terkoneksi ke internet");
        }
    }

    public void hidupkan(boolean hidup){
        if(hidup){
            this.hidup=true;
            System.out.println("\nTelevisi Dihidupkan");
        }else{
            this.hidup=false;
            System.out.println("Televisi Dimatikan");
        }
    }

    public void keraskanVolume(int tambah){
        if(hidup){
            volume=volume+tambah;
            System.out.println("volume menjadi "+volume);
        }else{
            System.out.println("Televisi dalam keadaan mati");
        }
    }

    public void pelankanVolume(int kurang){
        if(hidup){
            volume=volume-kurang;
            System.out.println("volume di set ke "+volume);
        }else{
            System.out.println("Televisi dalam keadaan mati");
        }
    }

    public void pindahChanel(int channel){
        if(hidup){
            System.out.println("TV menjadi "+saluran[channel]);
        }else{
            System.out.println("Televisi dalam keadaan mati");
        }
    }
}
