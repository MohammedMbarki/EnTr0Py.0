<?php
// Load environment variables
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';

    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
    $dotenv->load();
}

// Database configuration with .env or fallback to defaults
$host = $_ENV['DB_HOST'] ?? '127.0.0.1';
$port = $_ENV['DB_PORT'] ?? '3306';
$dbname = $_ENV['DB_NAME'] ?? 'life_organizer';
$username = $_ENV['DB_USER'] ?? 'admin_life';
$password = $_ENV['DB_PASS'] ?? 'Password123!';

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // En mode production, ne pas afficher les détails techniques
    $error_message = $e->getMessage();

    if (isset($_ENV['APP_ENV']) && $_ENV['APP_ENV'] === 'production') {
        // Rediriger vers la page d'erreur sans détails
        header('Location: /views/error.php');
        exit;
    } else {
        // En développement, afficher l'erreur pour déboguer
        include __DIR__ . '/../views/error.php';
        exit;
    }
}
?>