<?php
// --- LOGIQUE PHP (INCHANGÉE) ---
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
            $stmt = $pdo->prepare("INSERT INTO tasks (user_id, title, priority, category, due_date, xp_value, estimated_time, is_milestone) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$_SESSION['user_id'], $title, $priority, $category, $due_date, $xp_value, $estimated_time, $is_milestone]);
            header("Location: index.php?page=tasks");
            exit;
        }
    } elseif (isset($_POST['toggle_task'])) {
        $id = $_POST['task_id'];
        $stmt = $pdo->prepare("UPDATE tasks SET status = IF(status='pending', 'completed', 'pending'), current_progress = IF(status='pending', 100, current_progress) WHERE id = ? AND user_id = ?");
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
        $stmt = $pdo->prepare("SELECT xp_value FROM tasks WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $_SESSION['user_id']]);
        $task = $stmt->fetch();

        if ($task) {
            $xp_earned = round(($progress / 100) * $task['xp_value']);
            $stmt = $pdo->prepare("UPDATE tasks SET current_progress = ?, xp_earned = ?, status = IF(? >= 100, 'completed', status), updated_at = NOW() WHERE id = ? AND user_id = ?");
            $stmt->execute([$progress, $xp_earned, $progress, $id, $_SESSION['user_id']]);
            if ($progress >= 100) {
                $stmt = $pdo->prepare("UPDATE user_gamification SET total_xp = total_xp + ?, current_level = FLOOR(1 + SQRT((total_xp + ?) / 100)), total_tasks_completed = total_tasks_completed + 1 WHERE user_id = ?");
                $stmt->execute([$xp_earned, $xp_earned, $_SESSION['user_id']]);
            }
        }
        header("Location: index.php?page=tasks");
        exit;
    }
}

// Fetch Data
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE deleted_at IS NULL AND user_id = ? ORDER BY status ASC, priority DESC, created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$tasks = $stmt->fetchAll();

$stats = [
    'total' => count($tasks),
    'completed' => count(array_filter($tasks, fn($t) => $t['status'] === 'completed')),
    'pending' => count(array_filter($tasks, fn($t) => $t['status'] === 'pending')),
    'progress' => count($tasks) > 0 ? round(array_sum(array_column($tasks, 'current_progress')) / count($tasks)) : 0
];
$overdue = count(array_filter($tasks, fn($t) => $t['status'] === 'pending' && $t['due_date'] && strtotime($t['due_date']) < time()));
?>

