<div class="content-wrapper">
    <?php
    // Charger les Life Areas pour les couleurs dynamiques
    $areasStmt = $pdo->prepare("SELECT * FROM life_areas WHERE user_id = ?");
    $areasStmt->execute([$_SESSION['user_id']]);
    $lifeAreas = $areasStmt->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <div style="margin-bottom: 2rem;">
        <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.75rem;">
            <i class="fas fa-calendar-week" style="color: var(--primary-color);"></i>
            Planning Hebdomadaire
        </h1>
        <p style="color: var(--text-muted);">Ton emploi du temps de la semaine</p>
    </div>

    <!-- Grille Planning -->
    <div class="card" style="overflow-x: auto; padding: 0;">
        <div id="scheduleGrid" class="schedule-grid">
            <!-- Le contenu sera généré dynamiquement -->
            <div class="schedule-loading" style="text-align: center; padding: 3rem; color: var(--text-muted);">
                <i class="fas fa-spinner fa-spin" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                <p>Chargement du planning...</p>
            </div>
        </div>
    </div>
</div>

<style>
    /* Grille Planning - Responsive */
    .schedule-grid {
        display: grid;
        grid-template-columns: 80px repeat(7, 1fr);
        gap: 1px;
        background: #222;
        min-width: 800px;
        /* Reduced from 1200px */
    }

    @media (max-width: 968px) {
        .schedule-grid {
            grid-template-columns: 70px repeat(7, minmax(100px, 1fr));
            min-width: 700px;
        }
    }

    @media (max-width: 640px) {
        .schedule-grid {
            grid-template-columns: 60px repeat(7, minmax(90px, 1fr));
            min-width: 600px;
            font-size: 0.75rem;
        }
    }

    .schedule-header {
        background: #1a1a1a;
        padding: 0.75rem 0.5rem;
        text-align: center;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
        color: var(--primary-light);
        border-bottom: 2px solid var(--primary-color);
    }

    @media (max-width: 640px) {
        .schedule-header {
            font-size: 0.65rem;
            padding: 0.5rem 0.25rem;
        }
    }

    .schedule-time {
        background: #0f0f0f;
        padding: 0.75rem 0.5rem;
        text-align: center;
        font-size: 0.7rem;
        color: var(--text-muted);
        font-weight: 600;
    }

    @media (max-width: 640px) {
        .schedule-time {
            font-size: 0.625rem;
            padding: 0.5rem 0.25rem;
        }
    }

    .schedule-cell {
        background: #0a0a0a;
        padding: 0;
        min-height: 60px;
        position: relative;
    }

    .schedule-activity {
        padding: 0.75rem;
        height: 100%;
        border-left: 3px solid;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .schedule-activity:hover {
        background: rgba(255, 255, 255, 0.05);
        transform: translateX(2px);
    }

    .activity-title {
        font-size: 0.8125rem;
        font-weight: 600;
        line-height: 1.3;
    }

    .activity-time {
        font-size: 0.6875rem;
        color: var(--text-muted);
    }

    .activity-type {
        font-size: 0.6875rem;
        padding: 0.125rem 0.375rem;
        border-radius: 4px;
        background: rgba(255, 255, 255, 0.1);
        display: inline-block;
        width: fit-content;
    }

    /* Responsive */
    @media (max-width: 968px) {
        .card {
            overflow-x: scroll;
            -webkit-overflow-scrolling: touch;
        }

        .schedule-header,
        .schedule-time {
            font-size: 0.75rem;
            padding: 0.5rem;
        }

        .schedule-activity {
            padding: 0.5rem;
        }
    }
</style>

<script>
    // Charger et afficher le planning
    async function loadSchedule() {
        try {
            const response = await fetch('api/schedule.php');
            const scheduleData = await response.json();

            displaySchedule(scheduleData);
        } catch (error) {
            console.error('Erreur lors du chargement:', error);
            document.getElementById('scheduleGrid').innerHTML = `
            <div style="text-align: center; padding: 3rem; color: var(--error-color);">
                <i class="fas fa-exclamation-triangle" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                <p>Erreur lors du chargement du planning</p>
            </div>
        `;
        }
    }

    function displaySchedule(data) {
        const grid = document.getElementById('scheduleGrid');
        const days = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche'];
        const dayLabels = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];

        // Map des couleurs dynamiques
        const lifeAreas = <?= json_encode($lifeAreas) ?>;
        const colorMap = {};
        if (lifeAreas) {
            lifeAreas.forEach(area => {
                colorMap[area.name] = area.color;
            });
        }

        // Trouver toutes les heures uniques
        const times = new Set();
        const daysHeader = ['', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];
        const hours = ['08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00', '19:00'];

        let html = '';

        // Headers
        daysHeader.forEach(day => {
            html += `<div class="schedule-header">${day}</div>`;
        });

        // Grid cells
        hours.forEach(hour => {
            html += `<div class="schedule-time">${hour}</div>`;

            days.forEach(day => {
                const activity = data[day] && data[day][hour] ? data[day][hour] : null;

                if (activity) {
                    html += `
                        <div class="schedule-cell">
                            <div class="schedule-activity" style="border-left-color: var(--primary-color); background: rgba(124, 58, 237, 0.2);">
                                <div style="font-weight: 600; font-size: 0.9rem;">${activity}</div>
                            </div>
                        </div>
                    `;
                } else {
                    html += `<div class="schedule-cell"></div>`;
                }
            });
        });

        grid.innerHTML = html;
    }

    function renderSchedule(data) {
        const grid = document.getElementById('scheduleGrid');
        const days = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche'];
        const dayLabels = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];
        const hours = ['08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00', '19:00'];

        let html = '';

        // Headers - First column empty, then days
        html += '<div class="schedule-header"></div>';
        dayLabels.forEach(day => {
            html += `<div class="schedule-header">${day}</div>`;
        });

        // For each hour, create a row
        hours.forEach(hour => {
            // Time column
            html += `<div class="schedule-time">${hour}</div>`;

            // For each day, create a cell
            days.forEach(day => {
                const activity = data[day] && data[day][hour] ? data[day][hour] : null;

                if (activity) {
                    html += `
                        <div class="schedule-cell">
                            <div class="schedule-activity" style="border-left-color: var(--primary-color); background: rgba(124, 58, 237, 0.2);">
                                <div class="activity-title">${activity}</div>
                            </div>
                        </div>
                    `;
                } else {
                    html += `<div class="schedule-cell"></div>`;
                }
            });
        });

        grid.innerHTML = html;
    }

    // Load planning from database with timeout
    const loadTimeout = setTimeout(() => {
        document.getElementById('scheduleGrid').innerHTML = `
            <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; color: var(--text-muted);">
                <i class="fas fa-calendar-times" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                <p style="font-size: 1.2rem; margin-bottom: 0.5rem;">Planning vide</p>
                <p style="font-size: 0.9rem;">Configure ton emploi du temps dans <strong>Paramètres → Planning Hebdo</strong></p>
            </div>
        `;
    }, 1500);

    fetch('api/get_planning.php')
        .then(res => res.json())
        .then(data => {
            clearTimeout(loadTimeout);
            console.log('Planning data loaded:', data);
            if (data && Object.keys(data).length > 0) {
                renderSchedule(data);
            } else {
                // Planning vide
                document.getElementById('scheduleGrid').innerHTML = `
                    <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; color: var(--text-muted);">
                        <i class="fas fa-calendar-plus" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                        <p style="font-size: 1.2rem; margin-bottom: 0.5rem;">Ton planning est vide</p>
                        <p style="font-size: 0.9rem;">Va dans <strong>Paramètres → Planning Hebdo</strong> pour le configurer !</p>
                    </div>
                `;
            }
        })
        .catch(err => {
            clearTimeout(loadTimeout);
            console.error('Erreur chargement planning:', err);
            document.getElementById('scheduleGrid').innerHTML = `
                <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; color: var(--text-muted);">
                    <i class="fas fa-exclamation-triangle" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3; color: #EF4444;"></i>
                    <p>Erreur de chargement. Vérifie la connexion.</p>
                </div>
            `;
        });

    function showActivityDetails(id) {
        ToastManager.show('Détails de l\'activité (à venir)', 'info');
    }
</script>