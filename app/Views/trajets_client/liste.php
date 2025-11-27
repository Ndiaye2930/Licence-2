<?php if (!isset($_SESSION['user'])) {
    header('Location: index.php?page=login');
    exit;
} ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

<div class="container py-5">
  <h2 class="mb-4 text-primary fw-bold"><i class="bi bi-bus-front-fill"></i> Trajets Disponibles</h2>

  <?php if (empty($trajetsDisponibles)): ?>
    <div class="alert alert-info shadow-sm text-center">
      <i class="bi bi-info-circle me-2"></i> Aucun trajet disponible pour le moment.
    </div>
  <?php else: ?>
    <div class="table-responsive shadow-sm rounded">
      <table class="table table-hover align-middle text-center">
        <thead class="table-primary">
          <tr>
            <th>Date</th>
            <th>Type</th>
            <th>Ligne</th>
            <th>Départ</th>
            <th>Arrivée</th>
            <th>Tickets Restants</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($trajetsDisponibles as $trajet): 
              $ticketsRestants = (int)$trajet['nb_tickets_dispo'] - (int)$trajet['nb_tickets_vendus'];
              $badgeType = $trajet['type'] === 'Aller' ? 'primary' : 'warning';
          ?>
            <tr>
              <td><?= htmlspecialchars($trajet['date']) ?></td>
              <td><span class="badge bg-<?= $badgeType ?>"><?= htmlspecialchars($trajet['type']) ?></span></td>
              <td><?= htmlspecialchars($trajet['ligne_numero']) ?></td>
              <td><?= htmlspecialchars($trajet['station_depart']) ?></td>
              <td><?= htmlspecialchars($trajet['station_arrivee']) ?></td>
              <td>
                <?= $ticketsRestants > 0 
                    ? "<span class='badge bg-success'>$ticketsRestants</span>" 
                    : "<span class='badge bg-danger'>Complet</span>" ?>
              </td>
              <td>
                <?= $ticketsRestants > 0 
                    ? "<a href='client.php?page=reservation&trajet_id={$trajet['id']}' class='btn btn-sm btn-outline-primary'>
                          <i class='bi bi-ticket-perforated'></i> Réserver
                       </a>"
                    : "<button class='btn btn-sm btn-secondary' disabled>Indisponible</button>" ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<h4 class="mt-5 mb-3">🗺️ Carte des trajets disponibles</h4>
<div id="map" style="height: 500px;" class="rounded shadow-sm border"></div>
<!-- Chatbot HTML à placer en bas à droite de la page -->
<div id="chatbot">
  <div id="chatbot-header">Assistant <span id="chatbot-close">×</span></div>
  <div id="chatbot-messages"></div>
  <input type="text" id="chatbot-input" placeholder="Posez votre question..." autocomplete="off" />
</div>

 
 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
 
<script>
  const map = L.map('map').setView([14.6928, -17.4467], 7);

  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 18,
    attribution: '© OpenStreetMap'
  }).addTo(map);

  <?php foreach ($trajetsDisponibles as $trajet): 
      if (!empty($trajet['station_depart_lat']) && !empty($trajet['station_arrivee_lat'])): 
  ?>
    // Marqueur départ
    L.marker([<?= $trajet['station_depart_lat'] ?>, <?= $trajet['station_depart_lng'] ?>])
      .addTo(map)
      .bindPopup("🚏 <strong><?= addslashes($trajet['station_depart']) ?></strong><br>Départ");

    // Marqueur arrivée
    L.marker([<?= $trajet['station_arrivee_lat'] ?>, <?= $trajet['station_arrivee_lng'] ?>])
      .addTo(map)
      .bindPopup("🏁 <strong><?= addslashes($trajet['station_arrivee']) ?></strong><br>Arrivée");

    // Ligne entre les deux
    L.polyline([
      [<?= $trajet['station_depart_lat'] ?>, <?= $trajet['station_depart_lng'] ?>],
      [<?= $trajet['station_arrivee_lat'] ?>, <?= $trajet['station_arrivee_lng'] ?>]
    ], { color: 'green', weight: 3 }).addTo(map);
  <?php endif; endforeach; ?>
</script>

<script>
  // Localisation utilisateur
  if ("geolocation" in navigator) {
    navigator.geolocation.getCurrentPosition(function(position) {
      const userLat = position.coords.latitude;
      const userLng = position.coords.longitude;

      const userMarker = L.marker([userLat, userLng], {
        icon: L.icon({
          iconUrl: "https://cdn-icons-png.flaticon.com/512/684/684908.png",
          iconSize: [30, 30],
          iconAnchor: [15, 30]
        })
      }).addTo(map);
      userMarker.bindPopup("📍 Vous êtes ici").openPopup();
    });
  }
</script>