<style>
    :root {
        /* Dark Palette (Slate) */
        --bg-app: #0f172a;
        /* Fond principal très sombre */
        --bg-panel: #1e293b;
        /* Fond des cartes */
        --bg-input: #334155;
        /* Fond des inputs */
        --border-color: #334155;
        /* Bordures subtiles */

        /* Text Colors */
        --text-main: #f8fafc;
        /* Blanc cassé pour lecture */
        --text-muted: #94a3b8;
        /* Gris pour infos secondaires */

        /* Accents Neon */
        --accent-primary: #6366f1;
        /* Indigo */
        --accent-success: #10b981;
        /* Emerald */
        --accent-danger: #ef4444;
        /* Red */
        --accent-warning: #f59e0b;
        /* Amber */

        /* Gradients */
        --grad-primary: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        --grad-success: linear-gradient(135deg, #10b981 0%, #059669 100%);

        /* Shadows */
        --shadow-glow: 0 0 15px rgba(99, 102, 241, 0.15);
        --radius: 12px;
    }

    body {
        background-color: var(--bg-app);
        color: var(--text-main);
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    }

    /* Layout Grid */
    .app-layout {
        display: grid;
        grid-template-columns: 320px 1fr;
        gap: 2rem;
        max-width: 1400px;
        margin: 0 auto;
        padding: 1rem;
    }

    /* Stats Header */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: var(--bg-panel);
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        padding: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.5);
        border-color: var(--text-muted);
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        background: rgba(255, 255, 255, 0.05);
    }

    /* Sidebar Form */
    .sidebar-panel {
        background: var(--bg-panel);
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        padding: 1.5rem;
        height: fit-content;
        position: sticky;
        top: 20px;
    }

    .form-group {
        margin-bottom: 1.25rem;
    }

    .form-label {
        display: block;
        font-size: 0.85rem;
        color: var(--text-muted);
        margin-bottom: 0.5rem;
        font-weight: 500;
    }

    .input-dark,
    .select-dark {
        width: 100%;
        background: var(--bg-app);
        border: 1px solid var(--border-color);
        color: var(--text-main);
        padding: 0.75rem;
        border-radius: 8px;
        font-size: 0.95rem;
        transition: all 0.2s;
    }

    .input-dark:focus,
    .select-dark:focus {
        outline: none;
        border-color: var(--accent-primary);
        box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.2);
    }

    /* Priority Chips */
    .priority-chips {
        display: flex;
        gap: 0.5rem;
        background: var(--bg-app);
        padding: 4px;
        border-radius: 8px;
        border: 1px solid var(--border-color);
    }

    .chip {
        flex: 1;
        text-align: center;
        padding: 6px;
        font-size: 0.8rem;
        cursor: pointer;
        border-radius: 6px;
        transition: 0.2s;
        color: var(--text-muted);
    }

    .chip:hover {
        color: var(--text-main);
        background: rgba(255, 255, 255, 0.05);
    }

    .chip.active[data-val="basse"] {
        background: rgba(16, 185, 129, 0.2);
        color: var(--accent-success);
        border: 1px solid rgba(16, 185, 129, 0.3);
    }

    .chip.active[data-val="moyenne"] {
        background: rgba(245, 158, 11, 0.2);
        color: var(--accent-warning);
        border: 1px solid rgba(245, 158, 11, 0.3);
    }

    .chip.active[data-val="haute"] {
        background: rgba(239, 68, 68, 0.2);
        color: var(--accent-danger);
        border: 1px solid rgba(239, 68, 68, 0.3);
    }

    .btn-primary {
        width: 100%;
        background: var(--grad-primary);
        border: none;
        padding: 0.85rem;
        border-radius: 8px;
        color: white;
        font-weight: 600;
        cursor: pointer;
        transition: opacity 0.2s;
    }

    .btn-primary:hover {
        opacity: 0.9;
    }

    /* Task List */
    .task-card {
        background: var(--bg-panel);
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        padding: 1.25rem;
        margin-bottom: 1rem;
        display: grid;
        grid-template-columns: auto 1fr auto;
        gap: 1.25rem;
        align-items: start;
        transition: all 0.2s;
    }

    .task-card:hover {
        border-color: var(--accent-primary);
        box-shadow: var(--shadow-glow);
    }

    .task-card.completed {
        opacity: 0.6;
        background: rgba(30, 41, 59, 0.5);
    }

    .task-card.completed .task-title {
        text-decoration: line-through;
        color: var(--text-muted);
    }

    /* Checkbox Custom */
    .custom-check {
        width: 24px;
        height: 24px;
        border: 2px solid var(--text-muted);
        border-radius: 6px;
        background: transparent;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--bg-app);
        transition: all 0.2s;
    }

    .custom-check:hover {
        border-color: var(--text-main);
    }

    .custom-check.checked {
        background: var(--accent-success);
        border-color: var(--accent-success);
        color: white;
    }

    /* Task Details */
    .task-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        display: block;
    }

    .task-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        font-size: 0.85rem;
        color: var(--text-muted);
    }

    .meta-tag {
        display: flex;
        align-items: center;
        gap: 6px;
        background: rgba(255, 255, 255, 0.03);
        padding: 4px 8px;
        border-radius: 6px;
    }

    .milestone-badge {
        color: var(--accent-warning);
        background: rgba(245, 158, 11, 0.1);
        border: 1px solid rgba(245, 158, 11, 0.2);
        font-size: 0.7rem;
        font-weight: 700;
        padding: 2px 6px;
        border-radius: 4px;
        vertical-align: middle;
        margin-left: 8px;
    }

    /* Progress Bar */
    .progress-track {
        height: 6px;
        width: 100%;
        background: var(--bg-app);
        border-radius: 3px;
        overflow: hidden;
        margin-top: 10px;
    }

    .progress-fill {
        height: 100%;
        background: var(--grad-success);
        transition: width 0.4s ease;
    }

    /* Actions */
    .action-btn {
        background: transparent;
        border: none;
        color: var(--text-muted);
        cursor: pointer;
        padding: 8px;
        border-radius: 6px;
        transition: 0.2s;
    }

    .action-btn:hover {
        background: var(--bg-app);
        color: var(--text-main);
    }

    .action-btn.delete:hover {
        color: var(--accent-danger);
        background: rgba(239, 68, 68, 0.1);
    }

    /* Modal */
    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.7);
        backdrop-filter: blur(4px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 100;
    }

    .modal-box {
        background: var(--bg-panel);
        border: 1px solid var(--border-color);
        padding: 2rem;
        border-radius: var(--radius);
        width: 100%;
        max-width: 400px;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5);
    }

    @media (max-width: 900px) {
        .app-layout {
            grid-template-columns: 1fr;
        }

        .sidebar-panel {
            position: static;
            margin-bottom: 2rem;
        }
    }
