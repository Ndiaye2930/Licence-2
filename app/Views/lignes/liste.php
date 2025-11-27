<?php if (!isset($_SESSION['user'])) { header('Location: index.php?page=login'); exit; } ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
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
  .btn-success {
    background-color: #0d6efd;
    border: none;
    font-weight: 600;
  }
  .btn-success:hover {
    background-color: #0842c5;
  }
  .btn-secondary {
    font-weight: 600;
  }
  #formErrors {
    font-weight: 600;
  }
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
    <h2>Gestion des Lignes</h2>
    <button class="btn" id="btn-add">➕ Ajouter une ligne</button>
  </div>

  <!-- Barre de recherche -->
  <input type="text" id="searchInput" placeholder="🔎 Rechercher une ligne..." class="form-control mb-3">

  <table class="table table-bordered table-hover shadow-sm rounded">
    <thead>
      <tr>
        <th>Numéro</th>
        <th>Kilométrage</th>
        <th>Tarif (FCFA)</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody id="ligneTableBody"></tbody>
  </table>

  <nav id="paginationContainer" aria-label="Pagination" class="mt-3"></nav>

  <!-- Modal -->
  <div class="modal fade" id="ligneModal" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true">
    <div class="modal-dialog">
      <form class="modal-content" id="ligneForm" novalidate>
        <div class="modal-header">
          <h5 class="modal-title" id="modalTitle">Ajouter une ligne</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>

        <div class="modal-body">
          <input type="hidden" name="id" id="ligneId">
          <div class="alert alert-danger d-none" id="formErrors"></div>

          <div class="mb-3">
            <label for="numero" class="form-label">Numéro</label>
            <input type="text" class="form-control" id="numero" name="numero" required>
          </div>

          <div class="mb-3">
            <label for="kilometrage" class="form-label">Kilométrage</label>
            <input type="number" class="form-control" id="kilometrage" name="kilometrage" required>
          </div>

          <div class="mb-3">
            <label for="tarif" class="form-label">Tarif (FCFA)</label>
            <input type="number" step="0.01" class="form-control" id="tarif" name="tarif" required>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-success">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/lignes.js"></script>

<script>
  // Filtrage temps réel côté client pour la recherche
  $(document).ready(function () {
    $('#searchInput').on('input', function () {
      const search = $(this).val().toLowerCase();
      $('#ligneTableBody tr').each(function () {
        const text = $(this).text().toLowerCase();
        $(this).toggle(text.includes(search));
      });
    });
  });
</script>
