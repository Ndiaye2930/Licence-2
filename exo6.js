const http = require("http");
const url= require("url");

const server = http.createServer((req, res) => {
const queryString= url.parse(req.url, true).query;

const nombre1= parseInt(queryString.nombre1);
const nombre2= parseInt(queryString.nombre2);

const somme= nombre1 + nombre2;
res.writeHead(200, {"content-Type": "text/plain"});

res.end(`la somme ${nombre1} et ${nombre2} est egale ${somme}`);

});

server.listen(4445, () => {
console.log('server ecouter par le port 4445');

});