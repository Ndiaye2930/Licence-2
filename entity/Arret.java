package entity;

public class Arret {
    private int numero;
    private String nom;
    private String adresse;  // Ajout de l'adresse

    // Constructeur avec adresse
    public Arret(int numero, String nom, String adresse) {
        this.numero = numero;
        this.nom = nom;
        this.adresse = adresse;
    }

    // Getters et Setters
    public int getNumero() {
        return numero;
    }

    public void setNumero(int numero) {
        this.numero = numero;
    }

    public String getNom() {
        return nom;
    }

    public void setNom(String nom) {
        this.nom = nom;
    }

    public String getAdresse() {  // Getter pour l'adresse
        return adresse;
    }

    public void setAdresse(String adresse) {  // Setter pour l'adresse
        this.adresse = adresse;
    }

    @Override
    public String toString() {
        return "Arret [numero=" + numero + ", nom=" + nom + ", adresse=" + adresse + "]";
    }
}
