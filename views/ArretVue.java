package views;

import entity.Arret;
import services.ArretService;

import java.util.List;
import java.util.Scanner;

public class ArretVue {
    private static Scanner scanner = new Scanner(System.in);

    // Ajouter un arrêt
    public static void ajouterArret(ArretService arretService) {
        System.out.println("🆕 Ajouter un Arrêt");
        System.out.print("Numéro de l'arrêt : ");
        int numero = scanner.nextInt();  
        scanner.nextLine(); // Pour éviter les problèmes de saut de ligne
        System.out.print("Nom de l'arrêt : ");
        String nom = scanner.nextLine();
        System.out.print("Adresse de l'arrêt : ");
        String adresse = scanner.nextLine();

        // Création d'un nouvel arrêt avec numéro, nom et adresse
        Arret arret = new Arret(numero, nom, adresse);
        arretService.addArret(arret);
        System.out.println("✅ Arrêt ajouté avec succès !");
    }

    // Afficher tous les arrêts
    public static void afficherArrets(ArretService arretService) {
        List<Arret> arrets = arretService.getAllArrets();
        if (arrets.isEmpty()) {
            System.out.println("Aucun arrêt enregistré.");
        } else {
            System.out.println("📌 Liste des Arrêts :");
            for (Arret arret : arrets) {
                System.out.println("Numéro: " + arret.getNumero() + " | Nom: " + arret.getNom() + " | Adresse: " + arret.getAdresse());
            }
        }
    }
}
