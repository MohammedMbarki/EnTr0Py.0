// === LE TERMINAL - ULTRA COMMAND PALETTE ===
const LeTerminal = {
    overlay: null,
    input: null,
    results: null,
    selectedIndex: 0,
    currentResults: [],
    recentCommands: [],

    commands: [
        // Navigation Ultra-Rapide
        { id: 'nav-dashboard', title: 'Dashboard', desc: 'Tableau de bord avec défis', icon: 'fa-home', keys: ['dash', 'home', 'd'], action: () => window.location.href = 'index.php?page=dashboard', cat: 'Navigation' },
        { id: 'nav-tasks', title: 'Mes Tâches', desc: 'Gérer toutes les tâches', icon: 'fa-tasks', keys: ['task', 'todo', 't'], action: () => window.location.href = 'index.php?page=tasks', cat: 'Navigation' },
        { id: 'nav-kanban', title: 'Kanban Board', desc: 'Vue en colonnes', icon: 'fa-columns', keys: ['kanban', 'board', 'k'], action: () => window.location.href = 'index.php?page=kanban', cat: 'Navigation' },
        { id: 'nav-calendar', title: 'Calendrier', desc: 'Événements & planning', icon: 'fa-calendar', keys: ['cal', 'event', 'c'], action: () => window.location.href = 'index.php?page=calendar', cat: 'Navigation' },
        { id: 'nav-focus', title: 'Focus Hub', desc: 'Pomodoro + Spotify', icon: 'fa-brain', keys: ['focus', 'pomo', 'concentration', 'f'], action: () => window.location.href = 'index.php?page=focus', cat: 'Navigation' },
        { id: 'nav-badges', title: 'Badges & XP', desc: 'Accomplissements', icon: 'fa-trophy', keys: ['badge', 'xp', 'level', 'b'], action: () => window.location.href = 'index.php?page=badges', cat: 'Navigation' },

        // Actions Rapides
        { id: 'add-task-code', title: 'Nouvelle Tâche Code', desc: 'Ajouter projet de développement', icon: 'fa-code', keys: ['add code', 'new code', 'code'], action: () => LeTerminal.quickAddTask('Code'), cat: 'Actions' },
        { id: 'add-task-maths', title: 'Nouvelle Tâche Maths', desc: 'Ajouter exercice/révision maths', icon: 'fa-calculator', keys: ['add maths', 'math', 'calcul'], action: () => LeTerminal.quickAddTask('Maths'), cat: 'Actions' },
        { id: 'add-task-physique', title: 'Nouvelle Tâche Physique', desc: 'Ajouter révision physique', icon: 'fa-flask', keys: ['add phys', 'physique'], action: () => LeTerminal.quickAddTask('Physique'), cat: 'Actions' },
        { id: 'add-exam', title: 'Ajouter un Contrôle', desc: 'Enregistrer un DS à venir', icon: 'fa-clock', keys: ['exam', 'ds', 'controle', 'add exam'], action: () => LeTerminal.quickAddExam(), cat: 'Actions' },
        { id: 'track-sport', title: 'Logger Sport', desc: 'Enregistrer séance de sport', icon: 'fa-running', keys: ['sport', 'gym', 'exercise', 'track sport'], action: () => LeTerminal.trackActivity('Sport'), cat: 'Actions' },
        { id: 'track-coran', title: 'Logger Coran', desc: 'Enregistrer lecture du Coran', icon: 'fa-book-quran', keys: ['coran', 'quran', 'lecture', 'track coran'], action: () => LeTerminal.trackActivity('Coran'), cat: 'Actions' },
        { id: 'track-code', title: 'Logger Code', desc: 'Temps passé à coder', icon: 'fa-laptop-code', keys: ['track code', 'log code'], action: () => LeTerminal.trackActivity('Code'), cat: 'Actions' },
        { id: 'track-ecole', title: 'Logger École', desc: 'Temps passé à étudier', icon: 'fa-school', keys: ['track école', 'log school', 'étude'], action: () => LeTerminal.trackActivity('École'), cat: 'Actions' },

        // Raccourcis Matières
        { id: 'goto-maths', title: 'Voir Notes Maths', desc: 'Ouvrir journal > Maths', icon: 'fa-square-root-alt', keys: ['maths', 'mathematiques'], action: () => { window.location.href = 'index.php?page=journal'; setTimeout(() => ToastManager.show('Filtrage: Mathématiques', 'info'), 500); }, cat: 'Matières' },
        { id: 'goto-physique', title: 'Voir Notes Physique', desc: 'Ouvrir journal > Physique', icon: 'fa-atom', keys: ['physique', 'chimie'], action: () => { window.location.href = 'index.php?page=journal'; setTimeout(() => ToastManager.show('Filtrage: Physique', 'info'), 500); }, cat: 'Matières' },
        { id: 'goto-arabe', title: 'Voir Notes Arabe', desc: 'Ouvrir journal > Arabe', icon: 'fa-language', keys: ['arabe', 'arabic'], action: () => { window.location.href = 'index.php?page=journal'; setTimeout(() => ToastManager.show('Filtrage: Arabe', 'info'), 500); }, cat: 'Matières' },
        { id: 'goto-francais', title: 'Voir Notes Français', desc: 'Ouvrir journal > Français', icon: 'fa-book', keys: ['francais', 'french'], action: () => { window.location.href = 'index.php?page=journal'; setTimeout(() => ToastManager.show('Filtrage: Français', 'info'), 500); }, cat: 'Matières' },

        // Thème & Paramètres
        { id: 'dark-mode', title: 'Mode Sombre', desc: 'Activer thème sombre', icon: 'fa-moon', keys: ['dark', 'night', 'sombre'], action: () => { if (!document.body.classList.contains('light-mode')) return; ThemeManager.toggle(); LeTerminal.close(); ToastManager.show('Mode sombre activé', 'success'); }, cat: 'Système' },
        { id: 'light-mode', title: 'Mode Clair', desc: 'Activer thème clair', icon: 'fa-sun', keys: ['light', 'day', 'clair'], action: () => { if (document.body.classList.contains('light-mode')) return; ThemeManager.toggle(); LeTerminal.close(); ToastManager.show('Mode clair activé', 'success'); }, cat: 'Système' },
        { id: 'settings', title: 'Paramètres', desc: 'Mon profil et paramètres', icon: 'fa-cog', keys: ['settings', 'profile', 'profil'], action: () => window.location.href = 'index.php?page=settings', cat: 'Système' },
        { id: 'logout', title: 'Déconnexion', desc: 'Se déconnecter', icon: 'fa-sign-out-alt', keys: ['logout', 'exit', 'quit'], action: () => window.location.href = 'logout.php', cat: 'Système' },
    ],

    init() {
        const html = `
            <div class="mega-palette-overlay" id="megaPaletteOverlay">
                <div class="mega-palette">
                    <div class="mega-search">
                        <i class="fas fa-search"></i>
                        <input type="text" id="megaPaletteInput" placeholder="Type a command or search..." autocomplete="off">
                        <button class="mega-close" onclick="LeTerminal.close()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="mega-results" id="megaPaletteResults"></div>
                </div>
            </div>
        `;

        document.body.insertAdjacentHTML('beforeend', html);

        this.overlay = document.getElementById('megaPaletteOverlay');
        this.input = document.getElementById('megaPaletteInput');
        this.results = document.getElementById('megaPaletteResults');

        this.input.addEventListener('input', (e) => this.search(e.target.value));
        this.input.addEventListener('keydown', (e) => this.handleKeyboard(e));
        this.overlay.addEventListener('click', (e) => {
            if (e.target === this.overlay) this.close();
        });

        document.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                this.toggle();
            }
        });

        this.loadRecent();
        console.log('✅ Le Terminal chargé (Ctrl+K)');
    },

    toggle() {
        this.overlay.classList.toggle('active');
        if (this.overlay.classList.contains('active')) {
            this.input.value = '';
            this.input.focus();
            this.search('');
        }
        this.selectedIndex = 0;
    },

    close() {
        this.overlay.classList.remove('active');
    },

    search(query) {
        const q = query.toLowerCase().trim();

        if (!q) {
            this.currentResults = this.recentCommands.length > 0
                ? this.recentCommands
                : this.commands.slice(0, 10);
            this.renderResults(this.currentResults, !q ? '⏱️ Récents' : null);
        } else {
            this.currentResults = this.commands.filter(cmd =>
                cmd.title.toLowerCase().includes(q) ||
                cmd.desc.toLowerCase().includes(q) ||
                cmd.keys.some(k => k.includes(q))
            ).sort((a, b) => {
                const aScore = a.keys.some(k => k.startsWith(q)) ? 10 : 0;
                const bScore = b.keys.some(k => k.startsWith(q)) ? 10 : 0;
                return bScore - aScore;
            });

            this.renderResults(this.currentResults);
        }

        this.selectedIndex = 0;
        this.updateSelection();
    },

    renderResults(results, title = null) {
        if (results.length === 0) {
            this.results.innerHTML = `
                <div class="mega-empty">
                    <div style="font-size: 4rem; margin-bottom: 1rem;">🤔</div>
                    <div style="font-size: 1.25rem; margin-bottom: 0.5rem;">Aucun résultat</div>
                    <div style="color: var(--text-muted);">Essaye "maths", "add", "dark"...</div>
                </div>
            `;
            return;
        }

        const grouped = {};
        results.forEach(cmd => {
            if (!grouped[cmd.cat]) grouped[cmd.cat] = [];
            grouped[cmd.cat].push(cmd);
        });

        let html = title ? `<div class="mega-section-title">${title}</div>` : '';

        Object.keys(grouped).forEach(cat => {
            html += `<div class="mega-section-title">${cat}</div>`;
            grouped[cat].forEach((cmd, idx) => {
                const globalIdx = results.indexOf(cmd);
                html += `
                    <div class="mega-item" data-idx="${globalIdx}" onclick="LeTerminal.execute(${globalIdx})">
                        <i class="mega-icon fas ${cmd.icon}"></i>
                        <div class="mega-content">
                            <div class="mega-title">${cmd.title}</div>
                            <div class="mega-desc">${cmd.desc}</div>
                        </div>
                    </div>
                `;
            });
        });

        this.results.innerHTML = html;
    },

    handleKeyboard(e) {
        if (e.key === 'Escape') {
            this.close();
        } else if (e.key === 'ArrowDown') {
            e.preventDefault();
            this.selectedIndex = Math.min(this.selectedIndex + 1, this.currentResults.length - 1);
            this.updateSelection();
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            this.selectedIndex = Math.max(this.selectedIndex - 1, 0);
            this.updateSelection();
        } else if (e.key === 'Enter') {
            e.preventDefault();
            this.execute(this.selectedIndex);
        }
    },

    updateSelection() {
        const items = this.results.querySelectorAll('.mega-item');
        items.forEach((item, idx) => {
            item.classList.toggle('selected', idx === this.selectedIndex);
        });
        if (items[this.selectedIndex]) {
            items[this.selectedIndex].scrollIntoView({ block: 'nearest', behavior: 'smooth' });
        }
    },

    execute(idx) {
        if (this.currentResults[idx]) {
            const cmd = this.currentResults[idx];
            this.saveRecent(cmd);
            cmd.action();
            this.close();
        }
    },

    saveRecent(cmd) {
        this.recentCommands = this.recentCommands.filter(c => c.id !== cmd.id);
        this.recentCommands.unshift(cmd);
        this.recentCommands = this.recentCommands.slice(0, 5);
        localStorage.setItem('recentCommands', JSON.stringify(this.recentCommands.map(c => c.id)));
    },

    loadRecent() {
        const saved = localStorage.getItem('recentCommands');
        if (saved) {
            const ids = JSON.parse(saved);
            this.recentCommands = ids.map(id => this.commands.find(c => c.id === id)).filter(Boolean);
        }
    },

    // Quick Actions
    quickAddTask(category) {
        const title = prompt(`Nouvelle tâche ${category}:`);
        if (title) {
            ToastManager.show(`✅ Tâche "${title}" ajoutée à ${category}`, 'success');
            setTimeout(() => window.location.href = 'index.php?page=tasks', 500);
        }
    },

    quickAddExam() {
        const subject = prompt('Matière du contrôle:');
        const date = prompt('Date du contrôle (YYYY-MM-DD):');
        const coef = prompt('Coefficient (ex: 2):') || '1';
        const difficulty = prompt('Difficulté (Facile/Moyen/Difficile):') || 'Moyen';

        if (subject && date) {
            // Envoyer à l'API
            fetch('api/exams.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ subject, exam_date: date, coefficient: coef, difficulty })
            })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        ToastManager.show(`⏰ DS de ${subject} enregistré pour le ${date}`, 'success');
                        setTimeout(() => window.location.reload(), 500);
                    }
                })
                .catch(err => ToastManager.show('❌ Erreur lors de l\'enregistrement', 'error'));
        }
        this.close();
    },

    trackActivity(type) {
        const duration = prompt(`Combien de minutes de ${type} ?`);
        if (duration && !isNaN(duration)) {
            // Envoyer à l'API
            fetch('api/time_tracking.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    activity_type: type,
                    duration_minutes: parseInt(duration),
                    date: new Date().toISOString().split('T')[0]
                })
            })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        const icon = type === 'Sport' ? '💪' : type === 'Coran' ? '📖' : type === 'Code' ? '💻' : '📚';
                        ToastManager.show(`${icon} ${duration}min de ${type} enregistrés !`, 'success');
                    }
                })
                .catch(err => ToastManager.show('❌ Erreur lors de l\'enregistrement', 'error'));
        }
        this.close();
    }
};

document.addEventListener('DOMContentLoaded', () => {
    LeTerminal.init();
});

// Export global
window.LeTerminal = LeTerminal;
window.MegaCommandPalette = LeTerminal; // Backward compatibility