</style>

<!-- Language Toggle Button -->
<div style="display: flex; justify-content: flex-end; margin-bottom: 1rem;">
    <button id="langToggle" onclick="toggleLanguage()"
        style="display: flex; align-items: center; gap: 8px; padding: 8px 16px; background: var(--bg-panel); border: 1px solid var(--border-color); border-radius: 8px; color: var(--text-main); cursor: pointer; font-size: 0.85rem; transition: all 0.2s;">
        <i class="fas fa-globe"></i>
        <span id="langLabel">FR</span>
        <i class="fas fa-exchange-alt" style="font-size: 10px;"></i>
        <span id="langLabelAlt">EN</span>
    </button>
</div>

<script>
    // Traductions FR/EN
    const translations = {
        fr: {
            total: 'TOTAL',
            completed: 'COMPLÉTÉES',
            overdue: 'EN RETARD',
            progress: 'PROGRESSION GLOBALE',
            newTask: 'Nouvelle Tâche',
            title: 'Titre',
            titlePlaceholder: 'Ex: Déployer le serveur...',
            priority: 'Priorité',
            category: 'Catégorie',
            xp: 'XP',
            time: 'Temps (min)',
            deadline: 'Deadline',
            milestone: 'Marquer comme Milestone',
            addTask: 'Ajouter la tâche',
            filterPlaceholder: 'Filtrer les tâches...',
            noTasks: 'Aucune tâche en cours. Bon travail !',
            progression: 'Progression',
            cancel: 'Annuler',
            validate: 'Valider',
            low: 'Low',
            med: 'Med',
            high: 'High'
        },
        en: {
            total: 'TOTAL',
            completed: 'COMPLETED',
            overdue: 'OVERDUE',
            progress: 'OVERALL PROGRESS',
            newTask: 'New Task',
            title: 'Title',
            titlePlaceholder: 'Ex: Deploy the server...',
            priority: 'Priority',
            category: 'Category',
            xp: 'XP',
            time: 'Time (min)',
            deadline: 'Deadline',
            milestone: 'Mark as Milestone',
            addTask: 'Add Task',
            filterPlaceholder: 'Filter tasks...',
            noTasks: 'No tasks in progress. Great job!',
            progression: 'Progress',
            cancel: 'Cancel',
            validate: 'Validate',
            low: 'Low',
            med: 'Med',
            high: 'High'
        }
    };

    let currentLang = localStorage.getItem('appLang') || 'fr';

    function toggleLanguage() {
        currentLang = currentLang === 'fr' ? 'en' : 'fr';
        localStorage.setItem('appLang', currentLang);
        applyTranslations();
        updateLangButton();
    }

    function updateLangButton() {
        document.getElementById('langLabel').textContent = currentLang.toUpperCase();
        document.getElementById('langLabelAlt').textContent = currentLang === 'fr' ? 'EN' : 'FR';
    }

    function applyTranslations() {
        const t = translations[currentLang];

        // Stats
        document.querySelectorAll('[data-i18n]').forEach(el => {
            const key = el.dataset.i18n;
            if (t[key]) el.textContent = t[key];
        });

        // Placeholders
        document.querySelectorAll('[data-i18n-placeholder]').forEach(el => {
            const key = el.dataset['i18nPlaceholder'];
            if (t[key]) el.placeholder = t[key];
        });
    }

    // Init
    document.addEventListener('DOMContentLoaded', () => {
        updateLangButton();
        applyTranslations();
    });
</script>

