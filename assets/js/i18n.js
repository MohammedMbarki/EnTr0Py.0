/**
 * i18n.js - Système de Traduction FR/EN pour Life Organizer
 */

const i18n = {
    // Langue actuelle
    currentLang: localStorage.getItem('appLang') || 'fr',

    // Traductions
    translations: {
        fr: {
            // Sidebar
            essential: 'ESSENTIEL',
            tools: 'OUTILS',
            profile: 'PROFIL',
            home: 'Accueil',
            tasks: 'Tâches',
            planning: 'Planning',
            education: 'Éducation',
            progression: 'Progression',
            focus: 'Focus',
            kanban: 'Kanban',
            calendar: 'Calendrier',
            badges: 'Badges',
            settings: 'Paramètres',
            darkMode: 'Mode Sombre',
            lightMode: 'Mode Clair',
            logout: 'Déconnexion',
            viewProfile: 'Voir mon profil',

            // Stats
            total: 'TOTAL',
            completed: 'COMPLÉTÉES',
            overdue: 'EN RETARD',
            globalProgress: 'PROGRESSION GLOBALE',
            pending: 'EN COURS',

            // Tasks
            newTask: 'Nouvelle Tâche',
            title: 'Titre',
            titlePlaceholder: 'Ex: Déployer le serveur...',
            priority: 'Priorité',
            low: 'Basse',
            medium: 'Moyenne',
            high: 'Haute',
            category: 'Catégorie',
            xp: 'XP',
            time: 'Temps (min)',
            deadline: 'Deadline',
            dueDate: 'Date limite',
            milestone: 'Marquer comme Milestone',
            addTask: 'Ajouter la tâche',
            createTask: 'Créer la tâche',
            filterTasks: 'Filtrer les tâches...',
            noTasks: 'Aucune tâche en cours. Bon travail !',
            allTasks: 'Toutes',
            todayTasks: "Aujourd'hui",

            // Actions
            cancel: 'Annuler',
            validate: 'Valider',
            save: 'Sauvegarder',
            delete: 'Supprimer',
            edit: 'Modifier',
            close: 'Fermer',

            // Dashboard
            welcome: 'Bienvenue',
            todayDate: "Aujourd'hui",
            quickStats: 'Statistiques rapides',
            recentTasks: 'Tâches récentes',
            upcomingEvents: 'Événements à venir',

            // Settings
            appearance: 'Apparence',
            account: 'Compte',
            myProfile: 'Mon Profil',
            profilePhoto: 'Photo de profil',
            uploadPhoto: 'Télécharger',
            removePhoto: 'Supprimer',
            personalInfo: 'Informations personnelles',
            username: "Nom d'utilisateur",
            email: 'Email',
            bio: 'Bio',
            security: 'Sécurité',
            changePassword: 'Changer le mot de passe',
            deleteAccount: 'Supprimer le compte',

            // Calendar
            today: "Aujourd'hui",
            week: 'Semaine',
            month: 'Mois',
            addEvent: 'Ajouter événement',

            // Focus
            startSession: 'Démarrer session',
            pauseSession: 'Pause',
            resumeSession: 'Reprendre',
            stopSession: 'Arrêter',

            // General
            loading: 'Chargement...',
            error: 'Erreur',
            success: 'Succès',
            warning: 'Attention',
            confirm: 'Confirmer',
            search: 'Rechercher...'
        },

        en: {
            // Sidebar
            essential: 'ESSENTIAL',
            tools: 'TOOLS',
            profile: 'PROFILE',
            home: 'Home',
            tasks: 'Tasks',
            planning: 'Planning',
            education: 'Education',
            progression: 'Progress',
            focus: 'Focus',
            kanban: 'Kanban',
            calendar: 'Calendar',
            badges: 'Badges',
            settings: 'Settings',
            darkMode: 'Dark Mode',
            lightMode: 'Light Mode',
            logout: 'Logout',
            viewProfile: 'View my profile',

            // Stats
            total: 'TOTAL',
            completed: 'COMPLETED',
            overdue: 'OVERDUE',
            globalProgress: 'OVERALL PROGRESS',
            pending: 'PENDING',

            // Tasks
            newTask: 'New Task',
            title: 'Title',
            titlePlaceholder: 'Ex: Deploy the server...',
            priority: 'Priority',
            low: 'Low',
            medium: 'Medium',
            high: 'High',
            category: 'Category',
            xp: 'XP',
            time: 'Time (min)',
            deadline: 'Deadline',
            dueDate: 'Due date',
            milestone: 'Mark as Milestone',
            addTask: 'Add Task',
            createTask: 'Create Task',
            filterTasks: 'Filter tasks...',
            noTasks: 'No tasks in progress. Great job!',
            allTasks: 'All',
            todayTasks: 'Today',

            // Actions
            cancel: 'Cancel',
            validate: 'Validate',
            save: 'Save',
            delete: 'Delete',
            edit: 'Edit',
            close: 'Close',

            // Dashboard
            welcome: 'Welcome',
            todayDate: 'Today',
            quickStats: 'Quick Stats',
            recentTasks: 'Recent Tasks',
            upcomingEvents: 'Upcoming Events',

            // Settings
            appearance: 'Appearance',
            account: 'Account',
            myProfile: 'My Profile',
            profilePhoto: 'Profile Photo',
            uploadPhoto: 'Upload',
            removePhoto: 'Remove',
            personalInfo: 'Personal Information',
            username: 'Username',
            email: 'Email',
            bio: 'Bio',
            security: 'Security',
            changePassword: 'Change Password',
            deleteAccount: 'Delete Account',

            // Calendar
            today: 'Today',
            week: 'Week',
            month: 'Month',
            addEvent: 'Add Event',

            // Focus
            startSession: 'Start Session',
            pauseSession: 'Pause',
            resumeSession: 'Resume',
            stopSession: 'Stop',

            // General
            loading: 'Loading...',
            error: 'Error',
            success: 'Success',
            warning: 'Warning',
            confirm: 'Confirm',
            search: 'Search...'
        }
    },

    // Obtenir une traduction
    t(key) {
        return this.translations[this.currentLang][key] || key;
    },

    // Changer de langue
    toggleLang() {
        this.currentLang = this.currentLang === 'fr' ? 'en' : 'fr';
        localStorage.setItem('appLang', this.currentLang);
        this.apply();
        this.updateButton();

        if (typeof ToastManager !== 'undefined') {
            ToastManager.show(
                this.currentLang === 'fr' ? '🇫🇷 Français activé' : '🇬🇧 English enabled',
                'success',
                2000
            );
        }
    },

    // Appliquer les traductions
    apply() {
        // Éléments avec data-i18n
        document.querySelectorAll('[data-i18n]').forEach(el => {
            const key = el.dataset.i18n;
            if (this.translations[this.currentLang][key]) {
                el.textContent = this.translations[this.currentLang][key];
            }
        });

        // Placeholders avec data-i18n-placeholder
        document.querySelectorAll('[data-i18n-placeholder]').forEach(el => {
            const key = el.dataset.i18nPlaceholder;
            if (this.translations[this.currentLang][key]) {
                el.placeholder = this.translations[this.currentLang][key];
            }
        });

        // Titles avec data-i18n-title
        document.querySelectorAll('[data-i18n-title]').forEach(el => {
            const key = el.dataset.i18nTitle;
            if (this.translations[this.currentLang][key]) {
                el.title = this.translations[this.currentLang][key];
            }
        });
    },

    // Mettre à jour le bouton
    updateButton() {
        const btn = document.getElementById('langToggleBtn');
        if (btn) {
            btn.innerHTML = `<i class="fas fa-globe"></i> ${this.currentLang.toUpperCase()}`;
        }
    },

    // Initialiser
    init() {
        this.apply();
        this.updateButton();
    }
};

// Auto-init quand le DOM est prêt
document.addEventListener('DOMContentLoaded', () => i18n.init());

// Exposer globalement
window.i18n = i18n;
window.toggleLanguage = () => i18n.toggleLang();
