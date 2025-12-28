<?php
// Rename profile.php to badges.php - This is just the badges view
$user_id = $_SESSION['user_id'];
$stats = $gamification->getStats();

$badges = json_decode($stats['badges'] ?? '[]', true) ?: [];

$badgeInfo = [
    'kaiser' => ['icon' => '👑', 'name' => 'Kaiser', 'desc' => 'Atteindre le niveau 10'],
    'streak_master' => ['icon' => '🔥', 'name' => 'Streak Master', 'desc' => '7 jours consécutifs'],
    'deep_worker' => ['icon' => '🧠', 'name' => 'Deep Worker', 'desc' => '100 Pomodoros'],
    'task_master' => ['icon' => '✅', 'name' => 'Task Master', 'desc' => '50 tâches complétées']
];
?>

<div class="header-section mb-4">
    <h1><i class="fas fa-trophy"></i> Badges & Progression</h1>
    <p class="text-muted">Tes accomplissements et récompenses</p>
</div>

<div class="grid" style="grid-template-columns: 1fr 2fr; gap: 2rem;">
    <!-- Level Card -->
    <div class="card text-center">
        <div style="font-size: 5rem; margin-bottom: 1rem;">🎮</div>
        <h2 style="font-size: 3rem; color: var(--primary-color);">Niveau <?= $stats['current_level'] ?></h2>
        <div style="margin: 1rem 0;">
            <div style="font-size: 1.5rem; font-weight: 700;"><?= number_format($stats['total_xp']) ?> XP</div>
            <small class="text-muted">Total gagné</small>
        </div>
        <div style="background: rgba(255,255,255,0.05); padding: 1rem; border-radius: 0.5rem; margin-top: 1rem;">
            <div style="font-size: 2rem; margin-bottom: 0.5rem;">🔥</div>
            <div style="font-size: 1.5rem; font-weight: 700;"><?= $stats['streak_days'] ?> jours</div>
            <small class="text-muted">Série active</small>
        </div>
    </div>

    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
        <!-- Badges -->
        <div class="card">
            <h3 style="margin-bottom: 1.5rem;"><i class="fas fa-award"></i> Badges Débloqués</h3>
            <?php if (empty($badges)): ?>
                <p class="text-muted">Aucun badge pour le moment. Continue tes efforts !</p>
            <?php else: ?>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 1rem;">
                    <?php foreach ($badges as $badgeKey):
                        $badge = $badgeInfo[$badgeKey] ?? null;
                        if (!$badge)
                            continue;
                        ?>
                        <div
                            style="background: rgba(255, 215, 0, 0.1); border: 2px solid gold; border-radius: 0.75rem; padding: 1rem; text-align: center;">
                            <div style="font-size: 3rem; margin-bottom: 0.5rem;"><?= $badge['icon'] ?></div>
                            <div style="font-weight: 600;"><?= $badge['name'] ?></div>
                            <small class="text-muted"><?= $badge['desc'] ?></small>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: var(--glass-border);">
                <h4>Prochains badges</h4>
                <div
                    style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 1rem; margin-top: 1rem;">
                    <?php foreach ($badgeInfo as $key => $badge):
                        if (in_array($key, $badges))
                            continue;
                        ?>
                        <div
                            style="background: rgba(255,255,255,0.03); border-radius: 0.75rem; padding: 1rem; text-align: center; opacity: 0.5;">
                            <div style="font-size: 3rem; margin-bottom: 0.5rem; filter: grayscale(100%);">
                                <?= $badge['icon'] ?></div>
                            <div style="font-weight: 600;"><?= $badge['name'] ?></div>
                            <small class="text-muted"><?= $badge['desc'] ?></small>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Stats -->
        <div class="card">
            <h3 style="margin-bottom: 1.5rem;"><i class="fas fa-chart-bar"></i> Statistiques</h3>
            <div class="grid" style="grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                <div
                    style="text-align: center; background: rgba(255,255,255,0.05); padding: 1.5rem; border-radius: 0.75rem;">
                    <div style="font-size: 2.5rem; font-weight: 700; color: #22c55e;">
                        <?= $stats['total_tasks_completed'] ?></div>
                    <div class="text-muted">Tâches terminées</div>
                </div>
                <div
                    style="text-align: center; background: rgba(255,255,255,0.05); padding: 1.5rem; border-radius: 0.75rem;">
                    <div style="font-size: 2.5rem; font-weight: 700; color: #f59e0b;"><?= $stats['total_pomodoros'] ?>
                    </div>
                    <div class="text-muted">Pomodoros</div>
                </div>
            </div>
        </div>
    </div>
</div>