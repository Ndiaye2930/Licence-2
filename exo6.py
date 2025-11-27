# Dictionnaire pour encoder les lettres en touches T9
t9_mapping = {
    'A': '2', 'B': '22', 'C': '222',
    'D': '3', 'E': '33', 'F': '333',
    'G': '4', 'H': '44', 'I': '444',
    'J': '5', 'K': '55', 'L': '555',
    'M': '6', 'N': '66', 'O': '666',
    'P': '7', 'Q': '77', 'R': '777', 'S': '7777',
    'T': '8', 'U': '88', 'V': '888',
    'W': '9', 'X': '99', 'Y': '999', 'Z': '9999',
    ' ': '00'
}

# Dictionnaire pour convertir les chiffres en lettres
chiffre_to_lettre = {
    '0': 'A', '1': 'B', '2': 'C', '3': 'D',
    '4': 'E', '5': 'F', '6': 'G', '7': 'H',
    '8': 'I', '9': 'J'
}

def encoder_texte(phrase):
    """Convertit une phrase en code T9 avec gestion des séparateurs."""
    phrase = phrase.upper()  # Convertir en majuscules
    code = ""
    prev_touche = None  # Pour gérer la séparation avec "0"

    for char in phrase:
        if char in t9_mapping:
            touche = t9_mapping[char]
            if prev_touche and prev_touche[0] == touche[0]:  # Séparation si même touche
                code += "0"
            code += touche
            prev_touche = touche
        elif char in chiffre_to_lettre:
            code += chiffre_to_lettre[char]  # Convertir chiffre en lettre
            prev_touche = None  # Réinitialiser le séparateur
        else:
            code += char  # Garder les caractères spéciaux
            prev_touche = None  # Réinitialiser le séparateur

    return code

# Exemple d'utilisation
phrase = input("Entrez une phrase à coder : ")
code_t9 = encoder_texte(phrase)
print("Phrase encodée :", code_t9)
