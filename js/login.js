document.getElementById('loginForm').addEventListener('submit', function(event) {
    event.preventDefault(); // Empêche la soumission classique du formulaire

    // Récupération des valeurs saisies
    const email = document.getElementById('email').value;
    const motDePasse = document.getElementById('motDePasse').value;
    const errorMessage = document.getElementById('error-message');

    // Liste des utilisateurs (pour l'exemple, remplacez par une vraie base de données)
    const utilisateurs = [
        { email: 'admin@example.com', motDePasse: 'admin123', role: 'admin' },
        { email: 'rp@example.com', motDePasse: 'rp123', role: 'rp' },
        { email: 'rt@example.com', motDePasse: 'rt123', role: 'rt' }
    ];

    // Vérification des identifiants
    const utilisateur = utilisateurs.find(user => user.email === email && user.motDePasse === motDePasse);

    if (utilisateur) {
        // Ajout de logs pour débogage
        console.log("Utilisateur trouvé : ", utilisateur);
        console.log("Stockage dans localStorage");

        // Si l'utilisateur est trouvé, on stocke le rôle et l'état d'authentification
        localStorage.setItem('role', utilisateur.role); // Stocke le rôle dans le localStorage
        localStorage.setItem('isAuthenticated', 'true'); // Indique que l'utilisateur est connecté

        // Vérifie si les éléments sont bien stockés
        console.log("role:", localStorage.getItem('role'));
        console.log("isAuthenticated:", localStorage.getItem('isAuthenticated'));

        // Redirige vers le dashboard
        window.location.href = 'dashboard.html'; 
    } else {
        console.log("Identifiants incorrects"); // Affiche dans la console
        errorMessage.style.display = 'block'; // Affiche le message d'erreur si les identifiants sont incorrects
    }
});
