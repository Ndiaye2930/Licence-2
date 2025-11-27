package views;

import entity.*;
import services.*;

import java.util.List;
import java.util.Scanner;

public class TrajetVue {
    private static Scanner scanner = new Scanner(System.in);

    // Ajouter un trajet
    public static void ajouterTrajet(TrajetService trajetService, Ligne ligne, Bus bus, Conducteur conducteur) {
        System.out.println("🆕 Ajouter un Trajet");
        System.out.print("Date du trajet (YYYY-MM-DD) : ");
        String date = scanner.next();
        System.out.print("Nombre de tickets vendus : ");
        int nbTicketsVendus = scanner.nextInt();

        // Créez un trajet avec l'ID généré par trajetService.getNextId()
        Trajet trajet = new Trajet(trajetService.getNextId(), ligne, bus, conducteur, date, nbTicketsVendus);
        trajetService.addTrajet(trajet);
        System.out.println("✅ Trajet ajouté avec succès !");
    }

    // Afficher tous les trajets
    public static void afficherTrajets(TrajetService trajetService) {
        List<Trajet> trajets = trajetService.getAllTrajets();
        if (trajets.isEmpty()) {
            System.out.println("Aucun trajet disponible.");
        } else {
            System.out.println("📌 Liste des Trajets :");
            for (Trajet trajet : trajets) {
                System.out.println("ID: " + trajet.getId() +
                        " | Ligne: " + trajet.getLigne().getNumero() +
                        " | Bus: " + trajet.getBus().getImmatriculation() +
                        " | Conducteur: " + trajet.getConducteur().getNom() +
                        " | Date: " + trajet.getDate() +
                        " | Tickets vendus: " + trajet.getNbTicketsVendus());
            }
        }
    }
}
