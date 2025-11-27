<?php if (!isset($_SESSION['user'])) { header('Location: index.php?page=login'); exit; } ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
  body {
    background: linear-gradient(to bottom right, #e6f0ff, #fdfdfd);
    font-family: 'Segoe UI', sans-serif;
  }

  h2 {
    color: #0d6efd;
    font-weight: 700;
    margin-bottom: 1.5rem;
  }

  .btn-primary, .btn-success {
    background-color: #0d6efd;
    border: none;
    font-weight: 600;
  }

  .btn-warning {
    background-color: #ffc107;
    font-weight: 600;
  }

  .btn-danger {
    background-color: #dc3545;
    font-weight: 600;
  }

  table {
    box-shadow: 0 4px 12px rgba(13, 110, 253, 0.1);
    border-radius: 10px;
    overflow: hidden;
  }

  thead {
    background-color: #0d6efd;
    color: white;
  }

  tbody tr:hover {
    background-color: #f0f8ff;
  }

  img {
    border-radius: 50%;
    object-fit: cover;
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
</style>

<div class="container mt-5" style="max-width: 1000px;">
  <h2><i class="fas fa-users me-2 text-primary"></i>Gestion des utilisateurs</h2>

  <!-- Bouton Ajouter -->
  <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addModal">
    <i class="fas fa-user-plus me-1"></i> Ajouter un utilisateur
  </button>

  <!-- Tableau -->
  <table class="table table-bordered table-hover">
    <thead>
      <tr>
        <th>Photo</th>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Email</th>
        <th>Rôle</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($users as $user): ?>
        <tr data-id="<?= $user['id'] ?>">
          <td>
            <?php if ($user['photo']): ?>
              <img src="<?= $user['photo'] ?>" alt="Photo" width="50" height="50">
            <?php else: ?>
              <i class="fas fa-user-circle fa-2x text-secondary"></i>
            <?php endif; ?>
          </td>
          <td><?= htmlspecialchars($user['nom']) ?></td>
          <td><?= htmlspecialchars($user['prenom']) ?></td>
          <td><?= htmlspecialchars($user['email']) ?></td>
          <td><?= htmlspecialchars($user['role_name']) ?></td>
          <td>
            <button class="btn btn-warning btn-sm edit-btn"
              data-id="<?= $user['id'] ?>"
              data-nom="<?= htmlspecialchars($user['nom']) ?>"
              data-prenom="<?= htmlspecialchars($user['prenom']) ?>"
              data-email="<?= htmlspecialchars($user['email']) ?>"
              data-role="<?= $user['role_id'] ?>"
              data-photo="<?= $user['photo'] ?>">
              <i class="fas fa-edit"></i>
            </button>

            <button class="btn btn-danger btn-sm delete-btn" data-id="<?= $user['id'] ?>">
              <i class="fas fa-trash-alt"></i>
            </button>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <!-- Modal Ajout -->
  <div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
      <form id="addForm" class="modal-content" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title">Ajouter un utilisateur</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="text" name="nom" class="form-control mb-2" placeholder="Nom" required>
          <input type="text" name="prenom" class="form-control mb-2" placeholder="Prénom" required>
          <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
          <input type="password" name="password" class="form-control mb-2" placeholder="Mot de passe" required>
          <select name="role_id" class="form-select mb-2" required>
            <option value="">-- Rôle --</option>
            <?php foreach ($roles as $role): ?>
              <option value="<?= $role['id'] ?>"><?= htmlspecialchars($role['libelle']) ?></option>
            <?php endforeach; ?>
          </select>
          <label>Photo</label>
          <input type="file" name="photo" class="form-control">
        </div>
        <div class="modal-footer">
          <button class="btn btn-primary"><i class="fas fa-save me-1"></i>Ajouter</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal Édition -->
  <div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
      <form id="editForm" class="modal-content" enctype="multipart/form-data">
        <input type="hidden" name="id" id="editUserId">
        <div class="modal-header">
          <h5 class="modal-title">Modifier un utilisateur</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="text" name="nom" id="editNom" class="form-control mb-2" placeholder="Nom" required>
          <input type="text" name="prenom" id="editPrenom" class="form-control mb-2" placeholder="Prénom" required>
          <input type="email" name="email" id="editEmail" class="form-control mb-2" placeholder="Email" required>
          <input type="password" name="password" class="form-control mb-2" placeholder="Nouveau mot de passe (laisser vide)">
          <select name="role_id" id="editRole" class="form-select mb-2" required>
            <?php foreach ($roles as $role): ?>
              <option value="<?= $role['id'] ?>"><?= htmlspecialchars($role['libelle']) ?></option>
            <?php endforeach; ?>
          </select>
          <label>Nouvelle photo (optionnelle)</label>
          <input type="file" name="photo" class="form-control">
        </div>
        <div class="modal-footer">
          <button class="btn btn-primary"><i class="fas fa-check-circle me-1"></i>Mettre à jour</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/users.js"></script>
