<?php
// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_task'])) {
        $title = trim($_POST['title']);
        $priority = $_POST['priority'] ?? 'moyenne';
        $category = $_POST['category'] ?? 'Personnel';
        $due_date = $_POST['due_date'] ?? null;
        $estimated_time = intval($_POST['estimated_time'] ?? 0);
        $xp_value = intval($_POST['xp_value'] ?? 25);
        $is_milestone = isset($_POST['is_milestone']) ? 1 : 0;

        if (!empty($title)) {
            $stmt = $pdo->prepare("
                INSERT INTO tasks (user_id, title, priority, category, due_date, xp_value, estimated_time, is_milestone) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$_SESSION['user_id'], $title, $priority, $category, $due_date, $xp_value, $estimated_time, $is_milestone]);
            header("Location: index.php?page=tasks");
            exit;
        }
    } elseif (isset($_POST['toggle_task'])) {
        $id = $_POST['task_id'];
        $stmt = $pdo->prepare("
            UPDATE tasks 
            SET status = IF(status='pending', 'completed', 'pending'),
                current_progress = IF(status='pending', 100, current_progress)
            WHERE id = ? AND user_id = ?
        ");
        $stmt->execute([$id, $_SESSION['user_id']]);
        header("Location: index.php?page=tasks");
        exit;
    } elseif (isset($_POST['delete_task'])) {
        $id = $_POST['task_id'];
        $stmt = $pdo->prepare("UPDATE tasks SET deleted_at = NOW() WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $_SESSION['user_id']]);
        header("Location: index.php?page=tasks");
        exit;
    } elseif (isset($_POST['update_progress'])) {
        $id = $_POST['task_id'];
        $progress = min(100, max(0, intval($_POST['progress'])));

        // Get task info
        $stmt = $pdo->prepare("SELECT xp_value FROM tasks WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $_SESSION['user_id']]);
        $task = $stmt->fetch();

        if ($task) {
            $xp_earned = round(($progress / 100) * $task['xp_value']);

            // Update task
            $stmt = $pdo->prepare("
                UPDATE tasks 
                SET current_progress = ?,
                    xp_earned = ?,
                    status = IF(? >= 100, 'completed', status),
                    updated_at = NOW()
                WHERE id = ? AND user_id = ?
            ");
            $stmt->execute([$progress, $xp_earned, $progress, $id, $_SESSION['user_id']]);

            // Update user gamification if completed
            if ($progress >= 100) {
                $stmt = $pdo->prepare("
                    UPDATE user_gamification 
                    SET total_xp = total_xp + ?,
                        current_level = FLOOR(1 + SQRT((total_xp + ?) / 100)),
                        total_tasks_completed = total_tasks_completed + 1
                    WHERE user_id = ?
                ");
                $stmt->execute([$xp_earned, $xp_earned, $_SESSION['user_id']]);
            }
        }

        header("Location: index.php?page=tasks");
        exit;
    }
}

// Fetch tasks
$stmt = $pdo->prepare("
    SELECT * FROM tasks 
    WHERE deleted_at IS NULL AND user_id = ?
    ORDER BY status ASC, priority DESC, created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$tasks = $stmt->fetchAll();

// Stats
$stats = [
    'total' => count($tasks),
    'completed' => count(array_filter($tasks, fn($t) => $t['status'] === 'completed')),
    'pending' => count(array_filter($tasks, fn($t) => $t['status'] === 'pending')),
    'progress' => count($tasks) > 0 ? round(array_sum(array_column($tasks, 'current_progress')) / count($tasks)) : 0
];
?>

<!-- Load modern styles -->
<link rel="stylesheet" href="assets/css/zen-modern.css?v=1">

<!-- Page Header Moderne -->
<div class="page-header">
    <div>
        <h1>✨ Mes Tâches</h1>
        <p><?= $stats['total'] ?> tâches • <?= $stats['completed'] ?> complétées • <?= $stats['progress'] ?>%
            progression moyenne</p>
    </div>
    <div class="page-actions">
        <button onclick="toggleZenMode()" class="btn" title="Mode Focus (F)">
            <i class="fas fa-spa"></i>
            <span>Mode Zen</span>
        </button>
        <div class="view-toggle">
            <button class="view-toggle-btn active" onclick="setTaskView('modern')">
                <i class="fas fa-th-large"></i>
            </button>
            <button class="view-toggle-btn" onclick="setTaskView('list')">
                <i class="fas fa-list"></i>
            </button>
            <button class="view-toggle-btn" onclick="setTaskView('compact')">
                <i class="fas fa-grip-horizontal"></i>
            </button>
        </div>
    </div>
</div>

<!-- Container Principal Moderne -->
<div class="tasks-modern">
    <!-- Sidebar - Création & Filtres -->
    <div class="tasks-sidebar">
        <h3 style="margin-bottom: 1.5rem; font-size: 18px;">➕ Nouvelle Tâche</h3>

        <form method="POST" class="task-form-modern">
            <div class="form-group-modern">
                <label>Titre de la tâche *</label>
                <input type="text" name="title" required placeholder="Ex: Finir le projet...">
            </div>

            <div class="form-group-modern">
                <label>Priorité</label>
                <div class="priority-selector">
                    <div class="priority-option" data-priority="basse" onclick="selectPriority('basse')">
                        <div style="font-size: 20px;">🟢</div>
                        <div style="font-size: 11px; margin-top: 4px;">Basse</div>
                    </div>
                    <div class="priority-option active" data-priority="moyenne" onclick="selectPriority('moyenne')">
                        <div style="font-size: 20px;">🟡</div>
                        <div style="font-size: 11px; margin-top: 4px;">Moyenne</div>
                    </div>
                    <div class="priority-option" data-priority="haute" onclick="selectPriority('haute')">
                        <div style="font-size: 20px;">🔴</div>
                        <div style="font-size: 11px; margin-top: 4px;">Haute</div>
                    </div>
                </div>
                <input type="hidden" name="priority" id="priorityInput" value="moyenne">
            </div>

            <div class="form-group-modern">
                <label>Catégorie</label>
                <select name="category">
                    <option value="Personnel">Personnel</option>
                    <option value="Travail">Travail</option>
                    <option value="École">École</option>
                    <option value="Sport">Sport</option>
                    <option value="Santé">Santé</option>
                    <option value="Autre">Autre</option>
                </select>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div class="form-group-modern">
                    <label>XP</label>
                    <input type="number" name="xp_value" value="25" min="5" max="500">
                </div>
                <div class="form-group-modern">
                    <label>Temps (min)</label>
                    <input type="number" name="estimated_time" value="0" min="0">
                </div>
            </div>

            <div class="form-group-modern">
                <label>Date limite</label>
                <input type="date" name="due_date">
            </div>

            <label
                style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 14px; color: var(--text-secondary);">
                <input type="checkbox" name="is_milestone" style="width: auto; margin: 0;">
                <span>⭐ Tâche importante (Milestone)</span>
            </label>

            <button type="submit" name="add_task" class="btn btn-primary"
                style="width: 100%; justify-content: center; padding: 12px;">
                <i class="fas fa-plus-circle"></i>
                Créer la tâche
            </button>
        </form>
    </div>

    <!-- Liste des Tâches Moderne -->
    <div>
        <?php if (empty($tasks)): ?>
            <div class="empty-state">
                <div class="empty-state-icon">✨</div>
                <div class="empty-state-text">
                    <h3 style="margin-bottom: 8px;">Aucune tâche pour le moment</h3>
                    <p>Créez votre première tâche pour commencer !</p>
                </div>
            </div>
        <?php else: ?>
            <div class="tasks-list-modern">
                <?php foreach ($tasks as $task):
                    $progress = $task['current_progress'] ?? 0;
                    $xp_earned = $task['xp_earned'] ?? 0;
                    $xp_total = $task['xp_value'] ?? 25;
                    $is_completed = $task['status'] === 'completed';
                    $priority_class = 'priority-' . ($task['priority'] ?? 'moyenne');
                    ?>
                    <div class="task-card-modern <?= $priority_class ?> <?= $is_completed ? 'completed' : '' ?>">
                        <!-- Header -->
                        <div class="task-header-modern">
                            <form method="POST" style="margin: 0;">
                                <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                                <button type="submit" name="toggle_task"
                                    class="task-checkbox-modern <?= $is_completed ? 'checked' : '' ?>"
                                    style="all: unset; cursor: pointer;">
                                    <i class="fas fa-<?= $is_completed ? 'check' : '' ?>"></i>
                                </button>
                            </form>

                            <div class="task-title-modern">
                                <?php if ($task['is_milestone']): ?>
                                    <span style="color: var(--accent-orange);">⭐</span>
                                <?php endif; ?>
                                <?= htmlspecialchars($task['title']) ?>
                            </div>

                            <div class="xp-badge-modern">
                                <i class="fas fa-star"></i>
                                <?= $xp_earned ?>/<?= $xp_total ?> XP
                            </div>
                        </div>

                        <!-- Meta -->
                        <div class="task-meta-modern">
                            <div class="task-meta-item">
                                <i class="fas fa-tag"></i>
                                <?= htmlspecialchars($task['category'] ?? 'Personnel') ?>
                            </div>
                            <?php if ($task['due_date']): ?>
                                <div class="task-meta-item">
                                    <i class="fas fa-calendar"></i>
                                    <?= date('d M Y', strtotime($task['due_date'])) ?>
                                </div>
                            <?php endif; ?>
                            <?php if ($task['estimated_time'] > 0): ?>
                                <div class="task-meta-item">
                                    <i class="fas fa-clock"></i>
                                    <?= $task['estimated_time'] ?> min
                                </div>
                            <?php endif; ?>
                            <div class="task-meta-item">
                                <i class="fas fa-signal"></i>
                                <?= ucfirst($task['priority']) ?>
                            </div>
                        </div>

                        <!-- Progress -->
                        <?php if (!$is_completed): ?>
                            <div class="task-progress-modern">
                                <div class="progress-bar-modern">
                                    <div class="progress-fill-modern" style="width: <?= $progress ?>%;"></div>
                                </div>
                                <div class="progress-text-modern">
                                    <span><?= $progress ?>% complété</span>
                                    <span><?= round(($progress / 100) * $xp_total) ?> XP gagnés</span>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Actions -->
                        <div class="task-actions-modern">
                            <?php if (!$is_completed): ?>
                                <button onclick="updateTaskProgress(<?= $task['id'] ?>, <?= $progress ?>)" class="task-action-btn">
                                    <i class="fas fa-sliders-h"></i>
                                    Progression
                                </button>
                            <?php endif; ?>
                            <form method="POST" style="margin: 0; display: inline;">
                                <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                                <button type="submit" name="delete_task" class="task-action-btn"
                                    onclick="return confirm('Supprimer cette tâche ?')"
                                    style="all: unset; cursor: pointer; padding: 6px 12px; border: 1px solid var(--border-color); border-radius: var(--radius-sm); background: var(--bg-primary); display: inline-flex; align-items: center; gap: 4px;">
                                    <i class="fas fa-trash"></i>
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Progress (keeping the simple one) -->
<div id="progressModal"
    style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center;">
    <div class="card" style="width: 400px; max-width: 90%;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <h3 style="margin: 0;">📊 Mettre à jour la progression</h3>
            <button onclick="closeProgressModal()"
                style="all: unset; cursor: pointer; font-size: 20px; color: var(--text-muted);">×</button>
        </div>
        <form method="POST" id="progressForm">
            <input type="hidden" name="task_id" id="progressTaskId">
            <div style="margin-bottom: 16px;">
                <label>Progression (%)</label>
                <input type="range" name="progress" id="progressSlider" min="0" max="100" value="0"
                    oninput="document.getElementById('progressValue').textContent = this.value"
                    style="width: 100%; -webkit-appearance: none; height: 6px; background: var(--bg-tertiary); border-radius: 3px; outline: none;">
                <div
                    style="text-align: center; font-size: 32px; font-weight: 700; margin-top: 12px; color: var(--accent-blue);">
                    <span id="progressValue">0</span>%
                </div>
            </div>
            <div style="display: flex; gap: 8px;">
                <button type="button" onclick="closeProgressModal()" class="btn" style="flex: 1;">
                    Annuler
                </button>
                <button type="submit" name="update_progress" class="btn btn-primary" style="flex: 1;">
                    Valider
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Priority selector
    function selectPriority(priority) {
        document.querySelectorAll('.priority-option').forEach(opt => {
            opt.classList.remove('active');
        });
        event.target.closest('.priority-option').classList.add('active');
        document.getElementById('priorityInput').value = priority;
    }

    // Update progress modal
    function updateTaskProgress(taskId, currentProgress) {
        document.getElementById('progressTaskId').value = taskId;
        document.getElementById('progressSlider').value = currentProgress;
        document.getElementById('progressValue').textContent = currentProgress;
        document.getElementById('progressModal').style.display = 'flex';
    }

    function closeProgressModal() {
        document.getElementById('progressModal').style.display = 'none';
    }

    // Close on background click
    document.getElementById('progressModal')?.addEventListener('click', function (e) {
        if (e.target === this) {
            closeProgressModal();
        }
    });

    // Zen Mode Toggle
    function toggleZenMode() {
        document.body.classList.toggle('zen-mode');
        localStorage.setItem('zen-mode', document.body.classList.contains('zen-mode'));

        // Add zen indicator and exit button
        if (document.body.classList.contains('zen-mode')) {
            if (!document.querySelector('.zen-indicator')) {
                const indicator = document.createElement('div');
                indicator.className = 'zen-indicator';
                document.body.appendChild(indicator);

                const exitBtn = document.createElement('button');
                exitBtn.className = 'zen-exit';
                exitBtn.innerHTML = '<i class="fas fa-times"></i>';
                exitBtn.onclick = toggleZenMode;
                exitBtn.title = 'Quitter le mode Zen (Esc)';
                document.body.appendChild(exitBtn);
            }
        } else {
            document.querySelector('.zen-indicator')?.remove();
            document.querySelector('.zen-exit')?.remove();
        }
    }

    // ESC to exit zen mode
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && document.body.classList.contains('zen-mode')) {
            toggleZenMode();
        }
        if (e.key === 'f' && !e.ctrlKey && !e.metaKey) {
            const activeElement = document.activeElement;
            if (activeElement.tagName !== 'INPUT' && activeElement.tagName !== 'TEXTAREA') {
                e.preventDefault();
                toggleZenMode();
            }
        }
    });

    // Restore zen mode
    if (localStorage.getItem('zen-mode') === 'true') {
        toggleZenMode();
    }

    // Task view toggle
    function setTaskView(view) {
        // Update active button
        document.querySelectorAll('.view-toggle-btn').forEach(btn => btn.classList.remove('active'));
        event.target.closest('.view-toggle-btn').classList.add('active');

        // Apply view class
        const container = document.querySelector('.tasks-list-modern');
        container.className = `tasks-list-${view}`;

        localStorage.setItem('task-view', view);
    }

    // Restore task view
    const savedView = localStorage.getItem('task-view') || 'modern';
    if (savedView !== 'modern') {
        document.querySelector('.tasks-list-modern').className = `tasks-list-${savedView}`;
    }

    // Range input styling for WebKit
    const style = document.createElement('style');
    style.textContent = `
    input[type="range"]::-webkit-slider-thumb {
        -webkit-appearance: none;
        width: 18px;
        height: 18px;
        background: var(--accent-blue);
        border-radius: 50%;
        cursor: pointer;
    }
    input[type="range"]::-moz-range-thumb {
        width: 18px;
        height: 18px;
        background: var(--accent-blue);
        border-radius: 50%;
        cursor: pointer;
        border: none;
    }
`;
    document.head.appendChild(style);
</script>