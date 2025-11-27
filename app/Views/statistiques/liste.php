<?php if (!isset($_SESSION['user'])) { header('Location: index.php?page=login'); exit; } 
 ?>
 
<!DOCTYPE html>
<html lang="fr">
  
<head>
  <meta charset="UTF-8">
  <title>Statistiques</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      background: #f8f9fa;
    }
    .card {
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      margin-bottom: 30px;
    }
    .card-header {
      background: linear-gradient(to right, #0d6efd, #198754);
      color: white;
      font-weight: bold;
    }
    .section-title {
      margin-top: 40px;
      margin-bottom: 20px;
      border-bottom: 2px solid #dee2e6;
      padding-bottom: 10px;
    }
  </style>
</head>
<body class="container py-5">

<h2 class="mb-4">📊 Statistiques du <strong><?= date('d/m/Y', strtotime($data['date'])) ?></strong></h2>

<!-- 📅 Filtre par date -->
<form method="GET" class="row g-3 mb-4 align-items-center">
  <input type="hidden" name="page" value="statistiques">
  <div class="col-auto">
    <label for="date" class="form-label mb-0">Choisir une date :</label>
  </div>
  <div class="col-auto">
    <input type="date" id="date" name="date" value="<?= $_GET['date'] ?? date('Y-m-d') ?>" class="form-control">
  </div>
  <div class="col-auto">
    <button class="btn btn-primary">Filtrer</button>
  </div>
</form>

<!-- Résumés -->
<div class="row">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">🚍 Nombre total de trajets</div>
      <div class="card-body text-center fs-4"><?= $data['nb_trajets'] ?></div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">🛑 Bus en panne</div>
      <div class="card-body text-center fs-4"><?= $data['bus_en_panne'] ?></div>
    </div>
  </div>
</div>

<!-- Tickets par trajet + camembert -->
<div class="row">
  <div class="col-md-6">
    <h4 class="section-title">🎟️ Tickets par Trajet</h4>
    <div class="card">
      <div class="card-body">
        <table class="table table-sm table-bordered">
          <thead class="table-light"><tr><th>ID Trajet</th><th>Ligne</th><th>Tickets vendus</th></tr></thead>
          <tbody>
            <?php foreach ($data['tickets_par_trajet'] as $item): ?>
              <tr>
                <td><?= $item['id'] ?></td>
                <td><?= $item['ligne'] ?></td>
                <td><?= $item['nb_tickets'] ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <h4 class="section-title">🧁 Camembert - Tickets</h4>
    <div class="card p-3">
      <canvas id="pieChart" height="250"></canvas>
    </div>
  </div>
</div>

<!-- Montant par ligne -->
<h4 class="section-title">💰 Montant total par Ligne</h4>
<div class="row">
  <div class="col-md-6">
    <div class="card">
      <div class="card-body">
        <table class="table table-sm table-bordered">
          <thead class="table-light"><tr><th>Ligne</th><th>Montant</th></tr></thead>
          <tbody>
            <?php foreach ($data['total_par_ligne'] as $item): ?>
              <tr>
                <td><?= $item['numero'] ?></td>
                <td><?= $item['total'] ?> FCFA</td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card p-3">
      <canvas id="montantLigneChart" height="250"></canvas>
    </div>
  </div>
</div>

<!-- Montant par bus -->
<h4 class="section-title">🚌 Montant total par Bus</h4>
<div class="row">
  <div class="col-md-6">
    <div class="card">
      <div class="card-body">
        <table class="table table-sm table-bordered">
          <thead class="table-light"><tr><th>Bus</th><th>Montant</th></tr></thead>
          <tbody>
            <?php foreach ($data['total_par_bus'] as $item): ?>
              <tr>
                <td><?= $item['immatriculation'] ?></td>
                <td><?= $item['total'] ?> FCFA</td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card p-3">
      <canvas id="montantBusChart" height="250"></canvas>
    </div>
  </div>
</div>

<!-- Lignes disponibles -->
<h4 class="section-title">📍 Lignes disponibles aujourd’hui</h4>
<div class="card">
  <div class="card-body">
    <ul class="list-group list-group-flush">
      <?php foreach ($data['lignes_dispo'] as $ligne): ?>
        <li class="list-group-item"><?= $ligne['numero'] ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
</div>

<!-- Bus par ligne -->
<h4 class="section-title">🚍 Bus disponibles par ligne</h4>
<div class="card mb-5">
  <div class="card-body">
    <table class="table table-sm table-bordered">
      <thead class="table-light"><tr><th>Ligne</th><th>Nombre de bus</th></tr></thead>
      <tbody>
        <?php foreach ($data['bus_dispo_par_ligne'] as $item): ?>
          <tr>
            <td><?= $item['numero'] ?></td>
            <td><?= $item['nb_bus'] ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>


<!-- Scripts -->
<script>
const ticketsParTrajet = <?= json_encode($data['tickets_par_trajet']) ?>;
const totalParLigne = <?= json_encode($data['total_par_ligne']) ?>;
const totalParBus = <?= json_encode($data['total_par_bus']) ?>;

// Camembert
new Chart(document.getElementById('pieChart'), {
  type: 'pie',
  data: {
    labels: ticketsParTrajet.map(t => "Trajet " + t.id),
    datasets: [{
      label: 'Tickets',
      data: ticketsParTrajet.map(t => t.nb_tickets),
      backgroundColor: ['#0d6efd', '#198754', '#ffc107', '#dc3545', '#6610f2']
    }]
  },
  options: { responsive: true }
});

// Montant Ligne
new Chart(document.getElementById('montantLigneChart'), {
  type: 'bar',
  data: {
    labels: totalParLigne.map(item => "Ligne " + item.numero),
    datasets: [{
      label: 'Montant (FCFA)',
      data: totalParLigne.map(item => item.total),
      backgroundColor: '#198754'
    }]
  },
  options: { responsive: true, plugins: { legend: { display: false } } }
});

// Montant Bus
new Chart(document.getElementById('montantBusChart'), {
  type: 'bar',
  data: {
    labels: totalParBus.map(item => item.immatriculation),
    datasets: [{
      label: 'Montant (FCFA)',
      data: totalParBus.map(item => item.total),
      backgroundColor: '#dc3545'
    }]
  },
  options: { responsive: true, plugins: { legend: { display: false } } }
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
 