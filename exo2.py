import re

class Phrase:
    """Classe représentant une phrase avec validation et correction d'espaces."""

    def __init__(self, texte):
        self.texte = texte

    def est_valide(self):
        """Vérifie si la phrase respecte les règles de gestion."""
        if not self.texte:
            return False
        if not self.texte[0].isupper():
            return False
        if self.texte[-1] not in {'.', '?', '!'}:
            return False
        if len(self.texte) < 25:
            return False
        # Vérifier l'absence de caractères spéciaux (sauf espaces et ponctuation)
        if re.search(r'[^a-zA-Z0-9\s.,?!]', self.texte):
            return False
        return True

    def corriger_espaces(self):
        """Corrige les espaces inutiles dans la phrase."""
        self.texte = re.sub(r'\s+', ' ', self.texte)  # Remplace les espaces multiples par un seul espace
        self.texte = re.sub(r'\s([.,?!])', r'\1', self.texte)  # Supprime les espaces avant la ponctuation
        self.texte = self.texte.strip()  # Supprime les espaces en début et fin


class GestionnairePhrases:
    """Classe pour gérer la saisie, la validation et la correction des phrases."""

    def __init__(self):
        self.phrases = []

    def saisir_phrases(self):
        """Permet à l'utilisateur de saisir plusieurs phrases et applique les corrections nécessaires."""
        while True:
            texte = input("Veuillez saisir une chaîne de phrases (séparées par des points) : ")
            if not texte:
                print("Erreur : La chaîne de saisie est obligatoire.")
                continue

            # Séparer les phrases en fonction des points, points d'interrogation ou points d'exclamation
            phrases_separees = re.split(r'(?<=[.!?])\s+', texte)

            phrases_corrigees = []
            for texte_phrase in phrases_separees:
                phrase = Phrase(texte_phrase)
                if not phrase.est_valide():
                    print(f"Erreur : La phrase '{texte_phrase}' ne respecte pas les règles de gestion.")
                    break
                phrase.corriger_espaces()
                phrases_corrigees.append(phrase.texte)
            else:
                # Si toutes les phrases sont valides, afficher les phrases corrigées
                print("\nPhrases corrigées :")
                for phrase in phrases_corrigees:
                    print(phrase)
                break


# Exécution du programme
gestionnaire = GestionnairePhrases()
gestionnaire.saisir_phrases()
