<?php
session_start();

// Load environment variables
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
    try {
        $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
        $dotenv->load();
    } catch (Exception $e) {
        // Fallback if .env doesn't exist
    }
}

require_once 'config/db.php';

// Handle login
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Login successful
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            header('Location: index.php?page=dashboard');
            exit;
        } else {
            $error = "Identifiants invalides";
        }
    } else {
        $error = "Veuillez remplir tous les champs";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Life Organizer</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="container" style="min-height: 100vh; display: flex; align-items: center; justify-content: center;">
        <div class="card" style="max-width: 450px; width: 100%;">
            <div class="text-center" style="margin-bottom: 2rem;">
                <i class="fas fa-cubes fa-3x" style="color: var(--primary-color); margin-bottom: 1rem;"></i>
                <h1 style="margin-bottom: 0.5rem;">Life Organizer</h1>
                <p class="text-muted">Connectez-vous à votre espace personnel</p>
            </div>

            <?php if ($error): ?>
                <div
                    style="background: rgba(239, 68, 68, 0.1); border: 1px solid #ef4444; border-radius: 0.5rem; padding: 1rem; margin-bottom: 1rem;">
                    <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label style="display:block; margin-bottom:0.5rem; font-size:0.9rem; font-weight: 600;">
                        <i class="fas fa-user"></i> Nom d'utilisateur ou Email
                    </label>
                    <input type="text" name="username" placeholder="Entrez votre nom d'utilisateur" required autofocus>
                </div>

                <div class="form-group">
                    <label style="display:block; margin-bottom:0.5rem; font-size:0.9rem; font-weight: 600;">
                        <i class="fas fa-lock"></i> Mot de passe
                    </label>
                    <input type="password" name="password" placeholder="Entrez votre mot de passe" required>
                </div>

                <button type="submit" class="btn" style="width: 100%; margin-top: 1rem;">
                    <i class="fas fa-sign-in-alt"></i> Se connecter
                </button>
            </form>

            <div style="margin-top: 2rem; text-align: center; padding-top: 2rem; border-top: var(--glass-border);">
                <p class="text-muted">
                    Pas encore de compte ?
                    <a href="register.php"
                        style="color: var(--primary-color); text-decoration: none; font-weight: 600;">
                        Créer un compte
                    </a>
                </p>
            </div>
        </div>
    </div>
    <script src="assets/js/app.js"></script>
</body>

</html>