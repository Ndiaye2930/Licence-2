package entity;
public class Bus {
    private String immatriculation;
    private String type;
    private int kilometrage;
    private int nombrePlaces;
    private boolean enCirculation;

    public Bus(String immatriculation, String type, int kilometrage, int nombrePlaces, boolean enCirculation) {
        this.immatriculation = immatriculation;
        this.type = type;
        this.kilometrage = kilometrage;
        this.nombrePlaces = nombrePlaces;
        this.enCirculation = enCirculation;
    }

    public String getImmatriculation() { return immatriculation; }
    public void setImmatriculation(String immatriculation) { this.immatriculation = immatriculation; }

    public String getType() { return type; }
    public void setType(String type) { this.type = type; }

    public int getKilometrage() { return kilometrage; }
    public void setKilometrage(int kilometrage) { this.kilometrage = kilometrage; }

    public int getNombrePlaces() { return nombrePlaces; }
    public void setNombrePlaces(int nombrePlaces) { this.nombrePlaces = nombrePlaces; }

    public boolean isEnCirculation() { return enCirculation; }
    public void setEnCirculation(boolean enCirculation) { this.enCirculation = enCirculation; }
}
