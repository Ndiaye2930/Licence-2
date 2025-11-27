<?php
if (!isset($_SESSION['user'])) {
  header('Location: index.php?page=login');
  exit;
}
$trajets = $trajets ?? [];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Planifier un trajet</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

  <style>
    body {
      background: #f1f4f8;
    }

    .form-card {
      background-color: #fff;
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.06);
      margin-bottom: 30px;
    }

    h2 {
      margin-top: 30px;
      margin-bottom: 20px;
      font-weight: 600;
    }

    .table th, .table td {
      vertical-align: middle;
      text-align: center;
    }

    .btn-add {
      font-weight: 500;
      letter-spacing: 0.5px;
    }

    .modal-content {
      border-radius: 10px;
    }

    .valider-btn {
      font-weight: 600;
    }
  </style>
</head>
<body>
<div class="container mt-4">

  <div class="form-card">
    <h2><i class="fas fa-route me-2 text-primary"></i>Planifier un trajet</h2>

    <form method="POST" action="index.php?page=trajets&action=add" class="row g-3">
      <div class="col-md-2">
        <label for="date" class="form-label">Date</label>
        <input type="date" name="date" class="form-control" required>
      </div>

      <div class="col-md-2">
        <label for="type" class="form-label">Type</label>
        <select name="type" class="form-select" required>
          <option value="Aller">Aller</option>
          <option value="Retour">Retour</option>
        </select>
      </div>

      <div class="col-md-2">
        <label for="nb_tickets_dispo" class="form-label">Tickets dispo</label>
        <input type="number" name="nb_tickets_dispo" class="form-control" required>
      </div>

      <div class="col-md-2">
        <label class="form-label">Ligne</label>
        <select name="ligne_id" class="form-select" required>
          <option value="">-- Ligne --</option>
          <?php foreach ($lignes as $ligne): ?>
            <option value="<?= $ligne['id'] ?>"><?= $ligne['numero'] ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-2">
        <label class="form-label">Conducteur</label>
        <select name="conducteur_id" class="form-select" required>
          <option value="">-- Conducteur --</option>
          <?php foreach ($conducteurs as $c): ?>
            <option value="<?= $c['id'] ?>"><?= $c['prenom'] . ' ' . $c['nom'] ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-2">
        <label class="form-label">Bus</label>
        <select name="bus_id" class="form-select" required>
          <option value="">-- Bus --</option>
          <?php foreach ($bus as $b): ?>
            <option value="<?= $b['id'] ?>"><?= $b['immatriculation'] ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-3">
        <label class="form-label">Station Départ</label>
        <select name="station_depart_id" class="form-select" required>
          <option value="">-- Départ --</option>
          <?php foreach ($stations as $s): ?>
            <option value="<?= $s['id'] ?>"><?= $s['nom'] ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-3">
        <label class="form-label">Station Arrivée</label>
        <select name="station_arrivee_id" class="form-select" required>
          <option value="">-- Arrivée --</option>
          <?php foreach ($stations as $s): ?>
            <option value="<?= $s['id'] ?>"><?= $s['nom'] ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-12 d-flex justify-content-end">
        <button type="submit" class="btn btn-primary btn-add">
          <i class="fas fa-plus me-1"></i>Ajouter Trajet
        </button>
      </div>
    </form>
  </div>

  <h2><i class="fas fa-list me-2 text-success"></i>Liste des Trajets</h2>

  <div class="table-responsive">
    <table class="table table-bordered bg-white shadow-sm rounded" id="trajetTable">
      <thead class="table-light">
        <tr>
          <th>Date</th>
          <th>Type</th>
          <th>Tickets dispo</th>
          <th>Ligne</th>
          <th>Conducteur</th>
          <th>Bus</th>
          <th>Stations</th>
          <th>Tickets vendus</th>
          <th>Validé ?</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($trajets as $t): ?>
          <tr>
            <td><?= htmlspecialchars($t['date']) ?></td>
            <td>
              <?= $t['type'] === 'Aller'
                  ? '<span class="badge bg-primary">Aller</span>'
                  : '<span class="badge bg-warning text-dark">Retour</span>' ?>
            </td>
            <td><?= $t['nb_tickets_dispo'] ?></td>
            <td><?= $t['ligne_numero'] ?></td>
            <td><?= $t['conducteur_prenom'] . ' ' . $t['conducteur_nom'] ?></td>
            <td><?= $t['immatriculation'] ?></td>
            <td><?= $t['station_depart'] ?> → <?= $t['station_arrivee'] ?></td>
            <td><?= $t['nb_tickets_vendus'] ?></td>
            <td><?= $t['valide'] ? '✅' : '❌' ?></td>
            <td>
              <?php if (!$t['valide']): ?>
                <button class="btn btn-sm btn-success valider-btn" data-id="<?= $t['id'] ?>" data-dispo="<?= $t['nb_tickets_dispo'] ?>">
                  <i class="fas fa-check"></i> Valider
                </button>
              <?php else: ?>
                —
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal de validation -->
<div class="modal fade" id="validationModal" tabindex="-1">
  <div class="modal-dialog">
    <form id="validationForm" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="fas fa-ticket-alt me-2 text-primary"></i>Validation des tickets</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="trajet_id" id="trajetIdInput">
        <label for="nb_tickets" class="form-label">Tickets vendus</label>
        <input type="number" class="form-control" name="nb_tickets" required>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Valider</button>
      </div>
    </form>
  </div>
</div>

<!-- Toast de validation -->
<div class="position-fixed top-0 end-0 p-3" style="z-index: 9999">
  <div id="trajetToast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body">
        Trajet validé avec succès !
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
  $(document).ready(function () {
    $('#trajetTable').DataTable({
      language: {
        url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/fr-FR.json"
      }
    });

    $('.valider-btn').on('click', function () {
      const trajetId = $(this).data('id');
      $('#trajetIdInput').val(trajetId);
      new bootstrap.Modal(document.getElementById('validationModal')).show();
    });

    $('#validationForm').on('submit', function (e) {
      e.preventDefault();
      bootstrap.Modal.getInstance(document.getElementById('validationModal')).hide();
      const toast = new bootstrap.Toast(document.getElementById('trajetToast'));
      toast.show();

      // TODO: Envoyer les données au backend avec AJAX si tu veux mettre à jour en BDD
    });
  });
</script>

</body>
</html>
<!-- ✅ jQuery doit être le premier -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Ensuite Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Puis DataTables (si besoin) -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="js/trajets.js"></script>