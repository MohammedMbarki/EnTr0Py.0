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

// Handle registration
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation
    if (empty($username) || empty($email) || empty($password)) {
        $error = "Tous les champs sont obligatoires";
    } elseif ($password !== $confirm_password) {
        $error = "Les mots de passe ne correspondent pas";
    } elseif (strlen($password) < 6) {
        $error = "Le mot de passe doit contenir au moins 6 caractères";
    } else {
        // Check if username or email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);

        if ($stmt->fetch()) {
            $error = "Ce nom d'utilisateur ou cet email est déjà utilisé";
        } else {
            // Create user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");

            if ($stmt->execute([$username, $email, $hashed_password])) {
                $success = "Compte créé avec succès ! Vous pouvez maintenant vous connecter.";
            } else {
                $error = "Une erreur est survenue lors de la création du compte";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Life Organizer</title>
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
                <h1 style="margin-bottom: 0.5rem;">Créer un compte</h1>
                <p class="text-muted">Rejoignez Life Organizer</p>
            </div>

            <?php if ($error): ?>
                <div
                    style="background: rgba(239, 68, 68, 0.1); border: 1px solid #ef4444; border-radius: 0.5rem; padding: 1rem; margin-bottom: 1rem;">
                    <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div
                    style="background: rgba(34, 197, 94, 0.1); border: 1px solid #22c55e; border-radius: 0.5rem; padding: 1rem; margin-bottom: 1rem;">
                    <i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label style="display:block; margin-bottom:0.5rem; font-size:0.9rem; font-weight: 600;">
                        <i class="fas fa-user"></i> Nom d'utilisateur
                    </label>
                    <input type="text" name="username" placeholder="Choisissez un nom d'utilisateur" required autofocus>
                </div>

                <div class="form-group">
                    <label style="display:block; margin-bottom:0.5rem; font-size:0.9rem; font-weight: 600;">
                        <i class="fas fa-envelope"></i> Email
                    </label>
                    <input type="email" name="email" placeholder="votre@email.com" required>
                </div>

                <div class="form-group">
                    <label style="display:block; margin-bottom:0.5rem; font-size:0.9rem; font-weight: 600;">
                        <i class="fas fa-lock"></i> Mot de passe
                    </label>
                    <input type="password" name="password" placeholder="Minimum 6 caractères" required>
                </div>

                <div class="form-group">
                    <label style="display:block; margin-bottom:0.5rem; font-size:0.9rem; font-weight: 600;">
                        <i class="fas fa-lock"></i> Confirmer le mot de passe
                    </label>
                    <input type="password" name="confirm_password" placeholder="Confirmez votre mot de passe" required>
                </div>

                <button type="submit" class="btn" style="width: 100%; margin-top: 1rem;">
                    <i class="fas fa-user-plus"></i> Créer mon compte
                </button>
            </form>

            <div style="margin-top: 2rem; text-align: center; padding-top: 2rem; border-top: var(--glass-border);">
                <p class="text-muted">
                    Déjà un compte ?
                    <a href="login.php" style="color: var(--primary-color); text-decoration: none; font-weight: 600;">
                        Se connecter
                    </a>
                </p>
            </div>
        </div>
    </div>
    <script src="assets/js/app.js"></script>
</body>

</html>