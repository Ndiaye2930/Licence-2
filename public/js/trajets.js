$(document).ready(function () {
  // Quand on clique sur le bouton "Valider"
  $('.valider-btn').on('click', function () {
    const trajetId = $(this).data('id');
    const ticketsDispo = $(this).data('dispo'); // valeur ajoutée dans le bouton

    $('#trajetIdInput').val(trajetId);
    $('#validationForm').data('dispo', ticketsDispo); // on stocke dans le formulaire
    $('#validationModal').modal('show'); // Ouvre le modal Bootstrap
  });

  // Soumission du formulaire de validation
  $('#validationForm').on('submit', function (e) {
    e.preventDefault();

    const ticketsVendus = parseInt($(this).find('input[name="nb_tickets"]').val());
    const ticketsDispo = parseInt($(this).data('dispo'));

    if (ticketsVendus > ticketsDispo) {
      alert("Le nombre de tickets vendus ne peut pas dépasser le nombre de tickets disponibles (" + ticketsDispo + ").");
      return;
    }

    const data = $(this).serialize();

    $.post('index.php?page=trajets&action=valider', data, function (res) {
      if (res.success) {
        alert('Trajet validé avec succès');
        location.reload(); // Recharge la page pour voir les changements
      } else {
        alert(res.message || 'Erreur lors de la validation');
      }
    }, 'json').fail(function () {
      alert("Une erreur s'est produite lors de la validation.");
    });
  });
});
