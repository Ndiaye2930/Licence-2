import java.util.*;

// Classe Transaction
class Transaction {
    private int id;
    private String type; // "Dépôt" ou "Retrait"
    private double montant;
    private String date;

    public Transaction() {}

    public Transaction(int id, String type, double montant, String date) {
        this.id = id;
        this.type = type;
        this.montant = montant;
        this.date = date;
    }

    public int getId() { return id; }
    public void setId(int id) { this.id = id; }
    public String getType() { return type; }
    public void setType(String type) { this.type = type; }
    public double getMontant() { return montant; }
    public void setMontant(double montant) { this.montant = montant; }
    public String getDate() { return date; }
    public void setDate(String date) { this.date = date; }

    public Transaction copy() {
        return new Transaction(id, type, montant, date);
    }

    public String toString() {
        return "Transaction [ID=" + id + ", Type=" + type + ", Montant=" + montant + ", Date=" + date + "]";
    }

    public boolean equals(Transaction t) {
        return this.id == t.id;
    }
}

// Classe Compte
class Compte {
    private int id;
    private String numero;
    private String dateCreation;
    private double montant;
    private List<Transaction> transactions;

    public Compte() {
        this.transactions = new ArrayList<>();
    }

    public Compte(int id, String numero, String dateCreation, double montant) {
        this.id = id;
        this.numero = numero;
        this.dateCreation = dateCreation;
        this.montant = montant;
        this.transactions = new ArrayList<>();
    }

    public int getId() { return id; }
    public void setId(int id) { this.id = id; }
    public String getNumero() { return numero; }
    public void setNumero(String numero) { this.numero = numero; }
    public String getDateCreation() { return dateCreation; }
    public void setDateCreation(String dateCreation) { this.dateCreation = dateCreation; }
    public double getMontant() { return montant; }
    public void setMontant(double montant) { this.montant = montant; }
    public List<Transaction> getTransactions() { return transactions; }

    public Compte copy() {
        Compte c = new Compte(id, numero, dateCreation, montant);
        c.transactions = new ArrayList<>(this.transactions);
        return c;
    }

    public String toString() {
        return "Compte [ID=" + id + ", Numero=" + numero + ", Date de Creation=" + dateCreation + ", Montant=" + montant + "]";
    }

    public boolean equals(Compte c) {
        return this.id == c.id;
    }

    public void ajouterTransaction(Transaction transaction) {
        if (transaction.getType().equals("Retrait") && transaction.getMontant() > this.montant) {
            System.out.println("Fonds insuffisants pour le retrait!");
        } else {
            transactions.add(transaction);
            if (transaction.getType().equals("Dépôt")) {
                this.montant += transaction.getMontant();
            } else {
                this.montant -= transaction.getMontant();
            }
        }
    }
}

// Classe principale App
public class App {
    private static List<Compte> comptes = new ArrayList<>();
    private static Scanner scanner = new Scanner(System.in);

    public static void main(String[] args) {
        while (true) {
            System.out.println("\nMENU");
            System.out.println("1. Saisir un compte");
            System.out.println("2. Afficher les comptes");
            System.out.println("3. Ajouter une transaction");
            System.out.println("4. Lister les transactions d’un compte");
            System.out.println("5. Quitter");
            System.out.print("Choisissez une option : ");
            int choix = scanner.nextInt();
            scanner.nextLine();

            switch (choix) {
                case 1:
                    saisirCompte();
                    break;
                case 2:
                    afficherComptes();
                    break;
                case 3:
                    ajouterTransaction();
                    break;
                case 4:
                    listerTransactions();
                    break;
                case 5:
                    System.out.println("Au revoir !");
                    return;
                default:
                    System.out.println("Option invalide, réessayez.");
            }
        }
    }

    private static void saisirCompte() {
        System.out.print("ID : ");
        int id = scanner.nextInt();
        scanner.nextLine();
        System.out.print("Numéro de compte : ");
        String numero = scanner.nextLine();
        System.out.print("Date de création : ");
        String dateCreation = scanner.nextLine();
        System.out.print("Montant initial : ");
        double montant = scanner.nextDouble();
        comptes.add(new Compte(id, numero, dateCreation, montant));
        System.out.println("Compte ajouté avec succès.");
    }

    private static void afficherComptes() {
        for (Compte c : comptes) {
            System.out.println(c);
        }
    }

    private static void ajouterTransaction() {
        System.out.print("Numéro du compte : ");
        String numero = scanner.nextLine();
        Compte compte = trouverCompte(numero);
        if (compte == null) {
            System.out.println("Compte introuvable.");
            return;
        }

        System.out.print("ID de la transaction : ");
        int id = scanner.nextInt();
        scanner.nextLine();
        System.out.print("Type (Dépôt/Retrait) : ");
        String type = scanner.nextLine();
        System.out.print("Montant : ");
        double montant = scanner.nextDouble();
        scanner.nextLine();
        System.out.print("Date : ");
        String date = scanner.nextLine();

        Transaction transaction = new Transaction(id, type, montant, date);
        compte.ajouterTransaction(transaction);
        System.out.println("Transaction ajoutée avec succès.");
    }

    private static void listerTransactions() {
        System.out.print("Numéro du compte : ");
        String numero = scanner.nextLine();
        Compte compte = trouverCompte(numero);
        if (compte == null) {
            System.out.println("Compte introuvable.");
            return;
        }
        for (Transaction t : compte.getTransactions()) {
            System.out.println(t);
        }
    }

    private static Compte trouverCompte(String numero) {
        for (Compte c : comptes) {
            if (c.getNumero().equals(numero)) {
                return c;
            }
        }
        return null;
    }
}
