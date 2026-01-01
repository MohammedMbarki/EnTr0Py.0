<!-- Advanced Appearance Settings Panel -->
<div id="appearancePanel" class="appearance-panel">
    <div class="panel-header">
        <h2><i class="fas fa-palette"></i> Paramètres d'Apparence</h2>
        <button onclick="toggleAppearancePanel()" class="btn-close">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <div class="panel-content">
        <!-- Theme Section -->
        <div class="settings-section">
            <h3><i class="fas fa-moon"></i> Thème de Couleur</h3>
            <div class="theme-grid">
                <div class="theme-card" onclick="applyTheme('light')" data-theme="light">
                    <div class="theme-preview light-preview">
                        <div class="preview-header"></div>
                        <div class="preview-content">
                            <div class="preview-sidebar"></div>
                            <div class="preview-main"></div>
                        </div>
                    </div>
                    <div class="theme-name">☀️ Clair</div>
                </div>

                <div class="theme-card active" onclick="applyTheme('dark')" data-theme="dark">
                    <div class="theme-preview dark-preview">
                        <div class="preview-header"></div>
                        <div class="preview-content">
                            <div class="preview-sidebar"></div>
                            <div class="preview-main"></div>
                        </div>
                    </div>
                    <div class="theme-name">🌙 Sombre</div>
                </div>

                <div class="theme-card" onclick="applyTheme('auto')" data-theme="auto">
                    <div class="theme-preview auto-preview">
                        <div class="preview-header"></div>
                        <div class="preview-content">
                            <div class="preview-sidebar"></div>
                            <div class="preview-main"></div>
                        </div>
                    </div>
                    <div class="theme-name">🌓 Auto</div>
                </div>
            </div>
        </div>

        <!-- Color Accent -->
        <div class="settings-section">
            <h3><i class="fas fa-droplet"></i> Couleur d'Accent</h3>
            <div class="color-picker-grid">
                <div class="color-option" style="--color: #0d6efd;" onclick="setAccentColor('#0d6efd', 'blue')"
                    data-color="blue">
                    <div class="color-circle"></div>
                    <span>Bleu</span>
                </div>
                <div class="color-option" style="--color: #6f42c1;" onclick="setAccentColor('#6f42c1', 'purple')"
                    data-color="purple">
                    <div class="color-circle"></div>
                    <span>Violet</span>
                </div>
                <div class="color-option" style="--color: #d63384;" onclick="setAccentColor('#d63384', 'pink')"
                    data-color="pink">
                    <div class="color-circle"></div>
                    <span>Rose</span>
                </div>
                <div class="color-option" style="--color: #198754;" onclick="setAccentColor('#198754', 'green')"
                    data-color="green">
                    <div class="color-circle"></div>
                    <span>Vert</span>
                </div>
                <div class="color-option" style="--color: #fd7e14;" onclick="setAccentColor('#fd7e14', 'orange')"
                    data-color="orange">
                    <div class="color-circle"></div>
                    <span>Orange</span>
                </div>
                <div class="color-option" style="--color: #dc3545;" onclick="setAccentColor('#dc3545', 'red')"
                    data-color="red">
                    <div class="color-circle"></div>
                    <span>Rouge</span>
                </div>
                <div class="color-option" style="--color: #20c997;" onclick="setAccentColor('#20c997', 'teal')"
                    data-color="teal">
                    <div class="color-circle"></div>
                    <span>Sarcelle</span>
                </div>
                <div class="color-option" style="--color: #e83e8c;" onclick="setAccentColor('#e83e8c', 'magenta')"
                    data-color="magenta">
                    <div class="color-circle"></div>
                    <span>Magenta</span>
                </div>
            </div>
        </div>

        <!-- Font Size -->
        <div class="settings-section">
            <h3><i class="fas fa-text-height"></i> Taille de Police</h3>
            <div class="slider-control">
                <div class="slider-labels">
                    <span>Petit</span>
                    <span id="fontSizeValue">14px</span>
                    <span>Grand</span>
                </div>
                <input type="range" id="fontSizeSlider" min="12" max="18" value="14" step="1"
                    oninput="setFontSize(this.value)">
                <div class="slider-marks">
                    <span>12</span>
                    <span>14</span>
                    <span>16</span>
                    <span>18</span>
                </div>
            </div>
        </div>

        <!-- Border Radius -->
        <div class="settings-section">
            <h3><i class="fas fa-square"></i> Arrondi des Coins</h3>
            <div class="slider-control">
                <div class="slider-labels">
                    <span>Carré</span>
                    <span id="radiusValue">8px</span>
                    <span>Rond</span>
                </div>
                <input type="range" id="radiusSlider" min="0" max="20" value="8" step="2"
                    oninput="setBorderRadius(this.value)">
            </div>
        </div>

        <!-- Animations -->
        <div class="settings-section">
            <h3><i class="fas fa-magic"></i> Animations</h3>
            <div class="toggle-group">
                <label class="toggle-option">
                    <input type="checkbox" id="animationsEnabled" checked onchange="toggleAnimations(this.checked)">
                    <span class="toggle-slider"></span>
                    <span class="toggle-label">Activer les animations</span>
                </label>
                <label class="toggle-option">
                    <input type="checkbox" id="transitionsEnabled" checked onchange="toggleTransitions(this.checked)">
                    <span class="toggle-slider"></span>
                    <span class="toggle-label">Transitions fluides</span>
                </label>
            </div>
        </div>

        <!-- Sidebar Options -->
        <div class="settings-section">
            <h3><i class="fas fa-sidebar"></i> Sidebar</h3>
            <div class="radio-group">
                <label class="radio-option">
                    <input type="radio" name="sidebarMode" value="fixed" checked onchange="setSidebarMode('fixed')">
                    <span class="radio-custom"></span>
                    <span>Fixe</span>
                </label>
                <label class="radio-option">
                    <input type="radio" name="sidebarMode" value="autohide" onchange="setSidebarMode('autohide')">
                    <span class="radio-custom"></span>
                    <span>Auto-masquage</span>
                </label>
                <label class="radio-option">
                    <input type="radio" name="sidebarMode" value="floating" onchange="setSidebarMode('floating')">
                    <span class="radio-custom"></span>
                    <span>Flottante</span>
                </label>
            </div>
        </div>

        <!-- Density -->
        <div class="settings-section">
            <h3><i class="fas fa-compress-alt"></i> Densité</h3>
            <div class="button-group">
                <button class="density-btn" onclick="setDensity('compact')" data-density="compact">
                    <i class="fas fa-compress-arrows-alt"></i>
                    <span>Compact</span>
                </button>
                <button class="density-btn active" onclick="setDensity('comfortable')" data-density="comfortable">
                    <i class="fas fa-grip-horizontal"></i>
                    <span>Confortable</span>
                </button>
                <button class="density-btn" onclick="setDensity('spacious')" data-density="spacious">
                    <i class="fas fa-expand-arrows-alt"></i>
                    <span>Spacieux</span>
                </button>
            </div>
        </div>

        <!-- Presets -->
        <div class="settings-section">
            <h3><i class="fas fa-magic-wand-sparkles"></i> Préréglages</h3>
            <div class="presets-grid">
                <button class="preset-card" onclick="applyPreset('default')">
                    <i class="fas fa-star"></i>
                    <span>Par Défaut</span>
                </button>
                <button class="preset-card" onclick="applyPreset('minimal')">
                    <i class="fas fa-minimize"></i>
                    <span>Minimaliste</span>
                </button>
                <button class="preset-card" onclick="applyPreset('colorful')">
                    <i class="fas fa-palette"></i>
                    <span>Coloré</span>
                </button>
                <button class="preset-card" onclick="applyPreset('professional')">
                    <i class="fas fa-briefcase"></i>
                    <span>Professionnel</span>
                </button>
            </div>
        </div>

        <!-- Reset -->
        <div class="settings-section">
            <button onclick="resetAppearance()" class="btn-reset">
                <i class="fas fa-undo"></i>
                Réinitialiser tout
            </button>
        </div>
    </div>
