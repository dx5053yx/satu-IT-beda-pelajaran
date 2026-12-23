package ccoba;

import entitiy.Player;
import equip.Armor;
import equip.Wepon;

public class Main {
    public static void main(String[] args){
        // player object
        Player player1 = new Player("kiru",100);
        Player player2 = new Player("kuro", 100);
        // wepon object
        Wepon pedang = new Wepon("pedang", 10);
        Wepon panah = new Wepon("panah", 8);
        // armor object
        Armor bju_besi = new Armor("baju besi", 5);
        Armor helm = new Armor("helm", 3);

        // equip wepon and armor player 1
        player1.equipWepon(pedang);
        player1.equipArmor(bju_besi);
        player1.showPlayer();

        // equip wepon and armor player 2
        player2.equipWepon(panah);
        player2.equipArmor(helm);
        player2.showPlayer();

        System.out.println("\nPertarungan dimulai");
        System.out.println("Player 1 menyerang Player 2");
        player1.serang(player2);

        System.out.println("\nPlayer 2 menyerang Player 1");
        player2.serang(player1);
    }
}
