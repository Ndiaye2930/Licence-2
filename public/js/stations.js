$(document).ready(function () {
    console.log("JS Station chargé ✅");

    let currentPage = 1;
    const modal = new bootstrap.Modal(document.getElementById('stationModal'));

    // ✅ Chargement des stations au démarrage
    loadStations(currentPage);

    function loadStations(page = 1) {
        $.get('index.php', {
            page: 'stations',
            action: 'list',
            currentPage: page
        }, function (data) {
            $('#stationTableBody').html(data.table);
            $('#paginationContainer').html(data.pagination);
        }, 'json').fail(function (xhr, status, error) {
            console.error("Erreur AJAX loadStations:", error);
            console.log(xhr.responseText);
        });
    }

    // ✅ Ouvrir le modal d’ajout
    $('#btn-add').click(function () {
        $('#stationForm')[0].reset();
        $('#stationId').val('');
        $('#formErrors').addClass('d-none').html('');
        $('#modalTitle').text('Ajouter une station');
        modal.show();
    });

    // ✅ Soumission du formulaire
    $('#stationForm').submit(function (e) {
        e.preventDefault();
        const formData = new FormData(this);
        const action = $('#stationId').val() ? 'update' : 'store';
        formData.append('page', 'stations');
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
                    loadStations(currentPage);
                } else {
                    $('#formErrors').removeClass('d-none').html(response.errors.join('<br>'));
                }
            },
            error: function (xhr) {
                console.error("Erreur serveur:", xhr.responseText);
            }
        });
    });

    // ✅ Modifier une station
    $(document).on('click', '.btn-edit', function () {
        $.get('index.php', {
            page: 'stations',
            action: 'get',
            id: $(this).data('id')
        }, function (data) {
            $('#stationId').val(data.id);
            $('#numero').val(data.numero);
            $('#nom').val(data.nom);
            $('#adresse').val(data.adresse);
            $('#modalTitle').text('Modifier la station');
            modal.show();
        }, 'json');
    });

    // ✅ Supprimer une station
    $(document).on('click', '.btn-delete', function () {
        if (confirm("Supprimer cette station ?")) {
            $.post('index.php', {
                page: 'stations',
                action: 'delete',
                id: $(this).data('id')
            }, function () {
                loadStations(currentPage);
            }, 'json');
        }
    });

    // ✅ Pagination
    $(document).on('click', '.page-link', function (e) {
        e.preventDefault();
        const page = $(this).data('page');
        if (page) loadStations(page);
    });
});
