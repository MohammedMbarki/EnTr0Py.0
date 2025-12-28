<?php
// Dashboard de Révision - Lycée Alwah
$user_id = $_SESSION['user_id'];

// Stats générales
$stats = $gamification->getStats();

// Prochains contrôles
$examsStmt = $pdo->prepare("
    SELECT *, DATEDIFF(exam_date, CURDATE()) as days_remaining 
    FROM exams 
    WHERE user_id = ? AND exam_date >= CURDATE() 
    ORDER BY exam_date ASC 
    LIMIT 5
");
$examsStmt->execute([$user_id]);
$upcomingExams = $examsStmt->fetchAll();

// Activités de la semaine (pour la roue)
$weeklyStmt = $pdo->prepare("
    SELECT activity_type, SUM(duration_minutes) as total_minutes 
    FROM time_tracking 
    WHERE user_id = ? AND date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    GROUP BY activity_type
");
$weeklyStmt->execute([$user_id]);
$weeklyActivities = $weeklyStmt->fetchAll();

// Défis du jour
$challengesStmt = $pdo->prepare("
    SELECT * FROM daily_challenges 
    WHERE user_id = ? AND date = CURDATE()
    ORDER BY completed ASC
");
$challengesStmt->execute([$user_id]);
$todayChallenges = $challengesStmt->fetchAll();

// Récupérer les domaines de vie (Life Areas)
$areasStmt = $pdo->prepare("SELECT * FROM life_areas WHERE user_id = ?");
$areasStmt->execute([$user_id]);
$lifeAreas = $areasStmt->fetchAll(PDO::FETCH_ASSOC);

// On laisse vide si pas de domaines définis pour forcer la configuration
if (empty($lifeAreas)) {
    $lifeAreas = [];
}

// Calculer l'équilibre dynamiquement
$balanceData = [];
// Initialiser à 0 pour tous les domaines
foreach ($lifeAreas as $area) {
    $balanceData[$area['name']] = 0;
}
// Remplir avec les données réelles
foreach ($weeklyActivities as $activity) {
    // Si l'activité existe dans nos domaines, on l'ajoute. Sinon 'Autre' ?
    if (isset($balanceData[$activity['activity_type']])) {
        $balanceData[$activity['activity_type']] = $activity['total_minutes'];
    }
}
?>

<?php
// Charger les widgets actifs depuis les préférences (chargées dans header.php ou par défaut)
$defaultWidgets = '["stats","challenges","balance","exams","gamification"]';
$activeWidgets = json_decode($userPrefs['dashboard_widgets'] ?? $defaultWidgets, true);
?>

<div class="dashboard-advanced">
    <!-- Hero Section -->
    <div class="hero-section"
        style="background: linear-gradient(135deg, rgba(124, 58, 237, 0.2), rgba(236, 72, 153, 0.1)); border-radius: 24px; padding: 2rem; margin-bottom: 2rem; position: relative; overflow: hidden;">
        <i class="fas fa-bullseye"
            style="position: absolute; top: -50px; right: -50px; font-size: 15rem; opacity: 0.05;"></i>
        <h1 style="font-size: 3rem; margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">Salam! <i
                class="fas fa-hand-paper" style="font-size: 2.5rem;"></i></h1>
        <p style="font-size: 1.25rem; color: var(--text-muted);">Prêt à conquérir ta journée ?</p>

        <!-- Défis Quotidiens (Basés sur les Life Areas) -->
        <?php if (in_array('challenges', $activeWidgets)): ?>
            <?php if (empty($lifeAreas)): ?>
                <!-- Onboarding State -->
                <div
                    style="background: rgba(255,255,255,0.05); border: 2px dashed rgba(255,255,255,0.2); border-radius: 16px; padding: 2rem; margin-top: 2rem; text-align: center;">
                    <i class="fas fa-compass" style="font-size: 3rem; color: var(--accent-color); margin-bottom: 1rem;"></i>
                    <h3 style="margin-bottom: 0.5rem;">Configure ton Life OS</h3>
                    <p
                        style="color: var(--text-muted); margin-bottom: 1.5rem; max-width: 500px; margin-left: auto; margin-right: auto;">
                        Pour commencer, définis tes domaines de vie (Études, Sport, Deen, Projets...) dans les paramètres.
                        L'application s'adaptera entièrement à tes besoins.
                    </p>
                    <a href="index.php?page=settings&tab=life-os" class="btn"
                        style="background: var(--accent-color); color: #000; font-weight: 700;">
                        <i class="fas fa-cogs"></i> Configurer maintenant
                    </a>
                </div>
            <?php else: ?>
                <div class="daily-challenges-grid"
                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-top: 2rem;">
                    <?php foreach ($lifeAreas as $area):
                        // Pour l'instant on simule le 'current' car on n'a pas encore lié les défis quotidiens à life_areas dans la BDD
                        // Idéalement il faudrait une table daily_progress liée à life_areas
                        $target = $area['target_weekly_minutes'] > 0 ? round($area['target_weekly_minutes'] / 7) : 1;
                        $current = 0; // À récupérer depuis time_tracking du jour pour ce type
            
                        // Récupérer temps du jour pour ce type
                        // (Optimisation: faire une seule requête groupée au début, mais ici on reste simple)
                        // On utilise $lifeAreas comme source de vérité
                        ?>
                        <div class="challenge-card"
                            style="background: rgba(255,255,255,0.05); padding: 1.5rem; border-radius: 16px; border: 2px solid <?= $area['color'] ?>33; text-align: center; transition: transform 0.3s;"
                            onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
                            <i class="fas <?= $area['icon'] ?>"
                                style="font-size: 2.5rem; margin-bottom: 0.5rem; color: <?= $area['color'] ?>;"></i>
                            <div style="font-weight: 700; margin-bottom: 0.5rem;"><?= htmlspecialchars($area['name']) ?></div>
                            <div style="background: rgba(0,0,0,0.3); height: 8px; border-radius: 999px; overflow: hidden;">
                                <div style="width: 0%; height: 100%; background: <?= $area['color'] ?>; transition: width 0.5s;">
                                </div>
                            </div>
                            <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.5rem;">
                                Objectif : <?= $target ?> min/j
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <!-- Planning Widget (New) -->
    <?php if (in_array('planning', $activeWidgets)): ?>
        <div class="card mb-4" style="background: rgba(255,255,255,0.03);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <h3 style="margin: 0;"><i class="fas fa-calendar-day" style="color: var(--primary-color);"></i> Programme du
                    Jour</h3>
                <a href="index.php?page=planning" class="btn btn-sm">Voir tout</a>
            </div>
            <div id="dashboard-planning-container">
                <p class="text-muted">Chargement du planning...</p>
                <!-- JS will populate this -->
            </div>
        </div>
    <?php endif; ?>

    <div class="grid" style="grid-template-columns: 2fr 1fr; gap: 2rem;">
        <!-- Section Gauche -->
        <div style="display: flex; flex-direction: column; gap: 2rem;">
            <!-- Compte à Rebours des Contrôles -->
            <?php if (in_array('exams', $activeWidgets)): ?>
                <div class="card"
                    style="background: linear-gradient(135deg, rgba(239, 68, 68, 0.15), rgba(239, 68, 68, 0.05)); border-left: 4px solid #ef4444;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                        <h2 style="display: flex; align-items: center; gap: 0.75rem; margin: 0;">
                            <i class="fas fa-clock" style="font-size: 1.5rem; color: #ef4444;"></i>
                            Prochains Contrôles
                        </h2>
                    </div>

                    <?php if (empty($upcomingExams)): ?>
                        <div style="text-align: center; padding: 3rem; color: var(--text-muted);">
                            <i class="fas fa-check-circle" style="font-size: 4rem; opacity: 0.3; margin-bottom: 1rem;"></i>
                            <p>Aucun contrôle prévu pour le moment !</p>
                            <p style="font-size: 0.875rem; margin-top: 0.5rem;">Utilise <strong>Ctrl+K</strong> puis tape
                                "exam" pour en ajouter un rapidement.</p>
                        </div>
                    <?php else: ?>
                        <div style="display: flex; flex-direction: column; gap: 1rem;">
                            <?php foreach ($upcomingExams as $exam):
                                $urgency = $exam['days_remaining'] <= 3 ? '#ef4444' : ($exam['days_remaining'] <= 7 ? '#f59e0b' : '#22c55e');
                                ?>
                                <div style="background: rgba(255,255,255,0.03); padding: 1.5rem; border-radius: 16px; border-left: 4px solid <?= $urgency ?>; transition: all 0.3s;"
                                    onmouseover="this.style.transform='translateX(4px)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.3)'"
                                    onmouseout="this.style.transform='translateX(0)'; this.style.boxShadow='none'">
                                    <div
                                        style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                                        <div>
                                            <h3 style="font-size: 1.5rem; margin-bottom: 0.25rem;">
                                                <?= htmlspecialchars($exam['subject']) ?>
                                            </h3>
                                            <p style="color: var(--text-muted); font-size: 0.875rem;">📅
                                                <?= date('d/m/Y', strtotime($exam['exam_date'])) ?>
                                            </p>
                                        </div>
                                        <div style="text-align: right;">
                                            <div style="font-size: 3rem; font-weight: 800; color: <?= $urgency ?>; line-height: 1;">
                                                <?= $exam['days_remaining'] ?>
                                            </div>
                                            <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">
                                                jour<?= $exam['days_remaining'] > 1 ? 's' : '' ?></div>
                                        </div>
                                    </div>
                                    <div style="display: flex; gap: 1rem; align-items: center; justify-content: space-between;">
                                        <div style="display: flex; gap: 1rem;">
                                            <span
                                                style="padding: 0.25rem 0.75rem; background: rgba(99, 102, 241, 0.2); color: #818cf8; border-radius: 999px; font-size: 0.75rem; font-weight: 600;">
                                                Coef <?= $exam['coefficient'] ?>
                                            </span>
                                            <span
                                                style="padding: 0.25rem 0.75rem; background: rgba(251, 146, 60, 0.2); color: #fb923c; border-radius: 999px; font-size: 0.75rem; font-weight: 600;">
                                                <?= $exam['difficulty'] ?>
                                            </span>
                                        </div>
                                        <button onclick="deleteExam(<?= $exam['id'] ?>)"
                                            style="padding: 0.5rem 1rem; background: rgba(239, 68, 68, 0.2); border: 1px solid #ef4444; color: #ef4444; border-radius: 8px; cursor: pointer; font-size: 0.75rem; transition: all 0.2s;"
                                            onmouseover="this.style.background='rgba(239, 68, 68, 0.3)'"
                                            onmouseout="this.style.background='rgba(239, 68, 68, 0.2)'">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Roue de l'Équilibre -->
            <?php if (in_array('balance', $activeWidgets)): ?>
                <div class="card">
                    <h2 style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem;">
                        <span style="display: flex; align-items: center; gap: 0.75rem;">
                            <i class="fas fa-balance-scale" style="font-size: 1.5rem; color: #7c3aed;"></i>
                            Roue de l'Équilibre
                        </span>
                    </h2>

                    <?php if (empty($lifeAreas)): ?>
                        <div style="text-align: center; padding: 2rem; color: var(--text-muted);">
                            <i class="fas fa-chart-pie" style="font-size: 3rem; opacity: 0.2; margin-bottom: 1rem;"></i>
                            <p>Configure tes domaines de vie pour voir ta répartition.</p>
                        </div>
                    <?php else: ?>
                        <canvas id="balanceRadar" style="max-height: 350px; cursor: pointer;"></canvas>

                        <div
                            style="margin-top: 1.5rem; padding: 1rem; background: rgba(255,255,255,0.05); border-radius: 12px; border-left: 3px solid #f59e0b;">
                            <p style="font-size: 0.875rem; color: var(--text-muted);">
                                <i class="fas fa-lightbulb" style="color: #f59e0b;"></i> <strong>Conseil :</strong>
                                <?php
                                if (!empty($balanceData)) {
                                    $maxVal = max($balanceData);
                                    $minVal = min($balanceData);
                                    $maxActivity = array_keys($balanceData, $maxVal)[0] ?? 'Activités';
                                    $minActivity = array_keys($balanceData, $minVal)[0] ?? 'Repos';

                                    if ($maxVal == 0) {
                                        echo "Commence à tracker tes activités pour recevoir des conseils !";
                                    } else {
                                        echo "Tu passes beaucoup de temps sur <strong>$maxActivity</strong>. ";
                                        if ($minVal < 60) {
                                            echo "Pense à consacrer plus de temps au <strong>$minActivity</strong> pour un meilleur équilibre !";
                                        } else {
                                            echo "Continue comme ça, ton équilibre est excellent !";
                                        }
                                    }
                                } else {
                                    echo "En attente de données...";
                                }
                                ?>
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Section Droite -->
        <div style="display: flex; flex-direction: column; gap: 2rem;">
            <!-- Gamification Zebel XP avec Baby Beel -->
            <?php if (in_array('gamification', $activeWidgets)): ?>
                <div class="card"
                    style="background: linear-gradient(135deg, rgba(168, 85, 247, 0.2), rgba(236, 72, 153, 0.1)); text-align: center;">
                    <div style="font-size: 8rem; margin-bottom: -1rem;"><i class="fas fa-dragon"
                            style="color: #a855f7;"></i></div>
                    <h2 style="margin-bottom: 0.5rem;">Baby Beel Evolution</h2>
                    <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 1.5rem;">Ton avatar évolue avec
                        ta productivité !</p>

                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                        <?php
                        if (empty($lifeAreas)): ?>
                            <div style="grid-column: span 2; color: var(--text-muted); font-size: 0.9rem;">
                                Défis indisponibles<br>Configure Life OS
                            </div>
                        <?php else:
                            // Afficher les 4 premiers domaines max pour ne pas surcharger
                            $displayAreas = array_slice($lifeAreas, 0, 4);
                            foreach ($displayAreas as $area):
                                // Calcul d'un niveau fictif basé sur l'ancienneté ou les points (à implémenter plus tard)
                                $level = 1;
                                ?>
                                <div
                                    style="background: rgba(255,255,255,0.1); padding: 1rem; border-radius: 12px; border-bottom: 3px solid <?= $area['color'] ?>;">
                                    <div
                                        style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 0.25rem; text-transform: uppercase;">
                                        <?= htmlspecialchars($area['name']) ?>
                                    </div>
                                    <div style="font-size: 2rem; font-weight: 800; color: <?= $area['color'] ?>;">Lv <?= $level ?>
                                    </div>
                                </div>
                            <?php endforeach;
                        endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Stats Rapides -->
            <?php if (in_array('stats', $activeWidgets)): ?>
                <div class="card">
                    <h3 style="margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;"><i
                            class="fas fa-chart-bar" style="color: #6366f1;"></i> Stats du Jour</h3>
                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="display: flex; align-items: center; gap: 0.5rem;"><i class="fas fa-check-circle"
                                    style="color: #22c55e;"></i> Tâches complétées</span>
                            <strong style="font-size: 1.5rem; color: #22c55e;">0</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="display: flex; align-items: center; gap: 0.5rem;"><i class="fas fa-brain"
                                    style="color: #a855f7;"></i> Pomodoros</span>
                            <strong style="font-size: 1.5rem; color: #a855f7;">0</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="display: flex; align-items: center; gap: 0.5rem;"><i class="fas fa-star"
                                    style="color: #f59e0b;"></i> XP Gagné</span>
                            <strong style="font-size: 1.5rem; color: #f59e0b;">+0</strong>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Chart.js pour la roue -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Roue de l'Équilibre (Dynamique)
    const balanceCtx = document.getElementById('balanceRadar').getContext('2d');

    // Données PHP vers JS
    const balanceLabels = <?= json_encode(array_keys($balanceData)) ?>;
    const balanceValues = <?= json_encode(array_values($balanceData)) ?>;
    // Conversion en heures
    const balanceHours = balanceValues.map(v => (v / 60).toFixed(1));
    const lifeAreas = <?= json_encode($lifeAreas) ?>;

    new Chart(balanceCtx, {
        type: 'radar',
        data: {
            labels: balanceLabels,
            datasets: [{
                label: 'Heures cette semaine',
                data: balanceHours,
                backgroundColor: 'rgba(124, 58, 237, 0.2)',
                borderColor: 'rgba(124, 58, 237, 1)',
                pointBackgroundColor: 'rgba(124, 58, 237, 1)',
                pointBorderColor: '#fff',
                pointHoverBackgroundColor: '#fff',
                pointHoverBorderColor: 'rgba(124, 58, 237, 1)',
                borderWidth: 3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            scales: {
                r: {
                    beginAtZero: true,
                    ticks: { color: '#94a3b8' },
                    grid: { color: 'rgba(255, 255, 255, 0.1)' },
                    pointLabels: { color: '#f1f5f9', font: { size: 14, weight: '600' } }
                }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });

    // === GESTION DES EXAMENS ===
    function addExamModal() {
        const content = `
            <form id="addExamForm">
                <div class="form-group">
                    <label style="display:block; margin-bottom:0.5rem; font-size:0.9rem; font-weight: 600;">Matière</label>
                    <input type="text" name="subject" placeholder="Ex: Mathématiques" required>
                </div>
                
                <div class="form-group">
                    <label style="display:block; margin-bottom:0.5rem; font-size:0.9rem; font-weight: 600;">Date du contrôle</label>
                    <input type="date" name="exam_date" required>
                </div>
                
                <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label style="display:block; margin-bottom:0.5rem; font-size:0.9rem; font-weight: 600;">Coefficient</label>
                        <input type="number" step="0.5" name="coefficient" placeholder="1.0" value="1.0" required>
                    </div>
                    
                    <div class="form-group">
                        <label style="display:block; margin-bottom:0.5rem; font-size:0.9rem; font-weight: 600;">Difficulté</label>
                        <select name="difficulty">
                            <option value="Facile">Facile</option>
                            <option value="Moyen" selected>Moyen</option>
                            <option value="Difficile">Difficile</option>
                        </select>
                    </div>
                </div>
                
                <button type="submit" class="btn" style="width: 100%; margin-top: 1rem;">
                    <i class="fas fa-check"></i> Ajouter le contrôle
                </button>
            </form>
        `;

        ModalManager.create('<i class="fas fa-clock"></i> Ajouter un Contrôle', content);

        document.getElementById('addExamForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            const data = {
                subject: formData.get('subject'),
                exam_date: formData.get('exam_date'),
                coefficient: formData.get('coefficient'),
                difficulty: formData.get('difficulty')
            };

            try {
                const response = await fetch('api/exams.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                if (result.success) {
                    ToastManager.show(`DS de ${data.subject} ajouté avec succès !`, 'success');
                    ModalManager.close();
                    setTimeout(() => window.location.reload(), 500);
                } else {
                    ToastManager.show('Erreur lors de l\'ajout du contrôle', 'error');
                }
            } catch (error) {
                ToastManager.show('Erreur de connexion', 'error');
                console.error(error);
            }
        });
    }

    async function deleteExam(id) {
        if (!confirm('Supprimer ce contrôle ?')) return;

        try {
            const response = await fetch(`api/exams.php?id=${id}`, {
                method: 'DELETE'
            });

            const result = await response.json();

            if (result.success) {
                ToastManager.show('Contrôle supprimé', 'success');
                setTimeout(() => window.location.reload(), 500);
            } else {
                ToastManager.show('Erreur lors de la suppression', 'error');
            }
        } catch (error) {
            ToastManager.show('Erreur de connexion', 'error');
            console.error(error);
        }
    }

    // Rendre la roue interactive au clic
    document.getElementById('balanceRadar').addEventListener('click', function () {
        // Génération des options depuis lifeAreas (injecté plus haut)
        let optionsHtml = '';
        lifeAreas.forEach(area => {
            optionsHtml += `<option value="${area.name}"><i class="fas ${area.icon}"></i> ${area.name}</option>`;
        });

        const content = `
            <form id="trackActivityForm">
                <div class="form-group">
                    <label style="display:block; margin-bottom:0.5rem; font-size:0.9rem; font-weight: 600;">Type d'activité</label>
                    <select name="activity_type">
                        ${optionsHtml}
                        <option value="Autre">Autre</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label style="display:block; margin-bottom:0.5rem; font-size:0.9rem; font-weight: 600;">Durée (minutes)</label>
                    <input type="number" name="duration_minutes" placeholder="Ex: 45" required>
                </div>
                
                <div class="form-group">
                    <label style="display:block; margin-bottom:0.5rem; font-size:0.9rem; font-weight: 600;">Date</label>
                    <input type="date" name="date" value="<?= date('Y-m-d') ?>" required>
                </div>
                
                <div class="form-group">
                    <label style="display:block; margin-bottom:0.5rem; font-size:0.9rem; font-weight: 600;">Notes (optionnel)</label>
                    <textarea name="notes" rows="3" placeholder="Détails..."></textarea>
                </div>
                
                <button type="submit" class="btn" style="width: 100%; margin-top: 1rem;">
                    <i class="fas fa-check"></i> Enregistrer l'activité
                </button>
            </form>
        `;

        ModalManager.create('<i class="fas fa-balance-scale"></i> Tracker une Activité', content);

        document.getElementById('trackActivityForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            const data = {
                activity_type: formData.get('activity_type'),
                duration_minutes: parseInt(formData.get('duration_minutes')),
                date: formData.get('date'),
                notes: formData.get('notes')
            };

            try {
                const response = await fetch('api/time_tracking.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                if (result.success) {
                    ToastManager.show(`Activité enregistrée : ${data.duration_minutes}min de ${data.activity_type}`, 'success');
                    ModalManager.close();
                    setTimeout(() => window.location.reload(), 500);
                } else {
                    ToastManager.show('Erreur lors de l\'enregistrement', 'error');
                }
            } catch (error) {
                ToastManager.show('Erreur de connexion', 'error');
                console.error(error);
            }
        });
    });

    // Chargement du widget planning
    <?php if (in_array('planning', $activeWidgets)): ?>
        async function loadDashboardPlanning() {
            const days = {
                'Monday': 'lundi', 'Tuesday': 'mardi', 'Wednesday': 'mercredi',
                'Thursday': 'jeudi', 'Friday': 'vendredi', 'Saturday': 'samedi', 'Sunday': 'dimanche'
            };
            const today = days[new Date().toLocaleDateString('en-US', { weekday: 'long' })];

            try {
                const response = await fetch(`api/schedule.php?day=${today}`);
                const data = await response.json();
                const container = document.getElementById('dashboard-planning-container');

                if (!data[today] || data[today].length === 0) {
                    container.innerHTML = '<p class="text-muted">Rien de prévu pour aujourd\'hui !</p>';
                    return;
                }

                // Trier par heure
                const slots = data[today].sort((a, b) => a.start_time.localeCompare(b.start_time));

                let html = '<div style="display: flex; flex-direction: column; gap: 0.5rem;">';

                // Afficher les 3 prochains créneaux ou cours
                const now = new Date();
                const currentTime = now.getHours() + ':' + now.getMinutes(); // Format simpliste

                slots.slice(0, 4).forEach(slot => {
                    html += `
                    <div style="display: flex; align-items: center; gap: 1rem; padding: 0.75rem; background: rgba(255,255,255,0.05); border-radius: 8px; border-left: 3px solid ${slot.color}">
                        <div style="font-weight: 600; font-size: 0.8rem; color: var(--text-muted); width: 80px;">
                            ${slot.start_time.slice(0, 5)} - ${slot.end_time.slice(0, 5)}
                        </div>
                        <div style="font-weight: 600; flex: 1;">${slot.activity_title}</div>
                        <div style="font-size: 0.75rem; padding: 2px 6px; background: rgba(255,255,255,0.1); border-radius: 4px;">${slot.activity_type}</div>
                    </div>
                `;
                });

                html += '</div>';
                container.innerHTML = html;

            } catch (e) {
                console.error(e);
                document.getElementById('dashboard-planning-container').innerHTML = '<p class="text-muted text-error">Erreur de chargement</p>';
            }
        }
        loadDashboardPlanning();
    <?php endif; ?>
</script>