-- Advanced Features Migration

-- Gamification avancée
ALTER TABLE user_gamification ADD COLUMN dev_level INT DEFAULT 1;
ALTER TABLE user_gamification ADD COLUMN science_level INT DEFAULT 1;
ALTER TABLE user_gamification ADD COLUMN sport_level INT DEFAULT 1;
ALTER TABLE user_gamification ADD COLUMN deen_level INT DEFAULT 1;
ALTER TABLE user_gamification ADD COLUMN avatar_stage INT DEFAULT 1;
ALTER TABLE user_gamification ADD COLUMN daily_challenges JSON;

-- Révisions & Contrôles
CREATE TABLE IF NOT EXISTS exams (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    subject VARCHAR(100) NOT NULL,
    exam_date DATE NOT NULL,
    coefficient DECIMAL(3,2) DEFAULT 1.0,
    difficulty ENUM('Facile', 'Moyen', 'Difficile') DEFAULT 'Moyen',
    status ENUM('À venir', 'Passé', 'En cours') DEFAULT 'À venir',
    score DECIMAL(5,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Suivi du temps par activité (pour la roue)
CREATE TABLE IF NOT EXISTS time_tracking (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    activity_type ENUM('Code', 'Sport', 'Coran', 'École', 'Anglais', 'Repos', 'Autre') NOT NULL,
    duration_minutes INT NOT NULL,
    date DATE NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_date (user_id, date)
);

-- Défis quotidiens
CREATE TABLE IF NOT EXISTS daily_challenges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    challenge_name VARCHAR(255) NOT NULL,
    challenge_type ENUM('Salat', 'Sport', 'Code', 'Étude', 'Coran', 'Autre') NOT NULL,
    target_value INT,
    current_value INT DEFAULT 0,
    date DATE NOT NULL,
    completed BOOLEAN DEFAULT FALSE,
    xp_reward INT DEFAULT 50,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

SELECT 'Migration 004 completed successfully!' as status;
