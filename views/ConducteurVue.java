package views;

import entity.Conducteur;
import services.ConducteurService;

import java.util.List;
import java.util.Scanner;

public class ConducteurVue {
    private static Scanner scanner = new Scanner(System.in);

    // Ajouter un conducteur
    public static void ajouterConducteur(ConducteurService conducteurService) {
        System.out.println("🆕 Ajouter un Conducteur");
        System.out.print("Matricule : ");
        String matricule = scanner.next();
        System.out.print("Nom : ");
        String nom = scanner.next();
        System.out.print("Prénom : ");
        String prenom = scanner.next();
        System.out.print("Téléphone : ");
        String telephone = scanner.next();
        System.out.print("Type de permis (Lourd / Léger) : ");
        String typePermis = scanner.next();

        Conducteur conducteur = new Conducteur(matricule, nom, prenom, telephone, typePermis);
        conducteurService.addConducteur(conducteur);
        System.out.println("✅ Conducteur ajouté avec succès !");
    }

    // Afficher tous les conducteurs
    public static void afficherConducteurs(ConducteurService conducteurService) {
        List<Conducteur> conducteurList = conducteurService.getAllConducteurs();
        if (conducteurList.isEmpty()) {
            System.out.println("Aucun conducteur enregistré.");
        } else {
            System.out.println("🚗 Liste des Conducteurs :");
            for (Conducteur conducteur : conducteurList) {
                System.out.println("Matricule: " + conducteur.getMatricule() +
                        " | Nom: " + conducteur.getNom() +
                        " | Prénom: " + conducteur.getPrenom());
            }
        }
    }

    // Modifier un conducteur
    public static void modifierConducteur(ConducteurService conducteurService) {
        System.out.println("✏️ Modifier un Conducteur");
        System.out.print("Matricule du conducteur à modifier : ");
        String matricule = scanner.next();
        
        Conducteur conducteur = conducteurService.findConducteurByMatricule(matricule);
        if (conducteur != null) {
            System.out.print("Nouveau nom : ");
            String nom = scanner.next();
            System.out.print("Nouveau prénom : ");
            String prenom = scanner.next();
            System.out.print("Nouveau téléphone : ");
            String telephone = scanner.next();
            System.out.print("Nouveau type de permis : ");
            String typePermis = scanner.next();

            boolean success = conducteurService.modifyConducteur(matricule, nom, prenom, telephone, typePermis);
            if (success) {
                System.out.println("✅ Conducteur modifié avec succès !");
            } else {
                System.out.println("⛔ Conducteur non trouvé.");
            }
        } else {
            System.out.println("⛔ Conducteur non trouvé.");
        }
    }

    // Supprimer un conducteur
    public static void supprimerConducteur(ConducteurService conducteurService) {
        System.out.println("🗑️ Supprimer un Conducteur");
        System.out.print("Matricule du conducteur à supprimer : ");
        String matricule = scanner.next();
        
        boolean success = conducteurService.deleteConducteur(matricule);
        if (success) {
            System.out.println("✅ Conducteur supprimé avec succès !");
        } else {
            System.out.println("⛔ Conducteur non trouvé.");
        }
    }
}
