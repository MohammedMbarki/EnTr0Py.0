<?php
// Focus Hub - Pomodoro Timer with Spotify Integration
$user_id = $_SESSION['user_id'];

// Handle Pomodoro completion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_session'])) {
    $task_id = !empty($_POST['task_id']) ? $_POST['task_id'] : null;
    $task_name = trim($_POST['task_name']);
    $duration = intval($_POST['duration']);
    $completed = isset($_POST['completed']) ? 1 : 0;

    $stmt = $pdo->prepare("INSERT INTO pomodoro_sessions (user_id, task_id, task_name, duration, completed) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $task_id, $task_name, $duration, $completed]);

    header("Location: index.php?page=focus&success=session_saved");
    exit;
}

// Fetch user's active tasks for selection
$stmt = $pdo->prepare("SELECT id, title FROM tasks WHERE deleted_at IS NULL AND status = 'pending' ORDER BY priority DESC, created_at DESC LIMIT 10");
$stmt->execute();
$activeTasks = $stmt->fetchAll();

// Fetch today's sessions
$today = date('Y-m-d');
$stmt = $pdo->prepare("SELECT * FROM pomodoro_sessions WHERE user_id = ? AND DATE(started_at) = ? ORDER BY started_at DESC");
$stmt->execute([$user_id, $today]);
$todaySessions = $stmt->fetchAll();

// Calculate stats
$totalMinutesToday = array_sum(array_column($todaySessions, 'duration'));
$completedToday = count(array_filter($todaySessions, fn($s) => $s['completed']));
?>

