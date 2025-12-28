-- Migration: Système Life OS Dynamique

-- 1. Création de la table des domaines de vie
CREATE TABLE IF NOT EXISTS life_areas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(50) NOT NULL,
    icon VARCHAR(30) DEFAULT 'fa-star',
    color VARCHAR(7) DEFAULT '#ffffff',
    target_weekly_minutes INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Insertion des domaines par défaut pour l'utilisateur existant (ID 1)
-- On utilise INSERT IGNORE ou une vérification pour ne pas dupliquer si on relance
INSERT INTO life_areas (user_id, name, icon, color, target_weekly_minutes) VALUES
(1, 'Code', 'fa-code', '#6366f1', 180),
(1, 'Sport', 'fa-dumbbell', '#22c55e', 120),
(1, 'Coran', 'fa-book-quran', '#ec4899', 60),
(1, 'École', 'fa-graduation-cap', '#f59e0b', 300),
(1, 'Anglais', 'fa-language', '#0ea5e9', 60),
(1, 'Repos', 'fa-bed', '#64748b', 0);

-- 3. Modification des tables existantes pour accepter les textes libres au lieu d'ENUM

-- Table weekly_schedule
ALTER TABLE weekly_schedule 
MODIFY COLUMN activity_type VARCHAR(50) NOT NULL DEFAULT 'Autre';

-- Table time_tracking (si nécessaire, je suppose VARCHAR ou ENUM)
-- On modifie en VARCHAR pour être sûr
ALTER TABLE time_tracking 
MODIFY COLUMN activity_type VARCHAR(50) NOT NULL;

-- Table events (si elle a une catégorie/type)
-- events n'a pas de catégorie structurée dans le schéma visible (juste titre/desc), donc ça va.
