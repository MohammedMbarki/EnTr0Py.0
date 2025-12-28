<?php
// API to update task board status
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

session_start();
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

require_once __DIR__ . '/../config/db.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['task_id']) || !isset($data['status'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing parameters']);
    exit;
}

$task_id = intval($data['task_id']);
$new_status = $data['status'];

$allowed_statuses = ['todo', 'in_progress', 'done'];
if (!in_array($new_status, $allowed_statuses)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid status']);
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE tasks SET board_status = ? WHERE id = ?");
    $stmt->execute([$new_status, $task_id]);

    echo json_encode(['success' => true, 'task_id' => $task_id, 'new_status' => $new_status]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error']);
}
?>