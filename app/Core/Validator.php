<?php

namespace App\Core;

class Validator {
    public static function validateRegister($data): array {
        $errors = [];

        if (empty($data['nom'])) $errors[] = "Nom obligatoire";
        if (empty($data['prenom'])) $errors[] = "Prénom obligatoire";
        if (empty($data['email'])) $errors[] = "Email obligatoire";
        elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = "Email invalide";

        if (empty($data['password']) || strlen($data['password']) < 6) $errors[] = "Mot de passe trop court (min 6)";
        if ($data['password'] !== $data['confirm_password']) $errors[] = "Les mots de passe ne correspondent pas";

        if (!isset($data['role_id'])) $errors[] = "Rôle requis";

        return $errors;
    }
}
