package views;

import entity.Bus;
import services.BusService;

import java.util.List;
import java.util.Scanner;

public class BusVue {
    private static Scanner scanner = new Scanner(System.in);

    // Ajouter un bus
    public static void ajouterBus(BusService busService) {
        System.out.println("🆕 Ajouter un Bus");
        System.out.print("Immatriculation : ");
        String immatriculation = scanner.next();
        System.out.print("Type de Bus : ");
        String type = scanner.next();
        System.out.print("Kilométrage : ");
        int kilometrage = scanner.nextInt();
        System.out.print("Nombre de places : ");
        int nombrePlaces = scanner.nextInt();
        System.out.print("Le bus est-il en circulation (true/false) ? : ");
        boolean enCirculation = scanner.nextBoolean();

        Bus bus = new Bus(immatriculation, type, kilometrage, nombrePlaces, enCirculation);
        busService.addBus(bus);
        System.out.println("✅ Bus ajouté avec succès !");
    }

    // Afficher tous les bus
    public static void afficherBus(BusService busService) {
        List<Bus> busList = busService.getAllBuses();
        if (busList.isEmpty()) {
            System.out.println("Aucun bus enregistré.");
        } else {
            System.out.println("🚍 Liste des Bus :");
            for (Bus bus : busList) {
                System.out.println("Immatriculation: " + bus.getImmatriculation() +
                        " | Type: " + bus.getType() +
                        " | Places: " + bus.getNombrePlaces());
            }
        }
    }

    // Modifier un bus
    public static void modifierBus(BusService busService) {
        System.out.println("✏️ Modifier un Bus");
        System.out.print("Immatriculation du bus à modifier : ");
        String immatriculation = scanner.next();
        
        Bus bus = busService.findBusByImmatriculation(immatriculation);
        if (bus != null) {
            System.out.print("Nouveau type de Bus : ");
            String type = scanner.next();
            System.out.print("Nouveau kilométrage : ");
            int kilometrage = scanner.nextInt();
            System.out.print("Nouveau nombre de places : ");
            int nombrePlaces = scanner.nextInt();
            System.out.print("Le bus est-il en circulation (true/false) ? : ");
            boolean enCirculation = scanner.nextBoolean();

            boolean success = busService.modifyBus(immatriculation, type, kilometrage, nombrePlaces, enCirculation);
            if (success) {
                System.out.println("✅ Bus modifié avec succès !");
            } else {
                System.out.println("⛔ Le bus n'a pas été trouvé.");
            }
        } else {
            System.out.println("⛔ Bus non trouvé.");
        }
    }

    // Supprimer un bus
    public static void supprimerBus(BusService busService) {
        System.out.println("🗑️ Supprimer un Bus");
        System.out.print("Immatriculation du bus à supprimer : ");
        String immatriculation = scanner.next();
        
        boolean success = busService.deleteBus(immatriculation);
        if (success) {
            System.out.println("✅ Bus supprimé avec succès !");
        } else {
            System.out.println("⛔ Le bus n'a pas été trouvé.");
        }
    }
}
