package com;

public class Main {
    public static void main(String[] args) throws Exception {

        Kucing kucing = new Kucing();
        kucing.setNama("Meow");

        // get nama kan warisan 
        System.out.println(kucing.getNama());

        // seharusnya sama tapi gak bisa
        System.out.println(kucing.getNyoba());
        // sama halnya dengan set
        System.out.println(kucing.setNyoba("yoss"));
    }
}
