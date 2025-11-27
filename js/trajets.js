 // Fonction pour charger les lignes disponibles depuis localStorage
function chargerLignes() {
    const lignesData = JSON.parse(localStorage.getItem("lignes")) || [];
    const ligneSelect = document.getElementById("ligne");

    lignesData.forEach((ligne, index) => {
        const option = document.createElement("option");
        option.value = index;
        option.textContent = `${ligne.numero} - ${ligne.kilometres} km - ${ligne.tarif} FCFA`;
        ligneSelect.appendChild(option);
    });
}

// Fonction pour charger les conducteurs disponibles depuis localStorage
function chargerConducteurs() {
    const conducteursData = JSON.parse(localStorage.getItem("conducteurs")) || [];
    const conducteurSelect = document.getElementById("conducteur");

    conducteursData.forEach((conducteur, index) => {
        const option = document.createElement("option");
        option.value = index;
        option.textContent = `${conducteur.prenom} ${conducteur.nom} - ${conducteur.typePermis}`;
        conducteurSelect.appendChild(option);
    });
}

// Fonction pour planifier un trajet
document.getElementById("formPlanification").addEventListener("submit", function(event) {
    event.preventDefault();

    const type = document.getElementById("type").value;
    const ligneIndex = document.getElementById("ligne").value;
    const conducteurIndex = document.getElementById("conducteur").value;
    const date = document.getElementById("date").value;
    const tickets = document.getElementById("tickets").value;

    // Charger les données des lignes et des conducteurs
    const lignesData = JSON.parse(localStorage.getItem("lignes")) || [];
    const conducteursData = JSON.parse(localStorage.getItem("conducteurs")) || [];

    // Vérifier que la ligne et le conducteur existent
    const ligne = lignesData[ligneIndex];
    const conducteur = conducteursData[conducteurIndex];

    if (!ligne || !conducteur) {
        alert("Veuillez sélectionner une ligne et un conducteur valides.");
        return;
    }

    // Vérifier que le conducteur n'a pas déjà un trajet dans la journée
    const trajetsData = JSON.parse(localStorage.getItem("trajets")) || [];
    const trajetExist = trajetsData.some(trajet => trajet.conducteurId == conducteurIndex && trajet.date === date);

    if (trajetExist) {
        alert("Ce conducteur est déjà affecté à un trajet ce jour-là.");
        return;
    }

    // Créer un objet trajet
    const trajet = {
        type: type,
        ligne: ligne.numero,
        conducteur: conducteur.nom + " " + conducteur.prenom,
        conducteurId: conducteurIndex,
        date: date,
        ticketsDisponibles: tickets,
        ticketsVendus: 0
    };

    // Ajouter le trajet dans le tableau des trajets
    trajetsData.push(trajet);
    localStorage.setItem("trajets", JSON.stringify(trajetsData));

    // Confirmation et réinitialisation du formulaire
    alert("Trajet planifié avec succès !");
    document.getElementById("formPlanification").reset();
});

// Charger les lignes et les conducteurs dès que la page est prête
window.onload = function() {
    chargerLignes();
    chargerConducteurs();
};