<div class="stats-row">
    <div class="stat-card">
        <div class="stat-icon" style="color: var(--accent-primary); border: 1px solid rgba(99, 102, 241, 0.3);">
            <i class="fas fa-tasks"></i>
        </div>
        <div>
            <div style="font-size: 1.5rem; font-weight: 700;"><?= $stats['total'] ?></div>
            <div style="color: var(--text-muted); font-size: 0.8rem;" data-i18n="total">TOTAL</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="color: var(--accent-success); border: 1px solid rgba(16, 185, 129, 0.3);">
            <i class="fas fa-check-circle"></i>
        </div>
        <div>
            <div style="font-size: 1.5rem; font-weight: 700;"><?= $stats['completed'] ?></div>
            <div style="color: var(--text-muted); font-size: 0.8rem;" data-i18n="completed">COMPLÉTÉES</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="color: var(--accent-danger); border: 1px solid rgba(239, 68, 68, 0.3);">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div>
            <div style="font-size: 1.5rem; font-weight: 700;"><?= $overdue ?></div>
            <div style="color: var(--text-muted); font-size: 0.8rem;" data-i18n="overdue">EN RETARD</div>
        </div>
    </div>

    <div class="stat-card" style="background: linear-gradient(145deg, var(--bg-panel), #252e42);">
        <div class="stat-icon" style="color: white; background: var(--accent-primary);">
            <i class="fas fa-chart-line"></i>
        </div>
        <div>
            <div style="font-size: 1.5rem; font-weight: 700;"><?= $stats['progress'] ?>%</div>
            <div style="color: var(--text-muted); font-size: 0.8rem;" data-i18n="progress">PROGRESSION GLOBALE</div>
        </div>
    </div>
</div>

