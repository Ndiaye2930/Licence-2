document.getElementById('date').addEventListener('change', updateCharts);

const data = {
    "2025-03-23": {
        lignes: [5, 8, 3],
        busDisponiblesParLigne: [10, 15, 5],
        busEnPanne: [2, 1, 0],
        ticketsVendusParTrajet: [100, 150, 90],
        montantVenduParBusEtLigne: [5000, 7500, 4500]
    },
    "2025-03-24": {
        lignes: [4, 6, 2],
        busDisponiblesParLigne: [9, 13, 6],
        busEnPanne: [1, 2, 0],
        ticketsVendusParTrajet: [120, 180, 110],
        montantVenduParBusEtLigne: [6000, 9000, 5500]
    }
};

function updateCharts() {
    const selectedDate = document.getElementById('date').value;
    const chartData = data[selectedDate] || data["2025-03-23"]; // Default to 2025-03-23 if no data

    updateLignesDisponiblesChart(chartData.lignes);
    updateBusDisponiblesChart(chartData.busDisponiblesParLigne);
    updateBusEnPanneChart(chartData.busEnPanne);
    updateTicketsVendusChart(chartData.ticketsVendusParTrajet);
    updateMontantVenduChart(chartData.montantVenduParBusEtLigne);
}

function updateLignesDisponiblesChart(lignes) {
    const ctx = document.getElementById('lignesDisponiblesChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Ligne 1', 'Ligne 2', 'Ligne 3'],
            datasets: [{
                label: 'Lignes disponibles',
                data: lignes,
                backgroundColor: ['#FF6347', '#FFD700', '#20B2AA'],
                borderColor: ['#FF4500', '#FF8C00', '#2E8B57'],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            scales: {
                x: { grid: { color: '#555' } },
                y: { grid: { color: '#555' } }
            },
            plugins: {
                legend: {
                    labels: { color: '#FFF' }
                }
            }
        }
    });
}

function updateBusDisponiblesChart(busDisponibles) {
    const ctx = document.getElementById('busDisponiblesChart').getContext('2d');
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Ligne 1', 'Ligne 2', 'Ligne 3'],
            datasets: [{
                label: 'Bus disponibles',
                data: busDisponibles,
                backgroundColor: ['#8A2BE2', '#32CD32', '#FF1493'],
                borderColor: ['#6A5ACD', '#228B22', '#C71585'],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    labels: { color: '#FFF' }
                }
            }
        }
    });
}

function updateBusEnPanneChart(busEnPanne) {
    const ctx = document.getElementById('busEnPanneChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Ligne 1', 'Ligne 2', 'Ligne 3'],
            datasets: [{
                label: 'Bus en panne',
                data: busEnPanne,
                backgroundColor: ['#FF0000', '#FF7F50', '#FFFF00'],
                borderColor: ['#B22222', '#FF6347', '#FFD700'],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    labels: { color: '#FFF' }
                }
            }
        }
    });
}

function updateTicketsVendusChart(ticketsVendus) {
    const ctx = document.getElementById('ticketsVendusChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Trajet 1', 'Trajet 2', 'Trajet 3'],
            datasets: [{
                label: 'Tickets vendus',
                data: ticketsVendus,
                backgroundColor: ['#4169E1', '#3CB371', '#FF8C00'],
                borderColor: ['#1E90FF', '#2E8B57', '#FFA500'],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            scales: {
                x: { grid: { color: '#555' } },
                y: { grid: { color: '#555' } }
            },
            plugins: {
                legend: {
                    labels: { color: '#FFF' }
                }
            }
        }
    });
}

function updateMontantVenduChart(montantVendu) {
    const ctx = document.getElementById('montantVenduChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Bus 1', 'Bus 2', 'Bus 3'],
            datasets: [{
                label: 'Montant total des tickets vendus',
                data: montantVendu,
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                borderColor: '#FF6347',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    labels: { color: '#FFF' }
                }
            }
        }
    });
}

// Initial chart update on page load
updateCharts();
