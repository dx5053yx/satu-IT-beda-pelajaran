package equip;

public class Armor {
    public String name;
    public double defense;
    public Armor(String name, double defense) {
        this.name = name;
        this.defense = defense;
    }
    public void showArmor() {
        System.out.println("armor name : " + this.name + ", defense : " + this.defense);
    }
}