</div>

<!-- Floating Appearance Button -->
<button class="appearance-fab" onclick="toggleAppearancePanel()" title="Paramètres d'apparence">
    <i class="fas fa-palette"></i>
</button>

<style>
    /* Appearance Panel Styles */
    .appearance-panel {
        position: fixed;
        top: 0;
        right: -420px;
        width: 420px;
        height: 100vh;
        background: var(--bg-secondary);
        border-left: 1px solid var(--border-color);
        box-shadow: -4px 0 24px rgba(0, 0, 0, 0.2);
        z-index: 10000;
        transition: right 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        flex-direction: column;
    }

    .appearance-panel.open {
        right: 0;
    }

    .panel-header {
        padding: var(--space-lg);
        border-bottom: 1px solid var(--border-light);
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: var(--bg-tertiary);
    }

    .panel-header h2 {
        font-size: 18px;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-close {
        background: none;
        border: none;
        font-size: 24px;
        cursor: pointer;
        color: var(--text-muted);
        transition: color 0.2s;
    }

    .btn-close:hover {
        color: var(--accent-red);
    }

    .panel-content {
        flex: 1;
        overflow-y: auto;
        padding: var(--space-lg);
    }

    .settings-section {
        margin-bottom: var(--space-xl);
    }

    .settings-section h3 {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: var(--space-md);
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Theme Grid */
    .theme-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: var(--space-md);
    }

    .theme-card {
        cursor: pointer;
        border: 2px solid var(--border-light);
        border-radius: var(--radius-md);
        padding: var(--space-sm);
        transition: all 0.2s;
    }

    .theme-card:hover {
        border-color: var(--accent-blue);
        transform: translateY(-2px);
    }

    .theme-card.active {
        border-color: var(--accent-blue);
        background: rgba(13, 110, 253, 0.05);
    }

    .theme-preview {
        height: 80px;
        border-radius: var(--radius-sm);
        overflow: hidden;
        margin-bottom: 8px;
    }

    .light-preview {
        background: #ffffff;
    }

    .dark-preview {
        background: #1a1a1a;
    }

    .auto-preview {
        background: linear-gradient(90deg, #ffffff 50%, #1a1a1a 50%);
    }

    .preview-header {
        height: 12px;
        background: rgba(0, 0, 0, 0.1);
    }

    .dark-preview .preview-header {
        background: rgba(255, 255, 255, 0.1);
    }

    .preview-content {
        display: flex;
        height: calc(100% - 12px);
    }

    .preview-sidebar {
        width: 30%;
        background: rgba(0, 0, 0, 0.05);
    }

    .dark-preview .preview-sidebar {
        background: rgba(255, 255, 255, 0.05);
    }

    .preview-main {
        flex: 1;
    }

    .theme-name {
        text-align: center;
        font-size: 12px;
        color: var(--text-secondary);
    }

    /* Color Picker */
    .color-picker-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: var(--space-md);
    }

    .color-option {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        padding: 8px;
        border-radius: var(--radius-sm);
        transition: background 0.2s;
    }

    .color-option:hover {
        background: var(--bg-tertiary);
    }

    .color-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--color);
        border: 3px solid transparent;
        transition: all 0.2s;
    }

    .color-option.active .color-circle,
    .color-option:hover .color-circle {
        border-color: var(--color);
        box-shadow: 0 0 0 2px var(--bg-secondary), 0 0 16px var(--color);
    }

    .color-option span {
        font-size: 11px;
        color: var(--text-secondary);
    }

    /* Slider Control */
    .slider-control {
        padding: var(--space-sm);
    }

    .slider-labels {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
        font-size: 12px;
        color: var(--text-secondary);
    }

    .slider-labels span:nth-child(2) {
        font-weight: 600;
        color: var(--accent-blue);
    }

    input[type="range"] {
        width: 100%;
        height: 6px;
        border-radius: 3px;
        background: var(--bg-tertiary);
        outline: none;
        -webkit-appearance: none;
    }

    input[type="range"]::-webkit-slider-thumb {
        -webkit-appearance: none;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: var(--accent-blue);
        cursor: pointer;
    }

    input[type="range"]::-moz-range-thumb {
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: var(--accent-blue);
        cursor: pointer;
        border: none;
    }

    .slider-marks {
        display: flex;
        justify-content: space-between;
        margin-top: 4px;
        font-size: 10px;
        color: var(--text-muted);
    }

    /* Toggle Options */
    .toggle-group {
        display: flex;
        flex-direction: column;
        gap: var(--space-md);
    }

    .toggle-option {
        display: flex;
        align-items: center;
        gap: var(--space-md);
        cursor: pointer;
        padding: var(--space-sm);
        border-radius: var(--radius-sm);
        transition: background 0.2s;
    }

    .toggle-option:hover {
        background: var(--bg-tertiary);
    }

    .toggle-option input[type="checkbox"] {
        display: none;
    }

    .toggle-slider {
        width: 44px;
        height: 24px;
        background: var(--bg-tertiary);
        border-radius: 12px;
        position: relative;
        transition: background 0.2s;
    }

    .toggle-slider::after {
        content: '';
        position: absolute;
        top: 2px;
        left: 2px;
        width: 20px;
        height: 20px;
        background: white;
        border-radius: 50%;
        transition: transform 0.2s;
    }

    .toggle-option input:checked+.toggle-slider {
        background: var(--accent-blue);
    }

    .toggle-option input:checked+.toggle-slider::after {
        transform: translateX(20px);
    }

    .toggle-label {
        flex: 1;
        font-size: 14px;
    }

    /* Radio Group */
    .radio-group {
        display: flex;
        flex-direction: column;
        gap: var(--space-sm);
    }

    .radio-option {
        display: flex;
        align-items: center;
        gap: var(--space-md);
        cursor: pointer;
        padding: var(--space-sm);
        border-radius: var(--radius-sm);
        transition: background 0.2s;
    }

    .radio-option:hover {
        background: var(--bg-tertiary);
    }

    .radio-option input[type="radio"] {
        display: none;
    }

    .radio-custom {
        width: 20px;
        height: 20px;
        border: 2px solid var(--border-color);
        border-radius: 50%;
        position: relative;
        transition: all 0.2s;
    }

    .radio-option input:checked+.radio-custom {
        border-color: var(--accent-blue);
    }

    .radio-option input:checked+.radio-custom::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 10px;
        height: 10px;
        background: var(--accent-blue);
        border-radius: 50%;
    }

    /* Button Group */
    .button-group {
        display: flex;
        gap: var(--space-sm);
    }

    .density-btn {
        flex: 1;
        padding: var(--space-md);
        border: 2px solid var(--border-light);
        border-radius: var(--radius-md);
        background: var(--bg-primary);
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
        font-size: 12px;
    }

    .density-btn:hover {
        border-color: var(--accent-blue);
    }

    .density-btn.active {
        border-color: var(--accent-blue);
        background: rgba(13, 110, 253, 0.1);
        color: var(--accent-blue);
    }

    /* Presets */
    .presets-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: var(--space-md);
    }

    .preset-card {
        padding: var(--space-lg);
        border: 2px solid var(--border-light);
        border-radius: var(--radius-md);
        background: var(--bg-primary);
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
    }

    .preset-card:hover {
        border-color: var(--accent-blue);
        transform: translateY(-2px);
    }

    .preset-card i {
        font-size: 24px;
        color: var(--accent-blue);
    }

    /* Reset Button */
    .btn-reset {
        width: 100%;
        padding: var(--space-md);
        border: 2px solid var(--accent-red);
        border-radius: var(--radius-md);
        background: transparent;
        color: var(--accent-red);
        cursor: pointer;
        transition: all 0.2s;
        font-size: 14px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-reset:hover {
        background: var(--accent-red);
        color: white;
    }

    /* FAB Button */
    .appearance-fab {
        position: fixed;
        bottom: 80px;
        right: 24px;
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--accent-blue), var(--accent-purple));
        color: white;
        border: none;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
        cursor: pointer;
        z-index: 999;
        font-size: 24px;
        transition: all 0.3s;
    }

    .appearance-fab:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 24px rgba(13, 110, 253, 0.4);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .appearance-panel {
            width: 100%;
            right: -100%;
        }
    }
