// Enhanced App.js with smooth animations and professional interactions

// === THEME MANAGER ===
const ThemeManager = {
    init() {
        const savedTheme = localStorage.getItem('theme') || 'dark';
        document.body.classList.toggle('light-mode', savedTheme === 'light');
        this.updateIcon();
    },

    toggle() {
        document.body.classList.toggle('light-mode');
        const theme = document.body.classList.contains('light-mode') ? 'light' : 'dark';
        localStorage.setItem('theme', theme);
        this.updateIcon();

        // Smooth transition effect
        document.body.style.transition = 'background-color 0.3s ease, color 0.3s ease';
        setTimeout(() => document.body.style.transition = '', 300);
    },

    updateIcon() {
        const icons = document.querySelectorAll('.theme-toggle-btn i');
        const isLight = document.body.classList.contains('light-mode');
        icons.forEach(icon => {
            icon.className = isLight ? 'fas fa-sun' : 'fas fa-moon';
        });
    }
};

// === TOAST NOTIFICATIONS ===
const ToastManager = {
    container: null,

    init() {
        if (!this.container) {
            this.container = document.createElement('div');
            this.container.className = 'toast-container';
            document.body.appendChild(this.container);
        }
    },

    show(message, type = 'info', duration = 4000) {
        this.init();

        const toast = document.createElement('div');
        toast.className = `toast ${type}`;

        const icons = {
            success: 'fa-check-circle',
            error: 'fa-exclamation-circle',
            warning: 'fa-exclamation-triangle',
            info: 'fa-info-circle'
        };

        toast.innerHTML = `
            <div class="toast-icon">
                <i class="fas ${icons[type]}"></i>
            </div>
            <div class="toast-content">${message}</div>
            <button class="toast-close" onclick="this.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        `;

        this.container.appendChild(toast);

        // Trigger animation
        setTimeout(() => toast.style.opacity = '1', 10);

        // Auto remove
        if (duration > 0) {
            setTimeout(() => {
                toast.classList.add('hiding');
                setTimeout(() => toast.remove(), 300);
            }, duration);
        }
    }
};

// === MODAL SYSTEM ===
const ModalManager = {
    open(modalId) {
        const modal = document.getElementById(modalId);
        if (!modal) return;

        modal.classList.add('active');
        document.body.style.overflow = 'hidden';

        // Focus first input
        const firstInput = modal.querySelector('input, textarea');
        if (firstInput) setTimeout(() => firstInput.focus(), 100);
    },

    close(modalId) {
        const modal = document.getElementById(modalId);
        if (!modal) return;

        modal.classList.remove('active');
        document.body.style.overflow = '';
    },

    closeAll() {
        document.querySelectorAll('.modal-overlay.active').forEach(modal => {
            modal.classList.remove('active');
            // Remove dynamic modals completely
            if (modal.id === 'dynamic-modal') {
                setTimeout(() => modal.remove(), 300);
            }
        });
        document.body.style.overflow = '';
    },

    create(title, content) {
        // Remove existing dynamic modal if any
        const existing = document.getElementById('dynamic-modal');
        if (existing) existing.remove();

        const modal = document.createElement('div');
        modal.className = 'modal-overlay';
        modal.id = 'dynamic-modal';

        modal.innerHTML = `
            <div class="modal-container animate-fade-in-up">
                <div class="modal-header">
                    <h3>${title}</h3>
                    <button class="modal-close" onclick="ModalManager.close('dynamic-modal')">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    ${content}
                </div>
            </div>
        `;

        document.body.appendChild(modal);

        // Open it after a small delay to allow DOM insertion
        setTimeout(() => this.open('dynamic-modal'), 10);
    }
};

// Close modals on ESC key
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') ModalManager.closeAll();
});

// Close modals on overlay click
document.addEventListener('click', (e) => {
    if (e.target.classList.contains('modal-overlay')) {
        ModalManager.closeAll();
    }
});

