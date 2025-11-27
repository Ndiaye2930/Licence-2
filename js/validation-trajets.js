// Fonction pour charger les trajets depuis localStorage
function chargerTrajets() {
    const trajetsData = JSON.parse(localStorage.getItem("trajets")) || [];
    const trajetSelect = document.getElementById("trajet");
    const trajetTableBody = document.getElementById("trajetTableBody");

    // Vider la table avant de la remplir
    trajetTableBody.innerHTML = '';

    // Remplir la liste déroulante et le tableau
    trajetsData.forEach((trajet, index) => {
        // Remplir la liste déroulante
        const option = document.createElement("option");
        option.value = index;
        option.textContent = `${trajet.date} - Ligne ${trajet.ligne} - Conducteur ${trajet.conducteur}`;
        trajetSelect.appendChild(option);

        // Remplir le tableau
        const row = document.createElement("tr");
        row.innerHTML = `
            <td>${trajet.date}</td>
            <td>${trajet.type}</td>
            <td>${trajet.ligne}</td>
            <td>${trajet.conducteur}</td>
            <td>${trajet.ticketsDisponibles}</td>
            <td>${trajet.ticketsVendus}</td>
        `;
        trajetTableBody.appendChild(row);
    });
}

// Fonction pour valider un trajet et mettre à jour le nombre de tickets vendus
document.getElementById("formValidation").addEventListener("submit", function(event) {
    event.preventDefault();

    const trajetIndex = document.getElementById("trajet").value;
    const ticketsReels = document.getElementById("ticketsReels").value;

    // Charger les trajets depuis localStorage
    const trajetsData = JSON.parse(localStorage.getItem("trajets")) || [];

    if (trajetIndex === "") {
        alert("Veuillez sélectionner un trajet.");
        return;
    }

    const trajet = trajetsData[trajetIndex];

    // Mettre à jour le nombre de tickets réellement vendus
    trajet.ticketsVendus = ticketsReels;

    // Sauvegarder les trajets mis à jour dans localStorage
    localStorage.setItem("trajets", JSON.stringify(trajetsData));

    alert("Trajet validé et tickets réellement vendus mis à jour.");
    document.getElementById("formValidation").reset();

    // Recharger la liste des trajets pour afficher les modifications
    chargerTrajets();
});

// Charger les trajets au chargement de la page
window.onload = function() {
    chargerTrajets();
};
