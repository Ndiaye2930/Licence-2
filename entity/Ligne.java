package entity;


public class Ligne {
    private int numero;
    private double nombreKilometres;
    private double tarif;

    public Ligne(int numero, double nombreKilometres, double tarif) {
        this.numero = numero;
        this.nombreKilometres = nombreKilometres;
        this.tarif = tarif;
    }

    public int getNumero() { return numero; }
    public void setNumero(int numero) { this.numero = numero; }

    public double getNombreKilometres() { return nombreKilometres; }
    public void setNombreKilometres(double nombreKilometres) { this.nombreKilometres = nombreKilometres; }

    public double getTarif() { return tarif; }
    public void setTarif(double tarif) { this.tarif = tarif; }
}
