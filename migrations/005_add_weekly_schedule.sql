-- Migration: Ajouter le système d'emploi du temps hebdomadaire

-- Créer la table pour le planning hebdomadaire
CREATE TABLE IF NOT EXISTS weekly_schedule (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    day_of_week ENUM('lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche') NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    activity_title VARCHAR(255) NOT NULL,
    activity_type ENUM('Coran', 'École', 'Sport', 'Repas', 'Révision', 'Repos', 'Autre') DEFAULT 'Autre',
    description TEXT,
    color VARCHAR(7) DEFAULT '#6366f1',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_day (user_id, day_of_week),
    INDEX idx_time (start_time, end_time)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insérer le planning type (user_id = 1)
-- LUNDI
INSERT INTO weekly_schedule (user_id, day_of_week, start_time, end_time, activity_title, activity_type, color) VALUES
(1, 'lundi', '05:00:00', '05:45:00', 'Réveil + Coran + Révision', 'Coran', '#ec4899'),
(1, 'lundi', '05:45:00', '06:30:00', 'Petit-déj complet + Sac prêt', 'Repas', '#f59e0b'),
(1, 'lundi', '06:30:00', '08:00:00', 'Révision/devoirs + salat al fajr', 'Révision', '#6366f1'),
(1, 'lundi', '08:00:00', '13:00:00', 'École + trajet du matin', 'École', '#22c55e'),
(1, 'lundi', '13:00:00', '15:45:00', 'École + salat dohr', 'École', '#22c55e'),
(1, 'lundi', '15:45:00', '16:30:00', 'Fin des cours + repos + salat el asr', 'Repos', '#94a3b8'),
(1, 'lundi', '16:30:00', '18:00:00', 'mouShowaf', 'Coran', '#ec4899'),
(1, 'lundi', '18:00:00', '19:30:00', '(Suite MouShowaf) + Prière Maghreb', 'Coran', '#ec4899'),
(1, 'lundi', '19:30:00', '20:30:00', 'Retour maison + Dîner + temps libre "reels"', 'Repas', '#f59e0b'),
(1, 'lundi', '20:30:00', '21:30:00', 'ARABE / SVT / GÉO / PHILO + salat Al-ichae', 'Révision', '#6366f1'),
(1, 'lundi', '21:30:00', '05:00:00', 'SOMMEIL', 'Repos', '#1e293b');

-- MARDI
INSERT INTO weekly_schedule (user_id, day_of_week, start_time, end_time, activity_title, activity_type, color) VALUES
(1, 'mardi', '05:00:00', '05:45:00', 'Réveil + Coran Nouveau', 'Coran', '#ec4899'),
(1, 'mardi', '05:45:00', '06:30:00', 'Petit-déj complet + Sac prêt', 'Repas', '#f59e0b'),
(1, 'mardi', '06:30:00', '08:00:00', 'Révision/devoirs + salat al fajr', 'Révision', '#6366f1'),
(1, 'mardi', '08:00:00', '13:00:00', 'École + trajet du matin', 'École', '#22c55e'),
(1, 'mardi', '13:00:00', '15:45:00', 'École + salat dohr', 'École', '#22c55e'),
(1, 'mardi', '15:45:00', '16:30:00', 'Fin des cours + repos + salat el asr', 'Repos', '#94a3b8'),
(1, 'mardi', '16:30:00', '18:00:00', 'SPORT', 'Sport', '#f59e0b'),
(1, 'mardi', '18:00:00', '19:30:00', 'Retour + Douche + Dîner', 'Repas', '#f59e0b'),
(1, 'mardi', '19:30:00', '20:30:00', 'MATHS', 'Révision', '#6366f1'),
(1, 'mardi', '20:30:00', '21:30:00', 'Français / SVT / math + salat Al-ichae', 'Révision', '#6366f1'),
(1, 'mardi', '21:30:00', '05:00:00', 'SOMMEIL', 'Repos', '#1e293b');

-- MERCREDI
INSERT INTO weekly_schedule (user_id, day_of_week, start_time, end_time, activity_title, activity_type, color) VALUES
(1, 'mercredi', '05:00:00', '05:45:00', 'Réveil + Coran + Révision', 'Coran', '#ec4899'),
(1, 'mercredi', '05:45:00', '06:30:00', 'Petit-déj complet + Sac prêt', 'Repas', '#f59e0b'),
(1, 'mercredi', '06:30:00', '08:00:00', 'Révision/devoirs + salat al fajr', 'Révision', '#6366f1'),
(1, 'mercredi', '08:00:00', '13:00:00', 'École + trajet du matin', 'École', '#22c55e'),
(1, 'mercredi', '13:00:00', '15:45:00', 'École + salat dohr', 'École', '#22c55e'),
(1, 'mercredi', '15:45:00', '16:30:00', 'Fin des cours + Goûter + salat el asr', 'Repos', '#94a3b8'),
(1, 'mercredi', '16:30:00', '18:00:00', 'mouShowaf', 'Coran', '#ec4899'),
(1, 'mercredi', '18:00:00', '19:30:00', '(Suite MouShowaf) + Prière Maghreb', 'Coran', '#ec4899'),
(1, 'mercredi', '19:30:00', '20:30:00', 'Retour maison + Dîner + temps libre "reels"', 'Repas', '#f59e0b'),
(1, 'mercredi', '20:30:00', '21:30:00', 'EDU ISLAMIQUE / ARABE + salat Al-ichae', 'Révision', '#6366f1'),
(1, 'mercredi', '21:30:00', '05:00:00', 'SOMMEIL', 'Repos', '#1e293b');

-- JEUDI
INSERT INTO weekly_schedule (user_id, day_of_week, start_time, end_time, activity_title, activity_type, color) VALUES
(1, 'jeudi', '05:00:00', '05:45:00', 'Réveil + Coran Nouveau', 'Coran', '#ec4899'),
(1, 'jeudi', '05:45:00', '06:30:00', 'Petit-déj complet + Sac prêt', 'Repas', '#f59e0b'),
(1, 'jeudi', '06:30:00', '08:00:00', 'Révision/devoirs + salat al fajr', 'Révision', '#6366f1'),
(1, 'jeudi', '08:00:00', '13:00:00', 'École + trajet du matin', 'École', '#22c55e'),
(1, 'jeudi', '13:00:00', '15:45:00', 'École + salat dohr', 'École', '#22c55e'),
(1, 'jeudi', '15:45:00', '16:30:00', 'Fin des cours + Goûter + salat el asr', 'Repos', '#94a3b8'),
(1, 'jeudi', '16:30:00', '18:00:00', 'SPORT', 'Sport', '#f59e0b'),
(1, 'jeudi', '18:00:00', '19:30:00', 'Retour + Douche + Dîner', 'Repas', '#f59e0b'),
(1, 'jeudi', '19:30:00', '20:30:00', 'MATHS', 'Révision', '#6366f1'),
(1, 'jeudi', '20:30:00', '21:30:00', 'Déten+ + salat Al-ichae', 'Repos', '#94a3b8'),
(1, 'jeudi', '21:30:00', '05:00:00', 'SOMMEIL', 'Repos', '#1e293b');

-- VENDREDI
INSERT INTO weekly_schedule (user_id, day_of_week, start_time, end_time, activity_title, activity_type, color) VALUES
(1, 'vendredi', '05:00:00', '05:45:00', 'Réveil + Coran + Lecture Sourate Al-Kahf', 'Coran', '#ec4899'),
(1, 'vendredi', '05:45:00', '06:30:00', 'Petit-déj complet', 'Repas', '#f59e0b'),
(1, 'vendredi', '06:30:00', '08:00:00', 'Révision/devoirs + salat al fajr', 'Révision', '#6366f1'),
(1, 'vendredi', '08:00:00', '13:00:00', 'École + trajet du matin', 'École', '#22c55e'),
(1, 'vendredi', '13:00:00', '15:45:00', 'salat el joumou3a + temps libre', 'Repos', '#94a3b8'),
(1, 'vendredi', '15:45:00', '16:30:00', 'Programmation "auto formation" + temps libre', 'Révision', '#6366f1'),
(1, 'vendredi', '16:30:00', '18:00:00', 'SPORT', 'Sport', '#f59e0b'),
(1, 'vendredi', '18:00:00', '19:30:00', 'Retour + Douche + Dîner', 'Repas', '#f59e0b'),
(1, 'vendredi', '19:30:00', '20:30:00', 'déjeuner + reels', 'Repos', '#94a3b8'),
(1, 'vendredi', '20:30:00', '21:30:00', 'Détente totale + salat el maghreb', 'Repos', '#94a3b8'),
(1, 'vendredi', '21:30:00', '05:00:00', 'SOMMEIL', 'Repos', '#1e293b');

-- SAMEDI
INSERT INTO weekly_schedule (user_id, day_of_week, start_time, end_time, activity_title, activity_type, color) VALUES
(1, 'samedi', '05:00:00', '05:45:00', 'SOMMEIL', 'Repos', '#1e293b'),
(1, 'samedi', '05:45:00', '06:30:00', 'Petit-déj complet', 'Repas', '#f59e0b'),
(1, 'samedi', '06:30:00', '08:00:00', 'Révision/devoirs + salat al fajr', 'Révision', '#6366f1'),
(1, 'samedi', '08:00:00', '13:00:00', 'trajet + CENTRE ANGLAIS + Cours (10h-13h)', 'Révision', '#6366f1'),
(1, 'samedi', '13:00:00', '15:45:00', 'dîner se chambrer + salat dohr', 'Repas', '#f59e0b'),
(1, 'samedi', '15:45:00', '16:30:00', 'Programmation "auto formation" + temps libre', 'Révision', '#6366f1'),
(1, 'samedi', '16:30:00', '18:00:00', 'SPORT', 'Sport', '#f59e0b'),
(1, 'samedi', '18:00:00', '19:30:00', 'Retour + Douche + Dîner + salat el maghreb', 'Repas', '#f59e0b'),
(1, 'samedi', '19:30:00', '20:30:00', 'déjeuner + reels', 'Repos', '#94a3b8'),
(1, 'samedi', '20:30:00', '21:30:00', 'révision oral', 'Révision', '#6366f1'),
(1, 'samedi', '21:30:00', '05:00:00', 'SOMMEIL', 'Repos', '#1e293b');

-- DIMANCHE
INSERT INTO weekly_schedule (user_id, day_of_week, start_time, end_time, activity_title, activity_type, color) VALUES
(1, 'dimanche', '05:00:00', '08:00:00', 'SOMMEIL', 'Repos', '#1e293b'),
(1, 'dimanche', '08:00:00', '13:00:00', 'salat elfajr + RIJAL ALWAH', 'Coran', '#ec4899'),
(1, 'dimanche', '13:00:00', '15:45:00', 'RIJAL ALWAH', 'Coran', '#ec4899'),
(1, 'dimanche', '15:45:00', '16:30:00', 'RIJAL ALWAH + Jamdiya (10h)', 'Coran', '#ec4899'),
(1, 'dimanche', '16:30:00', '18:00:00', '(Suite Jamdiya)', 'Coran', '#ec4899'),
(1, 'dimanche', '18:00:00', '19:30:00', 'Retour maison Déjeuner', 'Repas', '#f59e0b'),
(1, 'dimanche', '19:30:00', '20:30:00', 'douche + repos et récupération', 'Repos', '#94a3b8'),
(1, 'dimanche', '20:30:00', '21:30:00', 'faire les devoirs', 'Révision', '#6366f1'),
(1, 'dimanche', '21:30:00', '05:00:00', 'salat Al-ichae + temps libre SOMMEIL', 'Repos', '#1e293b');
