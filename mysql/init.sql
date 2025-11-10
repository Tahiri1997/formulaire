-- Création de la base de données
CREATE DATABASE IF NOT EXISTS formulaire_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE formulaire_db;

-- Création de la table contacts
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    commentaire TEXT NOT NULL,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_date (date_creation)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertion de données de test (optionnel)
INSERT INTO contacts (nom, prenom, email, commentaire) VALUES
('Dupont', 'Jean', 'jean.dupont@example.com', 'Ceci est un message de test.'),
('Martin', 'Marie', 'marie.martin@example.com', 'Bonjour, j''aimerais plus d''informations.'),
('Bernard', 'Pierre', 'pierre.bernard@example.com', 'Merci pour votre service excellent !');

-- Afficher les tables créées
SHOW TABLES;