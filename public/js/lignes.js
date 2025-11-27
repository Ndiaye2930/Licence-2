$(document).ready(function () {
    console.log("JS Lignes chargé ✅");

    let currentPage = 1;
    const modal = new bootstrap.Modal(document.getElementById('ligneModal'));

    // ➤ Charger lignes dès le départ
    loadLignes(currentPage);

    function loadLignes(page = 1) {
        $.get('index.php', {
            page: 'lignes',
            action: 'list',
            currentPage: page
        }, function (data) {
            $('#ligneTableBody').html(data.table);
            $('#paginationContainer').html(data.pagination);
        }, 'json').fail(function (xhr) {
            console.error("Erreur AJAX :", xhr.responseText);
        });
    }

    // ➤ Ouvrir modal ajout
    $('#btn-add').click(function () {
        $('#ligneForm')[0].reset();
        $('#ligneId').val('');
        $('#formErrors').addClass('d-none').html('');
        $('#modalTitle').text("Ajouter une ligne");
        modal.show();
    });

    // ➤ Soumission formulaire
    $('#ligneForm').submit(function (e) {
        e.preventDefault();
        const formData = new FormData(this);
        const action = $('#ligneId').val() ? 'update' : 'store';
        formData.append('page', 'lignes');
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
                    loadLignes(currentPage);
                } else {
                    $('#formErrors').removeClass('d-none').html(response.errors.join('<br>'));
                }
            },
            error: function (xhr) {
                console.log(xhr.responseText);
            }
        });
    });

    // ➤ Modifier
    $(document).on('click', '.btn-edit', function () {
        $.get('index.php', {
            page: 'lignes',
            action: 'get',
            id: $(this).data('id')
        }, function (data) {
            $('#ligneId').val(data.id);
            $('#numero').val(data.numero);
            $('#kilometrage').val(data.kilometrage);
            $('#tarif').val(data.tarif);
            $('#modalTitle').text("Modifier la ligne");
            modal.show();
        }, 'json');
    });

    // ➤ Supprimer
    $(document).on('click', '.btn-delete', function () {
        if (confirm("Supprimer cette ligne ?")) {
            $.post('index.php', {
                page: 'lignes',
                action: 'delete',
                id: $(this).data('id')
            }, function () {
                loadLignes(currentPage);
            }, 'json');
        }
    });

    // ➤ Pagination
    $(document).on('click', '.page-link', function (e) {
        e.preventDefault();
        const page = $(this).data('page');
        if (page) loadLignes(page);
    });
});
