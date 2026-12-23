package com;
public class Dasar {
    private int x;
    public Dasar(int x) {
        this.x = x;
    }

    public int getX() {
        return x;
    }

    public void tampilkanformasi(){
        System.out.println("Method dari class induk");
        System.out.println("Nilai x: " + x);
    }
    
}
