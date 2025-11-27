<?php
// Variables $errors et $oldData initialisées dans le contrôleur, sinon tableau vide par défaut
$errors = $errors ?? [];
$oldData = $oldData ?? [];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>Utilisateurs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        img.rounded-circle {
            object-fit: cover;
            width: 50px;
            height: 50px;
        }
    </style>
</head>
<body class="bg-light">
<div class="container mt-4">
    <h2 class="mb-4 text-center">Liste des utilisateurs</h2>

    <!-- Bouton Ajouter -->
    <button type="button" class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addUserModal">Ajouter un utilisateur</button>

    <table class="table table-bordered table-hover table-striped">
        <thead class="table-dark">
            <tr>
                <th>Nom</th><th>Prénom</th><th>Email</th><th>Âge</th><th>Téléphone</th><th>Genre</th><th>Photo</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= htmlspecialchars($user['nom']) ?></td>
                <td><?= htmlspecialchars($user['prenom']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td><?= htmlspecialchars($user['age']) ?></td>
                <td><?= htmlspecialchars($user['telephone']) ?></td>
                <td><?= htmlspecialchars($user['genre']) ?></td>
                <td>
                    <?php if (!empty($user['photo'])): ?>
                        <img src="<?= htmlspecialchars($user['photo']) ?>" class="rounded-circle" alt="Photo de <?= htmlspecialchars($user['prenom']) ?>" />
                    <?php endif; ?>
                </td>
                <td>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $user['id'] ?>">Modifier</button>
                    <a href="index.php?action=delete&id=<?= $user['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cet utilisateur ?')">Supprimer</a>
                </td>
            </tr>

            <!-- Modal Modifier -->
            <div class="modal fade" id="editModal<?= $user['id'] ?>" tabindex="-1" aria-labelledby="editModalLabel<?= $user['id'] ?>" aria-hidden="true">
                <div class="modal-dialog">
                    <form method="post" action="index.php?action=edit&id=<?= $user['id'] ?>" enctype="multipart/form-data" class="modal-content needs-validation" novalidate>
                        <div class="modal-header">
                            <h5 class="modal-title" id="editModalLabel<?= $user['id'] ?>">Modifier Utilisateur</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                        </div>
                        <div class="modal-body">
                            <!-- Nom -->
                            <div class="mb-3">
                                <label for="nom<?= $user['id'] ?>">Nom</label>
                                <input id="nom<?= $user['id'] ?>" type="text" name="nom" class="form-control <?= isset($errors['nom']) ? 'is-invalid' : '' ?>"
                                       value="<?= htmlspecialchars($oldData['nom'] ?? $user['nom']) ?>" required>
                                <?php if (isset($errors['nom'])): ?>
                                    <div class="invalid-feedback"><?= $errors['nom'] ?></div>
                                <?php endif; ?>
                            </div>

                            <!-- Prénom -->
                            <div class="mb-3">
                                <label for="prenom<?= $user['id'] ?>">Prénom</label>
                                <input id="prenom<?= $user['id'] ?>" type="text" name="prenom" class="form-control <?= isset($errors['prenom']) ? 'is-invalid' : '' ?>"
                                       value="<?= htmlspecialchars($oldData['prenom'] ?? $user['prenom']) ?>" required>
                                <?php if (isset($errors['prenom'])): ?>
                                    <div class="invalid-feedback"><?= $errors['prenom'] ?></div>
                                <?php endif; ?>
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email<?= $user['id'] ?>">Email</label>
                                <input id="email<?= $user['id'] ?>" type="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                                       value="<?= htmlspecialchars($oldData['email'] ?? $user['email']) ?>" required>
                                <?php if (isset($errors['email'])): ?>
                                    <div class="invalid-feedback"><?= $errors['email'] ?></div>
                                <?php endif; ?>
                            </div>

                            <!-- Age -->
                            <div class="mb-3">
                                <label for="age<?= $user['id'] ?>">Âge</label>
                                <input id="age<?= $user['id'] ?>" type="number" name="age" class="form-control <?= isset($errors['age']) ? 'is-invalid' : '' ?>"
                                       value="<?= htmlspecialchars($oldData['age'] ?? $user['age']) ?>" required>
                                <?php if (isset($errors['age'])): ?>
                                    <div class="invalid-feedback"><?= $errors['age'] ?></div>
                                <?php endif; ?>
                            </div>

                            <!-- Téléphone -->
                            <div class="mb-3">
                                <label for="telephone<?= $user['id'] ?>">Téléphone</label>
                                <input id="telephone<?= $user['id'] ?>" type="text" name="telephone" class="form-control <?= isset($errors['telephone']) ? 'is-invalid' : '' ?>"
                                       value="<?= htmlspecialchars($oldData['telephone'] ?? $user['telephone']) ?>" required>
                                <?php if (isset($errors['telephone'])): ?>
                                    <div class="invalid-feedback"><?= $errors['telephone'] ?></div>
                                <?php endif; ?>
                            </div>

                            <!-- Genre -->
                            <div class="mb-3">
                                <label for="genre<?= $user['id'] ?>">Genre</label>
                                <select id="genre<?= $user['id'] ?>" name="genre" class="form-control <?= isset($errors['genre']) ? 'is-invalid' : '' ?>" required>
                                    <option value="">-- Choisir --</option>
                                    <option value="Homme" <?= (($oldData['genre'] ?? $user['genre']) === 'Homme') ? 'selected' : '' ?>>Homme</option>
                                    <option value="Femme" <?= (($oldData['genre'] ?? $user['genre']) === 'Femme') ? 'selected' : '' ?>>Femme</option>
                                </select>
                                <?php if (isset($errors['genre'])): ?>
                                    <div class="invalid-feedback"><?= $errors['genre'] ?></div>
                                <?php endif; ?>
                            </div>

                            <!-- Photo -->
                            <div class="mb-3">
                                <label for="photo<?= $user['id'] ?>">Photo</label>
                                <input id="photo<?= $user['id'] ?>" type="file" name="photo" class="form-control <?= isset($errors['photo']) ? 'is-invalid' : '' ?>">
                                <?php if (isset($errors['photo'])): ?>
                                    <div class="invalid-feedback"><?= $errors['photo'] ?></div>
                                <?php endif; ?>
                                <?php if (!empty($user['photo'])): ?>
                                    <img src="<?= htmlspecialchars($user['photo']) ?>" alt="Photo" class="rounded-circle mt-2" style="width:60px; height:60px; object-fit:cover;">
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Modifier</button>
                        </div>
                    </form>
                </div>
            </div>

        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Modal Ajouter -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="post" action="index.php?action=add" enctype="multipart/form-data" class="modal-content needs-validation" novalidate>
            <div class="modal-header">
                <h5 class="modal-title" id="addUserModalLabel">Ajouter un utilisateur</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <!-- Nom -->
                <div class="mb-3">
                    <label for="nom_add">Nom</label>
                    <input id="nom_add" type="text" name="nom" class="form-control <?= isset($errors['nom']) ? 'is-invalid' : '' ?>"
                           value="<?= htmlspecialchars($oldData['nom'] ?? '') ?>" required>
                    <?php if (isset($errors['nom'])): ?>
                        <div class="invalid-feedback"><?= $errors['nom'] ?></div>
                    <?php endif; ?>
                </div>

                <!-- Prénom -->
                <div class="mb-3">
                    <label for="prenom_add">Prénom</label>
                    <input id="prenom_add" type="text" name="prenom" class="form-control <?= isset($errors['prenom']) ? 'is-invalid' : '' ?>"
                           value="<?= htmlspecialchars($oldData['prenom'] ?? '') ?>" required>
                    <?php if (isset($errors['prenom'])): ?>
                        <div class="invalid-feedback"><?= $errors['prenom'] ?></div>
                    <?php endif; ?>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label for="email_add">Email</label>
                    <input id="email_add" type="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                           value="<?= htmlspecialchars($oldData['email'] ?? '') ?>" required>
                    <?php if (isset($errors['email'])): ?>
                        <div class="invalid-feedback"><?= $errors['email'] ?></div>
                    <?php endif; ?>
                </div>

                <!-- Âge -->
                <div class="mb-3">
                    <label for="age_add">Âge</label>
                    <input id="age_add" type="number" name="age" class="form-control <?= isset($errors['age']) ? 'is-invalid' : '' ?>"
                           value="<?= htmlspecialchars($oldData['age'] ?? '') ?>" required>
                    <?php if (isset($errors['age'])): ?>
                        <div class="invalid-feedback"><?= $errors['age'] ?></div>
                    <?php endif; ?>
                </div>

                <!-- Téléphone -->
                <div class="mb-3">
                    <label for="telephone_add">Téléphone</label>
                    <input id="telephone_add" type="text" name="telephone" class="form-control <?= isset($errors['telephone']) ? 'is-invalid' : '' ?>"
                           value="<?= htmlspecialchars($oldData['telephone'] ?? '') ?>" required>
                    <?php if (isset($errors['telephone'])): ?>
                        <div class="invalid-feedback"><?= $errors['telephone'] ?></div>
                    <?php endif; ?>
                </div>

                <!-- Genre -->
                <div class="mb-3">
                    <label for="genre_add">Genre</label>
                    <select id="genre_add" name="genre" class="form-control <?= isset($errors['genre']) ? 'is-invalid' : '' ?>" required>
                        <option value="">-- Choisir --</option>
                        <option value="Homme" <?= (isset($oldData['genre']) && $oldData['genre'] == 'Homme') ? 'selected' : '' ?>>Homme</option>
                        <option value="Femme" <?= (isset($oldData['genre']) && $oldData['genre'] == 'Femme') ? 'selected' : '' ?>>Femme</option>
                    </select>
                    <?php if (isset($errors['genre'])): ?>
                        <div class="invalid-feedback"><?= $errors['genre'] ?></div>
                    <?php endif; ?>
                </div>

                <!-- Photo -->
                <div class="mb-3">
                    <label for="photo_add">Photo</label>
                    <input id="photo_add" type="file" name="photo" class="form-control <?= isset($errors['photo']) ? 'is-invalid' : '' ?>">
                    <?php if (isset($errors['photo'])): ?>
                        <div class="invalid-feedback"><?= $errors['photo'] ?></div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success">Ajouter</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Validation Bootstrap côté client
    (function () {
        'use strict'
        var forms = document.querySelectorAll('.needs-validation')
        Array.prototype.forEach.call(forms, function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }
                form.classList.add('was-validated')
            }, false)
        })
    })()
</script>
</body>
</html>
