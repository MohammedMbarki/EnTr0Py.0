<?php
// Global search endpoint
require_once 'config/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Non autorisé']);
    exit;
}

$query = isset($_GET['q']) ? trim($_GET['q']) : '';

if (empty($query)) {
    echo json_encode(['tasks' => [], 'events' => [], 'notes' => []]);
    exit;
}

$searchTerm = "%$query%";
$results = [
    'tasks' => [],
    'events' => [],
    'notes' => []
];

try {
    // Search tasks
    $stmt = $pdo->prepare("SELECT id, title, status, priority, category FROM tasks WHERE title LIKE ? AND deleted_at IS NULL LIMIT 5");
    $stmt->execute([$searchTerm]);
    $results['tasks'] = $stmt->fetchAll();

    // Search events
    $stmt = $pdo->prepare("SELECT id, title, start_time, description FROM events WHERE title LIKE ? OR description LIKE ? LIMIT 5");
    $stmt->execute([$searchTerm, $searchTerm]);
    $results['events'] = $stmt->fetchAll();

    // Search notes
    $stmt = $pdo->prepare("SELECT id, title, content FROM notes WHERE title LIKE ? OR content LIKE ? LIMIT 5");
    $stmt->execute([$searchTerm, $searchTerm]);
    $results['notes'] = $stmt->fetchAll();

    header('Content-Type: application/json');
    echo json_encode($results);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erreur serveur']);
}
?>