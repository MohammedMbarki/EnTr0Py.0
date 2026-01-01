<!DOCTYPE html>
<?php
// Charger les préférences utilisateur si connecté
$userPrefs = [];
$primaryColor = '#7c3aed';
$secondaryColor = '#ec4899';
$accentColor = '#f59e0b';
$themeMode = 'dark';

if (isset($_SESSION['user_id'])) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM user_preferences WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $userPrefs = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($userPrefs) {
            $primaryColor = $userPrefs['primary_color'] ?? '#7c3aed';
            $secondaryColor = $userPrefs['secondary_color'] ?? '#ec4899';
            $accentColor = $userPrefs['accent_color'] ?? '#f59e0b';
            $themeMode = $userPrefs['theme_mode'] ?? 'dark';
        }
    } catch (PDOException $e) {
        // En cas d'erreur ou migration manquante, utiliser valeurs par défaut
    }
}
?>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Life Organizer - Votre système de gestion de vie personnel">
    <meta name="theme-color" content="#7C3AED">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <title>Life Organizer</title>
    <link rel="manifest" href="manifest.json">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color:
                <?= $primaryColor ?>
            ;
            --secondary-color:
                <?= $secondaryColor ?>
            ;
            --accent-color:
                <?= $accentColor ?>
            ;

            /* Dérivés simples */
            --primary-hover:
                <?= $primaryColor ?>
                dd;
        }
    </style>

    <!-- Thème CSS Polyvalent + Sidebar Premium -->
    <link rel="stylesheet" href="assets/css/versatile-theme.css?v=3">
    <link rel="stylesheet" href="assets/css/sidebar-premium.css?v=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="dark-mode">
    <div class="app-container">



        <!-- Toggle Button (Fixed Position) -->
        <button class="sidebar-toggle" onclick="toggleSidebar()" title="Toggle (Ctrl+B)">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Sidebar minimaliste -->
        <aside class="sidebar" id="sidebar">
            <!-- Logo collé en haut -->
            <a href="index.php" style="display: block; padding: 0; margin: 0;">
                <img src="assets/images/logo.png" alt="Logo" style="width: 100%; height: auto; display: block;">
            </a>

            <nav class="sidebar-nav">
                <!-- Essentiel -->
                <div class="nav-section">
                    <span class="nav-section-title" data-i18n="essential">ESSENTIEL</span>
                    <a href="index.php?page=dashboard"
                        class="nav-item <?= (!isset($_GET['page']) || $_GET['page'] == 'dashboard') ? 'active' : '' ?>">
                        <i class="fas fa-home"></i>
                        <span data-i18n="home">Accueil</span>
                    </a>
                    <a href="index.php?page=tasks"
                        class="nav-item <?= (isset($_GET['page']) && $_GET['page'] == 'tasks') ? 'active' : '' ?>">
                        <i class="fas fa-check"></i>
                        <span data-i18n="tasks">Tâches</span>
                        <?php
                        if (isset($pdo) && isset($_SESSION['user_id'])) {
                            $pendingStmt = $pdo->prepare("SELECT COUNT(*) as count FROM tasks WHERE status='pending' AND deleted_at IS NULL AND user_id=?");
                            $pendingStmt->execute([$_SESSION['user_id']]);
                            $pending = $pendingStmt->fetch()['count'];
                            if ($pending > 0)
                                echo "<span class='badge'>$pending</span>";
                        }
                        ?>
                    </a>
                    <a href="index.php?page=planning"
                        class="nav-item <?= (isset($_GET['page']) && $_GET['page'] == 'planning') ? 'active' : '' ?>">
                        <i class="fas fa-calendar"></i>
                        <span data-i18n="planning">Planning</span>
                    </a>
                    <a href="index.php?page=education"
                        class="nav-item <?= (isset($_GET['page']) && $_GET['page'] == 'education') ? 'active' : '' ?>">
                        <i class="fas fa-graduation-cap"></i>
                        <span>Éducation</span>
                    </a>
                    <a href="index.php?page=progress"
                        class="nav-item <?= (isset($_GET['page']) && $_GET['page'] == 'progress') ? 'active' : '' ?>">
                        <i class="fas fa-chart-line"></i>
                        <span>Progression</span>
                    </a>
                </div>

                <!-- Outils -->
                <div class="nav-section">
                    <span class="nav-section-title" data-i18n="tools">OUTILS</span>
                    <a href="index.php?page=focus"
                        class="nav-item <?= (isset($_GET['page']) && $_GET['page'] == 'focus') ? 'active' : '' ?>">
                        <i class="fas fa-brain"></i>
                        <span>Focus</span>
                    </a>
                    <a href="index.php?page=kanban"
                        class="nav-item <?= (isset($_GET['page']) && $_GET['page'] == 'kanban') ? 'active' : '' ?>">
                        <i class="fas fa-columns"></i>
                        <span>Kanban</span>
                    </a>
                    <a href="index.php?page=calendar"
                        class="nav-item <?= (isset($_GET['page']) && $_GET['page'] == 'calendar') ? 'active' : '' ?>">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Calendrier</span>
                    </a>
                </div>

                <!-- Profil -->
                <div class="nav-section">
                    <span class="nav-section-title" data-i18n="profile">PROFIL</span>
                    <a href="index.php?page=badges"
                        class="nav-item <?= (isset($_GET['page']) && $_GET['page'] == 'badges') ? 'active' : '' ?>">
                        <i class="fas fa-trophy"></i>
                        <span data-i18n="badges">Badges</span>
                    </a>
                    <a href="index.php?page=settings"
                        class="nav-item <?= (isset($_GET['page']) && $_GET['page'] == 'settings') ? 'active' : '' ?>">
                        <i class="fas fa-cog"></i>
                        <span data-i18n="settings">Paramètres</span>
                    </a>
                    <button class="nav-item" onclick="toggleLanguage()" id="langToggleBtn"
                        style="border: 1px solid rgba(99, 102, 241, 0.3); background: rgba(99, 102, 241, 0.1);">
                        <i class="fas fa-globe"></i>
                        <span>FR</span>
                    </button>
                    <a href="logout.php" class="nav-item logout-btn">
                        <i class="fas fa-sign-out-alt"></i>
                        <span data-i18n="logout">Déconnexion</span>
                    </a>
                </div>
            </nav>

            <!-- User Profile Section (Bottom) -->
            <div class="sidebar-profile-bottom">
                <a href="index.php?page=settings" class="profile-link"
                    style="display: flex; align-items: center; gap: 1rem; padding: 1rem 1.25rem; text-decoration: none; color: inherit; border-radius: 12px; background: var(--bg-tertiary); transition: all 0.2s;">
                    <div class="avatar-circle"
                        style="width: 42px; height: 42px; border-radius: 50%; background: var(--gradient-primary); display: flex; align-items: center; justify-content: center; font-size: 16px; font-weight: 700; color: white; flex-shrink: 0; position: relative;">
                        <?php
                        $initials = 'U';
                        if (isset($_SESSION['username'])) {
                            $names = explode(' ', $_SESSION['username']);
                            $initials = strtoupper(substr($names[0], 0, 1));
                            if (count($names) > 1) {
                                $initials .= strtoupper(substr($names[1], 0, 1));
                            }
                        }
                        echo $initials;
                        ?>
                        <div
                            style="position: absolute; bottom: 0; right: 0; width: 10px; height: 10px; background: #10b981; border: 2px solid var(--bg-secondary); border-radius: 50%;">
                        </div>
                    </div>
                    <div style="flex: 1; min-width: 0;">
                        <div
                            style="font-size: 14px; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            <?= $_SESSION['username'] ?? 'Utilisateur' ?>
                        </div>
                        <div style="font-size: 11px; color: var(--text-muted);">Voir mon profil</div>
                    </div>
                    <i class="fas fa-chevron-right" style="color: var(--text-muted); font-size: 12px;"></i>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="content-wrapper">