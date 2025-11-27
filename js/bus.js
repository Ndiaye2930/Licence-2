 // Sélectionner l'élément du formulaire
const formAjouterBus = document.getElementById("formAjouterBus");
const busTableBody = document.getElementById("busTableBody");

// Fonction pour récupérer les bus stockés
function recupererBus() {
    const busData = JSON.parse(localStorage.getItem("bus")) || [];
    afficherBus(busData);
}

// Fonction pour afficher les bus dans la table
function afficherBus(busData) {
    busTableBody.innerHTML = ""; // Effacer la table avant de réafficher
    busData.forEach((bus, index) => {
        const row = document.createElement("tr");
        row.innerHTML = `
            <td>${bus.immatriculation}</td>
            <td>${bus.type}</td>
            <td>${bus.kilometrage}</td>
            <td>${bus.nombre_places}</td>
            <td>${bus.etat}</td>
            <td>
                <button class="btn btn-dark" onclick="modifierBus(${index})">Modifier</button>
                <button class="btn btn-danger" onclick="supprimerBus(${index})">Supprimer</button>
            </td>
        `;
        busTableBody.appendChild(row);
    });
}

// Fonction pour ajouter ou modifier un bus
formAjouterBus.addEventListener("submit", function(e) {
    e.preventDefault();

    const immatriculation = document.getElementById("immatriculation").value;
    const type = document.getElementById("type").value;
    const kilometrage = document.getElementById("kilometrage").value;
    const nombre_places = document.getElementById("nombre_places").value;
    const etat = document.getElementById("etat").value;

    const bus = {
        immatriculation,
        type,
        kilometrage,
        nombre_places,
        etat
    };

    const busId = document.getElementById("busId").value;

    // Si un ID est présent, on modifie un bus existant
    if (busId) {
        const busData = JSON.parse(localStorage.getItem("bus")) || [];
        busData[busId] = bus;
        localStorage.setItem("bus", JSON.stringify(busData));
        document.getElementById("modalAjouterBus").querySelector("button[data-bs-dismiss]").click();
        recupererBus();
    } else {
        // Sinon, on ajoute un nouveau bus
        const busData = JSON.parse(localStorage.getItem("bus")) || [];
        busData.push(bus);
        localStorage.setItem("bus", JSON.stringify(busData));
        recupererBus();
        document.getElementById("modalAjouterBus").querySelector("button[data-bs-dismiss]").click();
    }

    formAjouterBus.reset(); // Réinitialiser le formulaire
});

// Fonction pour modifier un bus
function modifierBus(index) {
    const busData = JSON.parse(localStorage.getItem("bus")) || [];
    const bus = busData[index];

    document.getElementById("immatriculation").value = bus.immatriculation;
    document.getElementById("type").value = bus.type;
    document.getElementById("kilometrage").value = bus.kilometrage;
    document.getElementById("nombre_places").value = bus.nombre_places;
    document.getElementById("etat").value = bus.etat;
    document.getElementById("busId").value = index;

    const modal = new bootstrap.Modal(document.getElementById('modalAjouterBus'));
    modal.show();
}

// Fonction pour supprimer un bus
function supprimerBus(index) {
    const busData = JSON.parse(localStorage.getItem("bus")) || [];
    busData.splice(index, 1);
    localStorage.setItem("bus", JSON.stringify(busData));
    recupererBus();
}

// Charger les bus lorsque la page se charge
window.onload = function() {
    recupererBus();
};
