// Theme Customizer Logic

const ThemeCustomizer = {
    // Current state
    state: {
        colors: {
            primary: '#7c3aed',
            secondary: '#ec4899',
            accent: '#f59e0b'
        },
        theme_mode: 'dark',
        widgets: []
    },

    init() {
        // Init color listeners
        ['primary', 'secondary', 'accent'].forEach(type => {
            const input = document.getElementById(type + 'Color');
            if (input) {
                input.addEventListener('input', (e) => {
                    this.updateColor(type, e.target.value);
                });

                // Set initial value from input (which should be set by PHP/HTML)
                this.state.colors[type] = input.value;
            }
        });

        // Init theme mode listener
        const themeSelect = document.getElementById('themeMode');
        if (themeSelect) {
            themeSelect.addEventListener('change', (e) => {
                this.setThemeMode(e.target.value);
            });
        }

        // Init widget listeners
        document.querySelectorAll('.dashboard-widget-check').forEach(check => {
            check.addEventListener('change', () => {
                this.updateWidgetsState();
            });
        });

        this.updateWidgetsState();
    },

    updateColor(type, color) {
        this.state.colors[type] = color;
        // Update CSS variable immediately for preview
        document.documentElement.style.setProperty(`--${type}-color`, color);

        // Special case for hover (darken/lighten)
        if (type === 'primary') {
            // Simple darken logic or just use same for now
            document.documentElement.style.setProperty('--primary-hover', color);
        }
    },

    setThemeMode(mode) {
        this.state.theme_mode = mode;
        if (mode === 'light') {
            document.body.classList.add('light-mode');
        } else {
            document.body.classList.remove('light-mode');
        }
    },

    applyPreset(name) {
        const presets = {
            'dark-pro': { primary: '#7c3aed', secondary: '#ec4899', accent: '#f59e0b', mode: 'dark' },
            'light': { primary: '#6366f1', secondary: '#ec4899', accent: '#f59e0b', mode: 'light' },
            'solarized': { primary: '#268bd2', secondary: '#2aa198', accent: '#b58900', mode: 'dark' },
            'ocean': { primary: '#0ea5e9', secondary: '#14b8a6', accent: '#f43f5e', mode: 'dark' }
        };

        const preset = presets[name];
        if (!preset) return;

        // Apply colors
        ['primary', 'secondary', 'accent'].forEach(type => {
            this.updateColor(type, preset[type]);
            const input = document.getElementById(type + 'Color');
            if (input) input.value = preset[type];
        });

        // Apply mode
        this.setThemeMode(preset.mode);
        const themeSelect = document.getElementById('themeMode');
        if (themeSelect) themeSelect.value = preset.mode;

        ToastManager.show(`Thème ${name} appliqué !`, 'info');
    },

    updateWidgetsState() {
        const widgets = [];
        document.querySelectorAll('.dashboard-widget-check:checked').forEach(cb => {
            widgets.push(cb.value);
        });
        this.state.widgets = widgets;
    },

    async save() {
        try {
            const response = await fetch('api/preferences.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    primary_color: this.state.colors.primary,
                    secondary_color: this.state.colors.secondary,
                    accent_color: this.state.colors.accent,
                    theme_mode: this.state.theme_mode,
                    dashboard_widgets: this.state.widgets
                })
            });

            const result = await response.json();
            if (result.success) {
                ToastManager.show('Préférences sauvegardées !', 'success');
            } else {
                ToastManager.show('Erreur: ' + (result.error || 'Inconnue'), 'error');
            }
        } catch (error) {
            console.error(error);
            ToastManager.show('Erreur de sauvegarde', 'error');
        }
    },

    reset() {
        if (confirm('Réinitialiser aux valeurs par défaut ?')) {
            this.applyPreset('dark-pro');
            // Reset widgets to default
            document.querySelectorAll('.dashboard-widget-check').forEach(cb => {
                cb.checked = ['stats', 'challenges', 'balance', 'exams', 'gamification'].includes(cb.value);
            });
            this.updateWidgetsState();
        }
    }
};

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    ThemeCustomizer.init();
});

// Export global
window.ThemeCustomizer = ThemeCustomizer;
