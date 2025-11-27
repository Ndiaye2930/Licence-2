package views;

import entity.Station;
import services.StationService;
import java.util.List;
import java.util.Scanner;

public class StationVue {
    private static Scanner scanner = new Scanner(System.in);

    // Ajouter une station
    public static void ajouterStation(StationService stationService) {
        System.out.println("🆕 Ajouter une Station");
        System.out.print("Numéro : ");
        int numero = scanner.nextInt();
        scanner.nextLine(); // Consommer le reste de la ligne après le nombre
        System.out.print("Nom de la Station : ");
        String nom = scanner.nextLine();
        System.out.print("Adresse de la Station : ");
        String adresse = scanner.nextLine();

        Station station = new Station(numero, nom, adresse);
        stationService.addStation(station);
        System.out.println("✅ Station ajoutée avec succès !");
    }

    // Afficher toutes les stations
    public static void afficherStations(StationService stationService) {
        List<Station> stationList = stationService.getAllStations();
        if (stationList.isEmpty()) {
            System.out.println("Aucune station enregistrée.");
        } else {
            System.out.println("🚉 Liste des Stations :");
            for (Station station : stationList) {
                System.out.println("Numéro: " + station.getNumero() +
                        " | Nom: " + station.getNom() +
                        " | Adresse: " + station.getAdresse());
            }
        }
    }

    // Modifier une station
    public static void modifierStation(StationService stationService) {
        System.out.print("Entrez le numéro de la station à modifier : ");
        int numero = scanner.nextInt();
        scanner.nextLine(); // Consommer le reste de la ligne après le nombre

        System.out.print("Nouveau nom de la Station : ");
        String nouveauNom = scanner.nextLine();
        System.out.print("Nouvelle adresse de la Station : ");
        String nouvelleAdresse = scanner.nextLine();

        boolean success = stationService.updateStation(numero, nouveauNom, nouvelleAdresse);
        if (success) {
            System.out.println("✅ Station modifiée avec succès !");
        } else {
            System.out.println("❌ Station non trouvée avec ce numéro.");
        }
    }

    // Supprimer une station
    public static void supprimerStation(StationService stationService) {
        System.out.print("Entrez le numéro de la station à supprimer : ");
        int numero = scanner.nextInt();

        boolean success = stationService.deleteStation(numero);
        if (success) {
            System.out.println("✅ Station supprimée avec succès !");
        } else {
            System.out.println("❌ Station non trouvée avec ce numéro.");
        }
    }
}
