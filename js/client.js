function reserverTicket() {
    let ligne = document.getElementById("ligne").value;
    let date = document.getElementById("date").value;

    if (!date) {
        alert("Veuillez sélectionner une date !");
        return;
    }

    alert(`Ticket réservé pour la ${ligne} le ${date}`);
}

// Générer un graphique avec Chart.js
const ctx = document.getElementById('statsChart').getContext('2d');
const statsChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Ligne 1', 'Ligne 2'],
        datasets: [{
            label: 'Tickets vendus',
            data: [120, 90],
            backgroundColor: ['#00A8E8', '#FF5733']
        }]
    }
});
