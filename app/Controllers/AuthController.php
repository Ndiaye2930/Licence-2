<?php
use App\Models\User;

require_once __DIR__ . '/../Models/User.php';

$action = $_GET['action'] ?? 'login';

if ($action === 'login') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user;
            header('Location: index.php?page=bus'); // redirige vers tableau de bord bus par ex
            exit;
        } else {
            $error = "Email ou mot de passe incorrect";
            require __DIR__ . '/../Views/auth/login.php';
        }
    } else {
        require __DIR__ . '/../Views/auth/login.php';
    }
}

if ($action === 'logout') {
    session_destroy();
    header('Location: index.php?page=login');
    exit;
}
