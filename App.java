import services.*;
import views.*;
import java.util.Scanner;

public class App {
    public static void main(String[] args) {
        Scanner scanner = new Scanner(System.in);
        BusService busService = new BusService();
        ConducteurService conducteurService = new ConducteurService();
        LigneService ligneService = new LigneService();
        StationService stationService = new StationService();
        ArretService arretService = new ArretService();
        TrajetService trajetService = new TrajetService();

        while (true) {
            System.out.println("\n======= MENU PRINCIPAL =======");
            System.out.println("1️⃣  Gérer les Bus");
            System.out.println("2️⃣  Gérer les Conducteurs");
            System.out.println("3️⃣  Gérer les Lignes");
            System.out.println("4️⃣  Gérer les Stations");
            System.out.println("5️⃣  Gérer les Arrêts");
            System.out.println("6️⃣  Gérer les Trajets");
            System.out.println("0️⃣  Quitter");
            System.out.print("👉 Choisissez une option : ");
            
            int choix = scanner.nextInt();
            scanner.nextLine(); // Éviter les erreurs de saut de ligne

            switch (choix) {
                case 1:
                    menuBus(busService);
                    break;
                case 2:
                    menuConducteurs(conducteurService);
                    break;
                case 3:
                    menuLignes(ligneService);
                    break;
                case 4:
                    menuStations(stationService);
                    break;
                case 5:
                    menuArrets(arretService);
                    break;
                case 6:
                    menuTrajets(trajetService);
                    break;
                case 0:
                    System.out.println("🚪 Fermeture de l'application. À bientôt !");
                    scanner.close();
                    return;
                default:
                    System.out.println("❌ Choix invalide. Veuillez réessayer.");
            }
        }
    }

    private static void menuBus(BusService busService) {
        Scanner scanner = new Scanner(System.in);
        while (true) {
            System.out.println("\n--- GESTION DES BUS ---");
            System.out.println("1️⃣  Ajouter un Bus");
            System.out.println("2️⃣  Afficher les Bus");
            System.out.println("3️⃣  Modifier un Bus");
            System.out.println("4️⃣  Supprimer un Bus");
            System.out.println("0️⃣  Retour au menu principal");
            System.out.print("👉 Choisissez une option : ");

            int choix = scanner.nextInt();
            scanner.nextLine();

            switch (choix) {
                case 1:
                    BusVue.ajouterBus(busService);
                    break;
                case 2:
                    BusVue.afficherBus(busService);
                    break;
                case 3:
                    BusVue.modifierBus(busService);
                    break;
                case 4:
                    BusVue.supprimerBus(busService);
                    break;
                case 0:
                    return;
                default:
                    System.out.println("❌ Choix invalide. Veuillez réessayer.");
            }
        }
    }

    private static void menuConducteurs(ConducteurService conducteurService) {
        Scanner scanner = new Scanner(System.in);
        while (true) {
            System.out.println("\n--- GESTION DES CONDUCTEURS ---");
            System.out.println("1️⃣  Ajouter un Conducteur");
            System.out.println("2️⃣  Afficher les Conducteurs");
            System.out.println("3️⃣  Modifier un Conducteur");
            System.out.println("4️⃣  Supprimer un Conducteur");
            System.out.println("0️⃣  Retour au menu principal");
            System.out.print("👉 Choisissez une option : ");

            int choix = scanner.nextInt();
            scanner.nextLine();

            switch (choix) {
                case 1:
                    ConducteurVue.ajouterConducteur(conducteurService);
                    break;
                case 2:
                    ConducteurVue.afficherConducteurs(conducteurService);
                    break;
                case 3:
                    ConducteurVue.modifierConducteur(conducteurService);
                    break;
                case 4:
                    ConducteurVue.supprimerConducteur(conducteurService);
                    break;
                case 0:
                    return;
                default:
                    System.out.println("❌ Choix invalide. Veuillez réessayer.");
            }
        }
    }

    private static void menuLignes(LigneService ligneService) {
        Scanner scanner = new Scanner(System.in);
        while (true) {
            System.out.println("\n--- GESTION DES LIGNES ---");
            System.out.println("1️⃣  Ajouter une Ligne");
            System.out.println("2️⃣  Afficher les Lignes");
            System.out.println("3️⃣  Modifier une Ligne");
            System.out.println("4️⃣  Supprimer une Ligne");
            System.out.println("0️⃣  Retour au menu principal");
            System.out.print("👉 Choisissez une option : ");

            int choix = scanner.nextInt();
            scanner.nextLine();

            switch (choix) {
                case 1:
                    LigneVue.ajouterLigne(ligneService);
                    break;
                case 2:
                    LigneVue.afficherLignes(ligneService);
                    break;
                case 3:
                    LigneVue.modifierLigne(ligneService);
                    break;
                case 4:
                    LigneVue.supprimerLigne(ligneService);
                    break;
                case 0:
                    return;
                default:
                    System.out.println("❌ Choix invalide. Veuillez réessayer.");
            }
        }
    }

    private static void menuStations(StationService stationService) {
        Scanner scanner = new Scanner(System.in);
        while (true) {
            System.out.println("\n--- GESTION DES STATIONS ---");
            System.out.println("1️⃣  Ajouter une Station");
            System.out.println("2️⃣  Afficher les Stations");
            System.out.println("3️⃣  Modifier une Station");
            System.out.println("4️⃣  Supprimer une Station");
            System.out.println("0️⃣  Retour au menu principal");
            System.out.print("👉 Choisissez une option : ");

            int choix = scanner.nextInt();
            scanner.nextLine();

            switch (choix) {
                case 1:
                    StationVue.ajouterStation(stationService);
                    break;
                case 2:
                    StationVue.afficherStations(stationService);
                    break;
                case 3:
                    StationVue.modifierStation(stationService);
                    break;
                case 4:
                    StationVue.supprimerStation(stationService);
                    break;
                case 0:
                    return;
                default:
                    System.out.println("❌ Choix invalide. Veuillez réessayer.");
            }
        }
    }

    private static void menuArrets(ArretService arretService) {
        Scanner scanner = new Scanner(System.in);
        while (true) {
            System.out.println("\n--- GESTION DES ARRÊTS ---");
            System.out.println("1️⃣  Ajouter un Arrêt");
            System.out.println("2️⃣  Afficher les Arrêts");
            System.out.println("3️⃣  Modifier un Arrêt");
            System.out.println("4️⃣  Supprimer un Arrêt");
            System.out.println("0️⃣  Retour au menu principal");
            System.out.print("👉 Choisissez une option : ");

            int choix = scanner.nextInt();
            scanner.nextLine();

            switch (choix) {
                case 1:
                    ArretVue.ajouterArret(arretService);
                    break;
                case 2:
                    ArretVue.afficherArrets(arretService);
                    break;
                case 3:
                    ArretVue.modifierArret(arretService);
                    break;
                case 4:
                    ArretVue.supprimerArret(arretService);
                    break;
                case 0:
                    return;
                default:
                    System.out.println("❌ Choix invalide. Veuillez réessayer.");
            }
        }
    }
}
