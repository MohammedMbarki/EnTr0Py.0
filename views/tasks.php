<?php
// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_task'])) {
        $title = trim($_POST['title']);
        $priority = $_POST['priority'] ?? 'moyenne';
        $category = trim($_POST['category']);
        $due_date = $_POST['due_date'];

        if (!empty($title)) {
            $stmt = $pdo->prepare("INSERT INTO tasks (title, priority, category, due_date) VALUES (?, ?, ?, ?)");
            $stmt->execute([$title, $priority, $category ?: null, $due_date ?: null]);
            header("Location: index.php?page=tasks&success=task_added");
            exit;
        }
    } elseif (isset($_POST['toggle_task'])) {
        $id = $_POST['task_id'];
        $current_status = $_POST['current_status'];
        $new_status = ($current_status === 'pending') ? 'completed' : 'pending';

        $stmt = $pdo->prepare("UPDATE tasks SET status = ? WHERE id = ?");
        $stmt->execute([$new_status, $id]);
        header("Location: index.php?page=tasks&success=task_updated");
        exit;
    } elseif (isset($_POST['delete_task'])) {
        // Soft delete
        $id = $_POST['task_id'];
        $stmt = $pdo->prepare("UPDATE tasks SET deleted_at = NOW() WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: index.php?page=tasks&success=task_deleted");
        exit;
    }
}

// Get filter parameters
$filter_priority = $_GET['priority'] ?? '';
$filter_category = $_GET['category'] ?? '';

// Fetch tasks
$sql = "SELECT * FROM tasks WHERE deleted_at IS NULL";
$params = [];

if ($filter_priority) {
    $sql .= " AND priority = ?";
    $params[] = $filter_priority;
}
if ($filter_category) {
    $sql .= " AND category = ?";
    $params[] = $filter_category;
}

$sql .= " ORDER BY status ASC, priority DESC, created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tasks = $stmt->fetchAll();

// Get unique categories
$categoriesStmt = $pdo->query("SELECT DISTINCT category FROM tasks WHERE category IS NOT NULL AND deleted_at IS NULL");
$categories = $categoriesStmt->fetchAll(PDO::FETCH_COLUMN);
?>

<div class="header-section mb-4 flex-between">
    <div>
        <h1><i class="fas fa-check-circle"></i> Mes Tâches</h1>
        <p class="text-muted">Gérez vos tâches avec priorités et catégories</p>
    </div>
    <a href="index.php?page=trash" class="btn btn-sm"
        style="background: transparent; border: 1px solid var(--glass-border);">
        <i class="fas fa-trash-restore"></i> Corbeille
    </a>
</div>

<!-- Filters -->
<div class="card mb-4">
    <form method="GET" style="display: flex; gap: 1rem; align-items: end;">
        <input type="hidden" name="page" value="tasks">

        <div style="flex: 1;">
            <label style="display:block; margin-bottom:0.5rem; font-size:0.9rem;">Priorité</label>
            <select name="priority" style="width: 100%;">
                <option value="">Toutes</option>
                <option value="basse" <?= $filter_priority === 'basse' ? 'selected' : '' ?>>Basse</option>
                <option value="moyenne" <?= $filter_priority === 'moyenne' ? 'selected' : '' ?>>Moyenne</option>
                <option value="haute" <?= $filter_priority === 'haute' ? 'selected' : '' ?>>Haute</option>
            </select>
        </div>

        <div style="flex: 1;">
            <label style="display:block; margin-bottom:0.5rem; font-size:0.9rem;">Catégorie</label>
            <select name="category" style="width: 100%;">
                <option value="">Toutes</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= htmlspecialchars($cat) ?>" <?= $filter_category === $cat ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-sm">Filtrer</button>
        <?php if ($filter_priority || $filter_category): ?>
            <a href="index.php?page=tasks" class="btn btn-sm"
                style="background: transparent; border: 1px solid var(--glass-border);">Réinitialiser</a>
        <?php endif; ?>
    </form>
