var http = require('http');

// Fonction pour obtenir la date et l'heure actuelles
function getCurrentDateTime() {
const now = new Date();
return now.toLocaleString(); // Retourne la date et l'heure sous forme lisible
}

// Créer un serveur HTTP
const server = http.createServer((req, res) => {
res.writeHead(200, { 'Content-Type': 'text/plain; charset=utf-8' });
res.end(`Date et heure actuelles : ${getCurrentDateTime()}\n`);
});

// Le serveur écoute sur le port 4000
server.listen(4000, () => {
console.log('Serveur démarré sur le port 4000. Accédez à http://localhost:4000');
});