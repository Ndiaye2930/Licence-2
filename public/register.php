<?php
// Avant le HTML, récupère les rôles pour le select
require_once __DIR__ . '../../app/Models/Role.php';
require_once __DIR__ . '../../app/Core/Validator.php';
require_once __DIR__ . '/../vendor/autoload.php';

use App\Models\Role;

$roleModel = new Role();
$roles = $roleModel->all(); // méthode à créer dans Role pour récupérer tous les rôles
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Inscription</title>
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
    .register-container {
      background: white;
      padding: 35px 40px;
      border-radius: 12px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
      width: 100%;
      max-width: 500px;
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
    input[type="file"] {
      padding: 3px 10px;
    }
    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(20px);}
      to {opacity: 1; transform: translateY(0);}
    }
  </style>
</head>
<body>
  <div class="register-container">
    <h2>Créer un compte</h2>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger">
        <ul>
          <?php foreach ($errors as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="POST" action="index.php?page=register" enctype="multipart/form-data" novalidate>
      <div class="mb-3">
        <label for="nom" class="form-label">Nom</label>
        <input type="text" name="nom" id="nom" class="form-control" required value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>" placeholder="Votre nom" />
      </div>

      <div class="mb-3">
        <label for="prenom" class="form-label">Prénom</label>
        <input type="text" name="prenom" id="prenom" class="form-control" required value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>" placeholder="Votre prénom" />
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" name="email" id="email" class="form-control" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" placeholder="exemple@domaine.com" />
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Mot de passe</label>
        <input type="password" name="password" id="password" class="form-control" required placeholder="Votre mot de passe" />
      </div>

      <div class="mb-3">
        <label for="password_confirm" class="form-label">Confirmer le mot de passe</label>
        <input type="password" name="password_confirm" id="password_confirm" class="form-control" required placeholder="Confirmez le mot de passe" />
      </div>

      <div class="mb-3">
        <label for="photo" class="form-label">Photo de profil</label>
        <input type="file" name="photo" id="photo" class="form-control" accept="image/*" />
      </div>

      <div class="mb-4">
        <label for="role_id" class="form-label">Rôle</label>
        <select name="role_id" id="role_id" class="form-select" required>
          <option value="">-- Sélectionner un rôle --</option>
          <?php foreach ($roles as $role): ?>
            <option value="<?= $role['id'] ?>" <?= (isset($_POST['role_id']) && $_POST['role_id'] == $role['id']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($role['libelle']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <button type="submit" class="btn btn-primary w-100">S'inscrire</button>

      <p class="mt-3 text-center">
        Déjà un compte ? <a href="login.php">Connectez-vous</a>
      </p>
    </form>
  </div>
</body>
</html>
