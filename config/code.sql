CREATE DATABASE IF NOT EXISTS bibliotheque_Jules CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE bibliotheque_Jules;

-- Création des tables
CREATE TABLE IF NOT EXISTS roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role_id INT NOT NULL,
    FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS livres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    auteur VARCHAR(255) NOT NULL,
    description TEXT,
    couverture VARCHAR(255),
    nombre_exemplaires INT DEFAULT 0,
    INDEX idx_auteur (auteur)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    livre_id INT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (livre_id) REFERENCES livres(id),
    UNIQUE(user_id, livre_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS emprunts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    livre_id INT NOT NULL,
    date_emprunt DATE NOT NULL,
    date_retour_prevue DATE NOT NULL,
    date_retour_effective DATE DEFAULT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (livre_id) REFERENCES livres(id)
) ENGINE=InnoDB;

-- Données initiales
INSERT INTO roles (nom) VALUES 
('admin'), 
('lecteur');

-- Compte administrateur par défaut
INSERT INTO users (nom, email, password, role_id) VALUES 
('Administrateur', 'admin@biblio.fr', '$2y$10$VxqWA6Y8Jwr3zq7b6Zz8U.9g7E6m1Q7f3kZ7JvRlN9d0mX1JvWZGK', 1);
