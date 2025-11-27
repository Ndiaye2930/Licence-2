<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../app/Views/layout/sidebar.php';

// Fonction simple pour afficher le rôle en texte et avec badge
function getRoleBadge($roleId) {
    $roles = [
        1 => ['Admin', 'danger'],
        2 => ['Responsable de Parc', 'primary'],
        3 => ['Responsable de Trajet', 'success'],
        4 => ['Client', 'warning'],
    ];
    return isset($roles[$roleId])
        ? '<span class="badge bg-' . $roles[$roleId][1] . '">' . $roles[$roleId][0] . '</span>'
        : '<span class="badge bg-secondary">Inconnu</span>';
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Tableau de bord</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <style>
    body {
      background-color: #f1f4f8;
    }

    .main-content {
      margin-left: 250px;
      padding: 30px;
    }

    .welcome-card {
      background-color: #ffffff;
      border-left: 5px solid #0d6efd;
      box-shadow: 0 4px 8px rgba(0,0,0,0.05);
      padding: 25px;
      border-radius: 10px;
    }

    .profile-img {
      width: 120px;
      height: 120px;
      object-fit: cover;
      border-radius: 50%;
      border: 3px solid #0d6efd;
    }

    .info-box {
      background-color: #fff;
      border: 1px solid #dee2e6;
      border-radius: 8px;
      padding: 20px;
      margin-top: 20px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    }
  </style>
</head>
<body>

<div class="main-content">
  <div class="container">
    <div class="welcome-card mb-4 d-flex justify-content-between align-items-center">
      <div>
        <h3><i class="fas fa-user-circle me-2 text-primary"></i>Bienvenue, <?= htmlspecialchars($_SESSION['user']['prenom']) ?> !</h3>
        <p class="mb-0">Vous êtes connecté(e) en tant que <?= getRoleBadge($_SESSION['user']['role_id']) ?>.</p>
      </div>
      <div>
        <?php if (!empty($_SESSION['user']['photo'])): ?>
          <img src="/gestion-bus-poo/public/<?= htmlspecialchars($_SESSION['user']['photo']) ?>" class="profile-img" alt="Photo">
        <?php else: ?>
          <i class="fas fa-user-circle fa-5x text-secondary"></i>
        <?php endif; ?>
      </div>
    </div>

    <div class="row">
      <div class="col-md-6 info-box">
        <h5 class="mb-3"><i class="fas fa-id-card me-2 text-success"></i>Informations personnelles</h5>
        <p><strong>Nom :</strong> <?= htmlspecialchars($_SESSION['user']['nom']) ?></p>
        <p><strong>Prénom :</strong> <?= htmlspecialchars($_SESSION['user']['prenom']) ?></p>
        <p><strong>Email :</strong> <?= htmlspecialchars($_SESSION['user']['email']) ?></p>
      </div>

      <div class="col-md-6 info-box">
        <h5 class="mb-3"><i class="fas fa-cog me-2 text-info"></i>Raccourcis</h5>
        <ul class="list-unstyled">
          <li><a href="?page=statistiques" class="text-decoration-none"><i class="fas fa-chart-bar me-2 text-primary"></i>Statistiques</a></li>
          <li><a href="profile.php" class="text-decoration-none"><i class="fas fa-user-gear me-2 text-secondary"></i>Modifier le profil</a></li>
          <li><a href="logout.php" class="text-decoration-none"><i class="fas fa-sign-out-alt me-2 text-danger"></i>Déconnexion</a></li>
        </ul>
      </div>
    </div>
  </div>
</div>

</body>
</html>