</div>

<div class="grid" style="grid-template-columns: 1fr 2fr;">
    <!-- Add Task Form -->
    <div class="card" style="height: fit-content;">
        <h3>Nouvelle Tâche</h3>
        <form method="POST">
            <label style="display:block; margin-bottom:0.5rem; font-size:0.9rem;">Titre</label>
            <input type="text" name="title" required>

            <label style="display:block; margin-bottom:0.5rem; font-size:0.9rem;">Priorité</label>
            <select name="priority">
                <option value="basse">🟢 Basse</option>
                <option value="moyenne" selected>🟡 Moyenne</option>
                <option value="haute">🔴 Haute</option>
            </select>

            <label style="display:block; margin-bottom:0.5rem; font-size:0.9rem;">Catégorie</label>
            <input type="text" name="category" list="categoryList" placeholder="École, Sport, Projet...">
            <datalist id="categoryList">
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= htmlspecialchars($cat) ?>">
                    <?php endforeach; ?>
            </datalist>

            <label style="display:block; margin-bottom:0.5rem; font-size:0.9rem;">Date d'échéance</label>
            <input type="date" name="due_date">

            <button type="submit" name="add_task" class="btn" style="width: 100%; margin-top: 1rem;">Ajouter</button>
        </form>
    </div>

    <!-- Task List -->
    <div class="card">
        <?php if (empty($tasks)): ?>
            <div class="text-center" style="padding: 2rem;">
                <i class="fas fa-clipboard-check fa-3x" style="color: var(--text-muted); margin-bottom: 1rem;"></i>
                <p>Aucune tâche à afficher</p>
            </div>
        <?php else: ?>
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <?php
                $priorityColors = ['Basse' => '#22c55e', 'Moyenne' => '#eab308', 'Haute' => '#ef4444', 'basse' => '#22c55e', 'moyenne' => '#eab308', 'haute' => '#ef4444'];
                foreach ($tasks as $task):
                    $borderColor = $task['status'] == 'completed' ? '#22c55e' : ($priorityColors[$task['priority']] ?? '#eab308');
                    ?>
                    <div
                        style="background: rgba(255,255,255,0.03); padding: 1rem; border-radius: 0.5rem; display: flex; justify-content: space-between; align-items: center; border-left: 4px solid <?= $borderColor ?>;">
                        <div
                            style="<?= $task['status'] == 'completed' ? 'text-decoration: line-through; opacity: 0.6;' : '' ?>">
                            <div style="display: flex; gap: 0.5rem; align-items: center; margin-bottom: 0.25rem;">
                                <h4 style="margin: 0;"><?= htmlspecialchars($task['title']) ?></h4>
                                <?php if ($task['category']): ?>
                                    <span class="status-badge" style="background: rgba(99, 102, 241, 0.2); color: #818cf8;">
                                        <?= htmlspecialchars($task['category']) ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <?php if ($task['due_date']): ?>
                                <small class="text-muted"><i class="far fa-clock"></i>
                                    <?= date('d M Y', strtotime($task['due_date'])) ?></small>
                            <?php endif; ?>
                        </div>

                        <div style="display: flex; gap: 0.5rem;">
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                                <input type="hidden" name="current_status" value="<?= $task['status'] ?>">
                                <button type="submit" name="toggle_task" class="btn btn-sm"
                                    style="background: transparent; border: 1px solid var(--glass-border);">
                                    <i class="fas <?= $task['status'] == 'pending' ? 'fa-check' : 'fa-undo' ?>"
                                        style="color: <?= $task['status'] == 'pending' ? '#22c55e' : '#eab308' ?>;"></i>
                                </button>
                            </form>

                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                                <button type="submit" name="delete_task" class="btn btn-sm"
                                    style="background: transparent; border: 1px solid var(--glass-border); color: #ef4444;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>