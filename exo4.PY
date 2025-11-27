import os

# Activer le support des couleurs ANSI sur Windows
if os.name == "nt":
    os.system("")

# Définition des codes couleur ANSI
BLEU = "\033[94m"
ROUGE = "\033[91m"
RESET = "\033[0m"

class Matrice:
    def __init__(self, ordre, couleur, position):
        self.ordre = ordre
        self.couleur = couleur
        self.position = position
        self.matrice = [[0] * ordre for _ in range(ordre)]

    def afficher(self):
        """Affiche la matrice avec la couleur sélectionnée."""
        for i in range(self.ordre):
            for j in range(self.ordre):
                if (self.position == "HAUT" and j > i) or (self.position == "BAS" and j < i):
                    print(self.couleur + "■" + RESET, end=" ")
                else:
                    print("■", end=" ")
            print()

def saisir_ordre():
    """Demande à l'utilisateur de saisir un ordre valide (> 5)."""
    while True:
        try:
            ordre = int(input("Entrez l'ordre de la matrice (≥ 5) : "))
            if ordre >= 5:
                return ordre
            print("Erreur : l'ordre doit être supérieur ou égal à 5.")
        except ValueError:
            print("Erreur : Veuillez entrer un entier valide.")

def choisir_couleur():
    """Propose un choix de couleur entre Bleu et Rouge."""
    while True:
        choix = input("Choisissez une couleur (1: Bleu, 2: Rouge) : ")
        if choix == "1":
            return BLEU
        elif choix == "2":
            return ROUGE
        print("Erreur : Choix invalide. Entrez 1 ou 2.")

def choisir_position():
    """Propose un choix de position entre HAUT et BAS."""
    while True:
        choix = input("Choisissez la position (1: HAUT, 2: BAS) : ")
        if choix == "1":
            return "HAUT"
        elif choix == "2":
            return "BAS"
        print("Erreur : Choix invalide. Entrez 1 ou 2.")

# Programme principal
def main():
    ordre = saisir_ordre()
    couleur = choisir_couleur()
    position = choisir_position()
    
    matrice = Matrice(ordre, couleur, position)
    matrice.afficher()

main()
