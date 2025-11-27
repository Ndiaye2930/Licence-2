$(document).ready(function () {
    let currentPage = 1;
    const modal = new bootstrap.Modal(document.getElementById('conducteurModal'));
console.log("JS chargé ✅");

function loadConducteurs(page = 1) {
    $.get('index.php', {
        page: 'conducteurs',     // 👍 route vers le bon contrôleur
        action: 'list',
        p: page                  // ✅ pas 'page', mais 'p' pour éviter le conflit
    }, function (data) {
        console.log("Données reçues :", data);
        $('#conducteurTableBody').html(data.table);
        $('#paginationContainer').html(data.pagination);
        currentPage = page;
    }, 'json').fail(function(jqXHR, textStatus, errorThrown) {
        console.error("Erreur AJAX:", textStatus, errorThrown);
        console.log(jqXHR.responseText);
    });
}



    loadConducteurs();

    $('#btn-add').click(function () {
        $('#conducteurForm')[0].reset();
        $('#conducteurId').val('');
        $('.modal-title').text('Ajouter un conducteur');
        $('#formErrors').addClass('d-none').html('');
        modal.show();
    });

    $('#conducteurForm').submit(function (e) {
        e.preventDefault();
        const formData = new FormData(this);
        const id = $('#conducteurId').val();
        const action = id ? 'update' : 'store';
        formData.append('page', 'conducteurs');
        formData.append('action', action);

        $.ajax({
            url: 'index.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function (res) {
                if (res.success) {
                    modal.hide();
                    loadConducteurs(currentPage);
                } else {
                    $('#formErrors').removeClass('d-none').html(res.errors.join('<br>'));
                }
            }
        });
    });

    $(document).on('click', '.btn-edit', function () {
        const id = $(this).data('id');
        $.get('index.php', { page: 'conducteurs', action: 'get', id }, function (data) {
            $('#conducteurId').val(data.id);
            $('[name="nom"]').val(data.nom);
            $('[name="prenom"]').val(data.prenom);
            $('[name="telephone"]').val(data.telephone);
            $('[name="type_permis"]').val(data.type_permis);
            $('.modal-title').text('Modifier le conducteur');
            modal.show();
        }, 'json');
    });

    $(document).on('click', '.btn-delete', function () {
        if (confirm("Confirmer la suppression ?")) {
            const id = $(this).data('id');
            $.post('index.php', { page: 'conducteurs', action: 'delete', id }, function () {
                loadConducteurs(currentPage);
            }, 'json');
        }
    });

    $(document).on('click', '.page-link', function (e) {
        e.preventDefault();
        const page = $(this).data('page');
        if (page) loadConducteurs(page);
    });
});
