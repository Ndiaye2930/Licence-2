package entity;

public class Trajet {
    private int id;
    private Ligne ligne;
    private Bus bus;
    private Conducteur conducteur;
    private String date;
    private int nbTicketsVendus;

    public Trajet(int id, Ligne ligne, Bus bus, Conducteur conducteur, String date, int nbTicketsVendus) {
        this.id = id;
        this.ligne = ligne;
        this.bus = bus;
        this.conducteur = conducteur;
        this.date = date;
        this.nbTicketsVendus = nbTicketsVendus;
    }

    // Getters et Setters
    public int getId(){ return id; }
    public void setId(int id) { this.id = id; }

    public Ligne getLigne() { return ligne; }
    public void setLigne(Ligne ligne) { this.ligne = ligne; }

    public Bus getBus() { return bus; }
    public void setBus(Bus bus) { this.bus = bus; }

    public Conducteur getConducteur() { return conducteur; }
    public void setConducteur(Conducteur conducteur) { this.conducteur = conducteur; }

    public String getDate() { return date; }
    public void setDate(String date) { this.date = date; }

    public int getNbTicketsVendus() { return nbTicketsVendus; }
    public void setNbTicketsVendus(int nbTicketsVendus) { this.nbTicketsVendus = nbTicketsVendus; }
}
