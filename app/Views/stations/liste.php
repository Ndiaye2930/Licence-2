<?php if (!isset($_SESSION['user'])) { header('Location: index.php?page=login'); exit; } ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
  body {
    background: linear-gradient(135deg, #e8f0fe, #f9f9f9);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }

  h2 {
    color: #0d6efd;
    font-weight: 700;
  }

  #btn-add {
    background-color: #0d6efd;
    border: none;
    font-weight: 600;
    transition: background-color 0.3s ease;
  }
  #btn-add:hover {
    background-color: #0842c5;
  }

  .table thead {
    background-color: #0d6efd;
    color: white;
  }

  .table tbody tr:hover {
    background-color: #dbe7ff;
  }

  .modal-content {
    border-radius: 12px;
    box-shadow: 0 8px 20px rgb(13 110 253 / 0.2);
  }

  .modal-header {
    background-color: #0d6efd;
    color: white;
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
    font-weight: 600;
  }

  .form-label {
    font-weight: 600;
    color: #212529;
  }

  .btn-primary {
    background-color: #0d6efd;
    border: none;
    font-weight: 600;
  }
  .btn-primary:hover {
    background-color: #0842c5;
  }

  #formErrors {
    font-weight: 600;
  }

  /* Style barre de recherche */
  #searchInput {
    max-width: 300px;
    margin-bottom: 1rem;
    border: 2px solid #0d6efd;
    border-radius: 8px;
    padding: 6px 12px;
    font-size: 1rem;
    transition: box-shadow 0.3s ease;
  }
  #searchInput:focus {
    outline: none;
    box-shadow: 0 0 8px #0d6efd;
  }
</style>

<div class="container my-4" style="max-width: 900px;">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2>📍 Liste des stations</h2>
    <button class="btn" id="btn-add">➕ Nouvelle station</button>
  </div>

  <!-- Barre de recherche -->
  <input type="text" id="searchInput" placeholder="🔎 Rechercher une station...">

  <table class="table table-bordered table-hover shadow-sm rounded">
    <thead>
      <tr>
        <th>Numéro</th>
        <th>Nom</th>
        <th>Adresse</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody id="stationTableBody">
      <!-- lignes insérées par JS -->
    </tbody>
  </table>

  <!-- Pagination -->
  <nav id="paginationContainer" aria-label="Pagination" class="mt-3"></nav>

  <!-- MODAL -->
  <div class="modal fade" id="stationModal" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true">
    <div class="modal-dialog">
      <form class="modal-content" id="stationForm" novalidate>
        <div class="modal-header">
          <h5 class="modal-title" id="modalTitle">Ajouter une station</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <input type="hidden" name="id" id="stationId">
          <div class="alert alert-danger d-none" id="formErrors"></div>

          <div class="mb-3">
            <label for="numero" class="form-label">Numéro</label>
            <input type="text" class="form-control" name="numero" id="numero" required>
          </div>
          <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" class="form-control" name="nom" id="nom" required>
          </div>
          <div class="mb-3">
            <label for="adresse" class="form-label">Adresse</label>
            <textarea class="form-control" name="adresse" id="adresse" rows="3" required></textarea>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/stations.js"></script>

<script>
  // Filtrage en direct dans la table
  $(document).ready(function () {
    $('#searchInput').on('input', function () {
      const search = $(this).val().toLowerCase();
      $('#stationTableBody tr').each(function () {
        const text = $(this).text().toLowerCase();
        $(this).toggle(text.includes(search));
      });
    });
  });
</script>
