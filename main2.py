import re
from tabulate import tabulate

# Classe représentant un employé
class Employe:
    def __init__(self, matricule, nom, prenom, departement, salaire, experience, evaluation):
        self.matricule = matricule  # Identifiant unique de l'employé
        self.nom = nom  # Nom de l'employé
        self.prenom = prenom  # Prénom de l'employé
        self.departement = departement  # Département de l'employé
        self.salaire = salaire  # Salaire de l'employé
        self.experience = experience  # Années d'expérience de l'employé
        self.evaluation = evaluation  # Évaluation annuelle de l'employé
        self.indice_performance = self.calculer_indice_performance()  # Calcul de l'indice de performance

    # Méthode pour calculer l'indice de performance
    def calculer_indice_performance(self):
        return ((self.experience * 2) + self.evaluation) / 3

    # Méthode pour modifier les informations d'un employé
    def modifier(self, salaire=None, experience=None, evaluation=None):
        if salaire is not None:
            self.salaire = salaire
        if experience is not None:
            self.experience = experience
        if evaluation is not None:
            self.evaluation = evaluation
        self.indice_performance = self.calculer_indice_performance()

# Classe pour gérer les employés
class GestionEmployes:
    def __init__(self):
        self.employes = []  # Liste des employés

    # Méthode pour ajouter un employé à la liste
    def ajouter_employe(self, employe):
        if any(emp.matricule == employe.matricule for emp in self.employes):
            print("Matricule déjà existant !")
        else:
            self.employes.append(employe)
            print("Employé ajouté avec succès !")

    # Méthode pour afficher tous les employés sous forme de tableau
    def afficher_employes(self):
        if not self.employes:
            print("Aucun employé enregistré.")
            return
        data = [[emp.matricule, emp.nom, emp.prenom, emp.departement, emp.salaire, emp.experience, emp.evaluation, emp.indice_performance] for emp in self.employes]
        print(tabulate(data, headers=["Matricule", "Nom", "Prénom", "Département", "Salaire", "Expérience", "Évaluation", "Indice"], tablefmt="grid"))

    # Méthode pour trier les employés par indice de performance
    def trier_par_indice(self):
        self.employes.sort(key=lambda emp: emp.indice_performance, reverse=True)
        self.afficher_employes()

    # Méthode pour rechercher un employé par critère donné
    def rechercher_employe(self, critere, valeur):
        resultats = [emp for emp in self.employes if getattr(emp, critere, "").lower() == valeur.lower()]
        if resultats:
            for emp in resultats:
                print(vars(emp))
        else:
            print("Aucun employé trouvé.")

    # Méthode pour modifier les informations d'un employé
    def modifier_employe(self, matricule, salaire=None, experience=None, evaluation=None):
        for emp in self.employes:
            if emp.matricule == matricule:
                emp.modifier(salaire, experience, evaluation)
                print("Employé modifié avec succès !")
                return
        print("Employé non trouvé.")

# Vérification du format du matricule
def valider_matricule(matricule):
    return bool(re.match(r"^EMP-\d{3}$", matricule))

# Fonction pour obtenir une saisie valide de l'utilisateur
def obtenir_saisie(message, type_attendu=float, validation=None):
    while True:
        try:
            valeur = input(message)
            if type_attendu == float:
                valeur = float(valeur)
                if validation and not validation(valeur):
                    raise ValueError("Valeur invalide.")
            elif type_attendu == int:
                valeur = int(valeur)
            return valeur
        except ValueError:
            print("Entrée invalide, veuillez réessayer.")

# Création de l'objet de gestion des employés
gestion = GestionEmployes()

# Boucle principale du menu utilisateur
while True:
    print("\nMENU PRINCIPAL")
    print("1. Ajouter un employé")
    print("2. Afficher tous les employés")
    print("3. Trier et afficher par Indice de Performance")
    print("4. Rechercher un employé")
    print("5. Modifier les informations d’un employé")
    print("6. Quitter")
    choix = input("Votre choix : ")

    if choix == "1":
        matricule = input("Matricule (ex: EMP-001) : ")
        while not valider_matricule(matricule):
            print("Format matricule invalide !")
            matricule = input("Matricule (ex: EMP-001) : ")
        nom = input("Nom : ")
        prenom = input("Prénom : ")
        departement = input("Département : ")
        salaire = obtenir_saisie("Salaire : ")
        experience = obtenir_saisie("Expérience (années) : ", int)
        evaluation = obtenir_saisie("Évaluation annuelle (0-20) : ", float, lambda x: 0 <= x <= 20)
        gestion.ajouter_employe(Employe(matricule, nom, prenom, departement, salaire, experience, evaluation))

    elif choix == "2":
        gestion.afficher_employes()

    elif choix == "3":
        gestion.trier_par_indice()

    elif choix == "4":
        critere = input("Rechercher par (matricule, nom, prenom, departement) : ")
        valeur = input("Valeur à rechercher : ")
        gestion.rechercher_employe(critere, valeur)

    elif choix == "5":
        matricule = input("Matricule de l’employé à modifier : ")
        salaire = obtenir_saisie("Nouveau salaire (laisser vide si inchangé) : ", float) if input("Modifier salaire ? (o/n) : ") == "o" else None
        experience = obtenir_saisie("Nouvelle expérience (laisser vide si inchangé) : ", int) if input("Modifier expérience ? (o/n) : ") == "o" else None
        evaluation = obtenir_saisie("Nouvelle évaluation (0-20, laisser vide si inchangé) : ", float, lambda x: 0 <= x <= 20) if input("Modifier évaluation ? (o/n) : ") == "o" else None
        gestion.modifier_employe(matricule, salaire, experience, evaluation)

    elif choix == "6":
        print("Au revoir !")
        break

    else:
        print("Choix invalide, veuillez réessayer.")
