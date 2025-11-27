const http = require('http');

function dessinerTriangle(n) {
let triangle = '';
for (let i = 1; i <= n; i++) {
triangle += '*'.repeat(i) + '\n';
}
return triangle;
}
const server = http.createServer((req, res) => {
res.writeHead(200, { 'Content-Type': 'text/plain' });

const triangle = dessinerTriangle(5);
res.end(triangle);
});

// Le serveur écoute sur le port 10045
server.listen(10045, () => {
console.log('Serveur en écoute sur le port 10045...');
});