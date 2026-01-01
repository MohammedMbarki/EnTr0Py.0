<?php
// Handle milestone management
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_milestone'])) {
    $task_id = $_POST['task_id'];
    $title = trim($_POST['milestone_title']);
    $target_progress = intval($_POST['target_progress']);
    $reward_xp = intval($_POST['reward_xp']);

    if (!empty($title) && $target_progress > 0) {
        $stmt = $pdo->prepare("
            INSERT INTO task_milestones (task_id, milestone_name, milestone_progress, xp_reward)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$task_id, $title, $target_progress, $reward_xp]);
        $_SESSION['flash_message'] = '✅ Jalon créé avec succès !';
        $_SESSION['flash_type'] = 'success';
        header("Location: index.php?page=progress");
        exit;
    }
}

// Get tasks with progress and time tracking
$tasksStmt = $pdo->prepare("
    SELECT t.*, 
           (SELECT SUM(duration) FROM pomodoro_sessions WHERE task_id = t.id) as time_spent
    FROM tasks t
    WHERE t.user_id = ? AND t.deleted_at IS NULL
    ORDER BY t.status ASC, t.priority DESC, t.created_at DESC
");
$tasksStmt->execute([$_SESSION['user_id']]);
$tasks = $tasksStmt->fetchAll();

// Get milestones for each task separately to avoid column issues
foreach ($tasks as &$task) {
    try {
        $milestonesStmt = $pdo->prepare("
            SELECT milestone_name 
            FROM task_milestones 
            WHERE task_id = ? AND achieved = FALSE
            ORDER BY milestone_progress ASC
        ");
        $milestonesStmt->execute([$task['id']]);
        $milestoneRows = $milestonesStmt->fetchAll(PDO::FETCH_COLUMN);
        $task['milestones'] = !empty($milestoneRows) ? implode('|', $milestoneRows) : null;
    } catch (PDOException $e) {
        // If table doesn't exist or has issues, just set empty
        $task['milestones'] = null;
    }
}
unset($task); // Break reference

// Get overdue tasks for reminders
$overdueStmt = $pdo->prepare("
    SELECT * FROM tasks
    WHERE user_id = ? 
      AND deleted_at IS NULL 
      AND status = 'pending'
      AND due_date < CURDATE()
    ORDER BY due_date ASC
");
$overdueStmt->execute([$_SESSION['user_id']]);
$overdueTasks = $overdueStmt->fetchAll();

// Get progress history (last 30 days)
$historyStmt = $pdo->prepare("
    SELECT DATE(updated_at) as date, 
           AVG(current_progress) as avg_progress,
           COUNT(*) as tasks_updated
    FROM tasks
    WHERE user_id = ? AND updated_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
    GROUP BY DATE(updated_at)
    ORDER BY date ASC
");
$historyStmt->execute([$_SESSION['user_id']]);
$progressHistory = $historyStmt->fetchAll();
?>

<link rel="stylesheet" href="assets/css/zen-modern.css?v=1">

<?php if (isset($_SESSION['flash_message'])): ?>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            ToastManager.show('<?= addslashes($_SESSION['flash_message']) ?>', '<?= $_SESSION['flash_type'] ?? 'info' ?>');
        });
    </script>
    <?php
    unset($_SESSION['flash_message']);
    unset($_SESSION['flash_type']);
endif;
?>

<div class="progress-page" style="padding: var(--space-xl); max-width: 1600px; margin: 0 auto;">

    <!-- Header -->
    <div class="hero-section"
        style="background: linear-gradient(135deg, rgba(13, 110, 253, 0.15), rgba(111, 66, 193, 0.15)); border-radius: 20px; padding: 2rem; margin-bottom: 2rem;">
        <h1
            style="font-size: 2rem; margin-bottom: 0.5rem; font-weight: 800; display: flex; align-items: center; gap: 12px;">
            📊 <span
                style="background: linear-gradient(135deg, var(--accent-blue), var(--accent-purple)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Progression
                Avancée</span>
        </h1>
        <p style="font-size: 1.1rem; color: var(--text-secondary);">
            Jalons, graphiques, rappels et time tracking
        </p>
    </div>

    <!-- Reminders Section -->
    <?php if (!empty($overdueTasks)): ?>
        <div class="card mb-xl"
            style="background: linear-gradient(135deg, rgba(220, 53, 69, 0.1), rgba(220, 53, 69, 0.05)); border-left: 4px solid var(--accent-red);">
            <div class="card-header">
                <h2
                    style="font-size: 18px; font-weight: 600; display: flex; align-items: center; gap: 8px; color: var(--accent-red);">
                    <i class="fas fa-exclamation-triangle"></i>
                    ⚠️ Tâches en Retard (<?= count($overdueTasks) ?>)
                </h2>
            </div>

            <div style="display: flex; flex-direction: column; gap: 12px;">
                <?php foreach ($overdueTasks as $task):
                    $daysLate = floor((time() - strtotime($task['due_date'])) / 86400);
                    ?>
                    <div
                        style="display: flex; align-items: center; gap: 12px; padding: 12px; background: var(--bg-tertiary); border-radius: 8px; border-left: 3px solid var(--accent-red);">
                        <i class="fas fa-clock" style="color: var(--accent-red); font-size: 20px;"></i>
                        <div style="flex: 1;">
                            <div style="font-weight: 600;"><?= htmlspecialchars($task['title']) ?></div>
                            <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">
                                En retard de <?= $daysLate ?> jour<?= $daysLate > 1 ? 's' : '' ?> • Échéance :
                                <?= date('d/m/Y', strtotime($task['due_date'])) ?>
                            </div>
                        </div>
                        <a href="index.php?page=tasks" class="btn btn-sm" style="background: var(--accent-red); color: white;">
                            Traiter
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Progress Chart -->
    <div class="card mb-xl">
        <div class="card-header">
            <h2 style="font-size: 18px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-chart-line"></i>
                📈 Graphique de Progression (30 derniers jours)
            </h2>
        </div>

        <div style="height: 300px; position: relative;">
            <canvas id="progressChart"></canvas>
        </div>
    </div>

    <!-- Tasks with Milestones & Time Tracking -->
    <div class="grid grid-2">
        <?php foreach ($tasks as $task):
            $milestones = $task['milestones'] ? explode('|', $task['milestones']) : [];
            $timeSpent = $task['time_spent'] ?? 0;
            $timeSpentHours = round($timeSpent / 60, 1);
            $estimatedHours = round($task['estimated_time'] / 60, 1);
            $progress = $task['current_progress'] ?? 0;
            ?>
            <div class="card">
                <div style="margin-bottom: 16px;">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 8px;">
                        <h3 style="font-size: 16px; font-weight: 600; margin: 0;"><?= htmlspecialchars($task['title']) ?>
                        </h3>
                        <span class="badge"
                            style="background: var(--accent-<?= $task['priority'] === 'haute' ? 'red' : ($task['priority'] === 'moyenne' ? 'orange' : 'green') ?>);">
                            <?= ucfirst($task['priority']) ?>
                        </span>
                    </div>
                    <div style="font-size: 13px; color: var(--text-muted);">
                        <?= $task['category'] ?? 'Personnel' ?>
                    </div>
                </div>

                <!-- Progress Bar -->
                <div style="margin-bottom: 16px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 4px;">
                        <span style="font-size: 12px; font-weight: 600;">Progression</span>
                        <span style="font-size: 12px; color: var(--accent-blue); font-weight: 700;"><?= $progress ?>%</span>
                    </div>
                    <div style="height: 8px; background: var(--bg-tertiary); border-radius: 4px; overflow: hidden;">
                        <div
                            style="height: 100%; width: <?= $progress ?>%; background: linear-gradient(90deg, var(--accent-blue), var(--accent-purple)); transition: width 0.6s ease;">
                        </div>
                    </div>
                </div>

                <!-- Time Tracking -->
                <div
                    style="display: flex; gap: 16px; margin-bottom: 16px; padding: 12px; background: var(--bg-tertiary); border-radius: 8px;">
                    <div style="flex: 1;">
                        <div
                            style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); margin-bottom: 4px;">
                            Temps Passé</div>
                        <div style="font-size: 18px; font-weight: 700; color: var(--accent-blue);">
                            <i class="fas fa-stopwatch"></i> <?= $timeSpentHours ?>h
                        </div>
                    </div>
                    <?php if ($task['estimated_time'] > 0): ?>
                        <div style="flex: 1;">
                            <div
                                style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); margin-bottom: 4px;">
                                Estimé</div>
                            <div style="font-size: 18px; font-weight: 700; color: var(--text-muted);">
                                <i class="fas fa-clock"></i> <?= $estimatedHours ?>h
                            </div>
                        </div>
                    <?php endif; ?>
                    <div style="flex: 1;">
                        <div
                            style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); margin-bottom: 4px;">
                            XP Gagné</div>
                        <div style="font-size: 18px; font-weight: 700; color: #ffd700;">
                            <i class="fas fa-star"></i> <?= $task['xp_earned'] ?? 0 ?>
                        </div>
                    </div>
                </div>

                <!-- Milestones -->
                <div style="margin-bottom: 16px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                        <span style="font-size: 12px; font-weight: 600;">🎯 Jalons</span>
                        <button
                            onclick="openMilestoneModal(<?= $task['id'] ?>, '<?= htmlspecialchars($task['title'], ENT_QUOTES) ?>')"
                            class="btn btn-sm">
                            <i class="fas fa-plus"></i> Ajouter
                        </button>
                    </div>

                    <?php if (empty($milestones)): ?>
                        <div style="text-align: center; padding: 1rem; color: var(--text-muted); font-size: 13px;">
                            Aucun jalon défini
                        </div>
                    <?php else: ?>
                        <div style="display: flex; flex-direction: column; gap: 6px;">
                            <?php foreach ($milestones as $milestone): ?>
                                <div
                                    style="display: flex; align-items: center; gap: 8px; padding: 6px 10px; background: var(--bg-tertiary); border-radius: 6px; font-size: 13px;">
                                    <i class="fas fa-flag" style="color: var(--accent-orange);"></i>
                                    <span style="flex: 1;"><?= htmlspecialchars($milestone) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Actions -->
                <div style="display: flex; gap: 8px;">
                    <a href="index.php?page=tasks" class="btn" style="flex: 1; justify-content: center;">
                        <i class="fas fa-edit"></i> Modifier
                    </a>
                    <a href="index.php?page=focus" class="btn btn-primary" style="flex: 1; justify-content: center;">
                        <i class="fas fa-play"></i> Démarrer
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Milestone Modal -->
<div id="milestoneModal" class="modal-overlay">
    <div class="modal-container"
        style="max-width: 500px; background: var(--bg-secondary); border-radius: 20px; padding: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h3 style="font-size: 1.5rem; margin: 0;">🎯 Nouveau Jalon</h3>
            <button onclick="closeMilestoneModal()"
                style="background: none; border: none; font-size: 24px; cursor: pointer; color: var(--text-muted);">×</button>
        </div>

        <div id="milestoneTaskTitle"
            style="margin-bottom: 1.5rem; padding: 12px; background: var(--bg-tertiary); border-radius: 8px; font-weight: 600;">
        </div>

        <form method="POST" style="display: flex; flex-direction: column; gap: 1rem;">
            <input type="hidden" name="task_id" id="milestoneTaskId">

            <div>
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Titre du Jalon *</label>
                <input type="text" name="milestone_title" required placeholder="Ex: Terminer la partie 1"
                    style="width: 100%; padding: 12px; background: var(--bg-tertiary); border: 1px solid var(--border-color); border-radius: 8px;">
            </div>

            <div>
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Progression Cible (%) *</label>
                <input type="number" name="target_progress" required min="1" max="100" value="50"
                    style="width: 100%; padding: 12px; background: var(--bg-tertiary); border: 1px solid var(--border-color); border-radius: 8px;">
            </div>

            <div>
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">XP Bonus</label>
                <input type="number" name="reward_xp" min="0" value="10"
                    style="width: 100%; padding: 12px; background: var(--bg-tertiary); border: 1px solid var(--border-color); border-radius: 8px;">
            </div>

            <div style="display: flex; gap: 8px; margin-top: 1rem;">
                <button type="button" onclick="closeMilestoneModal()" class="btn" style="flex: 1;">Annuler</button>
                <button type="submit" name="create_milestone" class="btn btn-primary" style="flex: 1;">
                    <i class="fas fa-check"></i> Créer
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.js"></script>

