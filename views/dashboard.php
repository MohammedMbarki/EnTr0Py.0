<?php
// Get user stats
$statsStmt = $pdo->prepare("
    SELECT 
        (SELECT COUNT(*) FROM tasks WHERE user_id = ? AND deleted_at IS NULL) as total_tasks,
        (SELECT COUNT(*) FROM tasks WHERE user_id = ? AND status = 'completed' AND deleted_at IS NULL) as completed_tasks,
        (SELECT COUNT(*) FROM tasks WHERE user_id = ? AND status = 'pending' AND deleted_at IS NULL) as pending_tasks
");
$statsStmt->execute([$_SESSION['user_id'], $_SESSION['user_id'], $_SESSION['user_id']]);
$stats = $statsStmt->fetch();

// Get events count (table may not have user_id column)
try {
    $eventsStmt = $pdo->query("SELECT COUNT(*) as count FROM events");
    $stats['total_events'] = $eventsStmt->fetch()['count'];
} catch (PDOException $e) {
    $stats['total_events'] = 0;
}

// Get gamification stats
$gamefStmt = $pdo->prepare("SELECT * FROM user_gamification WHERE user_id = ?");
$gamefStmt->execute([$_SESSION['user_id']]);
$gamif = $gamefStmt->fetch() ?: ['total_xp' => 0, 'current_level' => 1, 'total_tasks_completed' => 0];

// Get recent tasks
$recentTasksStmt = $pdo->prepare("
    SELECT * FROM tasks 
    WHERE user_id = ? AND deleted_at IS NULL 
    ORDER BY created_at DESC 
    LIMIT 5
");
$recentTasksStmt->execute([$_SESSION['user_id']]);
$recentTasks = $recentTasksStmt->fetchAll();

// Calculate progress
$completion_rate = $stats['total_tasks'] > 0 ? round(($stats['completed_tasks'] / $stats['total_tasks']) * 100) : 0;
$xp_to_next = (($gamif['current_level'] + 1) ** 2) * 100;
$xp_progress = $xp_to_next > 0 ? round(($gamif['total_xp'] % $xp_to_next) / $xp_to_next * 100) : 0;
?>

<!-- Load modern styles -->
<link rel="stylesheet" href="assets/css/zen-modern.css?v=1">

<div class="dashboard-modern" style="padding: var(--space-xl);">
    <!-- Hero Section -->
    <div class="hero-section"
        style="background: linear-gradient(135deg, rgba(13, 110, 253, 0.1), rgba(111, 66, 193, 0.1)); border-radius: 20px; padding: 3rem; margin-bottom: 2rem; position: relative; overflow: hidden;">
        <div
            style="position: absolute; top: 0; right: 0; width: 400px; height: 400px; background: radial-gradient(circle, rgba(13, 110, 253, 0.1), transparent); filter: blur(60px);">
        </div>
        <div style="position: relative; z-index: 1;">
            <h1 style="font-size: 3rem; margin-bottom: 0.5rem; font-weight: 800;">
                👋 Bonjour, <span
                    style="background: linear-gradient(135deg, var(--accent-blue), var(--accent-purple)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"><?= htmlspecialchars($_SESSION['username']) ?>
                    !</span>
            </h1>
            <p style="font-size: 1.25rem; color: var(--text-secondary); margin-bottom: 2rem;">
                <?php
                    echo "Bonne soirée ! Profitez bien !";
                ?>
            </p>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <a href="index.php?page=tasks" class="btn btn-primary"
                    style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; font-size: 16px;">
                    <i class="fas fa-plus-circle"></i>
                    Nouvelle Tâche
                </a>
                <a href="index.php?page=calendar" class="btn"
                    style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; font-size: 16px;">
                    <i class="fas fa-calendar-plus"></i>
                    Nouvel Événement
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-4 mb-xl">
        <!-- Tasks Card -->
        <div class="card"
            style="background: linear-gradient(135deg, rgba(13, 110, 253, 0.1), rgba(13, 110, 253, 0.05)); border-left: 4px solid var(--accent-blue);">
            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                <div>
                    <div
                        style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted); margin-bottom: 8px;">
                        Tâches</div>
                    <div style="font-size: 36px; font-weight: 700; color: var(--accent-blue);">
                        <?= $stats['total_tasks'] ?>
                    </div>
                </div>
                <div
                    style="width: 56px; height: 56px; background: rgba(13, 110, 253, 0.2); border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-tasks" style="font-size: 28px; color: var(--accent-blue);"></i>
                </div>
            </div>
            <div style="font-size: 13px; color: var(--text-secondary);">
                <i class="fas fa-check-circle" style="color: var(--accent-green);"></i>
                <?= $stats['completed_tasks'] ?> complétées • <?= $stats['pending_tasks'] ?> en cours
            </div>
        </div>

        <!-- Completion Rate -->
        <div class="card"
            style="background: linear-gradient(135deg, rgba(25, 135, 84, 0.1), rgba(25, 135, 84, 0.05)); border-left: 4px solid var(--accent-green);">
            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                <div>
                    <div
                        style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted); margin-bottom: 8px;">
                        Taux de Complétion</div>
                    <div style="font-size: 36px; font-weight: 700; color: var(--accent-green);"><?= $completion_rate ?>%
                    </div>
                </div>
                <div
                    style="width: 56px; height: 56px; background: rgba(25, 135, 84, 0.2); border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-chart-line" style="font-size: 28px; color: var(--accent-green);"></i>
                </div>
            </div>
            <div
                style="width: 100%; height: 6px; background: rgba(25, 135, 84, 0.2); border-radius: 3px; overflow: hidden;">
                <div
                    style="width: <?= $completion_rate ?>%; height: 100%; background: var(--accent-green); transition: width 1s ease;">
                </div>
            </div>
        </div>

        <!-- Level Card -->
        <div class="card"
            style="background: linear-gradient(135deg, rgba(111, 66, 193, 0.1), rgba(111, 66, 193, 0.05)); border-left: 4px solid var(--accent-purple);">
            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                <div>
                    <div
                        style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted); margin-bottom: 8px;">
                        Niveau</div>
                    <div style="font-size: 36px; font-weight: 700; color: var(--accent-purple);">
                        <?= $gamif['current_level'] ?>
                    </div>
                </div>
                <div
                    style="width: 56px; height: 56px; background: rgba(111, 66, 193, 0.2); border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-trophy" style="font-size: 28px; color: var(--accent-purple);"></i>
                </div>
            </div>
            <div style="font-size: 13px; color: var(--text-secondary); display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-star" style="color: #ffd700;"></i>
                <?= $gamif['total_xp'] ?> XP • <?= $xp_progress ?>% vers niveau <?= $gamif['current_level'] + 1 ?>
            </div>
        </div>

        <!-- Events Card -->
        <div class="card"
            style="background: linear-gradient(135deg, rgba(253, 126, 20, 0.1), rgba(253, 126, 20, 0.05)); border-left: 4px solid var(--accent-orange);">
            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                <div>
                    <div
                        style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted); margin-bottom: 8px;">
                        Événements</div>
                    <div style="font-size: 36px; font-weight: 700; color: var(--accent-orange);">
                        <?= $stats['total_events'] ?>
                    </div>
                </div>
                <div
                    style="width: 56px; height: 56px; background: rgba(253, 126, 20, 0.2); border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-calendar-check" style="font-size: 28px; color: var(--accent-orange);"></i>
                </div>
            </div>
            <a href="index.php?page=calendar"
                style="font-size: 13px; color: var(--accent-orange); text-decoration: none; display: flex; align-items: center; gap: 4px;">
                Voir le calendrier
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-2">
        <!-- Recent Tasks -->
        <div class="card">
            <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                <h2 style="font-size: 18px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-clipboard-list"></i>
                    Tâches Récentes
                </h2>
                <a href="index.php?page=tasks" class="btn btn-sm">Voir tout</a>
            </div>

            <?php if (empty($recentTasks)): ?>
                <div style="text-align: center; padding: 3rem; color: var(--text-muted);">
                    <i class="fas fa-inbox" style="font-size: 48px; opacity: 0.3; margin-bottom: 1rem;"></i>
                    <p>Aucune tâche pour le moment</p>
                    <a href="index.php?page=tasks" class="btn btn-primary" style="margin-top: 1rem;">Créer une tâche</a>
                </div>
            <?php else: ?>
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <?php foreach ($recentTasks as $task):
                        $is_completed = $task['status'] === 'completed';
                        $priority_colors = [
                            'haute' => 'var(--accent-red)',
                            'moyenne' => 'var(--accent-orange)',
                            'basse' => 'var(--accent-green)'
                        ];
                        $color = $priority_colors[$task['priority']] ?? 'var(--accent-blue)';
                        ?>
                        <div
                            style="display: flex; align-items: center; gap: 12px; padding: 12px; background: var(--bg-tertiary); border-radius: 8px; border-left: 3px solid <?= $color ?>;">
                            <div style="font-size: 20px;">
                                <?= $is_completed ? '✅' : '⭕' ?>
                            </div>
                            <div style="flex: 1;">
                                <div
                                    style="font-weight: 500; <?= $is_completed ? 'text-decoration: line-through; opacity: 0.6;' : '' ?>">
                                    <?= htmlspecialchars($task['title']) ?>
                                </div>
                                <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">
                                    <?= ucfirst($task['priority']) ?> • <?= $task['category'] ?? 'Personnel' ?>
                                </div>
                            </div>
                            <?php if (!$is_completed && isset($task['current_progress'])): ?>
                                <div style="font-size: 13px; font-weight: 600; color: var(--accent-blue);">
                                    <?= $task['current_progress'] ?>%
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Quick Actions & Tips -->
        <div>
            <!-- Quick Actions -->
            <div class="card mb-lg">
                <div class="card-header">
                    <h2 style="font-size: 18px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-bolt"></i>
                        Actions Rapides
                    </h2>
                </div>
                <div style="display: grid; gap: 12px;">
                    <a href="index.php?page=tasks"
                        style="display: flex; align-items: center; gap: 12px; padding: 12px; background: var(--bg-tertiary); border-radius: 8px; text-decoration: none; transition: all 0.2s;"
                        onmouseover="this.style.background='var(--accent-blue)'; this.style.color='black';"
                        onmouseout="this.style.background='var(--bg-tertiary)'; this.style.color='inherit';">
                        <div
                            style="width: 40px; height: 40px; background: rgba(13, 110, 253, 0.2); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-plus"></i>
                        </div>
                        <div style="flex: 1;">
                            <div style="font-weight: 600;">Créer une tâche</div>
                            <div style="font-size: 12px; opacity: 0.8;">Ajouter une nouvelle tâche</div>
                        </div>
                        <i class="fas fa-chevron-right"></i>
                    </a>

                    <a href="index.php?page=planning"
                        style="display: flex; align-items: center; gap: 12px; padding: 12px; background: var(--bg-tertiary); border-radius: 8px; text-decoration: none; transition: all 0.2s;"
                        onmouseover="this.style.background='var(--accent-purple)'; this.style.color='black';"
                        onmouseout="this.style.background='var(--bg-tertiary)'; this.style.color='inherit';">
                        <div
                            style="width: 40px; height: 40px; background: rgba(111, 66, 193, 0.2); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-calendar-week"></i>
                        </div>
                        <div style="flex: 1;">
                            <div style="font-weight: 600;">Planning Hebdo</div>
                            <div style="font-size: 12px; opacity: 0.8;">Organiser ma semaine</div>
                        </div>
                        <i class="fas fa-chevron-right"></i>
                    </a>

                    <a href="index.php?page=badges"
                        style="display: flex; align-items: center; gap: 12px; padding: 12px; background: var(--bg-tertiary); border-radius: 8px; text-decoration: none; transition: all 0.2s;"
                        onmouseover="this.style.background='var(--accent-orange)'; this.style.color='black';"
                        onmouseout="this.style.background='var(--bg-tertiary)'; this.style.color='inherit';">
                        <div
                            style="width: 40px; height: 40px; background: rgba(253, 126, 20, 0.2); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <div style="flex: 1;">
                            <div style="font-weight: 600;">Mes Badges</div>
                            <div style="font-size: 12px; opacity: 0.8;">Voir ma progression</div>
                        </div>
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
            </div>

            <!-- Tips -->
            <div class="card"
                style="background: linear-gradient(135deg, rgba(13, 110, 253, 0.05), rgba(111, 66, 193, 0.05));">
                <div style="display: flex; align-items: start; gap: 12px;">
                    <div style="font-size: 32px;">💡</div>
                    <div>
                        <div style="font-weight: 600; margin-bottom: 8px;">Astuce du jour</div>
                        <div style="font-size: 14px; color: var(--text-secondary); line-height: 1.6;">
                            <?php
                            $tips = [
                                "Utilisez le Mode Zen (touche F) pour une concentration maximale !",
                                "Définissez des jalons ⭐ pour vos tâches importantes.",
                                "Le planning hebdomadaire vous aide à mieux organiser votre semaine.",
                                "Personnalisez l'apparence avec le bouton 🎨 en bas à droite !",
                                "Appuyez sur Ctrl+K pour la recherche rapide.",
                                "Les tâches complétées vous rapportent de l'XP !",
                                "Organisez vos événements dans le calendrier interactif."
                            ];
                            echo $tips[array_rand($tips)];
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Motivational Quote -->
    <div class="card"
        style="margin-top: 2rem; background: linear-gradient(135deg, rgba(13, 110, 253, 0.1), rgba(214, 51, 132, 0.1)); text-align: center; padding: 2rem;">
        <div style="font-size: 24px; font-weight: 600; margin-bottom: 8px;">
            "<?php
            $quotes = [
                "La seule façon de faire du bon travail est d'aimer ce que vous faites.",
                "Le succès, c'est d'aller d'échec en échec sans perdre son enthousiasme.",
                "L'action est la clé fondamentale de tout succès.",
                "Votre temps est limité, ne le gâchez pas en menant une existence qui n'est pas la vôtre.",
                "La meilleure façon de prédire l'avenir est de le créer.",
                "Le secret pour avancer est de commencer."
            ];
            echo $quotes[array_rand($quotes)];
            ?>"
        </div>
        <div style="color: var(--text-muted); font-size: 14px;">Continue comme ça ! 💪</div>
    </div>
</div>

<style>
    /* Dashboard animations */
    .dashboard-modern .card {
        animation: slideUp 0.6s ease-out;
    }

    .dashboard-modern .card:nth-child(1) {
        animation-delay: 0s;
    }

    .dashboard-modern .card:nth-child(2) {
        animation-delay: 0.1s;
    }

    .dashboard-modern .card:nth-child(3) {
        animation-delay: 0.2s;
    }

    .dashboard-modern .card:nth-child(4) {
        animation-delay: 0.3s;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>