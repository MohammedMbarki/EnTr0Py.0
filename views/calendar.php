<?php
// Récupérer les domaines de vie pour les catégories
$areasStmt = $pdo->prepare("SELECT * FROM life_areas WHERE user_id = ?");
$areasStmt->execute([$_SESSION['user_id']]);
$lifeAreas = $areasStmt->fetchAll(PDO::FETCH_ASSOC);

// Assurer qu'on a toujours un tableau
if (empty($lifeAreas)) {
    $lifeAreas = [];
}
?>

<div class="calendar-page" style="padding: 2rem; max-width: 1600px; margin: 0 auto;">
    <!-- Header amélioré -->
    <div
        style="background: linear-gradient(135deg, rgba(124, 58, 237, 0.2), rgba(236, 72, 153, 0.1)); border-radius: 24px; padding: 2rem; margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.75rem;">
                <i class="fas fa-calendar-alt"
                    style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"></i>
                Calendrier Interactif
            </h1>
            <p style="color: var(--text-muted); font-size: 1.1rem;">Organise tes événements et rendez-vous</p>
        </div>

        <button onclick="openQuickAddEvent()" class="btn"
            style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); font-size: 1.1rem; padding: 1rem 2rem; box-shadow: 0 4px 15px rgba(124, 58, 237, 0.4);">
            <i class="fas fa-plus"></i> Nouvel Événement
        </button>
    </div>

    <!-- Vue Calendrier -->
    <div class="card" style="padding: 2rem; background: rgba(31, 41, 55, 0.8); backdrop-filter: blur(20px);">
        <!-- Actions rapides -->
        <div
            style="display: flex; gap: 1rem; margin-bottom: 1.5rem; flex-wrap: wrap; align-items: center; justify-content: space-between;">
            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                <button onclick="calendar.today()" class="btn-secondary"
                    style="padding: 0.5rem 1rem; background: rgba(124, 58, 237, 0.2); border: 1px solid var(--primary-color); border-radius: 8px; color: var(--text-color); cursor: pointer; transition: all 0.2s;">
                    <i class="fas fa-calendar-day"></i> Aujourd'hui
                </button>
                <button onclick="calendar.prev()" class="btn-secondary"
                    style="padding: 0.5rem 1rem; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 8px; color: var(--text-color); cursor: pointer;">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button onclick="calendar.next()" class="btn-secondary"
                    style="padding: 0.5rem 1rem; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 8px; color: var(--text-color); cursor: pointer;">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>

            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                <button onclick="calendar.changeView('dayGridMonth')" class="view-btn active" data-view="month"
                    style="padding: 0.5rem 1rem; background: rgba(124, 58, 237, 0.3); border: 1px solid var(--primary-color); border-radius: 8px; color: var(--text-color); cursor: pointer;">
                    <i class="fas fa-calendar"></i> Mois
                </button>
                <button onclick="calendar.changeView('timeGridWeek')" class="view-btn" data-view="week"
                    style="padding: 0.5rem 1rem; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 8px; color: var(--text-color); cursor: pointer;">
                    <i class="fas fa-calendar-week"></i> Semaine
                </button>
                <button onclick="calendar.changeView('timeGridDay')" class="view-btn" data-view="day"
                    style="padding: 0.5rem 1rem; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 8px; color: var(--text-color); cursor: pointer;">
                    <i class="fas fa-calendar-day"></i> Jour
                </button>
            </div>
        </div>

        <!-- Le calendrier -->
        <div id="calendar"
            style="background: rgba(0, 0, 0, 0.2); border-radius: 16px; padding: 1.5rem; min-height: 600px;"></div>

        <!-- Légende des catégories -->
        <?php if (!empty($lifeAreas)): ?>
            <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid rgba(255, 255, 255, 0.1);">
                <div style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: center;">
                    <span style="color: var(--text-muted); font-weight: 600; font-size: 0.875rem;">CATÉGORIES:</span>
                    <?php foreach ($lifeAreas as $area): ?>
                        <div
                            style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; background: rgba(255, 255, 255, 0.05); border-radius: 8px; border-left: 3px solid <?= $area['color'] ?>;">
                            <i class="fas <?= $area['icon'] ?>" style="color: <?= $area['color'] ?>;"></i>
                            <span style="font-size: 0.875rem;"><?= htmlspecialchars($area['name']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal ajout rapide -->
<div id="quickAddModal" class="modal-overlay">
    <div class="modal-container"
        style="max-width: 500px; background: var(--card-bg); backdrop-filter: blur(20px); border: var(--glass-border); border-radius: 20px; padding: 2rem;">
        <div class="modal-header"
            style="margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="font-size: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                <i class="fas fa-plus-circle" style="color: var(--primary-color);"></i>
                Nouvel Événement
            </h3>
            <button onclick="closeQuickAddEvent()"
                style="background: none; border: none; color: var(--text-muted); font-size: 1.5rem; cursor: pointer; transition: color 0.2s;">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form id="quickAddForm" onsubmit="saveQuickEvent(event)"
            style="display: flex; flex-direction: column; gap: 1rem;">
            <div>
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--text-secondary);">
                    <i class="fas fa-heading"></i> Titre *
                </label>
                <input type="text" id="eventTitle" required placeholder="Ex: Réunion d'équipe"
                    style="width: 100%; padding: 0.875rem 1rem; background: rgba(0, 0, 0, 0.3); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 10px; color: var(--text-color); font-size: 1rem;">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div>
                    <label
                        style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--text-secondary);">
                        <i class="fas fa-calendar"></i> Date *
                    </label>
                    <input type="date" id="eventDate" required
                        style="width: 100%; padding: 0.875rem 1rem; background: rgba(0, 0, 0, 0.3); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 10px; color: var(--text-color);">
                </div>
                <div>
                    <label
                        style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--text-secondary);">
                        <i class="fas fa-clock"></i> Heure
                    </label>
                    <input type="time" id="eventTime"
                        style="width: 100%; padding: 0.875rem 1rem; background: rgba(0, 0, 0, 0.3); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 10px; color: var(--text-color);">
                </div>
            </div>

            <?php if (!empty($lifeAreas)): ?>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--text-secondary);">
                        <i class="fas fa-tag"></i> Catégorie
                    </label>
                    <select id="eventCategory"
                        style="width: 100%; padding: 0.875rem 1rem; background: rgba(0, 0, 0, 0.3); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 10px; color: var(--text-color);">
                        <option value="">-- Choisir --</option>
                        <?php foreach ($lifeAreas as $area): ?>
                            <option value="<?= htmlspecialchars($area['name']) ?>"><?= htmlspecialchars($area['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>

            <div>
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--text-secondary);">
                    <i class="fas fa-align-left"></i> Description
                </label>
                <textarea id="eventDescription" rows="3" placeholder="Détails optionnels..."
                    style="width: 100%; padding: 0.875rem 1rem; background: rgba(0, 0, 0, 0.3); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 10px; color: var(--text-color); resize: vertical;"></textarea>
            </div>

            <div style="display: flex; gap: 0.75rem; margin-top: 1rem;">
                <button type="button" onclick="closeQuickAddEvent()"
                    style="flex: 1; padding: 0.875rem; background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 10px; color: var(--text-color); cursor: pointer; font-weight: 600; transition: all 0.2s;">
                    Annuler
                </button>
                <button type="submit"
                    style="flex: 1; padding: 0.875rem; background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); border: none; border-radius: 10px; color: black; cursor: pointer; font-weight: 700; transition: all 0.2s; box-shadow: 0 4px 12px rgba(124, 58, 237, 0.3);">
                    <i class="fas fa-save"></i> Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>

<!-- FullCalendar CSS & JS -->
<link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css' rel='stylesheet' />
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
<script src='https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.10/locales/fr.global.min.js'></script>

<style>
    /* Style FullCalendar personnalisé */
    #calendar {
        --fc-border-color: rgba(255, 255, 255, 0.1);
        --fc-button-bg-color: #7C3AED;
        --fc-button-border-color: #7C3AED;
        --fc-button-hover-bg-color: #6D28D9;
        --fc-button-active-bg-color: #5B21B6;
        --fc-today-bg-color: rgba(124, 58, 237, 0.15);
    }

    .fc {
        color: var(--text-color) !important;
    }

    .fc .fc-toolbar-title {
        font-size: 1.75rem !important;
        font-weight: 700 !important;
        background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .fc .fc-button {
        background: linear-gradient(135deg, var(--primary-color), var(--accent-color)) !important;
        border: none !important;
        padding: 0.5rem 1rem !important;
        border-radius: 8px !important;
        font-weight: 600 !important;
        box-shadow: 0 2px 8px rgba(124, 58, 237, 0.3) !important;
        transition: all 0.2s !important;
    }

    .fc .fc-button:hover {
        transform: translateY(-2px) !important;
        box-shadow: 0 4px 12px rgba(124, 58, 237, 0.5) !important;
    }

    .fc .fc-daygrid-day {
        transition: background 0.2s;
    }

    .fc .fc-daygrid-day:hover {
        background: rgba(124, 58, 237, 0.1) !important;
    }

    .fc-event {
        border-radius: 6px !important;
        padding: 4px 8px !important;
        font-weight: 600 !important;
        border-left: 3px solid !important;
        transition: all 0.2s !important;
        cursor: pointer !important;
    }

    .fc-event:hover {
        transform: scale(1.05) !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3) !important;
    }

    .view-btn:hover {
        background: rgba(124, 58, 237, 0.2) !important;
        transform: translateY(-2px);
    }

    .view-btn.active {
        background: rgba(124, 58, 237, 0.3) !important;
        border-color: var(--primary-color) !important;
    }
