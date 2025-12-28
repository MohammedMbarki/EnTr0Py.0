<?php
session_start();
require_once '../config/dbconnect.php';

header('Content-Type: application/json');

// Vérifier l'authentification
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Non authentifié']);
    exit;
}

$user_id = $_SESSION['user_id'];
$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($method === 'GET') {
        // Fetch events for logged in user
        $stmt = $pdo->prepare("
            SELECT id, title, start_time as start, end_time as end, description, category 
            FROM events 
            WHERE user_id = ? 
            ORDER BY start_time
        ");
        $stmt->execute([$user_id]);
        $events = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Format for FullCalendar
        $formattedEvents = array_map(function ($event) {
            return [
                'id' => $event['id'],
                'title' => $event['title'],
                'start' => $event['start'],
                'end' => $event['end'],
                'category' => $event['category'],
                'extendedProps' => [
                    'description' => $event['description'],
                    'category' => $event['category']
                ]
            ];
        }, $events);

        echo json_encode($formattedEvents);

    } elseif ($method === 'POST') {
        // Create new event
        $data = json_decode(file_get_contents('php://input'), true);

        if (!isset($data['title'], $data['start'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Titre et date de début requis']);
            exit;
        }

        $stmt = $pdo->prepare("
            INSERT INTO events (user_id, title, start_time, end_time, description, category) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $user_id,
            $data['title'],
            $data['start'],
            $data['end'] ?? null,
            $data['description'] ?? '',
            $data['category'] ?? null
        ]);

        $eventId = $pdo->lastInsertId();
        echo json_encode(['success' => true, 'id' => $eventId]);

    } elseif ($method === 'PUT') {
        // Update event (Drag & Drop)
        $data = json_decode(file_get_contents('php://input'), true);

        if (!isset($data['id'], $data['start'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Données manquantes']);
            exit;
        }

        $stmt = $pdo->prepare("
            UPDATE events 
            SET start_time = ?, end_time = ?
            WHERE id = ? AND user_id = ?
        ");

        $stmt->execute([
            $data['start'],
            $data['end'] ?? null,
            $data['id'],
            $user_id
        ]);

        echo json_encode(['success' => true]);

    } elseif ($method === 'DELETE') {
        // Delete event
        $data = json_decode(file_get_contents('php://input'), true);

        if (!isset($data['id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'ID requis']);
            exit;
        }

        $stmt = $pdo->prepare("DELETE FROM events WHERE id = ? AND user_id = ?");
        $stmt->execute([$data['id'], $user_id]);

        echo json_encode(['success' => true]);
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erreur base de données', 'details' => $e->getMessage()]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erreur serveur', 'details' => $e->getMessage()]);
}
?>