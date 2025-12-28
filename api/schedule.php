<?php
// API REST pour la gestion du planning hebdomadaire
session_start();
require_once '../config/db.php';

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
    switch ($method) {
        case 'GET':
            handleGet($pdo, $user_id);
            break;

        case 'POST':
            handlePost($pdo, $user_id);
            break;

        case 'PUT':
            handlePut($pdo, $user_id);
            break;

        case 'DELETE':
            handleDelete($pdo, $user_id);
            break;

        default:
            http_response_code(405);
            echo json_encode(['error' => 'Méthode non autorisée']);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erreur serveur : ' . $e->getMessage()]);
}

// GET : Récupérer le planning
function handleGet($pdo, $user_id)
{
    $day = $_GET['day'] ?? null;

    if ($day) {
        // Récupérer un jour spécifique
        $stmt = $pdo->prepare("
            SELECT id, day_of_week, start_time, end_time, activity_title, activity_type, description, color
            FROM weekly_schedule
            WHERE user_id = ? AND day_of_week = ?
            ORDER BY start_time
        ");
        $stmt->execute([$user_id, $day]);
        $schedule = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode($schedule);
    } else {
        // Récupérer toute la semaine groupée par jour
        $stmt = $pdo->prepare("
            SELECT id, day_of_week, start_time, end_time, activity_title, activity_type, description, color
            FROM weekly_schedule
            WHERE user_id = ?
            ORDER BY 
                FIELD(day_of_week, 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche'),
                start_time
        ");
        $stmt->execute([$user_id]);
        $all_schedule = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Grouper par jour
        $schedule_by_day = [
            'lundi' => [],
            'mardi' => [],
            'mercredi' => [],
            'jeudi' => [],
            'vendredi' => [],
            'samedi' => [],
            'dimanche' => []
        ];

        foreach ($all_schedule as $slot) {
            $schedule_by_day[$slot['day_of_week']][] = $slot;
        }

        echo json_encode($schedule_by_day);
    }
}

// POST : Ajouter un créneau
function handlePost($pdo, $user_id)
{
    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['day_of_week'], $data['start_time'], $data['end_time'], $data['activity_title'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Données manquantes']);
        return;
    }

    $stmt = $pdo->prepare("
        INSERT INTO weekly_schedule (user_id, day_of_week, start_time, end_time, activity_title, activity_type, description, color)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $user_id,
        $data['day_of_week'],
        $data['start_time'],
        $data['end_time'],
        $data['activity_title'],
        $data['activity_type'] ?? 'Autre',
        $data['description'] ?? null,
        $data['color'] ?? '#6366f1'
    ]);

    echo json_encode([
        'success' => true,
        'id' => $pdo->lastInsertId(),
        'message' => 'Créneau ajouté avec succès'
    ]);
}

// PUT : Modifier un créneau
function handlePut($pdo, $user_id)
{
    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'ID manquant']);
        return;
    }

    $stmt = $pdo->prepare("
        UPDATE weekly_schedule
        SET day_of_week = COALESCE(?, day_of_week),
            start_time = COALESCE(?, start_time),
            end_time = COALESCE(?, end_time),
            activity_title = COALESCE(?, activity_title),
            activity_type = COALESCE(?, activity_type),
            description = ?,
            color = COALESCE(?, color)
        WHERE id = ? AND user_id = ?
    ");

    $stmt->execute([
        $data['day_of_week'] ?? null,
        $data['start_time'] ?? null,
        $data['end_time'] ?? null,
        $data['activity_title'] ?? null,
        $data['activity_type'] ?? null,
        $data['description'] ?? null,
        $data['color'] ?? null,
        $data['id'],
        $user_id
    ]);

    echo json_encode([
        'success' => true,
        'message' => 'Créneau mis à jour'
    ]);
}

// DELETE : Supprimer un créneau
function handleDelete($pdo, $user_id)
{
    if (!isset($_GET['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'ID manquant']);
        return;
    }

    $stmt = $pdo->prepare("DELETE FROM weekly_schedule WHERE id = ? AND user_id = ?");
    $stmt->execute([$_GET['id'], $user_id]);

    echo json_encode([
        'success' => true,
        'message' => 'Créneau supprimé'
    ]);
}