</style>

<script>
    const lifeAreas = <?= json_encode($lifeAreas) ?>;
    let calendar;

    document.addEventListener('DOMContentLoaded', function () {
        const calendarEl = document.getElementById('calendar');

        calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            locale: 'fr',
            headerToolbar: false, // On utilise nos propres boutons
            editable: true,
            selectable: true,
            selectMirror: true,
            dayMaxEvents: true,
            weekends: true,
            height: 'auto',

            // Charger les événements
            events: function (info, successCallback, failureCallback) {
                fetch('api/events.php')
                    .then(r => r.json())
                    .then(events => {
                        // Ajouter couleurs selon catégorie
                        events = events.map(event => {
                            const area = lifeAreas.find(a => a.name === event.category);
                            if (area) {
                                event.backgroundColor = area.color;
                                event.borderColor = area.color;
                            }
                            return event;
                        });
                        successCallback(events);
                    })
                    .catch(err => {
                        console.error('Erreur chargement événements:', err);
                        ToastManager.show('❌ Erreur lors du chargement', 'error');
                        failureCallback(err);
                    });
            },

            // Double-clic pour ajouter
            select: function (info) {
                document.getElementById('eventDate').value = info.startStr;
                openQuickAddEvent();
            },

            // Clic sur événement pour voir détails
            eventClick: function (info) {
                const event = info.event;
                const deleteConfirm = confirm(`Supprimer "${event.title}" ?\n\nDate: ${event.start.toLocaleDateString('fr-FR')}`);

                if (deleteConfirm) {
                    fetch('api/events.php', {
                        method: 'DELETE',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ id: event.id })
                    })
                        .then(r => r.json())
                        .then(data => {
                            if (data.success) {
                                event.remove();
                                ToastManager.show('✅ Événement supprimé', 'success');
                            }
                        })
                        .catch(err => {
                            ToastManager.show('❌ Erreur lors de la suppression', 'error');
                        });
                }
            },

            // Drag & drop
            eventDrop: function (info) {
                updateEventDates(info.event);
            },

            eventResize: function (info) {
                updateEventDates(info.event);
            }
        });

        calendar.render();
    });

    function updateEventDates(event) {
        fetch('api/events.php', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                id: event.id,
                start: event.start.toISOString(),
                end: event.end ? event.end.toISOString() : null
            })
        })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    ToastManager.show('✅ Événement déplacé', 'success');
                }
            })
            .catch(err => {
                ToastManager.show('❌ Erreur lors du déplacement', 'error');
                event.revert();
            });
    }

    function openQuickAddEvent() {
        document.getElementById('quickAddModal').classList.add('active');
        document.getElementById('eventDate').valueAsDate = new Date();
    }

    function closeQuickAddEvent() {
        document.getElementById('quickAddModal').classList.remove('active');
        document.getElementById('quickAddForm').reset();
    }

    function saveQuickEvent(e) {
        e.preventDefault();

        const title = document.getElementById('eventTitle').value;
        const date = document.getElementById('eventDate').value;
        const time = document.getElementById('eventTime').value;
        const category = document.getElementById('eventCategory')?.value;
        const description = document.getElementById('eventDescription').value;

        const start = time ? `${date}T${time}` : date;

        LoadingManager.show();

        fetch('api/events.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                title: title,
                start: start,
                category: category,
                description: description
            })
        })
            .then(r => r.json())
            .then(data => {
                LoadingManager.hide();
                if (data.success) {
                    calendar.refetchEvents();
                    closeQuickAddEvent();
                    ToastManager.show('✅ Événement ajouté !', 'success');
                } else {
                    ToastManager.show('❌ ' + (data.error || 'Erreur'), 'error');
                }
            })
            .catch(err => {
                LoadingManager.hide();
                console.error(err);
                ToastManager.show('❌ Erreur serveur', 'error');
            });
    }

    // Raccourcis clavier
    document.addEventListener('keydown', (e) => {
        if (e.key === 'n' && !e.ctrlKey && !e.metaKey) {
            const activeElement = document.activeElement;
            if (activeElement.tagName !== 'INPUT' && activeElement.tagName !== 'TEXTAREA') {
                openQuickAddEvent();
            }
        }
    });
</script>