<style>
    .focus-container {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2rem;
        margin-top: 2rem;
    }

    .timer-section {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 2rem;
    }

    .timer-circle-container {
        position: relative;
        width: 300px;
        height: 300px;
    }

    .timer-circle {
        transform: rotate(-90deg);
    }

    .timer-circle-bg {
        fill: none;
        stroke: rgba(255, 255, 255, 0.1);
        stroke-width: 10;
    }

    .timer-circle-progress {
        fill: none;
        stroke: var(--primary-color);
        stroke-width: 10;
        stroke-linecap: round;
        transition: stroke-dashoffset 1s linear;
    }

    .timer-display {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 4rem;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
    }

    .timer-controls {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        justify-content: center;
    }

    .timer-presets {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 1rem;
    }

    .preset-btn {
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid var(--glass-border);
        color: var(--text-color);
        cursor: pointer;
        transition: all 0.3s;
    }

    .preset-btn:hover,
    .preset-btn.active {
        background: var(--primary-color);
        border-color: var(--primary-color);
    }

    .spotify-widget {
        width: 100%;
        height: 380px;
        border-radius: 1rem;
        border: var(--glass-border);
    }

    .zen-mode {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: var(--bg-color);
        z-index: 10000;
        display: none;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 2rem;
    }

    .zen-mode.active {
        display: flex;
    }

    .zen-task-name {
        font-size: 2rem;
        margin-bottom: 2rem;
        text-align: center;
        max-width: 600px;
    }

    @media (max-width: 968px) {
        .focus-container {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="header-section mb-4 flex-between">
    <div>
        <h1><i class="fas fa-brain"></i> Focus Hub</h1>
        <p class="text-muted">Booster ta productivité avec la technique Pomodoro</p>
    </div>
    <div style="display: flex; gap: 1rem; align-items: center;">
        <div style="text-align: right;">
            <div style="font-size: 1.5rem; font-weight: 700;"><?= $totalMinutesToday ?> min</div>
            <small class="text-muted">Aujourd'hui</small>
        </div>
        <div style="text-align: right;">
            <div style="font-size: 1.5rem; font-weight: 700; color: var(--primary-color);"><?= $completedToday ?> 🍅
            </div>
            <small class="text-muted">Pomodoros</small>
        </div>
    </div>
</div>

<div class="focus-container">
    <!-- Timer Section -->
    <div class="card">
        <div class="timer-section">
            <div>
                <h3 style="text-align: center; margin-bottom: 1rem;">Pomodoro Timer</h3>

                <!-- Presets -->
                <div class="timer-presets">
                    <button class="preset-btn active" onclick="setTimer(25)">25 min</button>
                    <button class="preset-btn" onclick="setTimer(15)">15 min</button>
                    <button class="preset-btn" onclick="setTimer(5)">5 min pause</button>
                    <button class="preset-btn" onclick="setTimer(15)">15 min pause</button>
                </div>

                <!-- Task Selection -->
                <select id="taskSelect" style="width: 100%; margin-bottom: 1rem;">
                    <option value="">Sélectionner une tâche (optionnel)</option>
                    <?php foreach ($activeTasks as $task): ?>
                        <option value="<?= $task['id'] ?>"><?= htmlspecialchars($task['title']) ?></option>
                    <?php endforeach; ?>
                </select>

                <input type="text" id="customTaskName" placeholder="Ou entre un nom personnalisé..."
                    style="width: 100%;">
            </div>

            <!-- Circle Timer -->
            <div class="timer-circle-container">
                <svg class="timer-circle" width="300" height="300">
                    <circle class="timer-circle-bg" cx="150" cy="150" r="140"></circle>
                    <circle class="timer-circle-progress" id="timerProgress" cx="150" cy="150" r="140"
                        stroke-dasharray="879.6" stroke-dashoffset="0"></circle>
                </svg>
                <div class="timer-display" id="timerDisplay">25:00</div>
            </div>

            <!-- Controls -->
            <div class="timer-controls">
                <button id="startBtn" class="btn" onclick="startTimer()">
                    <i class="fas fa-play"></i> Démarrer
                </button>
                <button id="pauseBtn" class="btn" onclick="pauseTimer()"
                    style="display: none; background: rgba(251, 191, 36, 0.2); border: 1px solid #fbbf24; color: #fbbf24;">
                    <i class="fas fa-pause"></i> Pause
                </button>
                <button id="resetBtn" class="btn" onclick="resetTimer()"
                    style="background: transparent; border: 1px solid var(--glass-border);">
                    <i class="fas fa-redo"></i> Réinitialiser
                </button>
                <button id="zenBtn" class="btn" onclick="toggleZenMode()"
                    style="background: rgba(168, 85, 247, 0.2); border: 1px solid #a855f7; color: #a855f7;">
                    <i class="fas fa-eye-slash"></i> Mode Zen
                </button>
            </div>
        </div>
    </div>

    <!-- Right Column -->
    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
        <!-- Spotify Widget -->
        <div class="card">
            <h3 style="margin-bottom: 1rem;"><i class="fab fa-spotify"></i> Musique Focus</h3>
            <iframe class="spotify-widget"
                src="https://open.spotify.com/embed/playlist/37i9dQZF1DWZeKCadgRdKQ?utm_source=generator&theme=0"
                allowfullscreen="" allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture"
                loading="lazy">
            </iframe>
            <p class="text-muted" style="margin-top: 0.5rem; font-size: 0.85rem;">
                💡 Change la playlist en cliquant sur "..." dans le player
            </p>
        </div>

        <!-- Today's Sessions -->
        <div class="card">
            <h3 style="margin-bottom: 1rem;">Sessions d'aujourd'hui</h3>
            <?php if (empty($todaySessions)): ?>
                <p class="text-muted" style="text-align: center; padding: 1rem;">Aucune session pour le moment</p>
            <?php else: ?>
                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    <?php foreach ($todaySessions as $session): ?>
                        <div
                            style="display: flex; justify-content: space-between; align-items: center; padding: 0.5rem; background: rgba(255,255,255,0.03); border-radius: 0.5rem;">
                            <div>
                                <div style="font-weight: 600;"><?= htmlspecialchars($session['task_name'] ?: 'Session libre') ?>
                                </div>
                                <small class="text-muted"><?= date('H:i', strtotime($session['started_at'])) ?></small>
                            </div>
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <span class="status-badge status-<?= $session['completed'] ? 'completed' : 'pending' ?>">
                                    <?= $session['duration'] ?> min
                                </span>
                                <?= $session['completed'] ? '✅' : '⏸️' ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Zen Mode Overlay -->
<div id="zenMode" class="zen-mode">
    <div class="zen-task-name" id="zenTaskName">Session Focus</div>
    <div class="timer-circle-container">
        <svg class="timer-circle" width="300" height="300">
            <circle class="timer-circle-bg" cx="150" cy="150" r="140"></circle>
            <circle class="timer-circle-progress" id="zenTimerProgress" cx="150" cy="150" r="140"
                stroke-dasharray="879.6" stroke-dashoffset="0"></circle>
        </svg>
        <div class="timer-display" id="zenTimerDisplay">25:00</div>
    </div>
    <button class="btn" onclick="toggleZenMode()" style="margin-top: 2rem;">
        <i class="fas fa-times"></i> Quitter le mode Zen
    </button>
</div>

<script>
    let timerInterval = null;
    let remainingSeconds = 25 * 60;
    let totalSeconds = 25 * 60;
    let isRunning = false;
    const circumference = 2 * Math.PI * 140;

    function setTimer(minutes) {
        if (isRunning) {
            if (!confirm('Arrêter la session en cours ?')) return;
            pauseTimer();
        }

        totalSeconds = minutes * 60;
        remainingSeconds = totalSeconds;
        updateDisplay();
        updateProgress();

        // Update preset buttons
        document.querySelectorAll('.preset-btn').forEach(btn => btn.classList.remove('active'));
        event.target.classList.add('active');
    }

    function updateDisplay() {
        const minutes = Math.floor(remainingSeconds / 60);
        const seconds = remainingSeconds % 60;
        const display = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;

        document.getElementById('timerDisplay').textContent = display;
        document.getElementById('zenTimerDisplay').textContent = display;
        document.title = `${display} - Focus Hub`;
    }

    function updateProgress() {
        const progress = (remainingSeconds / totalSeconds);
        const offset = circumference * (1 - progress);

        document.getElementById('timerProgress').style.strokeDashoffset = offset;
        document.getElementById('zenTimerProgress').style.strokeDashoffset = offset;
    }

    function startTimer() {
        if (isRunning) return;

        isRunning = true;
        document.getElementById('startBtn').style.display = 'none';
        document.getElementById('pauseBtn').style.display = 'inline-block';

        timerInterval = setInterval(() => {
            if (remainingSeconds > 0) {
                remainingSeconds--;
                updateDisplay();
                updateProgress();
            } else {
                completeSession();
            }
        }, 1000);
    }

    function pauseTimer() {
        isRunning = false;
        clearInterval(timerInterval);
        document.getElementById('startBtn').style.display = 'inline-block';
        document.getElementById('pauseBtn').style.display = 'none';
    }

    function resetTimer() {
        pauseTimer();
        remainingSeconds = totalSeconds;
        updateDisplay();
        updateProgress();
    }

    function toggleZenMode() {
        document.getElementById('zenMode').classList.toggle('active');

        const taskName = document.getElementById('customTaskName').value ||
            document.getElementById('taskSelect').selectedOptions[0]?.text ||
            'Session Focus';
        document.getElementById('zenTaskName').textContent = taskName;
    }

    async function completeSession() {
        pauseTimer();

        // Play notification sound
        const audio = new Audio('data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmwhBTGH0fPTgjMGHm7A7+OZUQ0PVqzn77BfHAU0j9n0yH0pBSh+zPLaizsIGGS66+mjUhENTKXh8bllHAY6jtr0xnkqBSh9y/HajDcJFWW56+SlURAOTqXh8bZjHQU2k9r0yHwrBSh7yvDapUAKElux1/CzZBwFOJDZ9cZlHAU6ktj1xGccBzuP2PTGZRwFO5HZ88VoGgY9kNN1xGccBT2P1vXEZx0FO5DZ9MVnHAU8kNn0xGgdBTuQ2fXEaBsFPY/XdcNnHQU7kNr1xGccBT2P2PXEaB0FO4/Z9MVmHAY8kNr1xGccBTyP2PTGaB0GO5DY9MRpGwU9kNr1xGccBT2Q2PXEaB0FPI/Y9MVnHQU7kNn0xGgcBjyP2PTFaB0GOo/Z9MRpGwY9kNr0xGccBT2Q2fTEaB0FO5DY9cRpHAU7j9j1xWccBjuP2PXFaB0FO5DZ9MVnHAU8j9r0xWgcBjuP2fXEaB0FO5DY9MVpHAY7j9n1xGkcBTuQ2PXEaB0FO5DZ9MVoHAU8kNr0xWgdBjqQ2fTFaR0FOpDa9cRnHAY7kNr1xGccBjuP2PTGaB0FO47Z9MVnHQU8j9n0x2YdBzuP2fTHah0FO4/Y9cdpHQc7j9n0x2odBTuP2fTHaR0HOo/Z9MdqHQU7j9n0x2kdBzuP2PTHaR0FO5DY9MdpHQU7kNj0x2odBTuQ2fXHaR0FO5DY9MdqHQU7j9n0x2kdBzuP2fTHaR0FO5DY9MdpHQU7kNn0x2odBTuQ2PTGaR0FOpDZ9MdqHQU6kNn0x2odBTqQ2fTHaR0FOpDZ9MdqHQU6kNn0x2kdBTqP2fTHaR0FOpDZ9MdqHQU6kNn0x2odBTqQ2fTHaR0FOpDZ9MdqHQU6kNn0x2kdBTqP2fTHaR0FOpDZ9MdqHQU6kNn0x2odBTqQ2fTHaR0FOpDZ9MdqHQU6kNn0x2kdBTqQ2fTHaB0FOpDZ9MdqHQU6kNn0x2odBTqQ2fTHaR0FOpDZ9MdqHQU6kNn0x2kdBTqQ2fTHaR0FOpDZ9MdqHQU6kNn0x2odBTqQ2fTHaR0FOpDZ9MdqHQU6kNn0x2kdBTqQ2fTHaR0FOpDZ9MdqHQU6kNn0x2odBTqQ2fTHaR0FOpDZ9MdqHQU=');
        audio.play();

        ToastManager.show('🎉 Pomodoro terminé ! Bravo !', 'success', 5000);

        // Save session
        const taskId = document.getElementById('taskSelect').value;
        const taskName = document.getElementById('customTaskName').value ||
            document.getElementById('taskSelect').selectedOptions[0]?.text ||
            'Session libre';

        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
        <input type="hidden" name="save_session" value="1">
        <input type="hidden" name="task_id" value="${taskId}">
        <input type="hidden" name="task_name" value="${taskName}">
        <input type="hidden" name="duration" value="${totalSeconds / 60}">
        <input type="hidden" name="completed" value="1">
    `;
        document.body.appendChild(form);
        form.submit();
    }

    // Initialize
    updateDisplay();
    updateProgress();
</script>