package views;

import entity.Ligne;
import services.LigneService;

import java.util.List;
import java.util.Scanner;

public class LigneVue {
    private static Scanner scanner = new Scanner(System.in);

    public static void ajouterLigne(LigneService ligneService) {
        System.out.println("🆕 Ajouter une Ligne");
        System.out.print("Numéro de ligne : ");
        int numero = scanner.nextInt();
        System.out.print("Nombre de kilomètres : ");
        double nbKm = scanner.nextDouble();
        System.out.print("Tarif : ");
        double tarif = scanner.nextDouble();

        Ligne ligne = new Ligne(numero, nbKm, tarif);
        ligneService.addLigne(ligne);
        System.out.println("✅ Ligne ajoutée avec succès !");
    }

    public static void afficherLignes(LigneService ligneService) {
        List<Ligne> lignes = ligneService.getAllLignes();
        if (lignes.isEmpty()) {
            System.out.println("Aucune ligne enregistrée.");
        } else {
            System.out.println("📌 Liste des Lignes :");
            for (Ligne ligne : lignes) {
                System.out.println("Numéro: " + ligne.getNumero() +
                        " | Distance: " + ligne.getNombreKilometres() +
                        " km | Tarif: " + ligne.getTarif() + "€");
            }
        }
    }
}
