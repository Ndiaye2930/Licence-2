$(document).ready(function () {
    console.log("JS Bus chargé ✅");

    let currentPage = 1;
    const modal = new bootstrap.Modal(document.getElementById('busModal'));

    // Chargement initial
    loadBuses(currentPage);

    // Fonction de chargement des bus
    function loadBuses(page = 1) {
        $.get('index.php', {
            page: 'bus',
            action: 'list',
            currentPage: page
        }, function (data) {
            $('#busTableBody').html(data.table);
            $('#paginationContainer').html(data.pagination);
        }, 'json').fail(function(jqXHR, textStatus, errorThrown) {
            console.error("Erreur AJAX loadBuses:", textStatus, errorThrown);
            console.log(jqXHR.responseText);
        });
    }

    // Ouvrir le modal d’ajout
    $('#btn-add').click(function () {
        $('#busForm')[0].reset();
        $('#busId').val('');
        $('#formErrors').addClass('d-none').html('');
        $('#modalTitle').text('Ajouter un bus');
        modal.show();
    });

    // Soumission du formulaire (ajout ou mise à jour)
    $('#busForm').submit(function (e) {
        e.preventDefault();

        const formData = new FormData(this);
        const action = $('#busId').val() ? 'update' : 'store';
        formData.append('page', 'bus');
        formData.append('action', action);

        $.ajax({
            url: 'index.php',
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    modal.hide();
                    loadBuses(currentPage);
                } else {
                    $('#formErrors').removeClass('d-none').html(response.errors.join('<br>'));
                }
            },
            error: function (xhr, status, error) {
                console.error("Erreur de soumission :", error);
                console.log(xhr.responseText);
            }
        });
    });

    // Modifier un bus
    $(document).on('click', '.btn-edit', function () {
        $.get('index.php', {
            page: 'bus',
            action: 'get',
            id: $(this).data('id')
        }, function (data) {
            $('#busId').val(data.id);
            $('#immatriculation').val(data.immatriculation);
            $('#type').val(data.type);
            $('#kilometrage').val(data.kilometrage);
            $('#nombre_places').val(data.nombre_places);
            $('#etat').val(data.etat);
            $('#modalTitle').text('Modifier le bus');
            modal.show();
        }, 'json');
    });

    // Supprimer un bus
    $(document).on('click', '.btn-delete', function () {
        if (confirm("Supprimer ce bus ?")) {
            $.post('index.php', {
                page: 'bus',
                action: 'delete',
                id: $(this).data('id')
            }, function () {
                loadBuses(currentPage);
            }, 'json');
        }
    });

    // Pagination
    $(document).on('click', '.page-link', function (e) {
        e.preventDefault();
        const page = $(this).data('page');
        if (page) loadBuses(page);
    });
});