</style>

<script>
    // Toggle appearance panel
    function toggleAppearancePanel() {
        document.getElementById('appearancePanel').classList.toggle('open');
    }

    // Apply theme
    function applyTheme(theme) {
        document.querySelectorAll('[data-theme]').forEach(el => el.classList.remove('active'));
        document.querySelector(`[data-theme="${theme}"]`).classList.add('active');

        if (theme === 'auto') {
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.body.classList.toggle('dark-mode', prefersDark);
        } else {
            document.body.classList.toggle('dark-mode', theme === 'dark');
        }

        localStorage.setItem('appearance-theme', theme);
    }

    // Set accent color
    function setAccentColor(color, name) {
        document.querySelectorAll('.color-option').forEach(el => el.classList.remove('active'));
        document.querySelector(`[data-color="${name}"]`).classList.add('active');

        document.documentElement.style.setProperty('--accent-blue', color);
        localStorage.setItem('appearance-accent', color);
        localStorage.setItem('appearance-accent-name', name);
    }

    // Set font size
    function setFontSize(size) {
        document.documentElement.style.fontSize = size + 'px';
        document.getElementById('fontSizeValue').textContent = size + 'px';
        localStorage.setItem('appearance-fontSize', size);
    }

    // Set border radius
    function setBorderRadius(radius) {
        document.documentElement.style.setProperty('--radius-md', radius + 'px');
        document.getElementById('radiusValue').textContent = radius + 'px';
        localStorage.setItem('appearance-radius', radius);
    }

    // Toggle animations
    function toggleAnimations(enabled) {
        document.body.classList.toggle('no-animations', !enabled);
        localStorage.setItem('appearance-animations', enabled);
    }

    // Toggle transitions
    function toggleTransitions(enabled) {
        document.body.classList.toggle('no-transitions', !enabled);
        localStorage.setItem('appearance-transitions', enabled);
    }

    // Set sidebar mode
    function setSidebarMode(mode) {
        document.body.className = document.body.className.replace(/sidebar-(autohide|floating)/g, '');
        if (mode !== 'fixed') {
            document.body.classList.add(`sidebar-${mode}`);
        }
        localStorage.setItem('appearance-sidebar', mode);
    }

    // Set density
    function setDensity(density) {
        document.querySelectorAll('.density-btn').forEach(btn => btn.classList.remove('active'));
        document.querySelector(`[data-density="${density}"]`).classList.add('active');

        document.body.className = document.body.className.replace(/density-\w+/g, '');
        document.body.classList.add(`density-${density}`);
        localStorage.setItem('appearance-density', density);
    }

    // Apply preset
    function applyPreset(preset) {
        switch (preset) {
            case 'minimal':
                applyTheme('light');
                setAccentColor('#6c757d', 'gray');
                setFontSize(13);
                setBorderRadius(4);
                setDensity('compact');
                break;
            case 'colorful':
                applyTheme('light');
                setAccentColor('#d63384', 'pink');
                setFontSize(15);
                setBorderRadius(16);
                setDensity('spacious');
                break;
            case 'professional':
                applyTheme('dark');
                setAccentColor('#0d6efd', 'blue');
                setFontSize(14);
                setBorderRadius(8);
                setDensity('comfortable');
                break;
            default:
                resetAppearance();
        }
    }

    // Reset appearance
    function resetAppearance() {
        if (confirm('Réinitialiser tous les paramètres d\'apparence ?')) {
            localStorage.removeItem('appearance-theme');
            localStorage.removeItem('appearance-accent');
            localStorage.removeItem('appearance-fontSize');
            localStorage.removeItem('appearance-radius');
            localStorage.removeItem('appearance-animations');
            localStorage.removeItem('appearance-transitions');
            localStorage.removeItem('appearance-sidebar');
            localStorage.removeItem('appearance-density');
            location.reload();
        }
    }

    // Restore settings on load
    window.addEventListener('DOMContentLoaded', () => {
        const theme = localStorage.getItem('appearance-theme') || 'dark';
        const accent = localStorage.getItem('appearance-accent');
        const accentName = localStorage.getItem('appearance-accent-name') || 'blue';
        const fontSize = localStorage.getItem('appearance-fontSize') || 14;
        const radius = localStorage.getItem('appearance-radius') || 8;
        const animations = localStorage.getItem('appearance-animations') !== 'false';
        const transitions = localStorage.getItem('appearance-transitions') !== 'false';
        const sidebar = localStorage.getItem('appearance-sidebar') || 'fixed';
        const density = localStorage.getItem('appearance-density') || 'comfortable';

        applyTheme(theme);
        if (accent) setAccentColor(accent, accentName);
        setFontSize(fontSize);
        setBorderRadius(radius);
        toggleAnimations(animations);
        toggleTransitions(transitions);
        setSidebarMode(sidebar);
        setDensity(density);

        document.getElementById('fontSizeSlider').value = fontSize;
        document.getElementById('radiusSlider').value = radius;
        document.getElementById('animationsEnabled').checked = animations;
        document.getElementById('transitionsEnabled').checked = transitions;
        document.querySelector(`[name="sidebarMode"][value="${sidebar}"]`).checked = true;
    });
</script>