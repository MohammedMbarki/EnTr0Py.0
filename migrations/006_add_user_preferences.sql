-- Migration: Système de préférences utilisateur

CREATE TABLE IF NOT EXISTS user_preferences (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    
    -- Thème & Couleurs
    theme_mode ENUM('dark', 'light') DEFAULT 'dark',
    primary_color VARCHAR(7) DEFAULT '#7c3aed',
    secondary_color VARCHAR(7) DEFAULT '#ec4899',
    accent_color VARCHAR(7) DEFAULT '#f59e0b',
    
    -- Dashboard
    dashboard_widgets JSON,
    dashboard_layout VARCHAR(20) DEFAULT 'grid',
    
    -- Préférences
    language VARCHAR(2) DEFAULT 'fr',
    timezone VARCHAR(50) DEFAULT 'Europe/Paris',
    date_format VARCHAR(20) DEFAULT 'd/m/Y',
    time_format VARCHAR(10) DEFAULT 'H:i',
    
    -- Notifications
    notifications_enabled BOOLEAN DEFAULT TRUE,
    notification_sound BOOLEAN DEFAULT TRUE,
    
    -- Divers
    start_page VARCHAR(50) DEFAULT 'dashboard',
    keyboard_shortcuts JSON,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insérer des préférences par défaut pour l'utilisateur existant
INSERT INTO user_preferences (user_id, theme_mode, primary_color, secondary_color, accent_color, dashboard_widgets)
VALUES (1, 'dark', '#7c3aed', '#ec4899', '#f59e0b', '["stats","challenges","balance","exams","gamification"]')
ON DUPLICATE KEY UPDATE updated_at = CURRENT_TIMESTAMP;
