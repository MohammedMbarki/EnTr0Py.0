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
$data = json_decode(file_get_contents('php://input'), true);

try {
    // Delete existing planning entries for this user
    $stmt = $pdo->prepare("DELETE FROM weekly_schedule WHERE user_id = ?");
    $stmt->execute([$user_id]);

    // Insert new planning entries
    $stmt = $pdo->prepare("
        INSERT INTO weekly_schedule (user_id, day_of_week, start_time, end_time, activity_title, activity_type, color) 
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    foreach ($data as $day => $hours) {
        foreach ($hours as $hour => $activity) {
            // Convert hour to start_time and end_time
            $start_time = $hour . ':00';
            $end_time = date('H:i:s', strtotime($hour) + 3600); // +1 hour

            $stmt->execute([
                $user_id,
                $day,
                $start_time,
                $end_time,
                $activity,
                'Autre', // default activity type
                '#6366f1' // default color
            ]);
        }
    }

    echo json_encode(['success' => true, 'message' => 'Planning sauvegardé']);

} catch (PDOException $e) {
    http_response_code(500);
    error_log("Planning save error: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>