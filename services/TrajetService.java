package services;

import entity.Trajet;
import java.util.ArrayList;
import java.util.List;

public class TrajetService {
    private List<Trajet> trajets;
    private int currentId;

    public TrajetService() {
        this.trajets = new ArrayList<>();
        this.currentId = 1; // Commence avec l'ID 1
    }

    // Méthode pour obtenir l'ID suivant
    public int getNextId() {
        return currentId++;
    }

    // Ajouter un trajet
    public void addTrajet(Trajet trajet) {
        trajets.add(trajet);
    }

    // Récupérer tous les trajets
    public List<Trajet> getAllTrajets() {
        return trajets;
    }
}
