<?php
use App\Models\User;

require_once __DIR__ . '/../Models/User.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if (!$nom) $errors[] = "Nom obligatoire";
    if (!$prenom) $errors[] = "Prénom obligatoire";
    if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email invalide";
    if (strlen($password) < 6) $errors[] = "Mot de passe trop court (min 6 caractères)";
    if ($password !== $password_confirm) $errors[] = "Les mots de passe ne correspondent pas";

    if (empty($errors)) {
        $userModel = new User();
        if ($userModel->findByEmail($email)) {
            $errors[] = "Email déjà utilisé";
        } else {
            // Par défaut rôle client (id=3 par ex)
            $role_id = 3;
            $userModel->create([
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'password' => $password,
                'role_id' => $role_id,
            ]);
            $_SESSION['success'] = "Inscription réussie. Vous pouvez vous connecter.";
            header('Location: index.php?page=login');
            exit;
        }
    }
}

require __DIR__ . '/../Views/auth/register.php';
