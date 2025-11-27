# fichier main.py

from fonctions import *

# Dictionnaire pour stocker les étudiants
etudiants = {}

def ajouter_etudiant():
    """Permet d'ajouter un nouvel étudiant en validant les données."""
    while True:
        telephone = input("Numéro de téléphone : ")
        if valider_telephone(telephone, etudiants):
            break
        print("Numéro invalide ou déjà utilisé !")
    
    nom = input("Nom : ")
    prenom = input("Prénom : ")
    classe = input("Classe : ")
    
    while True:
        devoir = input("Note de devoir : ")
        if valider_note(devoir):
            devoir = float(devoir)
            break
        print("Note invalide !")
    
    while True:
        projet = input("Note de projet : ")
        if valider_note(projet):
            projet = float(projet)
            break
        print("Note invalide !")
    
    while True:
        examen = input("Note d'examen : ")
        if valider_note(examen):
            examen = float(examen)
            break
        print("Note invalide !")
    
    moyenne = calculer_moyenne(devoir, projet, examen)
    etudiants[telephone] = {'nom': nom, 'prenom': prenom, 'classe': classe, 'devoir': devoir, 'projet': projet, 'examen': examen, 'moyenne': moyenne}
    print("Étudiant ajouté avec succès !")

def menu():
    """Affiche le menu et gère les actions de l'utilisateur."""
    while True:
        print("\nMenu :")
        print("1. Ajouter un étudiant")
        print("2. Afficher tout")
        print("3. Trier et afficher (moyenne décroissante)")
        print("4. Rechercher un étudiant")
        print("5. Modifier les notes")
        print("6. Sortir")
        
        choix = input("Choisissez une option : ")
        
        if choix == "1":
            ajouter_etudiant()
        elif choix == "2":
            afficher_etudiants(etudiants)
        elif choix == "3":
            trier_etudiants(etudiants)
        elif choix == "4":
            critere = input("Rechercher par (nom, prenom, classe, telephone) : ")
            if critere in ['nom', 'prenom', 'classe', 'telephone']:
                valeur = input(f"Entrez la valeur pour {critere} : ")
                rechercher_etudiant(etudiants, critere, valeur)
            else:
                print("Critère invalide !")
        elif choix == "5":
            telephone = input("Numéro de téléphone de l'étudiant : ")
            modifier_notes(etudiants, telephone)
        elif choix == "6":
            print("Fin du programme.")
            break
        else:
            print("Choix invalide, veuillez réessayer.")

if __name__ == "__main__":
    menu()
