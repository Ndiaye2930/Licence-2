 // Fonction pour charger les arrêts depuis localStorage
function chargerLocalStorage() {
    const data = localStorage.getItem('arrets');
    return data ? JSON.parse(data) : [];
}

// Fonction pour sauvegarder les arrêts dans localStorage
function sauvegarderLocalStorage() {
    localStorage.setItem('arrets', JSON.stringify(arrets));
}

// Initialisation des arrêts au chargement de la page
let arrets = chargerLocalStorage();

// Fonction pour afficher les arrêts dans le tableau
function afficherArrets() {
    const tableBody = document.getElementById('arretsTableBody');
    tableBody.innerHTML = '';

    arrets.forEach((arret, index) => {
        const row = `<tr>
            <td>${index + 1}</td>
            <td>${arret.numero}</td>
            <td>${arret.nom}</td>
            <td>${arret.adresse}</td>
            <td>
                <button class="btn btn-dark btn-sm" onclick="modifierArret(${arret.id})">Modifier</button>
                <button class="btn btn-danger btn-sm" onclick="supprimerArret(${arret.id})">Supprimer</button>
            </td>
        </tr>`;
        tableBody.innerHTML += row;
    });
}

// Afficher les arrêts au chargement de la page
afficherArrets();

// Fonction pour ajouter ou modifier un arrêt
document.getElementById('formAjouterArret').addEventListener('submit', function (e) {
    e.preventDefault();

    const numero = document.getElementById('numero').value.trim();
    const nom = document.getElementById('nom').value.trim();
    const adresse = document.getElementById('adresse').value.trim();
    const arretId = document.getElementById('arretId').value;

    if (!numero || !nom || !adresse) {
        alert('Veuillez remplir tous les champs.');
        return;
    }

    if (arretId) {
        // Modifier un arrêt existant
        const arretIndex = arrets.findIndex(a => a.id == arretId);
        if (arretIndex !== -1) {
            arrets[arretIndex] = { id: parseInt(arretId), numero, nom, adresse };
            alert('Arrêt modifié avec succès !');
        }
    } else {
        // Ajouter un nouvel arrêt
        const newArret = { id: Date.now(), numero, nom, adresse };
        arrets.push(newArret);
        alert('Arrêt ajouté avec succès !');
    }

    // Sauvegarder et rafraîchir l'affichage
    sauvegarderLocalStorage();
    afficherArrets();

    // Réinitialiser le formulaire
    document.getElementById('formAjouterArret').reset();
    document.getElementById('arretId').value = '';

    // Fermer le modal
    bootstrap.Modal.getInstance(document.getElementById('modalAjouterArret')).hide();
});

// Fonction pour remplir le formulaire lors de la modification
window.modifierArret = function(id) {
    const arret = arrets.find(a => a.id === id);
    if (arret) {
        document.getElementById('numero').value = arret.numero;
        document.getElementById('nom').value = arret.nom;
        document.getElementById('adresse').value = arret.adresse;
        document.getElementById('arretId').value = arret.id;

        // Ouvrir le modal
        new bootstrap.Modal(document.getElementById('modalAjouterArret')).show();
    }
};

// Fonction pour supprimer un arrêt
window.supprimerArret = function(id) {
    if (confirm('Voulez-vous vraiment supprimer cet arrêt ?')) {
        arrets = arrets.filter(a => a.id !== id);
        sauvegarderLocalStorage();
        afficherArrets();
        alert('Arrêt supprimé avec succès !');
    }
};
