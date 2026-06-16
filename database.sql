-- Création et sélection de la base de données
CREATE DATABASE IF NOT EXISTS carnet_notes_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE carnet_notes_db;

-- Table de l'utilisateur unique (Admin)
CREATE TABLE IF NOT EXISTS users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table des notes avec dates
CREATE TABLE IF NOT EXISTS notes (
    id_note INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    content TEXT NOT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL
) ENGINE=InnoDB;

-- Indexation FULLTEXT pour permettre la recherche plein texte (Bonus requis)
ALTER TABLE notes ADD FULLTEXT INDEX idx_search_fulltext (title, content);

-- Insertion du compte admin par défaut (Identifiant: admin | Mot de passe: admin123)
-- Le mot de passe est haché à l'aide de l'algorithme Bcrypt (via password_hash)
INSERT INTO users (username, password) VALUES 
('admin', '$2y$10$mC36L.CymkXgKcl2fXw7gOWeq0bH/6.b.V6yS1.y2B2P9b45OiaEu')
ON DUPLICATE KEY UPDATE username=username;