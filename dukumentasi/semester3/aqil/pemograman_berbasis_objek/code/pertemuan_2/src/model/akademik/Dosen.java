package model;

import java.util.ArrayList;
import java.util.List;

/**
 * Class Dosen
 * ----------------------------------------------------
 * Blueprint untuk object Dosen (PPT slide 21-22).
 */
public class Dosen {

    public String id;
    public String nama;
    public List<MataKuliah> mataKuliahDiajar = new ArrayList<>();

    public Dosen(String id, String nama) {
        this.id = id;
        this.nama = nama;
    }

    // Slide 22: dosen.mengajar(oop).
    // Ini juga contoh OBJECT INTERACTION (slide 20): object Dosen manggil
    // balik object MataKuliah buat nyimpen siapa dosen pengampunya.
    public void mengajar(MataKuliah mk) {
        mataKuliahDiajar.add(mk);
        mk.dosenPengampu = this;
        System.out.println(nama + " mengajar mata kuliah " + mk.nama);
    }
}
