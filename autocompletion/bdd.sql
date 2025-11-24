-- Création de la base de données
CREATE DATABASE IF NOT EXISTS autocompletion;
USE autocompletion;

-- Création de la table "suggestions"
CREATE TABLE IF NOT EXISTS suggestions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    suggestion VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insertion des personnages One Piece
INSERT INTO suggestions (suggestion) VALUES
('Monkey D. Luffy'),
('Roronoa Zoro'),
('Nami'),
('Usopp'),
('Sanji'),
('Tony Tony Chopper'),
('Nico Robin'),
('Franky'),
('Brook'),
('Jinbe'),
('Portgas D. Ace'),
('Shanks'),
('Trafalgar D. Water Law'),
('Eustass Kid'),
('Boa Hancock'),
('Dracule Mihawk'),
('Sabo'),
('Donquixote Doflamingo'),
('Kaido'),
('Charlotte Linlin');
