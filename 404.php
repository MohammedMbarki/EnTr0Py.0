<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page non trouvée | Life Organizer</title>
    <link rel="stylesheet" href="assets/css/style.css?v=6">
    <link rel="stylesheet" href="assets/css/components.css?v=6">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="error-page">
        <div class="error-content">
            <div class="error-code">404</div>
            <h1 class="error-message">Page introuvable</h1>
            <p style="color: var(--text-muted); margin-bottom: 2rem;">
                Oups ! La page que tu cherches n'existe pas ou a été déplacée.
            </p>
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="index.php" class="btn">
                    <i class="fas fa-home"></i> Retour au Dashboard
                </a>
                <a href="javascript:history.back()" class="btn" style="background: var(--text-muted);">
                    <i class="fas fa-arrow-left"></i> Page précédente
                </a>
            </div>
            <div style="margin-top: 3rem; opacity: 0.3;">
                <i class="fas fa-ghost" style="font-size: 4rem;"></i>
            </div>
        </div>
    </div>
</body>

</html>