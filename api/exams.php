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
            // Récupérer tous les contrôles de l'utilisateur
            $stmt = $pdo->prepare("
                SELECT *, DATEDIFF(exam_date, CURDATE()) as days_remaining 
                FROM exams 
                WHERE user_id = ? 
                ORDER BY exam_date ASC
            ");
            $stmt->execute([$user_id]);
            $exams = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($exams);
            break;

        case 'POST':
            // Ajouter un nouveau contrôle
            $data = json_decode(file_get_contents('php://input'), true);

            if (!isset($data['subject']) || !isset($data['exam_date'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Données manquantes']);
                exit;
            }

            $stmt = $pdo->prepare("
                INSERT INTO exams (user_id, subject, exam_date, coefficient, difficulty) 
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $user_id,
                $data['subject'],
                $data['exam_date'],
                $data['coefficient'] ?? 1.0,
                $data['difficulty'] ?? 'Moyen'
            ]);

            echo json_encode([
                'success' => true,
                'id' => $pdo->lastInsertId(),
                'message' => 'Contrôle ajouté avec succès'
            ]);
            break;

        case 'PUT':
            // Mettre à jour un contrôle
            $data = json_decode(file_get_contents('php://input'), true);

            if (!isset($data['id'])) {
                http_response_code(400);
                echo json_encode(['error' => 'ID manquant']);
                exit;
            }

            $fields = [];
            $values = [];

            if (isset($data['subject'])) {
                $fields[] = "subject = ?";
                $values[] = $data['subject'];
            }
            if (isset($data['exam_date'])) {
                $fields[] = "exam_date = ?";
                $values[] = $data['exam_date'];
            }
            if (isset($data['coefficient'])) {
                $fields[] = "coefficient = ?";
                $values[] = $data['coefficient'];
            }
            if (isset($data['difficulty'])) {
                $fields[] = "difficulty = ?";
                $values[] = $data['difficulty'];
            }
            if (isset($data['score'])) {
                $fields[] = "score = ?";
                $values[] = $data['score'];
            }

            $values[] = $data['id'];
            $values[] = $user_id;

            $stmt = $pdo->prepare("
                UPDATE exams 
                SET " . implode(', ', $fields) . " 
                WHERE id = ? AND user_id = ?
            ");
            $stmt->execute($values);

            echo json_encode(['success' => true, 'message' => 'Contrôle mis à jour']);
            break;

        case 'DELETE':
            // Supprimer un contrôle
            $id = $_GET['id'] ?? null;

            if (!$id) {
                http_response_code(400);
                echo json_encode(['error' => 'ID manquant']);
                exit;
            }

            $stmt = $pdo->prepare("DELETE FROM exams WHERE id = ? AND user_id = ?");
            $stmt->execute([$id, $user_id]);

            echo json_encode(['success' => true, 'message' => 'Contrôle supprimé']);
            break;

        default:
            http_response_code(405);
            echo json_encode(['error' => 'Méthode non autorisée']);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erreur serveur: ' . $e->getMessage()]);
}
