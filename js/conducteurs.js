 // Sélectionner l'élément du formulaire
const formAjouterConducteur = document.getElementById("formAjouterConducteur");
const conducteursTableBody = document.getElementById("conducteursTableBody");

// Fonction pour récupérer les conducteurs stockés
function recupererConducteurs() {
    const conducteursData = JSON.parse(localStorage.getItem("conducteurs")) || [];
    afficherConducteurs(conducteursData);
}

// Fonction pour afficher les conducteurs dans la table
function afficherConducteurs(conducteursData) {
    conducteursTableBody.innerHTML = ""; // Effacer la table avant de réafficher
    conducteursData.forEach((conducteur, index) => {
        const row = document.createElement("tr");
        row.innerHTML = `
            <td>${conducteur.matricule}</td>
            <td>${conducteur.nom}</td>
            <td>${conducteur.prenom}</td>
            <td>${conducteur.telephone}</td>
            <td>${conducteur.typePermis}</td>
            <td>
                <button class="btn btn-dark" onclick="modifierConducteur(${index})">Modifier</button>
                <button class="btn btn-danger" onclick="supprimerConducteur(${index})">Supprimer</button>
            </td>
        `;
        conducteursTableBody.appendChild(row);
    });
}

// Fonction pour ajouter ou modifier un conducteur
formAjouterConducteur.addEventListener("submit", function(e) {
    e.preventDefault();

    const matricule = document.getElementById("matricule").value;
    const nom = document.getElementById("nom").value;
    const prenom = document.getElementById("prenom").value;
    const telephone = document.getElementById("telephone").value;
    const typePermis = document.getElementById("typePermis").value;

    const conducteur = {
        matricule,
        nom,
        prenom,
        telephone,
        typePermis
    };

    const conducteurId = document.getElementById("conducteurId").value;

    // Si un ID est présent, on modifie un conducteur existant
    if (conducteurId) {
        const conducteursData = JSON.parse(localStorage.getItem("conducteurs")) || [];
        conducteursData[conducteurId] = conducteur;
        localStorage.setItem("conducteurs", JSON.stringify(conducteursData));
        document.getElementById("modalAjouterConducteur").querySelector("button[data-bs-dismiss]").click();
        recupererConducteurs();
    } else {
        // Sinon, on ajoute un nouveau conducteur
        const conducteursData = JSON.parse(localStorage.getItem("conducteurs")) || [];
        conducteursData.push(conducteur);
        localStorage.setItem("conducteurs", JSON.stringify(conducteursData));
        recupererConducteurs();
        document.getElementById("modalAjouterConducteur").querySelector("button[data-bs-dismiss]").click();
    }

    formAjouterConducteur.reset(); // Réinitialiser le formulaire
});

// Fonction pour modifier un conducteur
function modifierConducteur(index) {
    const conducteursData = JSON.parse(localStorage.getItem("conducteurs")) || [];
    const conducteur = conducteursData[index];

    document.getElementById("matricule").value = conducteur.matricule;
    document.getElementById("nom").value = conducteur.nom;
    document.getElementById("prenom").value = conducteur.prenom;
    document.getElementById("telephone").value = conducteur.telephone;
    document.getElementById("typePermis").value = conducteur.typePermis;
    document.getElementById("conducteurId").value = index;

    const modal = new bootstrap.Modal(document.getElementById('modalAjouterConducteur'));
    modal.show();
}

// Fonction pour supprimer un conducteur
function supprimerConducteur(index) {
    const conducteursData = JSON.parse(localStorage.getItem("conducteurs")) || [];
    conducteursData.splice(index, 1);
    localStorage.setItem("conducteurs", JSON.stringify(conducteursData));
    recupererConducteurs();
}

// Charger les conducteurs lorsque la page se charge
window.onload = function() {
    recupererConducteurs();
};
