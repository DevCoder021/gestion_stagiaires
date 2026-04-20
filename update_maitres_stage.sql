-- =============================================================
--  Mise à jour BDD pour module Maîtres de stage
--  Option B : Maître assigné (propriétaire + encadrant)
-- =============================================================

-- Ajouter les colonnes maître dans stagiaires
ALTER TABLE stagiaires
ADD COLUMN maitre_stage_id INT NULL COMMENT 'Propriétaire du stagiaire (qui l\'a créé)',
ADD COLUMN maitre_encadrant_id INT NULL COMMENT 'Encadrant assigné (optionnel)',
ADD CONSTRAINT fk_stagiaires_maitre_stage FOREIGN KEY (maitre_stage_id) REFERENCES maitres_stage(id) ON DELETE SET NULL,
ADD CONSTRAINT fk_stagiaires_maitre_encadrant FOREIGN KEY (maitre_encadrant_id) REFERENCES maitres_stage(id) ON DELETE SET NULL;

-- Créer la table maitres_stage
CREATE TABLE IF NOT EXISTS maitres_stage (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    telephone VARCHAR(20),
    departement VARCHAR(100),
    actif BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insérer quelques maîtres de stage exemple
INSERT INTO maitres_stage (nom, prenom, email, telephone, departement) VALUES
('DION', 'AURIOLE', 'auriole.dion@uao.edu.ci', '+225 01 02 03 04 05', 'Informatique'),
('KOUASSI', 'MARIE', 'marie.kouassi@uao.edu.ci', '+225 01 02 03 04 06', 'Gestion'),
('TRAORE', 'IBRAHIM', 'ibrahim.traore@uao.edu.ci', '+225 01 02 03 04 07', 'Économie');

-- Créer la table utilisateurs pour les comptes de connexion
CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('admin', 'maitre_stage') DEFAULT 'maitre_stage',
    maitre_stage_id INT NULL,
    actif BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (maitre_stage_id) REFERENCES maitres_stage(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insérer le compte admin principal
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) VALUES
('ADMIN', 'PRINCIPAL', 'admin@uao.edu.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insérer les comptes des maîtres de stage
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role, maitre_stage_id) VALUES
('DION', 'AURIOLE', 'auriole.dion@uao.edu.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'maitre_stage', 1),
('KOUASSI', 'MARIE', 'marie.kouassi@uao.edu.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'maitre_stage', 2),
('TRAORE', 'IBRAHIM', 'ibrahim.traore@uao.edu.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'maitre_stage', 3);