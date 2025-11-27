<?php if (!isset($_SESSION['user'])) { header('Location: index.php?page=login'); exit; } ?>

<!-- CSS & JS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="text-primary"><i class="fas fa-user-tie me-2"></i>Gestion des Conducteurs</h3>
    <button class="btn btn-primary" id="btn-add">
      <i class="fas fa-plus me-1"></i> Ajouter
    </button>
  </div>

  <!-- 🔎 Barre de recherche -->
  <div class="input-group mb-3">
    <span class="input-group-text"><i class="fas fa-search"></i></span>
    <input type="text" class="form-control" placeholder="Rechercher un conducteur..." id="searchInput">
  </div>

  <div class="table-responsive">
    <table class="table table-bordered table-hover shadow-sm">
      <thead class="table-primary text-center">
        <tr>
          <th>Matricule</th>
          <th>Nom</th>
          <th>Prénom</th>
          <th>Téléphone</th>
          <th>Type Permis</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody id="conducteurTableBody" class="text-center"></tbody>
    </table>
  </div>

  <div id="paginationContainer" class="mt-3 text-center"></div>
</div>

<!-- ✅ MODAL -->
<div class="modal fade" id="conducteurModal" tabindex="-1">
  <div class="modal-dialog">
    <form id="conducteurForm" class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Ajouter un conducteur</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="conducteurId" name="id">

        <div class="mb-3">
          <label class="form-label">Nom *</label>
          <input type="text" name="nom" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Prénom *</label>
          <input type="text" name="prenom" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Téléphone *</label>
          <input type="text" name="telephone" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Type de permis *</label>
          <select name="type_permis" class="form-select" required>
            <option value="">-- Choisir --</option>
            <option value="Lourd">Lourd</option>
            <option value="Leger">Léger</option>
          </select>
        </div>
        <div id="formErrors" class="alert alert-danger d-none"></div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-success" type="submit"><i class="fas fa-save me-1"></i> Enregistrer</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
      </div>
    </form>
  </div>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/conducteurs.js"></script>

<script>
// ✅ Filtrage en direct
$('#searchInput').on('input', function () {
  const searchValue = $(this).val().toLowerCase();
  $('#conducteurTableBody tr').each(function () {
    const rowText = $(this).text().toLowerCase();
    $(this).toggle(rowText.includes(searchValue));
  });
});
</script>
