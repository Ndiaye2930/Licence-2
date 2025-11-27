package services;

import entity.Arret;
import java.util.ArrayList;
import java.util.List;

public class ArretService {
    private List<Arret> arrets = new ArrayList<>();

    // Ajouter un arrêt
    public void addArret(Arret arret) {
        arrets.add(arret);
    }

    // Trouver un arrêt par numéro
    public Arret findArretByNumero(int numero) {
        for (Arret arret : arrets) {
            if (arret.getNumero() == numero) {
                return arret;
            }
        }
        return null; // Aucun arrêt trouvé
    }

    // Lister tous les arrêts
    public List<Arret> getAllArrets() {
        return arrets;
    }

    // Modifier un arrêt par numéro
    public boolean updateArret(int numero, String nouveauNom, String nouvelleAdresse) {
        Arret arret = findArretByNumero(numero);
        if (arret != null) {
            arret.setNom(nouveauNom);
            arret.setAdresse(nouvelleAdresse);
            return true;
        }
        return false;
    }

    // Supprimer un arrêt par numéro
    public boolean deleteArret(int numero) {
        Arret arret = findArretByNumero(numero);
        if (arret != null) {
            arrets.remove(arret);
            return true;
        }
        return false;
    }
}
