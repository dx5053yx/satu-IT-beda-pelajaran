package entitiy;

import equip.Armor;
import equip.Wepon;

public class Player {
    String name;
    int level;
    double health;
    // object composition
    Wepon wepon;
    Armor armor;

    public Player(String name, double health) {
        this.name =name;
        this.health = health;
    }

    public void serang(Player oponent) {
        double damage = this.wepon.damage;
        System.out.println(this.name + " menyerang " + oponent.name);
        oponent.defence(damage);
        }
    public void defence(double damage) {
        System.out.println(this.name + " menerima damage sebesar " + damage);
        if (this.armor.defense < damage) {
            damage = damage - this.armor.defense;
        } else {
            damage = 0;
        }
        System.out.println(this.name + " menerima damage sebesar " + damage);

    }
   public void equipWepon(Wepon wepon) {
        this.wepon = wepon;
    }

    public void equipArmor(Armor armor) {
        this.armor = armor;
    }

    public void showPlayer() {
        System.out.println("\nplayer name : " + this.name);
        System.out.println("player health : " + this.health);
        this.wepon.showWepon();
        this.armor.showArmor();
    }
}
