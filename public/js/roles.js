$(document).ready(function () {
  // Ajouter un rôle
  $('#addForm').on('submit', function (e) {
    e.preventDefault();
    const data = $(this).serialize();

    $.post('index.php?page=roles&action=store', data, function (res) {
        console.log("Réponse serveur :", res); // 👈 ajoute cette ligne

      if (res.success) {
        $('#addModal').modal('hide');
        alert('Rôle ajouté avec succès');
        location.reload();
      } else {
        alert(res.message || 'Erreur lors de l’ajout');
      }
    }, 'json').fail((xhr) => {
        console.error("Erreur AJAX (store):", xhr.responseText); // 👈 affiche les erreurs PHP

      alert("Erreur lors de l’envoi AJAX (store).");
   
    });
  });

  // Remplir le modal d'édition
  $('.edit-btn').on('click', function () {
    const id = $(this).data('id');
    const libelle = $(this).data('libelle');
    $('#roleIdEdit').val(id);
    $('#libelleEdit').val(libelle);
    $('#editModal').modal('show');
  });

  // Modifier un rôle
  $('#editForm').on('submit', function (e) {
    e.preventDefault();
    const data = $(this).serialize();

    $.post('index.php?page=roles&action=update', data, function (res) {
      if (res.success) {
        $('#editModal').modal('hide');
        alert('Rôle mis à jour');
        location.reload();
      } else {
        alert(res.message || 'Erreur lors de la mise à jour');
      }
    }, 'json').fail(() => {
      alert("Erreur AJAX (update).");
    });
  });

  // Supprimer un rôle
  $('.delete-btn').on('click', function () {
    if (!confirm("Supprimer ce rôle ?")) return;

    const id = $(this).data('id');

    $.post('index.php?page=roles&action=delete', { id }, function (res) {
      if (res.success) {
        alert("Rôle supprimé");
        location.reload();
      } else {
        alert(res.message || 'Erreur lors de la suppression');
      }
    }, 'json').fail(() => {
      alert("Erreur AJAX (delete).");
    });
  });
});
