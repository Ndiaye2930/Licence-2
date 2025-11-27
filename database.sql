CREATE DATABASE IF NOT EXISTS crud_modal_mvc;
USE crud_modal_mvc;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    age INT NOT NULL,
    telephone VARCHAR(20) NOT NULL,
    genre ENUM('Femme', 'Homme') NOT NULL,
    photo VARCHAR(255) DEFAULT NULL
);
