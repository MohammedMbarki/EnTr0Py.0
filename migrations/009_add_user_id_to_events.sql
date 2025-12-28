-- Migration pour ajouter user_id à la table events
-- Cela permet d'associer chaque événement à un utilisateur

ALTER TABLE events 
ADD COLUMN user_id INT NOT NULL DEFAULT 1 AFTER id;

-- Ajouter l'index pour améliorer les performances
ALTER TABLE events 
ADD INDEX idx_user_id (user_id);

-- Si vous voulez une clé étrangère (optionnel mais recommandé)
-- Décommentez la ligne suivante si votre table users existe
-- ALTER TABLE events ADD FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE;
