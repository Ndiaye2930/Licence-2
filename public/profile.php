<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/../vendor/autoload.php';

require_once __DIR__ . '/../app/Models/User.php';
use App\Models\User;

$userModel = new User();
$errors = [];
$success = null;

$userId = $_SESSION['user']['id'];
// Récupère les données actuelles en BDD pour affichage dans le formulaire
$currentUser = $userModel->findById($userId);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    // Validation simple
    if (!$nom) $errors[] = "Le nom est obligatoire.";
    if (!$prenom) $errors[] = "Le prénom est obligatoire.";
    if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email invalide.";
    if ($password && strlen($password) < 6) $errors[] = "Le mot de passe doit faire au moins 6 caractères.";
    if ($password && $password !== $password_confirm) $errors[] = "Les mots de passe ne correspondent pas.";

    // Gestion upload photo
    $photoPath = $currentUser['photo'] ?? null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $tmpName = $_FILES['photo']['tmp_name'];
        $filename = basename($_FILES['photo']['name']);
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($ext, $allowed)) {
            $errors[] = "Format de photo non supporté (jpg, jpeg, png, gif).";
        } else {
            $uploadDir = __DIR__ . '/uploads/photos/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $newFilename = uniqid() . '.' . $ext;
            $targetFile = $uploadDir . $newFilename;
            if (move_uploaded_file($tmpName, $targetFile)) {
                $photoPath = 'uploads/photos/' . $newFilename;
            } else {
                $errors[] = "Erreur lors de l'upload de la photo.";
            }
        }
    }

    // Si aucune erreur, mise à jour
    if (empty($errors)) {
        $updateData = [
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'photo' => $photoPath,
        ];
        // Si mot de passe rempli, on l'ajoute en hashé
        if ($password) {
            $updateData['password'] = $password;
        }

        $updated = $userModel->update($userId, $updateData);

        if ($updated) {
            // Met à jour la session avec les nouvelles données
            $_SESSION['user']['nom'] = $nom;
            $_SESSION['user']['prenom'] = $prenom;
            $_SESSION['user']['email'] = $email;
            $_SESSION['user']['photo'] = $photoPath;
            $success = "Profil mis à jour avec succès.";
            // Recharge les données utilisateur
            $currentUser = $userModel->findById($userId);
            header('Location: dashboard.php');
    exit;

        } else {
            $errors[] = "Une erreur est survenue lors de la mise à jour.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Modifier Profil</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background: #f4f7fa;
      font-family: 'Segoe UI', sans-serif;
    }

    .card-profile {
      background: #ffffff;
      padding: 30px;
      border-radius: 16px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.06);
    }

    .profile-img {
      width: 120px;
      height: 120px;
      object-fit: cover;
      border-radius: 50%;
      border: 3px solid #0d6efd;
    }

    .form-label {
      font-weight: 500;
    }

    .btn-primary {
      font-weight: bold;
      padding: 12px;
      border-radius: 8px;
    }

    .text-muted small {
      font-size: 0.85rem;
    }
  </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
  <div class="col-md-8">
    <div class="card-profile">

      <h3 class="text-center mb-4"><i class="fas fa-user-edit me-2 text-primary"></i>Modifier mon profil</h3>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
          <ul class="mb-0">
            <?php foreach ($errors as $err): ?>
              <li><?= htmlspecialchars($err) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
      <?php endif; ?>

      <form method="POST" enctype="multipart/form-data" novalidate>
        <div class="text-center mb-3">
          <?php if (!empty($currentUser['photo'])): ?>
            <img src="/gestion-bus-poo/public/<?= htmlspecialchars($currentUser['photo']) ?>" alt="Photo Profil" class="profile-img mb-2">
          <?php else: ?>
            <i class="fas fa-user-circle fa-7x text-secondary mb-2"></i>
          <?php endif; ?>
          <div>
            <label for="photo" class="form-label">Changer la photo</label>
            <input type="file" name="photo" id="photo" class="form-control" accept="image/*" />
          </div>
        </div>

        <div class="row mb-3">
          <div class="col-md-6">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" name="nom" id="nom" class="form-control" required value="<?= htmlspecialchars($currentUser['nom'] ?? '') ?>" />
          </div>
          <div class="col-md-6">
            <label for="prenom" class="form-label">Prénom</label>
            <input type="text" name="prenom" id="prenom" class="form-control" required value="<?= htmlspecialchars($currentUser['prenom'] ?? '') ?>" />
          </div>
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" name="email" id="email" class="form-control" required value="<?= htmlspecialchars($currentUser['email'] ?? '') ?>" />
        </div>

        <hr class="my-4">

        <div class="mb-3">
          <label for="password" class="form-label">Nouveau mot de passe <small class="text-muted">(laisser vide pour ne pas changer)</small></label>
          <input type="password" name="password" id="password" class="form-control" />
        </div>

        <div class="mb-4">
          <label for="password_confirm" class="form-label">Confirmer le mot de passe</label>
          <input type="password" name="password_confirm" id="password_confirm" class="form-control" />
        </div>

        <button type="submit" class="btn btn-primary w-100">💾 Enregistrer les modifications</button>
      </form>
    </div>
  </div>
</div>

</body>
</html>
