-- 🔐 Rôles des utilisateurs
CREATE TABLE roles (
  id SERIAL PRIMARY KEY,
  libelle VARCHAR(50) NOT NULL
);

-- 👤 Utilisateurs
CREATE TABLE users (
  id SERIAL PRIMARY KEY,
  nom VARCHAR(50),
  prenom VARCHAR(50),
  email VARCHAR(100) UNIQUE NOT NULL,
  password TEXT NOT NULL,
  photo TEXT,
  role_id INTEGER REFERENCES roles(id)
);

-- 🚌 Bus
CREATE TABLE bus (
  id SERIAL PRIMARY KEY,
  immatriculation VARCHAR(20) UNIQUE NOT NULL,
  type VARCHAR(20) CHECK (type IN ('Tata', 'Car Rapide', 'DDK')) NOT NULL,
  kilometrage INTEGER,
  nombre_places INTEGER,
  etat VARCHAR(30) DEFAULT 'En circulation',  -- ou 'Hors circulation'
  motif_arret TEXT
);

-- 🧑‍✈️ Conducteurs
CREATE TABLE conducteurs (
  id SERIAL PRIMARY KEY,
  matricule VARCHAR(20) UNIQUE NOT NULL,
  nom VARCHAR(50),
  prenom VARCHAR(50),
  telephone VARCHAR(20),
  type_permis VARCHAR(10) CHECK (type_permis IN ('Lourd', 'Leger'))
);

-- 🛣️ Lignes
CREATE TABLE lignes (
  id SERIAL PRIMARY KEY,
  numero VARCHAR(10) UNIQUE NOT NULL,
  kilometrage INTEGER,
  tarif NUMERIC(8,2)
);

-- 🏙️ Stations
CREATE TABLE stations (
  id SERIAL PRIMARY KEY,
  numero VARCHAR(10) UNIQUE NOT NULL,
  nom VARCHAR(50),
  adresse TEXT
);

-- 🛑 Arrêts
CREATE TABLE arrets (
  id SERIAL PRIMARY KEY,
  numero VARCHAR(10) UNIQUE NOT NULL,
  nom VARCHAR(50)
);

-- 🔁 Association lignes <-> arrêts (n-n)
CREATE TABLE ligne_arret (
  ligne_id INTEGER REFERENCES lignes(id) ON DELETE CASCADE,
  arret_id INTEGER REFERENCES arrets(id) ON DELETE CASCADE,
  PRIMARY KEY (ligne_id, arret_id)
);

-- 🚍 Trajets
CREATE TABLE trajets (
  id SERIAL PRIMARY KEY,
  date DATE NOT NULL,
  type VARCHAR(10) CHECK (type IN ('Aller', 'Retour')),
  nb_tickets_dispo INTEGER,
  nb_tickets_vendus INTEGER DEFAULT 0,
  valide BOOLEAN DEFAULT FALSE,
  ligne_id INTEGER REFERENCES lignes(id),
  conducteur_id INTEGER REFERENCES conducteurs(id),
  bus_id INTEGER REFERENCES bus(id),
  station_depart_id INTEGER REFERENCES stations(id),
  station_arrivee_id INTEGER REFERENCES stations(id)
);

-- 🎟️ Tickets (pour clients)
CREATE TABLE tickets (
  id SERIAL PRIMARY KEY,
  user_id INTEGER REFERENCES users(id),
  trajet_id INTEGER REFERENCES trajets(id),
  date_achat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  montant NUMERIC(8,2),
  numero_ticket VARCHAR(50) UNIQUE
);

-- 📝 Historique des connexions / logs
CREATE TABLE logs (
  id SERIAL PRIMARY KEY,
  user_id INTEGER REFERENCES users(id),
  action TEXT,
  ip_adresse TEXT,
  date_log TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
