<?php
/**
 * Configuration centralisée Life Organizer
 * 
 * Ce fichier centralise toutes les configurations de l'application.
 * En production, utilisez des variables d'environnement (.env)
 */

// Mode développement (désactiver en production)
define('DEBUG_MODE', true);

// Configuration Base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'life_organizer');
define('DB_USER', 'root');
define('DB_PASS', ''); // Changez-moi !
define('DB_CHARSET', 'utf8mb4');

// Chemins
define('BASE_PATH', dirname(__DIR__));
define('UPLOAD_PATH', BASE_PATH . '/uploads');
define('LOG_PATH', BASE_PATH . '/logs');

// Sécurité
define('SESSION_LIFETIME', 3600); // 1 heure
define('CSRF_TOKEN_NAME', 'csrf_token');
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_COOLDOWN', 300); // 5 minutes

// Application
define('APP_NAME', 'Life Organizer');
define('APP_VERSION', '1.0.0');
define('TIMEZONE', 'Africa/Casablanca');

// Gestion des erreurs
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', LOG_PATH . '/error.log');
}

// Timezone
date_default_timezone_set(TIMEZONE);

// Connexion PDO sécurisée
function getDbConnection()
{
    static $pdo = null;

    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            logError('Database connection failed: ' . $e->getMessage());
            if (DEBUG_MODE) {
                die('Erreur de connexion à la base de données: ' . $e->getMessage());
            } else {
                die('Erreur de connexion à la base de données. Veuillez réessayer plus tard.');
            }
        }
    }

    return $pdo;
}

// Fonction de logging
function logError($message)
{
    $logFile = LOG_PATH . '/error.log';
    $timestamp = date('Y-m-d H:i:s');
    $logMessage = "[{$timestamp}] {$message}\n";
    file_put_contents($logFile, $logMessage, FILE_APPEND);
}

// Génération token CSRF
function generateCsrfToken()
{
    if (empty($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

// Validation token CSRF
function validateCsrfToken($token)
{
    return isset($_SESSION[CSRF_TOKEN_NAME]) && hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

// Sanitization HTML
function clean($data)
{
    if (is_array($data)) {
        return array_map('clean', $data);
    }
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// Redirection sécurisée
function redirect($url)
{
    header('Location: ' . $url);
    exit;
}

// Réponse JSON standardisée
function jsonResponse($success, $data = null, $error = null, $httpCode = 200)
{
    http_response_code($httpCode);
    header('Content-Type: application/json');
    echo json_encode([
        'success' => $success,
        'data' => $data,
        'error' => $error
    ]);
    exit;
}
