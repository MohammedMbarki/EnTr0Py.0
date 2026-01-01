<?php
// Get study stats
$studyStmt = $pdo->prepare("
    SELECT 
        COALESCE(SUM(duration), 0) as total_study_time,
        COUNT(*) as total_sessions,
        COALESCE(AVG(duration), 0) as avg_session_time
    FROM pomodoro_sessions 
    WHERE user_id = ? AND DATE(started_at) = CURDATE()
");
$studyStmt->execute([$_SESSION['user_id']]);
$todayStats = $studyStmt->fetch();

// Get weekly stats
$weeklyStmt = $pdo->prepare("
    SELECT 
        DATE(started_at) as date,
        COALESCE(SUM(duration), 0) as total_time,
        COUNT(*) as sessions
    FROM pomodoro_sessions 
    WHERE user_id = ? AND started_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    GROUP BY DATE(started_at)
    ORDER BY date DESC
");
$weeklyStmt->execute([$_SESSION['user_id']]);
$weeklyStats = $weeklyStmt->fetchAll();

// Get tasks by subject
$subjectStmt = $pdo->prepare("
    SELECT 
        category as subject,
        COUNT(*) as total,
        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed
    FROM tasks
    WHERE user_id = ? AND deleted_at IS NULL AND category IN ('École', 'Mathématiques', 'Physique', 'Chimie', 'Biologie', 'Histoire', 'Géographie', 'Langues', 'Informatique')
    GROUP BY category
");
$subjectStmt->execute([$_SESSION['user_id']]);
$subjects = $subjectStmt->fetchAll();

// Convert minutes to hours
$totalHours = round($todayStats['total_study_time'] / 60, 1);
$weeklyHours = array_sum(array_column($weeklyStats, 'total_time')) / 60;

// Study goal (8 hours per day)
$dailyGoal = 8 * 60; // 8 hours in minutes
$goalProgress = min(100, round(($todayStats['total_study_time'] / $dailyGoal) * 100));
?>

<!-- Load modern styles -->
<link rel="stylesheet" href="assets/css/zen-modern.css?v=1">

<div class="education-page" style="padding: var(--space-xl); max-width: 1400px; margin: 0 auto;">

    <!-- Hero Section -->
    <div class="hero-section"
        style="background: linear-gradient(135deg, rgba(111, 66, 193, 0.15), rgba(13, 110, 253, 0.15)); border-radius: 20px; padding: 3rem; margin-bottom: 2rem; position: relative; overflow: hidden;">
        <div
            style="position: absolute; top: -50px; right: -50px; width: 300px; height: 300px; background: radial-gradient(circle, rgba(111, 66, 193, 0.2), transparent); filter: blur(80px);">
        </div>
        <div style="position: relative; z-index: 1;">
            <h1
                style="font-size: 2.5rem; margin-bottom: 0.5rem; font-weight: 800; display: flex; align-items: center; gap: 12px;">
                📚 <span
                    style="background: linear-gradient(135deg, var(--accent-purple), var(--accent-blue)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Espace
                    Éducation</span>
            </h1>
            <p style="font-size: 1.25rem; color: var(--text-secondary); margin-bottom: 2rem;">
                Suivez votre progression académique et organisez vos révisions
            </p>

            <!-- Today's Goal Progress -->
            <div
                style="background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border-radius: 16px; padding: 1.5rem; max-width: 600px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                    <span style="font-weight: 600;">🎯 Objectif du jour : 8 heures d'étude</span>
                    <span style="font-weight: 700; font-size: 1.25rem; color: var(--accent-purple);"><?= $totalHours ?>h
                        / 8h</span>
                </div>
                <div style="height: 12px; background: rgba(0, 0, 0, 0.2); border-radius: 6px; overflow: hidden;">
                    <div
                        style="height: 100%; width: <?= $goalProgress ?>%; background: linear-gradient(90deg, var(--accent-purple), var(--accent-blue)); border-radius: 6px; transition: width 1s ease;">
                    </div>
                </div>
                <div style="margin-top: 12px; font-size: 14px; color: var(--text-secondary);">
                    <?php if ($goalProgress >= 100): ?>
                        🎉 Félicitations ! Objectif atteint pour aujourd'hui !
                    <?php elseif ($goalProgress >= 75): ?>
                        💪 Encore un petit effort, tu y es presque !
                    <?php elseif ($goalProgress >= 50): ?>
                        👍 Tu es à mi-chemin, continue comme ça !
                    <?php elseif ($goalProgress >= 25): ?>
                        🚀 Bon début, garde le rythme !
                    <?php else: ?>
                        ⏰ C'est le moment de commencer à réviser !
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-4 mb-xl">
        <!-- Today's Study Time -->
        <div class="card"
            style="background: linear-gradient(135deg, rgba(111, 66, 193, 0.1), rgba(111, 66, 193, 0.05)); border-left: 4px solid var(--accent-purple);">
            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                <div>
                    <div
                        style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted); margin-bottom: 8px;">
                        Aujourd'hui</div>
                    <div style="font-size: 36px; font-weight: 700; color: var(--accent-purple);"><?= $totalHours ?>h
                    </div>
                </div>
                <div
                    style="width: 56px; height: 56px; background: rgba(111, 66, 193, 0.2); border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-clock" style="font-size: 28px; color: var(--accent-purple);"></i>
                </div>
            </div>
            <div style="font-size: 13px; color: var(--text-secondary);">
                <i class="fas fa-fire" style="color: var(--accent-orange);"></i>
                <?= $todayStats['total_sessions'] ?> sessions • <?= round($todayStats['avg_session_time']) ?> min moy.
            </div>
        </div>

        <!-- Weekly Total -->
        <div class="card"
            style="background: linear-gradient(135deg, rgba(13, 110, 253, 0.1), rgba(13, 110, 253, 0.05)); border-left: 4px solid var(--accent-blue);">
            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                <div>
                    <div
                        style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted); margin-bottom: 8px;">
                        Cette Semaine</div>
                    <div style="font-size: 36px; font-weight: 700; color: var(--accent-blue);">
                        <?= round($weeklyHours, 1) ?>h
                    </div>
                </div>
                <div
                    style="width: 56px; height: 56px; background: rgba(13, 110, 253, 0.2); border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-calendar-week" style="font-size: 28px; color: var(--accent-blue);"></i>
                </div>
            </div>
            <div style="font-size: 13px; color: var(--text-secondary);">
                <i class="fas fa-chart-line" style="color: var(--accent-green);"></i>
                Moy. <?= round($weeklyHours / 7, 1) ?>h par jour
            </div>
        </div>

        <!-- Subjects Progress -->
        <div class="card"
            style="background: linear-gradient(135deg, rgba(25, 135, 84, 0.1), rgba(25, 135, 84, 0.05)); border-left: 4px solid var(--accent-green);">
            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                <div>
                    <div
                        style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted); margin-bottom: 8px;">
                        Matières</div>
                    <div style="font-size: 36px; font-weight: 700; color: var(--accent-green);"><?= count($subjects) ?>
                    </div>
                </div>
                <div
                    style="width: 56px; height: 56px; background: rgba(25, 135, 84, 0.2); border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-book-open" style="font-size: 28px; color: var(--accent-green);"></i>
                </div>
            </div>
            <div style="font-size: 13px; color: var(--text-secondary);">
                <i class="fas fa-check-circle" style="color: var(--accent-green);"></i>
                En cours de révision
            </div>
        </div>

        <!-- Efficiency Score -->
        <div class="card"
            style="background: linear-gradient(135deg, rgba(253, 126, 20, 0.1), rgba(253, 126, 20, 0.05)); border-left: 4px solid var(--accent-orange);">
            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                <div>
                    <div
                        style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted); margin-bottom: 8px;">
                        Efficacité</div>
                    <div style="font-size: 36px; font-weight: 700; color: var(--accent-orange);">
                        <?= min(100, $goalProgress) ?>%
                    </div>
                </div>
                <div
                    style="width: 56px; height: 56px; background: rgba(253, 126, 20, 0.2); border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-chart-pie" style="font-size: 28px; color: var(--accent-orange);"></i>
                </div>
            </div>
            <div style="font-size: 13px; color: var(--text-secondary);">
                <i class="fas fa-trophy" style="color: #ffd700;"></i>
                Score d'aujourd'hui
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-2">

        <!-- Weekly Progress Chart -->
        <div class="card">
            <div class="card-header">
                <h2 style="font-size: 18px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-chart-bar"></i>
                    Progression de la Semaine
                </h2>
            </div>

            <div style="height: 300px; display: flex; align-items: flex-end; gap: 8px; padding: 20px 0;">
                <?php
                $times = array_column($weeklyStats, 'total_time');
                $maxTime = !empty($times) ? max($times) : 1;
                for ($i = 6; $i >= 0; $i--):
                    $date = date('Y-m-d', strtotime("-$i days"));
                    $dayData = array_filter($weeklyStats, fn($s) => $s['date'] === $date);
                    $dayData = reset($dayData);
                    $time = $dayData ? $dayData['total_time'] : 0;
                    $height = ($time / $maxTime) * 100;
                    $hours = round($time / 60, 1);
                    $dayName = date('D', strtotime($date));
                    ?>
                    <div style="flex: 1; display: flex; flex-direction: column; align-items: center; gap: 8px;">
                        <div style="font-size: 12px; font-weight: 600; color: var(--accent-purple);"><?= $hours ?>h</div>
                        <div
                            style="width: 100%; height: 250px; background: var(--bg-tertiary); border-radius: 8px; position: relative; overflow: hidden;">
                            <div
                                style="position: absolute; bottom: 0; left: 0; right: 0; height: <?= $height ?>%; background: linear-gradient(180deg, var(--accent-purple), var(--accent-blue)); border-radius: 8px; transition: height 0.6s ease;">
                            </div>
                        </div>
                        <div style="font-size: 11px; color: var(--text-muted); font-weight: 600;"><?= $dayName ?></div>
                    </div>
                <?php endfor; ?>
            </div>
        </div>

        <!-- Subjects Progress -->
        <div class="card">
            <div class="card-header">
                <h2 style="font-size: 18px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-graduation-cap"></i>
                    Progrès par Matière
                </h2>
            </div>

            <?php if (empty($subjects)): ?>
                <div style="text-align: center; padding: 3rem; color: var(--text-muted);">
                    <i class="fas fa-book" style="font-size: 48px; opacity: 0.3; margin-bottom: 1rem;"></i>
                    <p>Aucune matière scolaire détectée</p>
                    <p style="font-size: 13px; margin-top: 8px;">Créez des tâches avec les catégories : École, Maths,
                        Physique, etc.</p>
                </div>
            <?php else: ?>
                <div style="display: flex; flex-direction: column; gap: 16px;">
                    <?php
                    $subjectColors = [
                        'Mathématiques' => '#e74c3c',
                        'Physique' => '#3498db',
                        'Chimie' => '#9b59b6',
                        'Biologie' => '#27ae60',
                        'Histoire' => '#f39c12',
                        'Géographie' => '#16a085',
                        'Langues' => '#e67e22',
                        'Informatique' => '#34495e',
                        'École' => '#95a5a6'
                    ];
                    foreach ($subjects as $subject):
                        $progress = $subject['total'] > 0 ? round(($subject['completed'] / $subject['total']) * 100) : 0;
                        $color = $subjectColors[$subject['subject']] ?? '#6c757d';
                        ?>
                        <div>
                            <div
                                style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                <span style="font-weight: 600; display: flex; align-items: center; gap: 8px;">
                                    <div style="width: 8px; height: 8px; border-radius: 50%; background: <?= $color ?>;"></div>
                                    <?= htmlspecialchars($subject['subject']) ?>
                                </span>
                                <span style="font-size: 13px; color: var(--text-muted);">
                                    <?= $subject['completed'] ?>/<?= $subject['total'] ?> • <?= $progress ?>%
                                </span>
                            </div>
                            <div style="height: 8px; background: var(--bg-tertiary); border-radius: 4px; overflow: hidden;">
                                <div
                                    style="height: 100%; width: <?= $progress ?>%; background: <?= $color ?>; border-radius: 4px; transition: width 0.6s ease;">
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Study Tips & Techniques -->
    <div class="grid grid-3 mb-xl" style="margin-top: 2rem;">
        <div class="card"
            style="background: linear-gradient(135deg, rgba(111, 66, 193, 0.05), rgba(111, 66, 193, 0.02));">
            <div style="font-size: 48px; margin-bottom: 12px;">🧠</div>
            <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Technique Pomodoro</h3>
            <p style="font-size: 14px; color: var(--text-secondary); line-height: 1.6;">
                25 min de concentration intense + 5 min de pause. Parfait pour la mémorisation et l'apprentissage actif.
            </p>
            <a href="index.php?page=focus"
                style="display: inline-flex; align-items: center; gap: 4px; margin-top: 12px; color: var(--accent-purple); text-decoration: none; font-weight: 600; font-size: 14px;">
                Lancer une session <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="card"
            style="background: linear-gradient(135deg, rgba(13, 110, 253, 0.05), rgba(13, 110, 253, 0.02));">
            <div style="font-size: 48px; margin-bottom: 12px;">📝</div>
            <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Révision Espacée</h3>
            <p style="font-size: 14px; color: var(--text-secondary); line-height: 1.6;">
                Révisez vos cours à intervalles réguliers (J+1, J+7, J+30) pour une mémorisation optimale.
            </p>
            <a href="index.php?page=tasks"
                style="display: inline-flex; align-items: center; gap: 4px; margin-top: 12px; color: var(--accent-blue); text-decoration: none; font-weight: 600; font-size: 14px;">
                Planifier révisions <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="card"
            style="background: linear-gradient(135deg, rgba(25, 135, 84, 0.05), rgba(25, 135, 84, 0.02));">
            <div style="font-size: 48px; margin-bottom: 12px;">🎯</div>
            <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Objectifs SMART</h3>
            <p style="font-size: 14px; color: var(--text-secondary); line-height: 1.6;">
                Définissez des objectifs Spécifiques, Mesurables, Atteignables, Réalistes et Temporels pour vos études.
            </p>
            <a href="index.php?page=tasks"
                style="display: inline-flex; align-items: center; gap: 4px; margin-top: 12px; color: var(--accent-green); text-decoration: none; font-weight: 600; font-size: 14px;">
                Créer un objectif <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>

    <!-- Motivational Quote for Students -->
    <div class="card"
        style="background: linear-gradient(135deg, rgba(111, 66, 193, 0.1), rgba(13, 110, 253, 0.1)); text-align: center; padding: 2rem;">
        <div style="font-size: 24px; font-weight: 600; margin-bottom: 8px;">
            "<?php
            $quotes = [
                "L'éducation est l'arme la plus puissante pour changer le monde.",
                "La persévérance est le chemin vers la réussite.",
                "Chaque expert a commencé par être un débutant.",
                "L'apprentissage est un trésor qui suivra son propriétaire partout.",
                "Ne laissez jamais une mauvaise note définir votre valeur.",
                "Le succès est la somme de petits efforts répétés jour après jour."
            ];
            echo $quotes[array_rand($quotes)];
            ?>"
        </div>
        <div style="color: var(--text-muted); font-size: 14px;">Continue à travailler dur, tu vas réussir ! 🎓</div>
    </div>
</div>

<style>
    /* Education page animations */
    .education-page .card {
        animation: slideUp 0.6s ease-out;
    }

    .education-page .card:nth-child(1) {
        animation-delay: 0s;
    }

    .education-page .card:nth-child(2) {
        animation-delay: 0.1s;
    }

    .education-page .card:nth-child(3) {
        animation-delay: 0.2s;
    }

    .education-page .card:nth-child(4) {
        animation-delay: 0.3s;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>