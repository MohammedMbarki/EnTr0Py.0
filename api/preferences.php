<?php
// API REST pour la gestion des préférences utilisateur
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

        default:
            http_response_code(405);
            echo json_encode(['error' => 'Méthode non autorisée']);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erreur serveur : ' . $e->getMessage()]);
}

// GET : Récupérer toutes les préférences
function handleGet($pdo, $user_id)
{
    $stmt = $pdo->prepare("SELECT * FROM user_preferences WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $prefs = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$prefs) {
        // Retourner les valeurs par défaut
        $prefs = getDefaultPreferences($user_id);
    }

    echo json_encode($prefs);
}

// POST : Mettre à jour les préférences
function handlePost($pdo, $user_id)
{
    $data = json_decode(file_get_contents('php://input'), true);

    // Construire la requête d'update dynamique
    $fields = [];
    $values = [$user_id];

    if (isset($data['theme_mode'])) {
        $fields[] = 'theme_mode = ?';
        $values[] = $data['theme_mode'];
    }

    if (isset($data['primary_color'])) {
        $fields[] = 'primary_color = ?';
        $values[] = $data['primary_color'];
    }

    if (isset($data['secondary_color'])) {
        $fields[] = 'secondary_color = ?';
        $values[] = $data['secondary_color'];
    }

    if (isset($data['accent_color'])) {
        $fields[] = 'accent_color = ?';
        $values[] = $data['accent_color'];
    }

    if (isset($data['dashboard_widgets'])) {
        $fields[] = 'dashboard_widgets = ?';
        $values[] = json_encode($data['dashboard_widgets']);
    }

    if (isset($data['dashboard_layout'])) {
        $fields[] = 'dashboard_layout = ?';
        $values[] = $data['dashboard_layout'];
    }

    if (isset($data['notifications_enabled'])) {
        $fields[] = 'notifications_enabled = ?';
        $values[] = $data['notifications_enabled'] ? 1 : 0;
    }

    if (isset($data['start_page'])) {
        $fields[] = 'start_page = ?';
        $values[] = $data['start_page'];
    }

    if (empty($fields)) {
        http_response_code(400);
        echo json_encode(['error' => 'Aucune donnée à mettre à jour']);
        return;
    }

    // Upsert (insert or update)
    $insertFields = implode(', ', array_map(function ($f) {
        return explode(' = ', $f)[0];
    }, $fields));

    $insertPlaceholders = implode(', ', array_fill(0, count($fields), '?'));

    $updateClause = implode(', ', $fields);

    $sql = "INSERT INTO user_preferences (user_id, " . $insertFields . ")
            VALUES (?, " . $insertPlaceholders . ")
            ON DUPLICATE KEY UPDATE " . $updateClause;

    $allValues = array_merge([$user_id], array_slice($values, 1), array_slice($values, 1));

    $stmt = $pdo->prepare($sql);
    $stmt->execute($allValues);

    echo json_encode([
        'success' => true,
        'message' => 'Préférences sauvegardées'
    ]);
}

function getDefaultPreferences($user_id)
{
    return [
        'user_id' => $user_id,
        'theme_mode' => 'dark',
        'primary_color' => '#7c3aed',
        'secondary_color' => '#ec4899',
        'accent_color' => '#f59e0b',
        'dashboard_widgets' => '["stats","challenges","balance","exams","gamification"]',
        'dashboard_layout' => 'grid',
        'language' => 'fr',
        'timezone' => 'Europe/Paris',
        'date_format' => 'd/m/Y',
        'time_format' => 'H:i',
        'notifications_enabled' => true,
        'notification_sound' => true,
        'start_page' => 'dashboard',
        'keyboard_shortcuts' => '{}'
    ];
}
