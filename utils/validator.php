<?php
function validateUser($data) {
    $errors = [];
    if (empty($data['nom'])) $errors['nom'] = "Nom requis.";
    if (empty($data['prenom'])) $errors['prenom'] = "Prénom requis.";
    if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = "Email valide requis.";
    if (empty($data['age']) || !is_numeric($data['age'])) $errors['age'] = "Âge requis.";
    if (empty($data['telephone'])) $errors['telephone'] = "Téléphone requis.";
    if (empty($data['genre'])) $errors['genre'] = "Genre requis.";
    return $errors;
}
