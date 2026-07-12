CREATE DATABASE IF NOT EXISTS lashmanager;
USE lashmanager;

CREATE TABLE IF NOT EXISTS prestations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_client VARCHAR(255) NOT NULL,
    numero_cabine INT NOT NULL,
    nombre_seances INT NOT NULL,
    type_pose ENUM('STANDARD', 'CONFORT', 'SUITE') NOT NULL,
    statut ENUM('VALIDEE', 'ANNULEE') DEFAULT 'VALIDEE'
);