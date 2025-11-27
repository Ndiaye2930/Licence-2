package entity;

public class Statistique {
    private int id;
    private String nom;
    private double valeur;
    private String date;

    // Constructeurs, getters et setters
    public Statistique(int id, String nom, double valeur, String date) {
        this.id = id;
        this.nom = nom;
        this.valeur = valeur;
        this.date = date;
    }

    public int getId() {
        return id;
    }

    public void setId(int id) {
        this.id = id;
    }

    public String getNom() {
        return nom;
    }

    public void setNom(String nom) {
        this.nom = nom;
    }

    public double getValeur() {
        return valeur;
    }

    public void setValeur(double valeur) {
        this.valeur = valeur;
    }

    public String getDate() {
        return date;
    }

    public void setDate(String date) {
        this.date = date;
    }
}