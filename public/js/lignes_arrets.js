$(document).ready(function () {
  // Lorsqu'une ligne est sélectionnée
  $('#ligneSelect').on('change', function () {
    const ligneId = $(this).val();
    if (!ligneId) return;

    $.get('index.php', {
      page: 'ligne_arret',
      action: 'get_arrets',
      ligne_id: ligneId
    }, function (data) {
      if (!data || !data.arrets) {
        $('#arretsContainer').html("<p class='text-danger'>Erreur lors du chargement des arrêts.</p>");
        return;
      }

      let html = '';
      data.arrets.forEach(arret => {
        html += `
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="arrets[]" value="${arret.id}"
              ${arret.associe ? 'checked' : ''}>
            <label class="form-check-label">${arret.nom} (${arret.numero})</label>
          </div>`;
      });

      $('#arretsContainer').html(html);
      $('#submitAssoc').removeClass('d-none');
    }, 'json').fail(function (xhr, status, error) {
      console.error("Erreur AJAX get_arrets :", error);
      $('#arretsContainer').html("<p class='text-danger'>Impossible de charger les arrêts.</p>");
    });
  });

  // Soumission du formulaire
  $('#assocForm').on('submit', function (e) {
    e.preventDefault();

    $.post('index.php?page=ligne_arret&action=update_arrets', $(this).serialize(), function (res) {
      alert(res.message || 'Mise à jour effectuée');
    }, 'json').fail(function (xhr, status, error) {
      alert("Une erreur est survenue.");
      console.error("Erreur AJAX update_arrets :", error);
    });
  });
});
