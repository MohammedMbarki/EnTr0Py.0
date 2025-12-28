#!/bin/bash
# Script pour ajouter board_status sans sudo interactif

mysql -u root life_organizer <<EOF
ALTER TABLE tasks ADD COLUMN IF NOT EXISTS board_status ENUM('todo', 'in_progress', 'done') DEFAULT 'todo';
ALTER TABLE tasks ADD INDEX IF NOT EXISTS idx_board (board_status);
UPDATE tasks SET board_status = 'todo' WHERE board_status IS NULL;
SELECT 'Colonne board_status ajoutée avec succès!' as status;
EOF
