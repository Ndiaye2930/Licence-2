<?php
session_start();
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/Models/User.php';

use App\Models\User;

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email invalide";
    if (!$password) $errors[] = "Mot de passe obligatoire";

    if (empty($errors)) {
        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            // ✅ Connexion réussie : on stocke toutes les données y compris la photo
            unset($user['password']); // Sécurité : on ne stocke pas le mot de passe en session
            $_SESSION['user'] = $user;

       if ($user['role_id'] == 4) {
    header('Location: client.php?page=dashboard_client');
} else {
    header('Location: dashboard.php');
}
exit;


        } else {
            $errors[] = "Email ou mot de passe incorrect";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Connexion</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background: linear-gradient(135deg, #0d6efd 0%, #198754 100%);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      padding: 20px;
    }
    .login-container {
      background: white;
      padding: 30px 35px;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
      width: 100%;
      max-width: 400px;
      animation: fadeIn 0.8s ease forwards;
    }
    h2 {
      color: #198754;
      text-align: center;
      margin-bottom: 30px;
      font-weight: 700;
      letter-spacing: 1px;
    }
    .btn-primary {
      background-color: #198754;
      border-color: #198754;
      font-weight: 600;
      letter-spacing: 0.5px;
      transition: background-color 0.3s ease;
    }
    .btn-primary:hover {
      background-color: #146c43;
      border-color: #146c43;
    }
    .form-label {
      font-weight: 600;
      color: #444;
    }
    .alert-danger ul {
      margin-bottom: 0;
      padding-left: 20px;
    }
    p.text-center {
      font-size: 0.9rem;
      color: #666;
    }
    p.text-center a {
      color: #198754;
      text-decoration: none;
      font-weight: 600;
      transition: color 0.3s ease;
    }
    p.text-center a:hover {
      color: #0f5132;
      text-decoration: underline;
    }
    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(20px);}
      to {opacity: 1; transform: translateY(0);}
    }
  </style>
</head>
<body>
  <div class="login-container">
    <h2>Se connecter</h2>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger">
        <ul>
          <?php foreach ($errors as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['success'])): ?>
      <div class="alert alert-success">
        <?= htmlspecialchars($_SESSION['success']) ?>
      </div>
      <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <form method="POST" action="login.php" novalidate>
      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input 
          type="email" 
          name="email" 
          id="email" 
          class="form-control" 
          required 
          value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" 
          placeholder="exemple@domaine.com"
        />
      </div>

      <div class="mb-4">
        <label for="password" class="form-label">Mot de passe</label>
        <input 
          type="password" 
          name="password" 
          id="password" 
          class="form-control" 
          required 
          placeholder="Votre mot de passe"
        />
      </div>

      <button type="submit" class="btn btn-primary w-100">Se connecter</button>

      <p class="mt-3 text-center">
        Pas de compte ? <a href="register.php">Inscrivez-vous</a>
      </p>
    </form>
  </div>
</body>
</html>
