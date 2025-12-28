<?php
// Kanban Board View
$user_id = $_SESSION['user_id'];

// Fetch tasks grouped by board status
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE deleted_at IS NULL ORDER BY priority DESC, created_at DESC");
$stmt->execute();
$allTasks = $stmt->fetchAll();

$board = [
    'todo' => [],
    'in_progress' => [],
    'done' => []
];

foreach ($allTasks as $task) {
    // Fallback si board_status n'existe pas
    $status = isset($task['board_status']) ? $task['board_status'] : 'todo';
    $board[$status][] = $task;
}
?>

<style>
    .kanban-container {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
        margin-top: 2rem;
    }

    .kanban-column {
        background: var(--card-bg);
        backdrop-filter: blur(12px);
        border: var(--glass-border);
        border-radius: 1rem;
        padding: 1.5rem;
        min-height: 600px;
        display: flex;
        flex-direction: column;
    }

    .kanban-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: var(--glass-border);
    }

    .kanban-header h3 {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin: 0;
    }

    .column-count {
        background: rgba(255, 255, 255, 0.1);
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.875rem;
        font-weight: 600;
    }

    .kanban-tasks {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 1rem;
        min-height: 100px;
    }

    .kanban-card {
        background: rgba(255, 255, 255, 0.05);
        border: var(--glass-border);
        border-radius: 0.75rem;
        padding: 1rem;
        cursor: grab;
        transition: all 0.3s;
        border-left: 4px solid;
    }

    .kanban-card:active {
        cursor: grabbing;
    }

    .kanban-card:hover {
        background: rgba(255, 255, 255, 0.08);
        transform: translateY(-2px);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3);
    }

    .kanban-card.sortable-ghost {
        opacity: 0.4;
    }

    .kanban-card.sortable-drag {
        opacity: 0.8;
        transform: rotate(2deg);
    }

    .card-priority-haute {
        border-left-color: #ef4444;
    }

    .card-priority-moyenne {
        border-left-color: #f59e0b;
    }

    .card-priority-basse {
        border-left-color: #22c55e;
    }

    .card-title {
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .card-meta {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
        margin-top: 0.75rem;
    }

    .card-tag {
        padding: 0.25rem 0.5rem;
        border-radius: 0.375rem;
        font-size: 0.75rem;
        font-weight: 500;
    }

    @media (max-width: 968px) {
        .kanban-container {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="header-section mb-4 flex-between">
    <div>
        <h1><i class="fas fa-columns"></i> Kanban Board</h1>
        <p class="text-muted">Visualise et organise tes projets (NASA, WRO, DeepSeek...)</p>
    </div>
    <a href="index.php?page=tasks" class="btn btn-sm">
        <i class="fas fa-list"></i> Vue Liste
    </a>
</div>

<!-- Kanban Board -->
<div class="kanban-container">
    <!-- Column 1: À faire -->
    <div class="kanban-column" style="border-top: 3px solid #6366f1;">
        <div class="kanban-header">
            <h3>
                <i class="fas fa-circle" style="color: #6366f1; font-size: 0.5rem;"></i>
                À faire
            </h3>
            <span class="column-count"><?= count($board['todo']) ?></span>
        </div>
        <div class="kanban-tasks" id="column-todo" data-status="todo">
            <?php foreach ($board['todo'] as $task): ?>
                <div class="kanban-card card-priority-<?= strtolower($task['priority']) ?>"
                    data-task-id="<?= $task['id'] ?>">
                    <div class="card-title"><?= htmlspecialchars($task['title']) ?></div>
                    <div class="card-meta">
                        <span class="card-tag"
                            style="background: rgba(<?= $task['priority'] == 'Haute' ? '239, 68, 68' : ($task['priority'] == 'Moyenne' ? '251, 191, 36' : '34, 197, 94') ?>, 0.2); color: <?= $task['priority'] == 'Haute' ? '#ef4444' : ($task['priority'] == 'Moyenne' ? '#fbbf24' : '#22c55e') ?>;">
                            <?= $task['priority'] ?>
                        </span>
                        <?php if ($task['category']): ?>
                            <span class="card-tag" style="background: rgba(99, 102, 241, 0.2); color: #818cf8;">
                                <?= htmlspecialchars($task['category']) ?>
                            </span>
                        <?php endif; ?>
                        <?php if ($task['due_date']): ?>
                            <span class="card-tag" style="background: rgba(255, 255, 255, 0.1); color: var(--text-muted);">
                                <i class="far fa-clock"></i> <?= date('d/m', strtotime($task['due_date'])) ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Column 2: En cours -->
    <div class="kanban-column" style="border-top: 3px solid #f59e0b;">
        <div class="kanban-header">
            <h3>
                <i class="fas fa-circle" style="color: #f59e0b; font-size: 0.5rem;"></i>
                En cours
            </h3>
            <span class="column-count"><?= count($board['in_progress']) ?></span>
        </div>
        <div class="kanban-tasks" id="column-in_progress" data-status="in_progress">
            <?php foreach ($board['in_progress'] as $task): ?>
                <div class="kanban-card card-priority-<?= strtolower($task['priority']) ?>"
                    data-task-id="<?= $task['id'] ?>">
                    <div class="card-title"><?= htmlspecialchars($task['title']) ?></div>
                    <div class="card-meta">
                        <span class="card-tag"
                            style="background: rgba(<?= $task['priority'] == 'Haute' ? '239, 68, 68' : ($task['priority'] == 'Moyenne' ? '251, 191, 36' : '34, 197, 94') ?>, 0.2); color: <?= $task['priority'] == 'Haute' ? '#ef4444' : ($task['priority'] == 'Moyenne' ? '#fbbf24' : '#22c55e') ?>;">
                            <?= $task['priority'] ?>
                        </span>
                        <?php if ($task['category']): ?>
                            <span class="card-tag" style="background: rgba(99, 102, 241, 0.2); color: #818cf8;">
                                <?= htmlspecialchars($task['category']) ?>
                            </span>
                        <?php endif; ?>
                        <?php if ($task['due_date']): ?>
                            <span class="card-tag" style="background: rgba(255, 255, 255, 0.1); color: var(--text-muted);">
                                <i class="far fa-clock"></i> <?= date('d/m', strtotime($task['due_date'])) ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Column 3: Terminé -->
    <div class="kanban-column" style="border-top: 3px solid #22c55e;">
        <div class="kanban-header">
            <h3>
                <i class="fas fa-circle" style="color: #22c55e; font-size: 0.5rem;"></i>
                Terminé
            </h3>
            <span class="column-count"><?= count($board['done']) ?></span>
        </div>
        <div class="kanban-tasks" id="column-done" data-status="done">
            <?php foreach ($board['done'] as $task): ?>
                <div class="kanban-card card-priority-<?= strtolower($task['priority']) ?>"
                    data-task-id="<?= $task['id'] ?>" style="opacity: 0.7;">
                    <div class="card-title" style="text-decoration: line-through;"><?= htmlspecialchars($task['title']) ?>
                    </div>
                    <div class="card-meta">
                        <span class="card-tag" style="background: rgba(34, 197, 94, 0.2); color: #22c55e;">
                            <i class="fas fa-check"></i> Fait
                        </span>
                        <?php if ($task['category']): ?>
                            <span class="card-tag" style="background: rgba(99, 102, 241, 0.2); color: #818cf8;">
                                <?= htmlspecialchars($task['category']) ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Load SortableJS from CDN -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

<script>
    // Initialize Sortable for each column
    const columns = ['todo', 'in_progress', 'done'];

    columns.forEach(status => {
        const el = document.getElementById(`column-${status}`);

        Sortable.create(el, {
            group: 'kanban',
            animation: 150,
            ghostClass: 'sortable-ghost',
            dragClass: 'sortable-drag',

            onEnd: function (evt) {
                const taskId = evt.item.dataset.taskId;
                const newStatus = evt.to.dataset.status;

                // Update backend via AJAX
                fetch('api/update_board.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        task_id: taskId,
                        status: newStatus
                    })
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            ToastManager.show('Tâche déplacée !', 'success', 2000);

                            // Update column counters
                            updateColumnCounts();

                            // Mark as done if moved to done column
                            if (newStatus === 'done') {
                                const card = evt.item;
                                card.style.opacity = '0.7';
                                const title = card.querySelector('.card-title');
                                if (title) title.style.textDecoration = 'line-through';
                            }
                        } else {
                            ToastManager.show('Erreur lors du déplacement', 'error');
                            // Revert the move
                            evt.from.insertBefore(evt.item, evt.from.children[evt.oldIndex]);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        ToastManager.show('Erreur réseau', 'error');
                        evt.from.insertBefore(evt.item, evt.from.children[evt.oldIndex]);
                    });
            }
        });
    });

    function updateColumnCounts() {
        columns.forEach(status => {
            const column = document.getElementById(`column-${status}`);
            const count = column.querySelectorAll('.kanban-card').length;
            const counter = column.parentElement.querySelector('.column-count');
            if (counter) counter.textContent = count;
        });
    }
</script>