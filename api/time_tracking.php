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
        case 'GET':
            // Récupérer les activités de la dernière semaine
            $days = $_GET['days'] ?? 7;

            $stmt = $pdo->prepare("
                SELECT activity_type, SUM(duration_minutes) as total_minutes, date
                FROM time_tracking 
                WHERE user_id = ? AND date >= DATE_SUB(CURDATE(), INTERVAL ? DAY)
                GROUP BY activity_type, date
                ORDER BY date DESC
            ");
            $stmt->execute([$user_id, $days]);
            $activities = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Calculer aussi les totaux par activité
            $stmt2 = $pdo->prepare("
                SELECT activity_type, SUM(duration_minutes) as total_minutes
                FROM time_tracking 
                WHERE user_id = ? AND date >= DATE_SUB(CURDATE(), INTERVAL ? DAY)
                GROUP BY activity_type
            ");
            $stmt2->execute([$user_id, $days]);
            $totals = $stmt2->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode([
                'activities' => $activities,
                'totals' => $totals
            ]);
            break;

        case 'POST':
            // Ajouter une activité
            $data = json_decode(file_get_contents('php://input'), true);

            if (!isset($data['activity_type']) || !isset($data['duration_minutes'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Données manquantes']);
                exit;
            }

            $stmt = $pdo->prepare("
                INSERT INTO time_tracking (user_id, activity_type, duration_minutes, date, notes) 
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $user_id,
                $data['activity_type'],
                $data['duration_minutes'],
                $data['date'] ?? date('Y-m-d'),
                $data['notes'] ?? null
            ]);

            echo json_encode([
                'success' => true,
                'id' => $pdo->lastInsertId(),
                'message' => 'Activité enregistrée avec succès'
            ]);
            break;

        case 'DELETE':
            // Supprimer une activité
            $id = $_GET['id'] ?? null;

            if (!$id) {
                http_response_code(400);
                echo json_encode(['error' => 'ID manquant']);
                exit;
            }

            $stmt = $pdo->prepare("DELETE FROM time_tracking WHERE id = ? AND user_id = ?");
            $stmt->execute([$id, $user_id]);

            echo json_encode(['success' => true, 'message' => 'Activité supprimée']);
            break;

        default:
            http_response_code(405);
            echo json_encode(['error' => 'Méthode non autorisée']);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erreur serveur: ' . $e->getMessage()]);
}