// === URL PARAMS - Toast Messages ===
const urlParams = new URLSearchParams(window.location.search);

const messageMap = {
    'success': {
        type: 'success', messages: {
            'task_added': 'Tâche ajoutée avec succès !',
            'task_updated': 'Tâche mise à jour !',
            'task_deleted': 'Tâche supprimée',
            'event_added': 'Événement créé !',
            'note_added': 'Note enregistrée !',
            'task_restored': 'Tâche restaurée !',
            'profile_updated': 'Profil mis à jour !'
        }
    },
    'error': {
        type: 'error', messages: {
            'invalid_data': 'Données invalides',
            'db_error': 'Erreur de base de données',
            'upload_failed': 'Échec de l\'upload'
        }
    }
};

['success', 'error'].forEach(param => {
    const value = urlParams.get(param);
    if (value && messageMap[param].messages[value]) {
        setTimeout(() => {
            ToastManager.show(
                messageMap[param].messages[value],
                messageMap[param].type,
                3000
            );
        }, 300);
    }
});

// === PAGE LOAD ANIMATIONS ===
document.addEventListener('DOMContentLoaded', () => {
    // Initialize theme
    ThemeManager.init();

    // Fade in cards with stagger
    const cards = document.querySelectorAll('.card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        setTimeout(() => {
            card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, 100 * index);
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // Add ripple effect to buttons
    document.querySelectorAll('.btn, .nav-item').forEach(button => {
        button.addEventListener('click', function (e) {
            const ripple = document.createElement('span');
            ripple.style.position = 'absolute';
            ripple.style.borderRadius = '50%';
            ripple.style.background = 'rgba(255, 255, 255, 0.5)';
            ripple.style.width = ripple.style.height = '100px';
            ripple.style.left = e.clientX - this.offsetLeft - 50 + 'px';
            ripple.style.top = e.clientY - this.offsetTop - 50 + 'px';
            ripple.style.animation = 'ripple 0.6s ease-out';
            ripple.style.pointerEvents = 'none';

            this.style.position = 'relative';
            this.style.overflow = 'hidden';
            this.appendChild(ripple);

            setTimeout(() => ripple.remove(), 600);
        });
    });
});

// === FORM VALIDATION ===
const FormValidator = {
    validateEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    },

    validateRequired(value) {
        return value.trim().length > 0;
    },

    showError(input, message) {
        const error = document.createElement('div');
        error.className = 'form-error';
        error.style.color = '#EF4444';
        error.style.fontSize = '0.875rem';
        error.style.marginTop = '0.25rem';
        error.textContent = message;

        const existing = input.parentElement.querySelector('.form-error');
        if (existing) existing.remove();

        input.parentElement.appendChild(error);
        input.style.borderColor = '#EF4444';
    },

    clearError(input) {
        const error = input.parentElement.querySelector('.form-error');
        if (error) error.remove();
        input.style.borderColor = '';
    }
};

// === ANIMATIONS ===
const style = document.createElement('style');
style.textContent = `
    @keyframes ripple {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .animate-fade-in-up {
        animation: fadeInUp 0.6s ease-out;
    }
`;
document.head.appendChild(style);

