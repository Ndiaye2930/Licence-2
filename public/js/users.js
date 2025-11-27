    $(document).ready(function () {
    // ✅ AJOUT UTILISATEUR
    $('#addForm').on('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(this);

        $.ajax({
        url: 'index.php?page=users&action=store',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function (res) {
            if (res.success) {
            $('#addModal').modal('hide');
            alert('Utilisateur ajouté avec succès.');
            location.reload();
            } else {
            alert(res.message || 'Erreur lors de l’ajout.');
            }
        },
        error: function () {
            alert("Erreur AJAX (store).");
        }
        });
    });

    // ✅ OUVRIR MODAL MODIFIER
    $('.edit-btn').on('click', function () {
        const id = $(this).data('id');
        const nom = $(this).data('nom');
        const prenom = $(this).data('prenom');
        const email = $(this).data('email');
        const role = $(this).data('role');

        $('#userIdEdit').val(id);
        $('#nomEdit').val(nom);
        $('#prenomEdit').val(prenom);
        $('#emailEdit').val(email);
        $('#roleEdit').val(role);

        $('#editModal').modal('show');
    });

    // ✅ MODIFIER UTILISATEUR
    $('#editForm').on('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(this);

        $.ajax({
        url: 'index.php?page=users&action=update',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function (res) {
            if (res.success) {
            $('#editModal').modal('hide');
            alert('Utilisateur mis à jour avec succès.');
            location.reload();
            } else {
            alert(res.message || 'Erreur lors de la mise à jour.');
            }
        },
        error: function () {
            alert("Erreur AJAX (update).");
        }
        });
    });

    // ✅ SUPPRIMER UTILISATEUR
    $('.delete-btn').on('click', function () {
        if (!confirm("Voulez-vous vraiment supprimer cet utilisateur ?")) return;

        const id = $(this).data('id');

        $.post('index.php?page=users&action=delete', { id: id }, function (res) {
        if (res.success) {
            alert("Utilisateur supprimé.");
            location.reload();
        } else {
            alert(res.message || 'Erreur lors de la suppression.');
        }
        }, 'json').fail(() => {
        alert("Erreur AJAX (delete).");
        });
    });
    });
