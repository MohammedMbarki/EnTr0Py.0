<?php
// Handle restore/permanent delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['restore_task'])) {
        $id = $_POST['task_id'];
        $stmt = $pdo->prepare("UPDATE tasks SET deleted_at = NULL WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: index.php?page=trash&success=task_restored");
        exit;
    } elseif (isset($_POST['permanent_delete'])) {
        $id = $_POST['task_id'];
        $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: index.php?page=trash&success=task_deleted_permanently");
        exit;
    } elseif (isset($_POST['empty_trash'])) {
        $stmt = $pdo->prepare("DELETE FROM tasks WHERE deleted_at IS NOT NULL");
        $stmt->execute();
        header("Location: index.php?page=trash&success=trash_emptied");
        exit;
    }
}

// Fetch deleted tasks
$stmt = $pdo->query("SELECT * FROM tasks WHERE deleted_at IS NOT NULL ORDER BY deleted_at DESC");
$deletedTasks = $stmt->fetchAll();
?>

<div class="header-section mb-4 flex-between">
    <div>
        <h1><i class="fas fa-trash-restore"></i> Corbeille</h1>
        <p class="text-muted">Restaurez ou supprimez définitivement vos tâches</p>
    </div>
    <div style="display: flex; gap: 1rem;">
        <?php if (!empty($deletedTasks)): ?>
            <form method="POST" onsubmit="return confirm('Vider la corbeille définitivement ?');">
                <button type="submit" name="empty_trash" class="btn btn-sm"
                    style="background: rgba(239, 68, 68, 0.2); border: 1px solid #ef4444; color: #ef4444;">
                    <i class="fas fa-trash"></i> Vider la corbeille
                </button>
            </form>
        <?php endif; ?>
        <a href="index.php?page=tasks" class="btn btn-sm">
            <i class="fas fa-arrow-left"></i> Retour aux tâches
        </a>
    </div>
</div>

<div class="card">
    <?php if (empty($deletedTasks)): ?>
        <div class="text-center" style="padding: 3rem;">
            <i class="fas fa-check-circle fa-4x" style="color: var(--text-muted); margin-bottom: 1rem;"></i>
            <h3>La corbeille est vide</h3>
            <p class="text-muted">Aucune tâche supprimée pour le moment</p>
        </div>
    <?php else: ?>
        <div style="display: flex; flex-direction: column; gap: 1rem;">
            <?php foreach ($deletedTasks as $task): ?>
                <div
                    style="background: rgba(239, 68, 68, 0.1); padding: 1rem; border-radius: 0.5rem; display: flex; justify-content: space-between; align-items: center; border-left: 4px solid #ef4444;">
                    <div style="opacity: 0.7;">
                        <h4 style="margin-bottom: 0.25rem;"><?= htmlspecialchars($task['title']) ?></h4>
                        <small class="text-muted">
                            Supprimée le <?= date('d M Y à H:i', strtotime($task['deleted_at'])) ?>
                        </small>
                    </div>

                    <div style="display: flex; gap: 0.5rem;">
                        <!-- Restore -->
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                            <button type="submit" name="restore_task" class="btn btn-sm"
                                style="background: transparent; border: 1px solid var(--glass-border);" title="Restaurer">
                                <i class="fas fa-undo" style="color: #22c55e;"></i>
                            </button>
                        </form>

                        <!-- Permanent delete -->
                        <form method="POST" style="display:inline;" onsubmit="return confirm('Supprimer définitivement ?');">
                            <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                            <button type="submit" name="permanent_delete" class="btn btn-sm"
                                style="background: transparent; border: 1px solid var(--glass-border); color: #ef4444;"
                                title="Supprimer définitivement">
                                <i class="fas fa-times"></i>
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>