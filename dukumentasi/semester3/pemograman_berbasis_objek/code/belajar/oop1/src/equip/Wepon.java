
package equip;

public class Wepon {
    public String name;
    public double damage;
    public Wepon (String name, double damage) {
        this.name = name;
        this.damage = damage;
    }

    public void showWepon() {
        System.out.println("wepon name : " + this.name + ", damage : " + this.damage);
    }
}
