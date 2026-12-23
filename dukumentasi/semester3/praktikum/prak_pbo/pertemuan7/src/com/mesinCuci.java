package com;

public class mesinCuci extends satuMesin  {
    public mesinCuci(String nama) {
        super(nama);
    }
    public void hidupkanMesin(){
        if(isHiduup()){
            System.out.println(getNama() + " sudah hidup");
        }else{
            setHidup(true);
            System.out.println(getNama() + " dihidupkan");
        }
    }

    public void matikanMesin(){
        if(isHiduup()){
            setHidup(false);
            System.out.println(getNama() + " dimatikan");
        }else{
            setHidup(true);
            System.out.println(getNama() + " keadaan mati");
        }
    }
}
