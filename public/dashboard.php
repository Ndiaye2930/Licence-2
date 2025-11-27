<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/Models/Statistique.php';
require_once __DIR__ . '/../app/Models/Station.php';
require_once __DIR__ . '/../app/Views/layout/sidebar.php';

use App\Models\Statistique;
use App\Models\Station;

$statModel = new Statistique();
$date = date('Y-m-d');
$data = [
    'nb_trajets' => $statModel->getNombreTrajets($date),
    'bus_en_panne' => $statModel->getBusEnPanne()
];
$stationModel = new Station();
$stations = $stationModel->paginate(0, 100);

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
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f8f9fa;
    }

    .main-content {
      margin-left: 250px;
      padding: 40px 30px;
    }

    .welcome-card {
      background: #ffffff;
      border-radius: 12px;
      padding: 30px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.06);
      margin-bottom: 30px;
    }

    .welcome-card h3 {
      font-weight: 600;
    }

    .profile-img {
      width: 110px;
      height: 110px;
      border-radius: 50%;
      object-fit: cover;
      border: 3px solid #0d6efd;
    }

    .stat-card {
      border-radius: 12px;
      padding: 25px;
      background: #ffffff;
      box-shadow: 0 4px 10px rgba(0,0,0,0.06);
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .stat-icon {
      font-size: 2.2rem;
      color: #0d6efd;
    }

    .add-bus-card {
      background: linear-gradient(135deg, #198754, #157347);
      color: white;
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.07);
      text-align: center;
    }

    .info-box {
      background: white;
      border-radius: 12px;
      padding: 25px;
      margin-top: 30px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }

    #map {
      height: 400px;
      border-radius: 12px;
      margin-top: 25px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    a.text-decoration-none:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<div class="main-content">
  <div class="container">
    <!-- Bienvenue -->
    <div class="welcome-card d-flex justify-content-between align-items-center">
      <div>
        <h3><i class="fas fa-user-circle me-2 text-primary"></i>Bienvenue, <?= htmlspecialchars($_SESSION['user']['prenom']) ?> !</h3>
        <p class="text-muted mb-0">Connecté en tant que <?= getRoleBadge($_SESSION['user']['role_id']) ?></p>
      </div>
      <div>
        <?php if (!empty($_SESSION['user']['photo'])): ?>
          <img src="/gestion-bus-poo/public/<?= htmlspecialchars($_SESSION['user']['photo']) ?>" class="profile-img" alt="Photo">
        <?php else: ?>
          <i class="fas fa-user-circle fa-5x text-secondary"></i>
        <?php endif; ?>
      </div>
    </div>

    <!-- Statistiques -->
    <div class="row g-4">
      <div class="col-md-4">
        <div class="stat-card">
          <div>
            <h6 class="text-muted">Trajets du jour</h6>
            <h3><?= $data['nb_trajets'] ?></h3>
          </div>
          <div><i class="fas fa-route stat-icon"></i></div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="stat-card">
          <div>
            <h6 class="text-muted">Bus en panne</h6>
            <h3><?= $data['bus_en_panne'] ?></h3>
          </div>
          <div><i class="fas fa-tools text-danger stat-icon"></i></div>
        </div>
      </div>

      <?php if (in_array($_SESSION['user']['role_id'], [1, 2])): ?>
      <div class="col-md-4">
        <div class="add-bus-card">
          <h6 class="mb-3"><i class="fas fa-plus-circle me-2"></i>Ajouter un bus</h6>
          <a href="index.php?page=bus" class="btn btn-light text-success fw-bold">Ajouter</a>
        </div>
      </div>
      <?php endif; ?>
    </div>

    <!-- Carte des stations -->
    <h5 class="mt-5"><i class="fas fa-map-marker-alt text-success me-2"></i>Carte des stations</h5>
    <div id="map"></div>

    <!-- Infos perso + raccourcis -->
    <div class="row">
      <div class="col-md-6">
        <div class="info-box">
          <h6 class="mb-3"><i class="fas fa-id-badge me-2 text-primary"></i>Informations personnelles</h6>
          <p><strong>Nom :</strong> <?= htmlspecialchars($_SESSION['user']['nom']) ?></p>
          <p><strong>Prénom :</strong> <?= htmlspecialchars($_SESSION['user']['prenom']) ?></p>
          <p><strong>Email :</strong> <?= htmlspecialchars($_SESSION['user']['email']) ?></p>
        </div>
      </div>

      <div class="col-md-6">
        <div class="info-box">
          <h6 class="mb-3"><i class="fas fa-cog me-2 text-info"></i>Raccourcis</h6>
          <ul class="list-unstyled">
            <li><a href="?page=statistiques" class="text-decoration-none text-dark"><i class="fas fa-chart-bar me-2 text-primary"></i>Statistiques</a></li>
            <li><a href="profile.php" class="text-decoration-none text-dark"><i class="fas fa-user-gear me-2 text-secondary"></i>Modifier le profil</a></li>
            <li><a href="logout.php" class="text-decoration-none text-danger"><i class="fas fa-sign-out-alt me-2"></i>Déconnexion</a></li>
          </ul>
        </div>
      </div>
    </div>

  </div>
</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
  const map = L.map('map').setView([14.6928, -17.4467], 12); // Dakar
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors'
  }).addTo(map);

  const stations = <?= json_encode($stations) ?>;
  stations.forEach(st => {
    if (st.latitude && st.longitude) {
      L.marker([st.latitude, st.longitude])
        .addTo(map)
        .bindPopup(`<strong>${st.nom}</strong><br>${st.adresse}`);
    }
  });
</script>

</body>
</html>
