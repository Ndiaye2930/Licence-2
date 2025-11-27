document.addEventListener("DOMContentLoaded", function () {
    // Récupérer le rôle de l'utilisateur (exemple : 'Admin', 'RP', 'RT')
    const userRole = localStorage.getItem("userRole") || "Admin"; // Simule une connexion

    // Contenu du dashboard selon le rôle avec les chemins corrects
    const dashboardItems = {
        "Admin": [
            { title: "Bus", icon: "fa-bus", count: 25, path: " bus.html" },
            { title: "Conducteurs", icon: "fa-user", count: 12, path: "conducteurs.html" },
            { title: "Lignes", icon: "fa-road", count: 8, path: "lignes.html" },
            { title: "Stations", icon: "fa-map-marker-alt", count: 15, path: "stations.html" },
            { title: "Arrêts", icon: "fa-stop", count: 20, path: "arrets.html" },
            { title: "Trajets", icon: "fa-calendar-day", count: 30, path: "trajets.html" },
            { title: "Validation des Trajets", icon: "fa-calendar-day", count: 30, path: "validation-trajets.html" },
            { title: "Statistiques", icon: "fa-chart-line", count: "📊", path: "statistiques.html" }
        ],
        "RP": [
            { title: "Bus", icon: "fa-bus", count: 25, path: "bus.html" },
            { title: "Conducteurs", icon: "fa-user", count: 12, path: "conducteurs.html" },
            { title: "Statistiques", icon: "fa-chart-line", count: "📊", path: "statistiques.html" }
        ],
        "RT": [
            { title: "Lignes", icon: "fa-road", count: 8, path: "lignes.html" },
            { title: "Stations", icon: "fa-map-marker-alt", count: 15, path: "stations.html" },
            { title: "Arrêts", icon: "fa-stop", count: 20, path: "arrets.html" },
            { title: "Trajets", icon: "fa-calendar-day", count: 30, path: "trajets.html" },
            { title: "Validation-Trajets", icon: "fa-calendar-day", count: 30, path: "validation-trajets.html" },
            { title: "Statistiques", icon: "fa-chart-line", count: "📊", path: "statistiques.html" }
        ]
    };

    const dashboardContainer = document.getElementById("dashboard-cards");

    // Générer les cartes dynamiquement
    dashboardItems[userRole].forEach(item => {
        const card = document.createElement("div");
        card.className = "col-md-4";
        card.innerHTML = `
            <div class="card">
                <div class="card-header">
                    <i class="fas ${item.icon} card-icon"></i>
                    <h5 class="card-title">${item.title}</h5>
                </div>
                <div class="card-body">
                    <p>Nombre: ${item.count}</p>
                    <a href="${item.path}" class="btn btn-dark">Voir</a>
                </div>
            </div>
        `;
        dashboardContainer.appendChild(card);
    });
});