<script>
    // Milestone Modal
    function openMilestoneModal(taskId, taskTitle) {
        document.getElementById('milestoneTaskId').value = taskId;
        document.getElementById('milestoneTaskTitle').textContent = taskTitle;
        ModalManager.open('milestoneModal');
    }

    function closeMilestoneModal() {
        ModalManager.close('milestoneModal');
    }

    // Progress Chart
    const ctx = document.getElementById('progressChart');
    if (ctx) {
        const progressData = <?= json_encode($progressHistory) ?>;

        const labels = progressData.map(d => {
            const date = new Date(d.date);
            return date.toLocaleDateString('fr-FR', { day: '2-digit', month: 'short' });
        });

        const data = progressData.map(d => parseFloat(d.avg_progress));

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Progression Moyenne (%)',
                    data: data,
                    borderColor: 'rgb(13, 110, 253)',
                    backgroundColor: 'rgba(13, 110, 253, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        labels: {
                            color: getComputedStyle(document.body).getPropertyValue('--text-primary')
                        }
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        ticks: {
                            color: getComputedStyle(document.body).getPropertyValue('--text-secondary')
                        },
                        grid: {
                            color: 'rgba(255, 255, 255, 0.1)'
                        }
                    },
                    x: {
                        ticks: {
                            color: getComputedStyle(document.body).getPropertyValue('--text-secondary')
                        },
                        grid: {
                            color: 'rgba(255, 255, 255, 0.1)'
                        }
                    }
                }
            }
        });
    }

    // Check for overdue tasks and show notification
    <?php if (!empty($overdueTasks)): ?>
        ToastManager.warning('⚠️ Vous avez <?= count($overdueTasks) ?> tâche(s) en retard !', 5000);
    <?php endif; ?>
</script>

<style>
    .progress-page .card {
        animation: slideIn 0.5s ease-out;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>