// === SIDEBAR MANAGER ===
const SidebarManager = {
    isCollapsed: false,

    init() {
        // Load state
        const saved = localStorage.getItem('sidebar-collapsed');
        if (saved === 'true') {
            this.setState(true, false); // No animation on initial load
        }

        // Keyboard shortcut Ctrl+B
        document.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'b') {
                e.preventDefault();
                this.toggle();
            }
        });

        // Mobile swipe handling (basic)
        let touchStartX = 0;
        document.addEventListener('touchstart', e => touchStartX = e.changedTouches[0].screenX);
        document.addEventListener('touchend', e => {
            if (window.innerWidth > 968) return; // Only mobile
            const touchEndX = e.changedTouches[0].screenX;
            if (touchEndX - touchStartX > 100) { // Swipe Right
                toggleMobileMenu(); // Open
            } else if (touchStartX - touchEndX > 100) { // Swipe Left
                closeMobileMenu(); // Close
            }
        });
    },

    toggle() {
        this.setState(!this.isCollapsed);
    },

    setState(collapsed, animate = true) {
        this.isCollapsed = collapsed;

        if (collapsed) {
            document.body.classList.add('sidebar-collapsed');
            document.querySelector('.sidebar-toggle-btn i').className = 'fas fa-chevron-right';
        } else {
            document.body.classList.remove('sidebar-collapsed');
            document.querySelector('.sidebar-toggle-btn i').className = 'fas fa-chevron-left';
        }

        // Trigger resize event for charts
        setTimeout(() => {
            window.dispatchEvent(new Event('resize'));
        }, animate ? 300 : 0);

        localStorage.setItem('sidebar-collapsed', collapsed);
    }
};

// === MOBILE MENU ===
function toggleMobileMenu() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.querySelector('.sidebar-overlay');

    // Add active class
    sidebar.classList.add('active');
    overlay.classList.add('active');
}

function closeMobileMenu() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.querySelector('.sidebar-overlay');

    sidebar.classList.remove('active');
    overlay.classList.remove('active');
}

// Close mobile menu when clicking nav items
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.nav-item').forEach(item => {
        item.addEventListener('click', () => {
            if (window.innerWidth <= 968) closeMobileMenu();
        });
    });

    SidebarManager.init();
});

// === LOADING MANAGER ===
const LoadingManager = {
    overlay: null,

    init() {
        const html = `
            <div class="loading-overlay" id="loadingOverlay">
                <div class="loading-spinner"></div>
            </div>
        `;
        document.body.insertAdjacentHTML('beforeend', html);
        this.overlay = document.getElementById('loadingOverlay');
    },

    show() {
        if (!this.overlay) this.init();
        this.overlay.classList.add('active');
    },

    hide() {
        if (this.overlay) {
            this.overlay.classList.remove('active');
        }
    }
};

// === CONFIRMATION MANAGER ===
const ConfirmManager = {
    show(message, onConfirm, onCancel = null) {
        const modal = document.createElement('div');
        modal.className = 'confirm-modal active';
        modal.innerHTML = `
            <div class="confirm-modal-content">
                <div class="confirm-modal-header">
                    <div class="confirm-modal-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <h3>Confirmation</h3>
                </div>
                <p style="color: var(--text-secondary);">${message}</p>
                <div class="confirm-modal-actions">
                    <button class="btn" style="background: var(--text-muted);" onclick="this.closest('.confirm-modal').remove(); ${onCancel ? 'window.confirmCancelCallback()' : ''}">
                        Annuler
                    </button>
                    <button class="btn" style="background: #EF4444;" onclick="this.closest('.confirm-modal').remove(); window.confirmCallback()">
                        Confirmer
                    </button>
                </div>
            </div>
        `;

        window.confirmCallback = onConfirm;
        if (onCancel) window.confirmCancelCallback = onCancel;

        document.body.appendChild(modal);

        // Close on overlay click
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.remove();
                if (onCancel) onCancel();
            }
        });
    }
};

// === AUTO DARK MODE (prefers-color-scheme) ===
if (window.matchMedia && !localStorage.getItem('theme-override')) {
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    if (!prefersDark && !document.body.classList.contains('light-mode')) {
        // User prefers light but app is dark -> switch
        ThemeManager.toggle();
    }
}

// Initialize LoadingManager
LoadingManager.init();

// Export for global use
window.ThemeManager = ThemeManager;
window.ToastManager = ToastManager;
window.ModalManager = ModalManager;
window.FormValidator = FormValidator;
window.SidebarManager = SidebarManager;
window.LoadingManager = LoadingManager;
window.ConfirmManager = ConfirmManager;
window.toggleMobileMenu = toggleMobileMenu;
window.closeMobileMenu = closeMobileMenu;
