-- Add all remaining tables for advanced features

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

-- Add is_urgent for Eisenhower matrix
ALTER TABLE tasks ADD COLUMN IF NOT EXISTS is_urgent BOOLEAN DEFAULT FALSE;
