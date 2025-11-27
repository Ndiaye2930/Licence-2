<?php if (!isset($_SESSION['user'])) { header('Location: index.php?page=login'); exit; } ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
  /* Container principal */
  .container {
    max-width: 720px;
    margin: 2rem auto 3rem;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #212529;
  }

  h2 {
    color: #0d6efd;
    font-weight: 700;
    font-size: 2.4rem;
    margin-bottom: 2rem;
    text-align: center;
    letter-spacing: 0.04em;
    text-shadow: 1px 1px 2px #cce0ff;
  }

  h4 {
    font-weight: 600;
    color: #3a3f51;
    margin-bottom: 1.2rem;
    border-bottom: 2px solid #0d6efd;
    padding-bottom: 0.3rem;
  }

  /* Ligne container */
  .ligne-container {
    margin-bottom: 2.5rem;
    background: #f8f9fa;
    border-radius: 12px;
    padding: 1rem 1.3rem;
    box-shadow: 0 4px 10px rgb(13 110 253 / 0.1);
  }
  .ligne-title {
    font-weight: 700;
    color: #0b5ed7;
    margin-bottom: 1rem;
    font-size: 1.25rem;
  }

  /* Cards container - flexbox */
  .cards-container {
    display: flex;
    flex-wrap: wrap;
    gap: 0.6rem;
  }

  /* Chaque card */
  .arret-card {
    background: white;
    border-radius: 10px;
    box-shadow: 0 3px 6px rgb(0 0 0 / 0.12);
    padding: 1rem 1.2rem;
    min-width: 170px;
    max-width: 220px;
    cursor: default;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    user-select: none;
  }
  .arret-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 18px rgb(13 110 253 / 0.3);
  }

  /* Titre dans la card */
  .card-title {
    font-weight: 600;
    font-size: 1.1rem;
    margin-bottom: 0.2rem;
    color: #0d6efd;
  }

  /* Badge pour le numéro */
  .arret-numero {
    display: inline-block;
    background-color: #e7f1ff;
    color: #0d6efd;
    font-weight: 600;
    padding: 0.2rem 0.5rem;
    border-radius: 15px;
    font-size: 0.9rem;
    box-shadow: 0 1px 4px rgb(13 110 253 / 0.15);
  }

  /* Message quand pas d'arrêt */
  .no-arrets {
    font-style: italic;
    color: #6c757d;
    padding-left: 0.5rem;
  }

  /* Form */
  #submitAssoc {
    font-weight: 600;
    letter-spacing: 0.03em;
  }

  /* Label et select */
  .form-label {
    font-weight: 600;
    color: #212529;
  }
  .form-select {
    border-radius: 8px;
    border: 1.5px solid #ced4da;
    transition: border-color 0.3s ease;
  }
  .form-select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 6px rgba(13, 110, 253, 0.4);
  }
</style>

<div class="container">
  <h2>Associer des arrêts à une ligne</h2>

  <form id="assocForm" method="POST" novalidate>
    <div class="mb-4">
      <label for="ligneSelect" class="form-label">Choisir une ligne</label>
      <select id="ligneSelect" name="ligne_id" class="form-select" required>
        <option value="">-- Choisir une ligne --</option>
        <?php if (empty($lignes)): ?>
          <option disabled>Aucune ligne trouvée</option>
        <?php else: ?>
          <?php foreach ($lignes as $ligne): ?>
            <option value="<?= $ligne['id'] ?>">
              <?= htmlspecialchars($ligne['numero']) ?> (<?= $ligne['kilometrage'] ?> km)
            </option>
          <?php endforeach; ?>
        <?php endif; ?>
      </select>
    </div>

    <div class="mb-3" id="arretsContainer">
      <p class="text-muted">Veuillez choisir une ligne pour voir ses arrêts associés.</p>
    </div>

    <button type="submit" class="btn btn-primary d-none" id="submitAssoc">Mettre à jour</button>
  </form>

  <?php if (!empty($lignes)): ?>
    <hr>
    <h4>Arrêts associés par ligne</h4>
    <?php foreach ($lignes as $ligne): ?>
      <?php
        $arretsAssocies = (new \App\Models\LigneArret())->getArretsAssocies($ligne['id']);
      ?>
      <div class="ligne-container">
        <h5 class="ligne-title">Ligne <?= htmlspecialchars($ligne['numero']) ?> :</h5>

        <?php if (!empty($arretsAssocies)): ?>
          <div class="cards-container">
            <?php foreach ($arretsAssocies as $arret): ?>
              <div class="arret-card">
                <h6 class="card-title"><?= htmlspecialchars($arret['nom']) ?></h6>
                <span class="arret-numero">N° <?= htmlspecialchars($arret['numero']) ?></span>
              </div>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <p class="no-arrets">Aucun arrêt associé.</p>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/lignes_arrets.js"></script>
