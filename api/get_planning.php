<?php
session_start();
require_once '../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    $stmt = $pdo->prepare("
        SELECT day_of_week, start_time, activity_title 
        FROM weekly_schedule 
        WHERE user_id = ? 
        ORDER BY start_time
    ");
    $stmt->execute([$user_id]);
    $entries = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Format data for frontend
    $planningData = [];
    foreach ($entries as $entry) {
        $day = $entry['day_of_week'];
        $hour = substr($entry['start_time'], 0, 5); // Get HH:MM
        $activity = $entry['activity_title'];

        if (!isset($planningData[$day])) {
            $planningData[$day] = [];
        }
        $planningData[$day][$hour] = $activity;
    }

    echo json_encode($planningData);

} catch (PDOException $e) {
    error_log("Planning API Error: " . $e->getMessage());
    echo json_encode([]);
}
?>