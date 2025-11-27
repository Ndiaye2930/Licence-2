<?php if (!isset($_SESSION['user'])) { header('Location: index.php?page=login'); exit; } ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Gestion des Bus</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    body {
      background-color: #f8f9fc;
      font-family: 'Segoe UI', sans-serif;
    }

    h3 {
      color: #0d6efd;
      font-weight: 600;
    }

    .btn-primary {
      background-color: #0d6efd;
      border: none;
    }

    .btn-primary:hover {
      background-color: #0b5ed7;
    }

    .table thead {
      background-color: #0d6efd;
      color: white;
    }

    .badge-success {
      background-color: #198754;
    }

    .badge-danger {
      background-color: #dc3545;
    }

    .form-label {
      font-weight: 500;
    }
  </style>
</head>
<body>

<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>🚍 Gestion des Bus</h3>
    <button class="btn btn-primary" id="btn-add" type="button">
      <i class="fas fa-plus me-1"></i> Ajouter un bus
    </button>
  </div>

  <!-- 🔍 Barre de recherche -->
  <input type="text" class="form-control mb-3" id="searchBus" placeholder="🔍 Rechercher un bus...">

  <div id="busContainer">
    <table class="table table-bordered table-hover shadow-sm bg-white">
      <thead>
        <tr>
          <th>Immatriculation</th>
          <th>Type</th>
          <th>Kilométrage</th>
          <th>Places</th>
          <th>État</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody id="busTableBody">
        <!-- Rempli dynamiquement par JS -->
      </tbody>
    </table>
  </div>

  <div id="paginationContainer" class="mt-3 text-center"></div>
</div>

<!-- ✅ MODAL -->
<div class="modal fade" id="busModal" tabindex="-1">
  <div class="modal-dialog">
    <form id="busForm" class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="modalTitle">Ajouter un bus</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id" id="busId">
        <div id="formErrors" class="alert alert-danger d-none"></div>
        <div class="mb-3">
          <label class="form-label">Immatriculation *</label>
          <input name="immatriculation" id="immatriculation" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Type *</label>
          <select name="type" id="type" class="form-select" required>
            <option value="">-- Choisir --</option>
            <option value="Tata">Tata</option>
            <option value="Car Rapide">Car Rapide</option>
            <option value="DDK">DDK</option>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Kilométrage *</label>
          <input type="number" name="kilometrage" id="kilometrage" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Nombre de places *</label>
          <input type="number" name="nombre_places" id="nombre_places" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">État</label>
          <select name="etat" id="etat" class="form-select">
            <option value="En circulation">🟢 En circulation</option>
            <option value="Hors circulation">🔴 Hors circulation</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-success">Enregistrer</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
      </div>
    </form>
  </div>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/bus.js"></script>
<script>
  // Filtre de recherche
  $('#searchBus').on('input', function () {
    const value = $(this).val().toLowerCase();
    $('#busTableBody tr').filter(function () {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
    });
  });
</script>

</body>
</html>
