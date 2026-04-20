-- =============================================================
-- Ajout des colonnes manquantes pour les maîtres de stage
-- =============================================================

-- Ajouter la colonne maitre_encadrant_id si elle n'existe pas
ALTER TABLE stagiaires
ADD COLUMN IF NOT EXISTS maitre_encadrant_id INT NULL COMMENT 'Maître de stage encadrant';

-- Ajouter la contrainte de clé étrangère si elle n'existe pas
ALTER TABLE stagiaires
ADD CONSTRAINT IF NOT EXISTS fk_stagiaires_maitre_encadrant
FOREIGN KEY (maitre_encadrant_id) REFERENCES maitres_stage(id) ON DELETE SET NULL;

-- Vérifier que la table maitres_stage existe
CREATE TABLE IF NOT EXISTS maitres_stage (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    telephone VARCHAR(20),
    departement VARCHAR(100),
    actif TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;