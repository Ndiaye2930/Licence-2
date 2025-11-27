 // Fonction pour afficher les lignes
function afficherLignes() {
    const lignesData = JSON.parse(localStorage.getItem("lignes")) || [];
    const tableBody = document.getElementById("lignesTableBody");
    tableBody.innerHTML = '';  // Effacer les lignes existantes

    lignesData.forEach((ligne, index) => {
        const row = document.createElement("tr");

        row.innerHTML = `
            <td>${index + 1}</td>
            <td>${ligne.numero}</td>
            <td>${ligne.kilometres} km</td>
            <td>${ligne.tarif} FCFA</td>
            <td>
                <button class="btn btn-dark btn-sm" onclick="modifierLigne(${index})">Modifier</button>
                <button class="btn btn-danger btn-sm" onclick="supprimerLigne(${index})">Supprimer</button>
            </td>
        `;
        tableBody.appendChild(row);
    });
}

// Fonction pour ajouter une ligne
function ajouterLigne() {
    // Réinitialiser les valeurs du formulaire
    document.getElementById("numero").value = '';
    document.getElementById("kilometres").value = '';
    document.getElementById("tarif").value = '';
    document.getElementById("ligneId").value = '';

    const modal = new bootstrap.Modal(document.getElementById('modalAjouterLigne'));
    modal.show();
}

// Fonction pour modifier une ligne
function modifierLigne(index) {
    const lignesData = JSON.parse(localStorage.getItem("lignes")) || [];
    const ligne = lignesData[index];

    document.getElementById("numero").value = ligne.numero;
    document.getElementById("kilometres").value = ligne.kilometres;
    document.getElementById("tarif").value = ligne.tarif;
    document.getElementById("ligneId").value = index;

    const modal = new bootstrap.Modal(document.getElementById('modalAjouterLigne'));
    modal.show();
}

// Fonction pour supprimer une ligne
function supprimerLigne(index) {
    const lignesData = JSON.parse(localStorage.getItem("lignes")) || [];
    lignesData.splice(index, 1);  // Supprimer la ligne à l'index spécifié
    localStorage.setItem("lignes", JSON.stringify(lignesData));
    afficherLignes();  // Actualiser la table
}

// Fonction de soumission du formulaire pour ajouter/modifier une ligne
document.getElementById("formAjouterLigne").addEventListener("submit", function(event) {
    event.preventDefault();

    const numero = document.getElementById("numero").value;
    const kilometres = document.getElementById("kilometres").value;
    const tarif = document.getElementById("tarif").value;
    const ligneId = document.getElementById("ligneId").value;

    let lignesData = JSON.parse(localStorage.getItem("lignes")) || [];

    if (ligneId === "") {
        // Ajouter une nouvelle ligne
        const newLigne = { numero, kilometres, tarif };
        lignesData.push(newLigne);
        localStorage.setItem("lignes", JSON.stringify(lignesData));
    } else {
        // Modifier une ligne existante
        lignesData[ligneId] = { numero, kilometres, tarif };
        localStorage.setItem("lignes", JSON.stringify(lignesData));
    }

    const modal = bootstrap.Modal.getInstance(document.getElementById('modalAjouterLigne'));
    modal.hide();
    afficherLignes();  // Actualiser la table après modification/ajout
});

// Afficher les lignes au chargement de la page
window.onload = function() {
    afficherLignes();
};
