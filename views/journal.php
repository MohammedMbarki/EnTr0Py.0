<?php
// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_note'])) {
        $title = trim($_POST['title']);
        $content = trim($_POST['content']);

        if (!empty($title)) {
            $stmt = $pdo->prepare("INSERT INTO notes (title, content) VALUES (?, ?)");
            $stmt->execute([$title, $content]);
        }
    } elseif (isset($_POST['delete_note'])) {
        $id = $_POST['note_id'];
        $stmt = $pdo->prepare("DELETE FROM notes WHERE id = ?");
        $stmt->execute([$id]);
    }

    header("Location: index.php?page=journal");
    exit;
}

// Fetch Notes
$stmt = $pdo->query("SELECT * FROM notes ORDER BY created_at DESC");
$notes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="header-section mb-4 flex-between">
    <div>
        <h1><i class="fas fa-book"></i> Journal</h1>
        <p class="text-muted">Notez vos pensées et vos idées.</p>
    </div>
</div>

<div class="grid" style="grid-template-columns: 1fr 2fr;">
    <!-- Add Note Form -->
    <div class="card" style="height: fit-content;">
        <h3>Nouvelle Note</h3>
        <form method="POST" action="">
            <div class="form-group">
                <label style="display:block; margin-bottom:0.5rem; font-size:0.9rem;">Titre</label>
                <input type="text" name="title" placeholder="Titre de la note" required>
            </div>

            <div class="form-group">
                <label style="display:block; margin-bottom:0.5rem; font-size:0.9rem;">Contenu</label>
                <textarea name="content" rows="10" placeholder="Écrivez vos pensées ici..." required></textarea>
            </div>

            <button type="submit" name="add_note" class="btn" style="width: 100%;">Enregistrer</button>
        </form>
    </div>

    <!-- Notes Grid -->
    <div>
        <?php if (empty($notes)): ?>
            <div class="card text-center" style="padding: 2rem;">
                <i class="fas fa-pen-fancy fa-3x" style="color: var(--text-muted); margin-bottom: 1rem;"></i>
                <p>Votre journal est vide. Commencez à écrire !</p>
            </div>
        <?php else: ?>
            <div class="grid" style="grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));">
                <?php foreach ($notes as $note): ?>
                    <div class="card" style="display: flex; flex-direction: column;">
                        <div class="flex-between" style="margin-bottom: 0.5rem;">
                            <h4 style="margin-bottom: 0; word-break: break-word;"><?= htmlspecialchars($note['title']) ?></h4>
                            <form method="POST" onsubmit="return confirm('Supprimer cette note ?');">
                                <input type="hidden" name="note_id" value="<?= $note['id'] ?>">
                                <button type="submit" name="delete_note"
                                    style="background: none; border: none; color: #ef4444; cursor: pointer;">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                        </div>
                        <small class="text-muted"
                            style="margin-bottom: 1rem; display: block;"><?= date('d/m/Y H:i', strtotime($note['created_at'])) ?></small>
                        <div style="flex-grow: 1; white-space: pre-wrap; font-size: 0.95rem; line-height: 1.5; color: #cbd5e1;">
                            <?= nl2br(htmlspecialchars($note['content'])) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>