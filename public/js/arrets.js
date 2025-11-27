$(document).ready(function () {
    let currentPage = 1;
    const modal = new bootstrap.Modal(document.getElementById('arretModal'));

    function loadArrets(page = 1) {
        $.get('index.php', {
            page: 'arrets',
            action: 'list',
            currentPage: page
        }, function (data) {
            $('#arretTableBody').html(data.table);
            $('#paginationContainer').html(data.pagination);
        }, 'json');
    }

    loadArrets(currentPage);

    $('#btn-add').click(function () {
        $('#arretForm')[0].reset();
        $('#arretId').val('');
        $('#modalTitle').text('Ajouter un arrêt');
        $('#formErrors').addClass('d-none').html('');
        modal.show();
    });

    $('#arretForm').submit(function (e) {
        e.preventDefault();

        const formData = new FormData(this);
        const action = $('#arretId').val() ? 'update' : 'store';
        formData.append('page', 'arrets');
        formData.append('action', action);

        $.ajax({
            url: 'index.php',
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function (res) {
                if (res.success) {
                    modal.hide();
                    loadArrets(currentPage);
                } else {
                    $('#formErrors').removeClass('d-none').html(res.errors.join('<br>'));
                }
            }
        });
    });

    $(document).on('click', '.btn-edit', function () {
        $.get('index.php', {
            page: 'arrets',
            action: 'get',
            id: $(this).data('id')
        }, function (data) {
            $('#arretId').val(data.id);
            $('#numero').val(data.numero);
            $('#nom').val(data.nom);
            $('#modalTitle').text('Modifier un arrêt');
            $('#formErrors').addClass('d-none').html('');
            modal.show();
        }, 'json');
    });

    $(document).on('click', '.btn-delete', function () {
        if (confirm("Supprimer cet arrêt ?")) {
            $.post('index.php', {
                page: 'arrets',
                action: 'delete',
                id: $(this).data('id')
            }, function () {
                loadArrets(currentPage);
            }, 'json');
        }
    });

    $(document).on('click', '.page-link', function (e) {
        e.preventDefault();
        const page = $(this).data('page');
        if (page) loadArrets(page);
    });
});
