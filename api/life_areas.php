<?php
// API pour la gestion dynamique des domaines de vie (Life Areas)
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
            // Récupérer tous les domaines
            $stmt = $pdo->prepare("SELECT * FROM life_areas WHERE user_id = ? ORDER BY name");
            $stmt->execute([$user_id]);
            $areas = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Si vide (première connexion après migration), on pourrait renvoyer des défauts
            // Mais la migration SQL devrait les avoir créés.
            echo json_encode($areas);
            break;

        case 'POST':
            $data = json_decode(file_get_contents('php://input'), true);

            if (isset($data['id'])) {
                // UPDATE avec gestion du renommage en cascade
                $stmt = $pdo->prepare("SELECT name FROM life_areas WHERE id = ? AND user_id = ?");
                $stmt->execute([$data['id'], $user_id]);
                $oldName = $stmt->fetchColumn();

                if ($oldName && $oldName !== $data['name']) {
                    // Mettre à jour les historiques pour garder la cohérence
                    $pdo->prepare("UPDATE time_tracking SET activity_type = ? WHERE activity_type = ? AND user_id = ?")
                        ->execute([$data['name'], $oldName, $user_id]);
                    $pdo->prepare("UPDATE weekly_schedule SET activity_type = ? WHERE activity_type = ? AND user_id = ?")
                        ->execute([$data['name'], $oldName, $user_id]);
                }

                $stmt = $pdo->prepare("
                    UPDATE life_areas 
                    SET name = ?, icon = ?, color = ?, target_weekly_minutes = ?
                    WHERE id = ? AND user_id = ?
                ");
                $stmt->execute([
                    $data['name'],
                    $data['icon'],
                    $data['color'],
                    $data['target_weekly_minutes'] ?? 0,
                    $data['id'],
                    $user_id
                ]);
            } else {
                // CREATE
                $stmt = $pdo->prepare("
                    INSERT INTO life_areas (user_id, name, icon, color, target_weekly_minutes)
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $user_id,
                    $data['name'],
                    $data['icon'],
                    $data['color'],
                    $data['target_weekly_minutes'] ?? 0
                ]);
            }
            echo json_encode(['success' => true]);
            break;

        case 'DELETE':
            $id = $_GET['id'];
            // On supprime juste de la liste.
            // Les historiques (time_tracking) garderont l'ancien nom car on est passé en VARCHAR,
            // ou alors on pourrait faire un update global. Pour l'instant simple delete.
            $stmt = $pdo->prepare("DELETE FROM life_areas WHERE id = ? AND user_id = ?");
            $stmt->execute([$id, $user_id]);
            echo json_encode(['success' => true]);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
