import os

class Matrice:
    """Classe représentant une matrice carrée et permettant de l'afficher avec des couleurs."""

    def __init__(self, ordre):
        """Initialisation de la matrice carrée avec l'ordre donné."""
        self.ordre = ordre
        self.matrice = [[0 for _ in range(ordre)] for _ in range(ordre)]
        self.couleurs = {}  # Dictionnaire stockant les positions colorées

    def colorier_position(self, position, couleur):
        """Colorie la matrice en fonction de la position et de la couleur choisies."""
        for i in range(self.ordre):
            for j in range(self.ordre):
                if (
                    (position == "ADDP" and j > i) or  # Au-dessus de la diagonale principale
                    (position == "EDDP" and j < i) or  # En dessous de la diagonale principale
                    (position == "SDP" and j == i) or  # Sur la diagonale principale
                    (position == "ADDS" and j < self.ordre - 1 - i) or  # Au-dessus de la diagonale secondaire
                    (position == "EDDS" and j > self.ordre - 1 - i) or  # En dessous de la diagonale secondaire
                    (position == "SDS" and j == self.ordre - 1 - i)  # Sur la diagonale secondaire
                ):
                    self.matrice[i][j] = couleur  # Affectation de la couleur

    def afficher(self):
        """Affiche la matrice avec les couleurs appliquées."""
        os.system('')  # Permet d'activer les couleurs ANSI sur Windows
        for ligne in self.matrice:
            for case in ligne:
                couleur = case if case != 0 else "\033[0m"  # Réinitialiser si aucune couleur
                print(f"{couleur}■ ", end="")
            print("\033[0m")  # Réinitialisation de la couleur après chaque ligne


class Application:
    """Classe pour gérer l'interaction avec l'utilisateur et dessiner la matrice."""

    COULEURS = {
        "Rouge": "\033[91m",
        "Vert": "\033[92m",
        "Jaune": "\033[93m",
        "Bleu": "\033[94m",
        "Magenta": "\033[95m",
        "Cyan": "\033[96m"
    }

    POSITIONS = {
        "ADDP": "Au-dessus de la diagonale principale",
        "EDDP": "En dessous de la diagonale principale",
        "SDP": "Sur la diagonale principale",
        "ADDS": "Au-dessus de la diagonale secondaire",
        "EDDS": "En dessous de la diagonale secondaire",
        "SDS": "Sur la diagonale secondaire"
    }

    def __init__(self):
        self.matrice = None

    def saisir_ordre_matrice(self):
        """Demande à l'utilisateur de saisir l'ordre de la matrice (doit être supérieur à 4)."""
        while True:
            try:
                ordre = int(input("Entrez l'ordre de la matrice (entier > 4) : "))
                if ordre > 4:
                    return ordre
                else:
                    print("Erreur : L'ordre doit être supérieur à 4.")
            except ValueError:
                print("Erreur : Veuillez entrer un entier valide.")

    def choisir_position(self):
        """Affiche le menu des positions et permet de choisir une position."""
        print("\nChoisissez la position à colorier :")
        for code, description in self.POSITIONS.items():
            print(f"{code} : {description}")
        while True:
            choix = input("Entrez le code de la position : ").strip().upper()
            if choix in self.POSITIONS:
                return choix
            else:
                print("Erreur : Position invalide, veuillez choisir une option valide.")

    def choisir_couleur(self):
        """Affiche le menu des couleurs et permet de choisir une couleur."""
        print("\nChoisissez une couleur :")
        for couleur in self.COULEURS.keys():
            print(couleur)
        while True:
            choix = input("Entrez le nom de la couleur : ").strip().capitalize()
            if choix in self.COULEURS:
                return self.COULEURS[choix]
            else:
                print("Erreur : Couleur invalide, veuillez choisir une option valide.")

    def lancer(self):
        """Lance le programme, gère la saisie et affiche la matrice colorée."""
        ordre = self.saisir_ordre_matrice()
        self.matrice = Matrice(ordre)

        while True:
            position = self.choisir_position()
            couleur = self.choisir_couleur()
            self.matrice.colorier_position(position, couleur)

            self.matrice.afficher()

            continuer = input("Voulez-vous ajouter une autre couleur ? (O/N) : ").strip().lower()
            if continuer != 'o':
                break


# Lancer l'application
app = Application()
app.lancer()
