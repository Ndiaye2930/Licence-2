class Mois:
    def __init__(self):
        self.mois_francais = [
            "Janvier", "Février", "Mars", "Avril",
            "Mai", "Juin", "Juillet", "Août",
            "Septembre", "Octobre", "Novembre", "Décembre"
        ]
        
        self.mois_anglais = [
            "January", "February", "March", "April",
            "May", "June", "July", "August",
            "September", "October", "November", "December"
        ]
        
        self.mois_espagnol = [
            "Enero", "Febrero", "Marzo", "Abril",
            "Mayo", "Junio", "Julio", "Agosto",
            "Septiembre", "Octubre", "Noviembre", "Diciembre"
        ]
            
    def afficher_mois(self, mois):
        """Affiche les mois en 4 colonnes avec des lignes de séparation."""
        print("\n" + "-" * 40)  # Ligne de séparation avant l'affichage
        for i in range(0, len(mois), 4):
            print(" | ".join(mois[i:i+4]))  # Séparer les mois par |
            print("-" * 40)  # Ajouter une ligne de séparation après chaque ligne

class Menu:
    def __init__(self):
        self.mois = Mois()

    def afficher_menu(self):
        """Affiche le menu et gère les choix de l'utilisateur."""
        while True:
            print("\nMenu de choix :")
            print("1. Afficher les mois en français")
            print("2. Afficher les mois en anglais")
            print("3. Afficher les mois en espagnol")
            print("4. Quitter")
            choix = input("Veuillez choisir une option (1, 2, 3, ou 4) : ")

            if choix == "1":
                self.mois.afficher_mois(self.mois.mois_francais)
            elif choix == "2":
                self.mois.afficher_mois(self.mois.mois_anglais)
            elif choix == "3":
                self.mois.afficher_mois(self.mois.mois_espagnol)
            elif choix == "4":
                print("Au revoir!")
                break
            else:
                print("Option invalide, veuillez réessayer.")

# Exécution du programme
menu = Menu()
menu.afficher_menu()
