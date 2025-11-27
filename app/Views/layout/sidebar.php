<?php
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user = $_SESSION['user'];
$role = $user['role_id'];
$baseUrl = '/gestion-bus-poo/public/';
$currentPage = $_GET['page'] ?? '';
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />

<style>
.sidebar {
  width: 250px;
  height: 100vh;
  background-color: #f8f9fa; /* Bootstrap light background */
  color: #212529; /* Bootstrap body text color */
  position: fixed;
  overflow-y: auto;
  padding-top: 1rem;
  box-shadow: 3px 0 8px rgba(0,0,0,0.1);
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  z-index: 1030;
}
.sidebar a {
  color: #495057; /* Bootstrap secondary text */
  text-decoration: none;
  padding: 10px 18px;
  display: flex;
  align-items: center;
  border-radius: 6px;
  transition: background-color 0.25s ease, color 0.25s ease;
  font-weight: 500;
}
.sidebar a:hover,
.sidebar a:focus {
  background-color: #e9ecef; /* Bootstrap hover background */
  color: #0d6efd; /* Bootstrap primary blue */
  text-decoration: none;
  box-shadow: inset 3px 0 0 #0d6efd;
}
.sidebar .nav-link.active,
.sidebar a.active {
  background-color: #0d6efd;
  color: #fff !important;
  font-weight: 700;
  box-shadow: inset 3px 0 0 #0b5ed7;
}
.sidebar .nav-link i,
.sidebar a i {
  margin-right: 12px;
  font-size: 1.2rem;
  min-width: 24px;
  text-align: center;
  color: inherit;
}
.sidebar .user-info {
  text-align: center;
  padding: 0 15px 1.5rem 15px;
  border-bottom: 1px solid #dee2e6; /* Light border */
  margin-bottom: 1rem;
}
.sidebar .user-info img {
  border: 3px solid #0d6efd;
  object-fit: cover;
  border-radius: 50%;
  width: 80px;
  height: 80px;
  margin-bottom: 12px;
  box-shadow: 0 0 8px #0d6efd88;
}
.sidebar .user-info p {
  margin: 0;
  font-weight: 600;
  font-size: 1.1rem;
  color: #212529;
}
.sidebar a.logo {
  font-size: 1.6rem;
  font-weight: 700;
  color: #0d6efd;
  margin-bottom: 1.5rem;
  padding-left: 18px;
  display: flex;
  align-items: center;
  gap: 10px;
}
.sidebar a.logo:hover {
  text-decoration: none;
  color: #0b5ed7;
}
.sidebar a.logo i {
  font-size: 1.8rem;
}
@media (max-width: 768px) {
  .sidebar {
    width: 70px;
    padding-top: 0.5rem;
  }
  .sidebar a,
  .sidebar a.logo {
    justify-content: center;
    padding: 10px 0;
    font-size: 0;
  }
  .sidebar a span,
  .sidebar a.logo span {
    display: none;
  }
  .sidebar .user-info img {
    width: 40px;
    height: 40px;
    margin-bottom: 0;
    border-color: #0d6efd;
  }
  .sidebar .user-info p {
    display: none;
  }
}
</style>

<div class="sidebar d-flex flex-column">
 <?php
  $urlDashboard = 'dashboard.php'; // dashboard général par défaut

  if (isset($_SESSION['user'])) {
      if ($_SESSION['user']['role_id'] == 4) {  // Supposons que 4 = Client
          $urlDashboard = 'client.php?page=dashboard_client'; 
      }
  }
?>

<a href="<?= htmlspecialchars($urlDashboard) ?>" class="logo text-decoration-none">
  <i class="fas fa-bus-alt"></i><span>SAMA BUS</span>
</a>


  <div class="user-info">
    <?php if (!empty($user['photo'])): ?>
      <img src="<?= $baseUrl . htmlspecialchars($user['photo']) ?>" alt="Photo de profil" />
    <?php else: ?>
      <div class="bg-secondary rounded-circle mx-auto mb-2" style="width: 80px; height: 80px;"></div>
    <?php endif; ?>
    <p><?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?></p>
  </div>

  <ul class="nav nav-pills flex-column gap-2 px-2">
    <?php if ($role == 1): ?>
      <li><a href="index.php?page=users" class="nav-link <?= $currentPage === 'users' ? 'active' : '' ?>"><i class="fas fa-users"></i><span>Utilisateurs</span></a></li>
      <li><a href="index.php?page=roles" class="nav-link <?= $currentPage === 'roles' ? 'active' : '' ?>"><i class="fas fa-user-shield"></i><span>Rôles</span></a></li>
      <li><a href="index.php?page=statistiques" class="nav-link <?= $currentPage === 'statistiques' ? 'active' : '' ?>"><i class="fas fa-chart-bar"></i><span>Statistiques</span></a></li>
    <?php elseif ($role == 2): ?>
      <li><a href="index.php?page=bus" class="nav-link <?= $currentPage === 'bus' ? 'active' : '' ?>"><i class="fas fa-bus"></i><span>Bus</span></a></li>
      <li><a href="index.php?page=conducteurs" class="nav-link <?= $currentPage === 'conducteurs' ? 'active' : '' ?>"><i class="fas fa-id-badge"></i><span>Conducteurs</span></a></li>
      <li><a href="index.php?page=statistiques" class="nav-link <?= $currentPage === 'statistiques' ? 'active' : '' ?>"><i class="fas fa-chart-bar"></i><span>Statistiques</span></a></li>
    <?php elseif ($role == 3): ?>
      <li><a href="index.php?page=trajets" class="nav-link <?= $currentPage === 'trajets' ? 'active' : '' ?>"><i class="fas fa-route"></i><span>Trajets</span></a></li>
      <li><a href="index.php?page=stations" class="nav-link <?= $currentPage === 'stations' ? 'active' : '' ?>"><i class="fas fa-building"></i><span>Stations</span></a></li>
      <li><a href="index.php?page=arrets" class="nav-link <?= $currentPage === 'arrets' ? 'active' : '' ?>"><i class="fas fa-sign"></i><span>Arrêts</span></a></li>
      <li><a href="index.php?page=lignes" class="nav-link <?= $currentPage === 'lignes' ? 'active' : '' ?>"><i class="fas fa-ruler-horizontal"></i><span>Lignes</span></a></li>
      <li><a href="index.php?page=ligne_arret" class="nav-link <?= $currentPage === 'ligne_arret' ? 'active' : '' ?>"><i class="fas fa-random"></i><span>Lignes ↔️ Arrêts</span></a></li>
      <li><a href="index.php?page=statistiques" class="nav-link <?= $currentPage === 'statistiques' ? 'active' : '' ?>"><i class="fas fa-chart-bar"></i><span>Statistiques</span></a></li>
    <?php elseif ($role == 4): ?>
      <li><a href="?page=tickets" class="nav-link <?= $currentPage === 'tickets' ? 'active' : '' ?>"><i class="fas fa-ticket-alt"></i><span>Mes Tickets</span></a></li>
          <li class="nav-item">
        <a href="client.php?page=trajets_client" class="nav-link">
            <i class="fas fa-route"></i> <!-- ou autre icône -->
            <span>Trajets disponibles</span>
        </a>
    </li>
      <li><a href="client.php?page=historique" class="nav-link <?= $currentPage === 'historique' ? 'active' : '' ?>"><i class="fas fa-history"></i><span>Historique</span></a></li>
    <?php endif; ?>

    <li><a href="logout.php" class="nav-link text-danger"><i class="fas fa-sign-out-alt"></i><span>Déconnexion</span></a></li>
  </ul>
</div>
