package com;
public abstract class satuMesin {
    private boolean hiduup;
    private String nama;
    public abstract void hidupkanMesin();
    public abstract void matikanMesin();

    public satuMesin(String nama){
        this.nama = nama;
    }

    public boolean isHiduup() {
        return hiduup;
    }

    public void setHidup(boolean hidup){
        this.hiduup = hidup;
    }

    public String getNama() {
        return nama;
    }
}
