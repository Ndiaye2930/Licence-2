<?php
// Sécurité si accédé directement
if (!isset($trajet) || !isset($clientNom) || !isset($dernierTicket)) {
    echo "Erreur : données manquantes pour générer le ticket.";
    exit;
}
?>

<style>
body { font-family: Arial; }
.ticket { border: 2px dashed #28a745; padding: 20px; }
h2 { color: #198754; }
</style>

<div class="ticket">
  <h2>SAMA BUS - Ticket</h2>
  <p><strong>Client :</strong> <?= htmlspecialchars($clientNom) ?></p>
  <p><strong>Type :</strong> <?= htmlspecialchars($trajet['type']) ?></p>
  <p><strong>Itinéraire :</strong> <?= htmlspecialchars($trajet['station_depart']) ?> → <?= htmlspecialchars($trajet['station_arrivee']) ?></p>
  <p><strong>Date :</strong> <?= htmlspecialchars($trajet['date']) ?></p>
  <p><strong>Ligne :</strong> <?= htmlspecialchars($trajet['ligne_numero']) ?></p>
  <p><strong>Montant :</strong> <?= number_format($trajet['tarif'], 2) ?> FCFA</p>
  <p><strong>Numéro du ticket :</strong> <?= htmlspecialchars($dernierTicket) ?></p>
</div>
