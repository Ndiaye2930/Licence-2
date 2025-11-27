<?php if (!isset($_SESSION['user'])) {
    header('Location: index.php?page=login');
    exit;
} ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container py-5">
  <div class="text-center mb-4">
    <h2 class="text-primary fw-bold">
      Réserver un ticket pour le trajet <br>
      <?= htmlspecialchars($trajet['station_depart']) ?> → <?= htmlspecialchars($trajet['station_arrivee']) ?> - <?= htmlspecialchars($trajet['date']) ?>
    </h2>
  </div>

  <div class="card mx-auto shadow-lg" style="max-width: 600px;">
    <div class="card-body p-4">
      <form id="reservationForm" method="POST" action="client.php?page=reservation&action=reserve">
        <input type="hidden" name="trajet_id" value="<?= htmlspecialchars($trajet['id']) ?>">

        <div class="row mb-3">
          <div class="col">
            <label class="form-label">Type</label>
            <input type="text" class="form-control" readonly value="<?= htmlspecialchars($trajet['type']) ?>">
          </div>
          <div class="col">
            <label class="form-label">Ligne</label>
            <input type="text" class="form-control" readonly value="<?= htmlspecialchars($trajet['ligne_numero']) ?>">
          </div>
        </div>

        <div class="row mb-3">
          <div class="col">
            <label class="form-label">Départ</label>
            <input type="text" class="form-control" readonly value="<?= htmlspecialchars($trajet['station_depart']) ?>">
          </div>
          <div class="col">
            <label class="form-label">Arrivée</label>
            <input type="text" class="form-control" readonly value="<?= htmlspecialchars($trajet['station_arrivee']) ?>">
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">Tarif (FCFA)</label>
          <input type="text" class="form-control" readonly value="<?= number_format($trajet['tarif'], 2) ?>">
        </div>

        <div class="mb-4">
          <label for="quantite" class="form-label">Quantité de tickets</label>
          <input type="number" id="quantite" name="quantite" class="form-control"
                 min="1"
                 max="<?= (int)$trajet['nb_tickets_dispo'] - (int)$trajet['nb_tickets_vendus'] ?>"
                 value="1" required>
        </div>

        <div class="d-flex justify-content-between">
          <button type="button" class="btn btn-primary px-4" data-bs-toggle="modal" data-bs-target="#confirmModal">
            Réserver
          </button>
          <a href="client.php?page=trajets_client" class="btn btn-outline-secondary px-4">Annuler</a>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal de confirmation -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Confirmation de réservation</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center py-4">
        <p class="mb-4">Choisissez un mode de paiement :</p>
        <div class="d-flex justify-content-center gap-4 mb-3">
          <img src="../public/images/wave.png" alt="Wave" width="80" style="cursor:pointer;" onclick="submitForm()">
          <img src="../public/images/orange-money.png" alt="Orange Money" width="80" style="cursor:pointer;" onclick="submitForm()">
        </div>
        <p class="text-muted small">Paiement simulé – aucun paiement réel ne sera effectué.</p>
      </div>
    </div>
  </div>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
function submitForm() {
    const form = document.getElementById('reservationForm');
    const formData = new FormData(form);

    fetch(form.action, {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) throw new Error("Erreur lors de la réservation.");
        return response.text();
    })
    .then(() => {
        generateTicketPDF();
    })
    .catch(err => alert(err));
}

function generateTicketPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    const date = "<?= htmlspecialchars($trajet['date']) ?>";
    const type = "<?= htmlspecialchars($trajet['type']) ?>";
    const ligne = "<?= htmlspecialchars($trajet['ligne_numero']) ?>";
    const depart = "<?= htmlspecialchars($trajet['station_depart']) ?>";
    const arrivee = "<?= htmlspecialchars($trajet['station_arrivee']) ?>";
    const tarif = "<?= number_format($trajet['tarif'], 2) ?>";
    const quantite = document.getElementById('quantite').value;
    const client = "<?= htmlspecialchars($_SESSION['user']['prenom'] . ' ' . $_SESSION['user']['nom']) ?>";
    const numero = "TICKET-" + Math.floor(Math.random() * 1000000);

const primaryColor = "#007BFF"; // Bleu Bootstrap
    const secondaryColor = "#333";

    doc.setTextColor(primaryColor);
    doc.setFontSize(22);
    doc.setFont("helvetica", "bold");
    doc.text("SAMA BUS", 50, 20);
    doc.setFontSize(14);
    doc.text("Reçu de Réservation", 50, 30);

    doc.setDrawColor(primaryColor);
    doc.setLineWidth(1);
    doc.line(15, 40, 195, 40);

    doc.setTextColor(secondaryColor);
    doc.setFontSize(12);
    doc.setFont("helvetica", "normal");

    let startY = 50;
    const lineHeight = 10;

    doc.text(`Nom du client : ${client}`, 15, startY); startY += lineHeight;
    doc.text(`Itinéraire : ${depart} → ${arrivee}`, 15, startY); startY += lineHeight;
    doc.text(`Date : ${date}`, 15, startY); startY += lineHeight;
    doc.text(`Type : ${type}`, 15, startY); startY += lineHeight;
    doc.text(`Ligne : ${ligne}`, 15, startY); startY += lineHeight;
    doc.text(`Quantité : ${quantite}`, 15, startY); startY += lineHeight;
    doc.text(`Montant unitaire : ${tarif} FCFA`, 15, startY); startY += lineHeight;

    const total = (parseFloat(tarif.replace(/,/g, '')) * quantite).toLocaleString('fr-FR', { minimumFractionDigits: 2 });
    doc.text(`Montant total : ${total} FCFA`, 15, startY); startY += lineHeight;
    doc.text(`Numéro du ticket : ${numero}`, 15, startY); startY += lineHeight * 2;

    doc.setFont("helvetica", "italic");
    doc.setTextColor(primaryColor);
    doc.text("Merci pour votre confiance et bonne route !", 15, startY);

    doc.setFontSize(9);
    doc.setTextColor("#999");
    doc.text("SAMA BUS - Société de transport urbain", 15, 290);
    doc.text("Contact : contact@sama-bus.com | +221 77 123 45 67", 15, 295);

    doc.save("recu_reservation_sama_bus.pdf");
}
</script>
