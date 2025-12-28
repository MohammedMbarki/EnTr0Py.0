-- Creation directe des tables manquantes
-- À exécuter avec: mysql -u root -p life_organizer < fix_tables.sql

USE life_organizer;

-- Gamification
CREATE TABLE IF NOT EXISTS user_gamification (
    user_id INT PRIMARY KEY,
    total_xp INT DEFAULT 0,
    current_level INT DEFAULT 1,
    badges JSON,
    streak_days INT DEFAULT 0,
    last_activity_date DATE,
    total_tasks_completed INT DEFAULT 0,
    total_pomodoros INT DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Resources library
CREATE TABLE IF NOT EXISTS resources (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    url VARCHAR(500) NOT NULL,
    tags VARCHAR(255),
    category ENUM('Documentation', 'Tutorial', 'GitHub', 'Tool', 'Article') DEFAULT 'Article',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_tags (tags(100))
);

-- Eisenhower (si pas déjà fait)
ALTER TABLE tasks ADD COLUMN IF NOT EXISTS is_urgent BOOLEAN DEFAULT FALSE;

-- Kanban (si pas déjà fait)
ALTER TABLE tasks ADD COLUMN IF NOT EXISTS board_status ENUM('todo', 'in_progress', 'done') DEFAULT 'todo';
ALTER TABLE tasks ADD INDEX IF NOT EXISTS idx_board (board_status);

-- Pomodoro (si pas déjà fait)
CREATE TABLE IF NOT EXISTS pomodoro_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    task_id INT NULL,
    task_name VARCHAR(255),
    duration INT NOT NULL,
    completed BOOLEAN DEFAULT TRUE,
    started_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE SET NULL,
    INDEX idx_user_date (user_id, started_at)
);

SELECT 'Tables créées avec succès!' as status;
