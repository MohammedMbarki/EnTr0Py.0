<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erreur - Life Organizer</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="container" style="min-height: 100vh; display: flex; align-items: center; justify-content: center;">
        <div class="card text-center" style="max-width: 600px;">
            <i class="fas fa-exclamation-triangle fa-4x" style="color: #f59e0b; margin-bottom: 2rem;"></i>
            <h1>Oups ! Une erreur est survenue</h1>
            <p class="text-muted" style="margin: 1.5rem 0;">
                Nous avons rencontré un problème technique. Notre équipe a été notifiée et travaille sur une solution.
            </p>

            <?php if (isset($_ENV['APP_DEBUG']) && $_ENV['APP_DEBUG'] === 'true' && isset($error_message)): ?>
                <div
                    style="background: rgba(239, 68, 68, 0.1); border: 1px solid #ef4444; border-radius: 0.5rem; padding: 1rem; margin-top: 1rem; text-align: left;">
                    <h4 style="color: #ef4444; margin-bottom: 0.5rem;">Détails de l'erreur (Mode Debug)</h4>
                    <code style="font-size: 0.85rem; color: #fca5a5; word-break: break-all;">
                                <?= htmlspecialchars($error_message) ?>
                            </code>
                </div>
            <?php endif; ?>

            <div style="margin-top: 2rem; display: flex; gap: 1rem; justify-content: center;">
                <a href="index.php" class="btn">
                    <i class="fas fa-home"></i> Retour à l'accueil
                </a>
                <button onclick="window.location.reload()" class="btn"
                    style="background: transparent; border: 1px solid var(--glass-border);">
                    <i class="fas fa-redo"></i> Réessayer
                </button>
            </div>
        </div>
    </div>
</body>

</html>