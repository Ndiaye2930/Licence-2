def valider_numero(numero):
    """
    Vérifie si un numéro est valide selon les règles de gestion :
    - Commence par 77, 78, 76, 70 ou 75. 
    - Contient exactement 9 chiffres.
    - Peut contenir des espaces.
    """
    # Supprimer les espaces
    numero = numero.replace(" ", "")
    
    # Vérifier la longueur et les préfixes valides
    if len(numero) == 9 and numero[:2] in {"77", "78", "76", "70", "75"}:
        return True
    return False

def separer_numeros(numeros):
    """
    Sépare les numéros valides et invalides.
    Compte également le nombre de numéros valides par opérateur.
    """
    valides = []
    invalides = []
    operateurs = {"77": 0, "78": 0, "76": 0, "70": 0, "75": 0}

    for numero in numeros:
        if valider_numero(numero):
            valides.append(numero)
            prefixe = numero.replace(" ", "")[:2]  # Extraire le préfixe sans espaces
            operateurs[prefixe] += 1
        else:
            invalides.append(numero)

    return valides, invalides, operateurs

def saisir_numeros():
    """
    Permet à l'utilisateur de saisir une chaîne de numéros.
    Affiche les numéros valides à gauche et les invalides à droite.
    Affiche également le nombre de numéros par opérateur.
    """
    while True:
        saisie = input("Veuillez saisir une chaîne de numéros (séparés par des espaces) : ")
        if not saisie:
            print("Erreur : La chaîne de saisie est obligatoire.")
            continue

        # Séparer les numéros en fonction des espaces
        numeros = saisie.split()

        # Séparer les numéros valides et invalides
        valides, invalides, operateurs = separer_numeros(numeros)

        # Afficher les résultats
        print("\nNuméros valides (à gauche) et invalides (à droite) :")
        for valide, invalide in zip(valides, invalides + [""] * (len(valides) - len(invalides))):
            print(f"{valide.ljust(15)} {invalide}")

        print("\nNombre de numéros valides par opérateur :")
        for prefixe, count in operateurs.items():
            print(f"{prefixe} : {count}")

        break

# Programme principal
if __name__ == "__main__":
    saisir_numeros()