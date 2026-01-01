<?php
session_start();
require_once '../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Non authentifié']);
    exit;
}

$user_id = $_SESSION['user_id'];
$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'PUT':
            handleUpdateProgress($pdo, $user_id);
            break;

        case 'GET':
            handleGetProgress($pdo, $user_id);
            break;

        default:
            http_response_code(405);
            echo json_encode(['error' => 'Méthode non autorisée']);
    }
} catch (PDOException $e) {
    http_response_code(500);
    error_log("Task Progress Error: " . $e->getMessage());
    echo json_encode(['error' => 'Erreur serveur : ' . $e->getMessage()]);
}

function handleUpdateProgress($pdo, $user_id)
{
    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['task_id'], $data['progress'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Données manquantes']);
        return;
    }

    $task_id = $data['task_id'];
    $new_progress = max(0, min(100, intval($data['progress']))); // Clamp entre 0 et 100
    $note = $data['note'] ?? '';

    // Récupérer les infos actuelles de la tâche
    $stmt = $pdo->prepare("
        SELECT current_progress, xp_value, xp_earned, target_progress 
        FROM tasks 
        WHERE id = ? AND (user_id = ? OR user_id IS NULL)
    ");
    $stmt->execute([$task_id, $user_id]);
    $task = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$task) {
        http_response_code(404);
        echo json_encode(['error' => 'Tâche non trouvée']);
        return;
    }

    $old_progress = $task['current_progress'];
    $progress_diff = $new_progress - $old_progress;

    // Calculer l'XP gagné proportionnellement à la progression
    $xp_per_percent = $task['xp_value'] / 100;
    $xp_earned = round($progress_diff * $xp_per_percent);
    $total_xp_earned = $task['xp_earned'] + $xp_earned;

    // Mettre à jour la progression de la tâche
    $stmt = $pdo->prepare("
        UPDATE tasks 
        SET current_progress = ?, 
            xp_earned = ?,
            status = CASE WHEN ? >= 100 THEN 'completed' ELSE status END
        WHERE id = ?
    ");
    $stmt->execute([$new_progress, $total_xp_earned, $new_progress, $task_id]);

    // Enregistrer dans l'historique
    $stmt = $pdo->prepare("
        INSERT INTO task_progress_history 
        (task_id, user_id, progress_before, progress_after, xp_earned, note) 
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([$task_id, $user_id, $old_progress, $new_progress, $xp_earned, $note]);

    // Mettre à jour la gamification de l'utilisateur
    if ($xp_earned > 0) {
        $stmt = $pdo->prepare("
            UPDATE user_gamification 
            SET total_xp = total_xp + ?,
                total_tasks_completed = total_tasks_completed + CASE WHEN ? >= 100 THEN 1 ELSE 0 END,
                current_level = FLOOR(1 + SQRT(total_xp / 100))
            WHERE user_id = ?
        ");
        $stmt->execute([$xp_earned, $new_progress, $user_id]);
    }

    // Vérifier les milestones
    $stmt = $pdo->prepare("
        SELECT * FROM task_milestones 
        WHERE task_id = ? AND achieved = FALSE AND milestone_progress <= ?
        ORDER BY milestone_progress ASC
    ");
    $stmt->execute([$task_id, $new_progress]);
    $milestones_achieved = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($milestones_achieved as $milestone) {
        // Marquer le milestone comme atteint
        $stmt = $pdo->prepare("
            UPDATE task_milestones 
            SET achieved = TRUE, achieved_at = NOW() 
            WHERE id = ?
        ");
        $stmt->execute([$milestone['id']]);

        // Donner le bonus XP
        $stmt = $pdo->prepare("
            UPDATE user_gamification 
            SET total_xp = total_xp + ? 
            WHERE user_id = ?
        ");
        $stmt->execute([$milestone['xp_reward'], $user_id]);
        $xp_earned += $milestone['xp_reward'];
    }

    echo json_encode([
        'success' => true,
        'message' => 'Progression mise à jour',
        'new_progress' => $new_progress,
        'xp_earned' => $xp_earned,
        'total_xp' => $total_xp_earned,
        'milestones_achieved' => count($milestones_achieved)
    ]);
}

function handleGetProgress($pdo, $user_id)
{
    $task_id = $_GET['task_id'] ?? null;

    if (!$task_id) {
        http_response_code(400);
        echo json_encode(['error' => 'task_id requis']);
        return;
    }

    // Récupérer les infos de progression
    $stmt = $pdo->prepare("
        SELECT 
            t.id,
            t.title,
            t.current_progress,
            t.target_progress,
            t.xp_value,
            t.xp_earned,
            t.estimated_time,
            t.actual_time,
            t.is_milestone
        FROM tasks t
        WHERE t.id = ? AND (t.user_id = ? OR t.user_id IS NULL)
    ");
    $stmt->execute([$task_id, $user_id]);
    $task = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$task) {
        http_response_code(404);
        echo json_encode(['error' => 'Tâche non trouvée']);
        return;
    }

    // Récupérer l'historique
    $stmt = $pdo->prepare("
        SELECT * FROM task_progress_history 
        WHERE task_id = ? 
        ORDER BY created_at DESC 
        LIMIT 10
    ");
    $stmt->execute([$task_id]);
    $history = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Récupérer les milestones
    $stmt = $pdo->prepare("
        SELECT * FROM task_milestones 
        WHERE task_id = ? 
        ORDER BY milestone_progress ASC
    ");
    $stmt->execute([$task_id]);
    $milestones = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'task' => $task,
        'history' => $history,
        'milestones' => $milestones
    ]);
}
?>