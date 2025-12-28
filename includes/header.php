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

    <link rel="stylesheet" href="assets/css/style.css?v=11">
    <link rel="stylesheet" href="assets/css/components.css?v=11">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="<?= $themeMode === 'light' ? 'light-mode' : '' ?>">
    <div class="app-container">
        <!-- Mobile Menu Toggle -->
        <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Sidebar Overlay (Mobile) -->
        <div class="sidebar-overlay" onclick="closeMobileMenu()"></div>

        <!-- Sidebar Navigation (Desktop only) -->
        <aside class="sidebar" id="sidebar">
            <!-- Desktop Toggle Button -->
            <button class="sidebar-toggle-btn" onclick="SidebarManager.toggle()"
                title="Réduire/Agrandir le menu (Ctrl+B)">
                <i class="fas fa-chevron-left"></i>
            </button>

            <div class="sidebar-header">
                <a href="index.php" class="sidebar-logo" style="padding: 0; display: block; overflow: hidden;">
                    <img src="assets/images/logo.png" alt="Life Organizer"
                        style="width: 100%; height: auto; display: block; border-radius: 0; box-shadow: 0 4px 14px rgba(124, 58, 237, 0.2);">
                </a>
            </div>

            <nav class="sidebar-nav">
                <div class="nav-section">
                    <span class="nav-section-title">PRINCIPAL</span>
                    <a href="index.php?page=dashboard" title="Dashboard"
                        class="nav-item <?= (!isset($_GET['page']) || $_GET['page'] == 'dashboard') ? 'active' : '' ?>">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="index.php?page=tasks" title="Gérer vos tâches et projets"
                        class="nav-item <?= (isset($_GET['page']) && $_GET['page'] == 'tasks') ? 'active' : '' ?>">
                        <i class="fas fa-check-circle"></i>
                        <span>Tâches</span>
                        <?php
                        if (isset($pdo)) {
                            $pendingStmt = $pdo->query("SELECT COUNT(*) as count FROM tasks WHERE status='pending' AND deleted_at IS NULL");
                            $pending = $pendingStmt->fetch()['count'];
                            if ($pending > 0)
                                echo "<span class='badge'>$pending</span>";
                        }
                        ?>
                    </a>
                    <a href="index.php?page=kanban" title="Vue Kanban de vos tâches"
                        class="nav-item <?= (isset($_GET['page']) && $_GET['page'] == 'kanban') ? 'active' : '' ?>">
                        <i class="fas fa-columns"></i>
                        <span>Kanban Board</span>
                    </a>
                    <a href="index.php?page=planning" title="Votre planning hebdomadaire"
                        class="nav-item <?= (isset($_GET['page']) && $_GET['page'] == 'planning') ? 'active' : '' ?>">
                        <i class="fas fa-calendar-week"></i>
                        <span>Planning</span>
                    </a>
                    <a href="index.php?page=calendar" title="Vos événements et rendez-vous"
                        class="nav-item <?= (isset($_GET['page']) && $_GET['page'] == 'calendar') ? 'active' : '' ?>">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Calendrier</span>
                    </a>
                    <a href="index.php?page=journal" title="Vos notes et réflexions"
                        class="nav-item <?= (isset($_GET['page']) && $_GET['page'] == 'journal') ? 'active' : '' ?>">
                        <i class="fas fa-book"></i>
                        <span>Journal</span>
                    </a>
                </div>

                <div class="nav-section">
                    <span class="nav-section-title">PRODUCTIVITÉ</span>
                    <a href="index.php?page=focus" title="Mode concentration avec Pomodoro"
                        class="nav-item nav-item-highlight <?= (isset($_GET['page']) && $_GET['page'] == 'focus') ? 'active' : '' ?>">
                        <i class="fas fa-brain"></i>
                        <span>Focus Hub</span>
                        <span class="badge badge-purple">Pomodoro</span>
                    </a>
                    <a href="index.php?page=badges" title="Vos réalisations et points d'expérience"
                        class="nav-item <?= (isset($_GET['page']) && $_GET['page'] == 'badges') ? 'active' : '' ?>">
                        <i class="fas fa-trophy"></i>
                        <span>Badges & XP</span>
                    </a>
                </div>

                <div class="nav-section">
                    <span class="nav-section-title">SYSTÈME</span>
                    <a href="index.php?page=settings" title="Personnalisez votre expérience"
                        class="nav-item <?= (isset($_GET['page']) && $_GET['page'] == 'settings') ? 'active' : '' ?>">
                        <i class="fas fa-user-cog"></i>
                        <span>Mon Profil</span>
                    </a>
                    <button class="nav-item theme-toggle-btn" onclick="ThemeManager.toggle()"
                        title="Basculer entre mode clair et sombre">
                        <i class="fas fa-moon"></i>
                        <span>Mode Sombre</span>
                    </button>
                    <a href="logout.php" class="nav-item nav-item-danger" title="Se déconnecter de l'application">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Déconnexion</span>
                    </a>
                </div>
            </nav>

            <!-- User Profile Footer -->
            <div style="margin-top: auto; padding-top: 1.5rem; border-top: var(--glass-border);">
                <?php
                $userStmt = $pdo->prepare("SELECT username, email, profile_picture, first_name, last_name FROM users WHERE id = ?");
                $userStmt->execute([$_SESSION['user_id']]);
                $currentUser = $userStmt->fetch();
                $userPic = $currentUser['profile_picture'] ?? 'default-avatar.png';
                $displayName = trim(($currentUser['first_name'] ?? '') . ' ' . ($currentUser['last_name'] ?? '')) ?: $currentUser['username'];
                ?>
                <a href="index.php?page=settings"
                    style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border-radius: 12px; text-decoration: none; transition: all 0.2s; background: rgba(255, 255, 255, 0.03);"
                    onmouseover="this.style.background='rgba(255, 255, 255, 0.08)'"
                    onmouseout="this.style.background='rgba(255, 255, 255, 0.03)'">
                    <div
                        style="width: 42px; height: 42px; border-radius: 50%; overflow: hidden; border: 2px solid var(--primary-color); flex-shrink: 0;">
                        <?php if (file_exists("uploads/profiles/$userPic")): ?>
                            <img src="uploads/profiles/<?= htmlspecialchars($userPic) ?>" alt="Profile"
                                style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <div
                                style="width: 100%; height: 100%; background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); display: flex; align-items: center; justify-content: center; font-size: 1.25rem; font-weight: 700; color: white;">
                                <?= strtoupper(substr($currentUser['username'], 0, 1)) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div style="flex: 1; min-width: 0;">
                        <div
                            style="font-weight: 600; font-size: 0.9375rem; color: var(--text-color); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            <?= htmlspecialchars($displayName) ?>
                        </div>
                        <div
                            style="font-size: 0.75rem; color: var(--text-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            @<?= htmlspecialchars($currentUser['username']) ?>
                        </div>
                    </div>
                    <i class="fas fa-cog" style="color: var(--text-muted); font-size: 1rem;"></i>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="content-wrapper">