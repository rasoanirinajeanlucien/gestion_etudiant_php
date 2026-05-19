CREATE DATABASE IF NOT EXISTS fitantanana_mpianatra;
USE fitantanana_mpianatra;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    photo VARCHAR(255) DEFAULT 'default.png',
    bio TEXT,
    telephone VARCHAR(20),
    filiere VARCHAR(100),
    niveau ENUM('L1','L2','L3','M1','M2','Doctorat'),
    date_naissance DATE,
    adresse VARCHAR(255),
    reset_token VARCHAR(255),
    reset_expire DATETIME,
    email_verified TINYINT(1) DEFAULT 0,
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    derniere_connexion DATETIME,
    statut ENUM('actif','inactif','suspendu') DEFAULT 'actif'
);
