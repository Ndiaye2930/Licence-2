package services;

import entity.Conducteur;
import java.util.ArrayList;
import java.util.List;

public class ConducteurService {
    private List<Conducteur> conducteurs = new ArrayList<>();

    // Ajouter un conducteur
    public void addConducteur(Conducteur conducteur) {
        conducteurs.add(conducteur);
    }

    // Trouver un conducteur par matricule
    public Conducteur findConducteurByMatricule(String matricule) {
        for (Conducteur conducteur : conducteurs) {
            if (conducteur.getMatricule().equals(matricule)) {
                return conducteur;
            }
        }
        return null;
    }

    // Lister tous les conducteurs
    public List<Conducteur> getAllConducteurs() {
        return conducteurs;
    }

    // Modifier un conducteur
    public boolean modifyConducteur(String matricule, String newNom, String newPrenom, String newTelephone, String newTypePermis) {
        Conducteur conducteur = findConducteurByMatricule(matricule);
        if (conducteur != null) {
            conducteur.setNom(newNom);
            conducteur.setPrenom(newPrenom);
            conducteur.setTelephone(newTelephone);
            conducteur.setTypePermis(newTypePermis);
            return true;
        }
        return false;
    }

    // Supprimer un conducteur
    public boolean deleteConducteur(String matricule) {
        Conducteur conducteur = findConducteurByMatricule(matricule);
        if (conducteur != null) {
            conducteurs.remove(conducteur);
            return true;
        }
        return false;
    }
}