<div class="app-layout">

    <aside class="sidebar-panel">
        <h3 style="margin: 0 0 1.5rem 0; font-weight: 600; font-size: 1.1rem; color: white;">
            <i class="fas fa-plus-circle" style="color: var(--accent-primary); margin-right: 8px;"></i>
            Nouvelle Tâche
        </h3>

        <form method="POST">
            <div class="form-group">
                <label class="form-label">Titre</label>
                <input type="text" name="title" required class="input-dark" placeholder="Ex: Déployer le serveur...">
            </div>

            <div class="form-group">
                <label class="form-label">Priorité</label>
                <div class="priority-chips">
                    <div class="chip" data-val="basse" onclick="setPriority('basse', this)">Low</div>
                    <div class="chip active" data-val="moyenne" onclick="setPriority('moyenne', this)">Med</div>
                    <div class="chip" data-val="haute" onclick="setPriority('haute', this)">High</div>
                </div>
                <input type="hidden" name="priority" id="priorityInput" value="moyenne">
            </div>

            <div class="form-group">
                <label class="form-label">Catégorie</label>
                <select name="category" class="select-dark">
                    <option value="Dev">Dev</option>
                    <option value="Design">Design</option>
                    <option value="Marketing">Marketing</option>
                    <option value="Personnel">Personnel</option>
                </select>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label">XP</label>
                    <input type="number" name="xp_value" value="25" class="input-dark">
                </div>
                <div class="form-group">
                    <label class="form-label">Temps (min)</label>
                    <input type="number" name="estimated_time" value="0" class="input-dark">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Deadline</label>
                <input type="date" name="due_date" class="input-dark" style="color-scheme: dark;">
            </div>

            <div class="form-group">
                <label
                    style="display: flex; align-items: center; gap: 10px; color: var(--text-muted); font-size: 0.9rem; cursor: pointer;">
                    <input type="checkbox" name="is_milestone" style="accent-color: var(--accent-primary);">
                    <span>Marquer comme Milestone ⭐</span>
                </label>
            </div>

            <button type="submit" name="add_task" class="btn-primary">Ajouter la tâche</button>
        </form>
    </aside>

    <div class="tasks-container">
        <div style="margin-bottom: 1.5rem; position: relative;">
            <i class="fas fa-search"
                style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
            <input type="text" id="taskSearch" class="input-dark" placeholder="Filtrer les tâches..."
                style="padding-left: 2.5rem; background: var(--bg-panel); border: none;">
        </div>

        <?php if (empty($tasks)): ?>
            <div
                style="text-align: center; padding: 4rem; color: var(--text-muted); background: var(--bg-panel); border-radius: var(--radius); border: 1px dashed var(--border-color);">
                <i class="fas fa-clipboard-check" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                <p>Aucune tâche en cours. Bon travail !</p>
            </div>
        <?php else: ?>
            <?php foreach ($tasks as $task):
                $is_completed = $task['status'] === 'completed';
                $progress = $task['current_progress'] ?? 0;
                ?>
                <div class="task-card <?= $is_completed ? 'completed' : '' ?>">
                    <form method="POST" style="margin: 0;">
                        <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                        <button type="submit" name="toggle_task" class="custom-check <?= $is_completed ? 'checked' : '' ?>">
                            <i class="fas fa-check" style="font-size: 0.8rem;"></i>
                        </button>
                    </form>

                    <div style="width: 100%;">
                        <div style="display: flex; justify-content: space-between; align-items: start;">
                            <span class="task-title">
                                <?= htmlspecialchars($task['title']) ?>
                                <?php if ($task['is_milestone']): ?>
                                    <span class="milestone-badge">MILESTONE</span>
                                <?php endif; ?>
                            </span>
                            <span style="font-size: 0.75rem; font-weight: 700; color: var(--accent-primary);">
                                +<?= $task['xp_value'] ?> XP
                            </span>
                        </div>

                        <div class="task-meta">
                            <span class="meta-tag"><i class="fas fa-tag"></i> <?= htmlspecialchars($task['category']) ?></span>
                            <?php if ($task['due_date']): ?>
                                <span class="meta-tag"
                                    style="<?= (strtotime($task['due_date']) < time() && !$is_completed) ? 'color: var(--accent-danger);' : '' ?>">
                                    <i class="far fa-calendar-alt"></i> <?= date('d M', strtotime($task['due_date'])) ?>
                                </span>
                            <?php endif; ?>
                            <span class="meta-tag">
                                <i class="fas fa-flag" style="color: 
                                <?= $task['priority'] == 'haute' ? 'var(--accent-danger)' : ($task['priority'] == 'moyenne' ? 'var(--accent-warning)' : 'var(--accent-success)') ?>
                            "></i>
                            </span>
                        </div>

                        <?php if (!$is_completed): ?>
                            <div class="progress-track">
                                <div class="progress-fill" style="width: <?= $progress ?>%;"></div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 4px;">
                        <button class="action-btn" onclick="openModal(<?= $task['id'] ?>, <?= $progress ?>)">
                            <i class="fas fa-sliders-h"></i>
                        </button>
                        <form method="POST" style="margin:0;">
                            <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                            <button type="submit" name="delete_task" class="action-btn delete"
                                onclick="return confirm('Supprimer ?')">
                                <i class="far fa-trash-alt"></i>
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<div id="progressModal" class="modal-overlay">
    <div class="modal-box">
        <h3 style="margin-top: 0; color: white;">Progression</h3>
        <form method="POST">
            <input type="hidden" name="task_id" id="modalTaskId">

            <div style="margin: 2rem 0; text-align: center;">
                <input type="range" name="progress" id="modalRange" min="0" max="100"
                    style="width: 100%; accent-color: var(--accent-primary);"
                    oninput="document.getElementById('rangeVal').innerText = this.value + '%'">
                <div id="rangeVal"
                    style="font-size: 2rem; font-weight: 700; color: var(--accent-primary); margin-top: 1rem;">0%</div>
            </div>

            <div style="display: flex; gap: 1rem;">
                <button type="button" onclick="document.getElementById('progressModal').style.display='none'"
                    class="btn-primary" style="background: var(--bg-input); color: var(--text-muted);">
                    Annuler
                </button>
                <button type="submit" name="update_progress" class="btn-primary">
                    Valider
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function setPriority(val, el) {
        document.querySelectorAll('.chip').forEach(c => c.classList.remove('active'));
        el.classList.add('active');
        document.getElementById('priorityInput').value = val;
    }

    function openModal(id, val) {
        document.getElementById('modalTaskId').value = id;
        document.getElementById('modalRange').value = val;
        document.getElementById('rangeVal').innerText = val + '%';
        document.getElementById('progressModal').style.display = 'flex';
    }

    // Close modal on click outside
    document.getElementById('progressModal').addEventListener('click', function (e) {
        if (e.target === this) this.style.display = 'none';
    });

    // Search
    document.getElementById('taskSearch').addEventListener('keyup', function (e) {
        const val = e.target.value.toLowerCase();
        document.querySelectorAll('.task-card').forEach(card => {
            const txt = card.innerText.toLowerCase();
            card.style.display = txt.includes(val) ? 'grid' : 'none';
        });
    });
</script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">