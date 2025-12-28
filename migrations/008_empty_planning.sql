-- Migration pour vider le planning hebdomadaire par défaut
-- L'utilisateur pourra uploader son Excel pour remplir

DELETE FROM weekly_schedule;

-- Optionnel : Ajouter une colonne pour tracer l'import
ALTER TABLE weekly_schedule 
ADD COLUMN IF NOT EXISTS imported_from VARCHAR(255) DEFAULT NULL COMMENT 'Fichier Excel source',
ADD COLUMN IF NOT EXISTS imported_at DATETIME DEFAULT NULL COMMENT 'Date d''import';
