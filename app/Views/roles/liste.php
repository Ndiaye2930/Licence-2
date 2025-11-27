<?php if (!isset($_SESSION['user'])) { header('Location: index.php?page=login'); exit; } ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

<style>
  body {
    background: linear-gradient(to bottom right, #e8f0fe, #f9f9f9);
    font-family: 'Segoe UI', sans-serif;
  }

  h2 {
    color: #0d6efd;
    font-weight: 700;
    margin-bottom: 1.5rem;
  }

  .btn-success {
    background-color: #0d6efd;
    border: none;
    font-weight: 600;
  }

  .btn-success:hover {
    background-color: #0842c5;
  }

  table {
    box-shadow: 0 4px 12px rgba(13, 110, 253, 0.15);
    border-radius: 10px;
    overflow: hidden;
  }

  thead {
    background-color: #0d6efd;
    color: white;
    font-weight: bold;
  }

  tbody tr:hover {
    background-color: #f0f8ff;
  }

  .modal-header {
    background-color: #0d6efd;
    color: white;
    font-weight: 600;
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
  }

  .btn-close {
    filter: invert(1);
  }

  .btn-warning, .btn-danger {
    font-weight: 600;
    padding: 5px 10px;
  }

  .btn-warning i, .btn-danger i {
    margin-right: 5px;
  }
</style>

<div class="container my-5" style="max-width: 900px;">
  <h2><i class="fas fa-user-shield me-2 text-primary"></i>Gestion des rôles</h2>

  <!-- Bouton Ajouter -->
  <button class="btn btn-success mb-4" data-bs-toggle="modal" data-bs-target="#addModal">
    <i class="fas fa-plus-circle me-1"></i>Ajouter un rôle
  </button>

  <!-- Tableau -->
  <table class="table table-bordered table-hover">
    <thead>
      <tr>
        <th style="width:10%;">ID</th>
        <th>Libellé</th>
        <th style="width:20%;">Actions</th>
      </tr>
    </thead>
    <tbody id="roleTableBody">
      <?php foreach ($roles as $role): ?>
        <tr data-id="<?= $role['id'] ?>">
          <td><?= $role['id'] ?></td>
          <td class="libelle"><?= htmlspecialchars($role['libelle']) ?></td>
          <td>
            <button class="btn btn-warning btn-sm edit-btn" data-id="<?= $role['id'] ?>" data-libelle="<?= htmlspecialchars($role['libelle']) ?>">
              <i class="fas fa-edit"></i> Modifier
            </button>
            <button class="btn btn-danger btn-sm delete-btn" data-id="<?= $role['id'] ?>">
              <i class="fas fa-trash-alt"></i> Supprimer
            </button>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <!-- Modal Ajout -->
  <div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
      <form id="addForm" class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">➕ Ajouter un rôle</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <label for="libelleAdd" class="form-label">Libellé</label>
          <input type="text" name="libelle" id="libelleAdd" class="form-control" required>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Ajouter
          </button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal Édition -->
  <div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
      <form id="editForm" class="modal-content">
        <input type="hidden" name="id" id="roleIdEdit">
        <div class="modal-header">
          <h5 class="modal-title"><i class="fas fa-pen-square me-2"></i>Modifier un rôle</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <label for="libelleEdit" class="form-label">Libellé</label>
          <input type="text" name="libelle" id="libelleEdit" class="form-control" required>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-check-circle"></i> Mettre à jour
          </button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/roles.js"></script>
