// Fonction pour afficher les stations
function afficherStations() {
    const stationsData = JSON.parse(localStorage.getItem("stations")) || [];
    const tableBody = document.getElementById("stationsTableBody");
    tableBody.innerHTML = '';  // Effacer les lignes existantes

    stationsData.forEach((station, index) => {
        const row = document.createElement("tr");

        row.innerHTML = `
            <td>${index + 1}</td>
            <td>${station.numero}</td>
            <td>${station.nom}</td>
            <td>${station.adresse}</td>
            <td>
                <button class="btn btn-dark btn-sm" onclick="modifierStation(${index})">Modifier</button>
                <button class="btn btn-danger btn-sm" onclick="supprimerStation(${index})">Supprimer</button>
            </td>
        `;
        tableBody.appendChild(row);
    });
}

// Fonction pour ajouter une station
function ajouterStation() {
    // Réinitialiser les valeurs du formulaire
    document.getElementById("numero").value = '';
    document.getElementById("nom").value = '';
    document.getElementById("adresse").value = '';
    document.getElementById("stationId").value = '';

    const modal = new bootstrap.Modal(document.getElementById('modalAjouterStation'));
    modal.show();
}

// Fonction pour modifier une station
function modifierStation(index) {
    const stationsData = JSON.parse(localStorage.getItem("stations")) || [];
    const station = stationsData[index];

    document.getElementById("numero").value = station.numero;
    document.getElementById("nom").value = station.nom;
    document.getElementById("adresse").value = station.adresse;
    document.getElementById("stationId").value = index;

    const modal = new bootstrap.Modal(document.getElementById('modalAjouterStation'));
    modal.show();
}

// Fonction pour supprimer une station
function supprimerStation(index) {
    const stationsData = JSON.parse(localStorage.getItem("stations")) || [];
    stationsData.splice(index, 1);  // Supprimer la station à l'index spécifié
    localStorage.setItem("stations", JSON.stringify(stationsData));
    afficherStations();  // Actualiser la table
}

// Fonction de soumission du formulaire pour ajouter/modifier une station
document.getElementById("formAjouterStation").addEventListener("submit", function(event) {
    event.preventDefault();

    const numero = document.getElementById("numero").value;
    const nom = document.getElementById("nom").value;
    const adresse = document.getElementById("adresse").value;
    const stationId = document.getElementById("stationId").value;

    let stationsData = JSON.parse(localStorage.getItem("stations")) || [];

    if (stationId === "") {
        // Ajouter une nouvelle station
        const newStation = { numero, nom, adresse };
        stationsData.push(newStation);
        localStorage.setItem("stations", JSON.stringify(stationsData));
    } else {
        // Modifier une station existante
        stationsData[stationId] = { numero, nom, adresse };
        localStorage.setItem("stations", JSON.stringify(stationsData));
    }

    const modal = bootstrap.Modal.getInstance(document.getElementById('modalAjouterStation'));
    modal.hide();
    afficherStations();  // Actualiser la table après modification/ajout
});

// Afficher les stations au chargement de la page
window.onload = function() {
    afficherStations();
};
