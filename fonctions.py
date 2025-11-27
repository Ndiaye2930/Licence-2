# fichier fonctions.py

# Fonction pour valider le numéro de téléphone
def valider_telephone(telephone, etudiants):
    """Vérifie si le numéro est unique et respecte le format."""
    return telephone.isdigit() and len(telephone) == 9 and telephone.startswith(('70', '75', '76', '77', '78')) and telephone not in etudiants

# Fonction pour valider une note
def valider_note(note):
    """Vérifie si la note est une décimale entre 0 et 20."""
    try:
        note = float(note)  # Conversion en float
        return 0 <= note <= 20  # Vérification des bornes
    except ValueError:
        return False  # Retourne False si conversion échoue

# Fonction pour calculer la moyenne
def calculer_moyenne(devoir, projet, examen):
    """Calcule la moyenne pondérée des notes."""
    return round((devoir * 0.3) + (projet * 0.3) + (examen * 0.4), 2)  # Pondération et arrondi à 2 décimales

# Fonction pour afficher les étudiants sous forme de tableau
def afficher_etudiants(etudiants):
    """Affiche la liste des étudiants sous forme de tableau."""
    print("\nListe des étudiants :")
    print("+------------+------------+------------+------------+--------+--------+--------+---------+")
    print("| Téléphone  | Nom        | Prénom     | Classe     | Devoir | Projet | Examen | Moyenne |")
    print("+------------+------------+------------+------------+--------+--------+--------+---------+")
    for tel, info in etudiants.items():
        print(f"| {tel:<10} | {info['nom']:<10} | {info['prenom']:<10} | {info['classe']:<10} | {info['devoir']:<6} | {info['projet']:<6} | {info['examen']:<6} | {info['moyenne']:<7} |")
    print("+------------+------------+------------+------------+--------+--------+--------+---------+")

# Fonction pour trier et afficher les étudiants par moyenne décroissante
def trier_etudiants(etudiants):
    """Trie les étudiants par moyenne décroissante et les affiche."""
    etudiants_tries = dict(sorted(etudiants.items(), key=lambda x: x[1]['moyenne'], reverse=True))  # Tri par moyenne décroissante
    afficher_etudiants(etudiants_tries)

# Fonction pour rechercher un étudiant selon un critère
def rechercher_etudiant(etudiants, critere, valeur):
    """Recherche les étudiants selon un critère donné."""
    resultats = {tel: info for tel, info in etudiants.items() if info[critere] == valeur}  # Filtrage des étudiants
    if resultats:
        afficher_etudiants(resultats)  # Affichage si trouvé
    else:
        print("Aucun étudiant trouvé avec ce critère.")  # Message d'erreur

# Fonction pour modifier les notes d'un étudiant
def modifier_notes(etudiants, telephone):
    """Modifie les notes d'un étudiant en fonction du téléphone."""
    if telephone in etudiants:
        while True:
            devoir = input("Nouvelle note de devoir : ")  # Demande la note
            if valider_note(devoir):
                devoir = float(devoir)
                break
        while True:
            projet = input("Nouvelle note de projet : ")  # Demande la note
            if valider_note(projet):
                projet = float(projet)
                break
        while True:
            examen = input("Nouvelle note d'examen : ")  # Demande la note
            if valider_note(examen):
                examen = float(examen)
                break
        etudiants[telephone]['devoir'] = devoir
        etudiants[telephone]['projet'] = projet
        etudiants[telephone]['examen'] = examen
        etudiants[telephone]['moyenne'] = calculer_moyenne(devoir, projet, examen)  # Recalcul de la moyenne
        print("Notes mises à jour avec succès !")
    else:
        print("Numéro de téléphone introuvable !")  # Message d'erreur
