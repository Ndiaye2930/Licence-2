package services;

import entity.Ligne;
import java.util.ArrayList;
import java.util.List;

public class LigneService {
    private List<Ligne> lignes = new ArrayList<>();

    // Ajouter une ligne
    public void addLigne(Ligne ligne) {
        lignes.add(ligne);
    }

    // Trouver une ligne par numéro
    public Ligne findLigneByNumero(int numero) {
        for (Ligne ligne : lignes) {
            if (ligne.getNumero() == numero) {
                return ligne;
            }
        }
        return null; // Aucune ligne trouvée
    }

    // Lister toutes les lignes
    public List<Ligne> getAllLignes() {
        return lignes;
    }
}
