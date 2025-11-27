<?php if (!isset($_SESSION['user'])) {
    header('Location: index.php?page=login');
    exit;
} ?>

<?php
if (!isset($_SESSION['user'])) {
    header('Location: index.php?page=login');
    exit;
}

// Détection des trajets urgents (dans les 24h)
$trajetsUrgents = array_filter($prochainsTrajets, function ($t) {
    $now = new DateTime();
    $trajetDate = new DateTime($t['date']);
    $interval = $now->diff($trajetDate);
    return $trajetDate > $now && $interval->days === 0;
});
?>

<!-- Styles -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<div class="container py-5">
  <!-- Titre -->
  <h2 class="mb-4 text-primary fw-bold"><i class="bi bi-person-badge-fill"></i> Tableau de bord client</h2>

  <!-- Infos client -->
  <div class="alert alert-light border shadow-sm mb-4">
    <i class="bi bi-person-circle text-primary"></i>
    Connecté en tant que : <strong><?= $_SESSION['user']['prenom'] . ' ' . $_SESSION['user']['nom'] ?></strong>
  </div>

  <!-- Statistiques -->
  <div class="row mb-4 g-4">
    <div class="col-md-6 col-lg-4">
      <div class="card text-white bg-primary shadow h-100">
        <div class="card-body text-center">
          <h5 class="card-title"><i class="bi bi-ticket-perforated"></i> Tickets achetés</h5>
          <p class="display-5"><?= $totalTickets ?></p>
        </div>
      </div>
    </div>
  </div>

  <!-- Bouton réservation rapide -->
  <a href="client.php?page=trajets_client" class="btn btn-outline-primary mb-4">
    <i class="bi bi-plus-circle"></i> Réserver un nouveau trajet
  </a>

  <!-- Bouton téléchargement PDF -->
  <button class="btn btn-primary mb-4" onclick="downloadHistoryPDF()">
    <i class="bi bi-file-earmark-pdf-fill"></i> Télécharger l'historique PDF
  </button>

  <!-- Alerte pour trajets urgents -->
  <?php if (!empty($trajetsUrgents)): ?>
    <div class="alert alert-warning shadow-sm">
      <i class="bi bi-exclamation-triangle-fill"></i> Vous avez des trajets prévus <strong>dans les prochaines 24 heures</strong> ! Pensez à être à l'heure.
    </div>
  <?php endif; ?>

  <!-- Prochains trajets -->
  <h4 class="mt-4 text-primary fw-bold"><i class="bi bi-bus-front"></i> Prochains trajets</h4>

  <?php if (empty($prochainsTrajets)): ?>
    <div class="alert alert-info mt-3 text-center">
      <i class="bi bi-info-circle"></i> Aucun trajet à venir.
    </div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-bordered align-middle mt-3">
        <thead class="table-success text-center">
          <tr>
            <th><i class="bi bi-calendar-event"></i> Date</th>
            <th><i class="bi bi-arrows-angle-contract"></i> Type</th>
            <th><i class="bi bi-signpost-2"></i> Ligne</th>
            <th><i class="bi bi-upc-scan"></i> Ticket</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($prochainsTrajets as $trajet): ?>
            <tr class="text-center">
              <td><?= htmlspecialchars($trajet['date']) ?></td>
              <td>
                <span class="badge bg-<?= $trajet['type'] === 'Aller' ? 'primary' : 'warning' ?>">
                  <?= htmlspecialchars($trajet['type']) ?>
                </span>
              </td>
              <td><strong><?= htmlspecialchars($trajet['ligne_numero']) ?></strong></td>
              <td><code><?= htmlspecialchars($trajet['numero_ticket']) ?></code></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
function downloadHistoryPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    doc.setFontSize(18);
    doc.setTextColor('#198754'); // vert
    doc.text("Historique des trajets - SAMA BUS", 14, 22);
    doc.setDrawColor('#198754');
    doc.setLineWidth(0.8);
    doc.line(14, 25, 196, 25);

    let y = 35;

    function addTrip(trip, status) {
        const badgeColor = status === 'passé' ? '#6c757d' : '#198754';
        doc.setFillColor(badgeColor);
        doc.rect(14, y - 8, 5, 5, 'F');

        doc.setFontSize(12);
        doc.setTextColor('#000');
        doc.text(`${trip.date} | ${trip.type} - Ligne ${trip.ligne_numero}`, 22, y);
        y += 7;
        doc.setFontSize(10);
        doc.setTextColor('#555');
        doc.text(`De ${trip.station_depart} à ${trip.station_arrivee} (Ticket #${trip.numero_ticket})`, 22, y);
        y += 10;

        if (y > 280) {
            doc.addPage();
            y = 20;
        }
    }

    // Trajets passés
    <?php if (!empty($trajetsPasses)): ?>
    doc.setFontSize(14);
    doc.setTextColor('#6c757d');
    doc.text("Trajets Passés", 14, y);
    y += 10;
    <?php foreach ($trajetsPasses as $t): ?>
    addTrip({
        date: "<?= htmlspecialchars($t['date']) ?>",
        type: "<?= htmlspecialchars($t['type']) ?>",
        ligne_numero: "<?= htmlspecialchars($t['ligne_numero']) ?>",
        station_depart: "<?= htmlspecialchars($t['station_depart']) ?>",
        station_arrivee: "<?= htmlspecialchars($t['station_arrivee']) ?>",
        numero_ticket: "<?= htmlspecialchars($t['numero_ticket']) ?>"
    }, 'passé');
    <?php endforeach; ?>
    <?php endif; ?>

    // Prochains trajets
    <?php if (!empty($prochainsTrajets)): ?>
    doc.setFontSize(14);
    doc.setTextColor('#198754');
    doc.text("Prochains Trajets", 14, y);
    y += 10;
    <?php foreach ($prochainsTrajets as $t): ?>
    addTrip({
        date: "<?= htmlspecialchars($t['date']) ?>",
        type: "<?= htmlspecialchars($t['type']) ?>",
        ligne_numero: "<?= htmlspecialchars($t['ligne_numero']) ?>",
        station_depart: "<?= htmlspecialchars($t['station_depart']) ?>",
        station_arrivee: "<?= htmlspecialchars($t['station_arrivee']) ?>",
        numero_ticket: "<?= htmlspecialchars($t['numero_ticket']) ?>"
    }, 'futur');
    <?php endforeach; ?>
    <?php endif; ?>

    doc.save('historique_trajets_sama_bus.pdf');
}
</script>
