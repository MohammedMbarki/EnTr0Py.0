# 🎨 Guide de Style & Design System

Documentation du système de design de Life Organizer.

---

## 🌈 Palette de Couleurs

### Couleurs Principales

```css
/* Brand Colors */
--primary-color: #7C3AED;      /* Violet principal */
--primary-hover: #6D28D9;      /* Violet hover */
--primary-light: #A78BFA;      /* Violet clair */
--accent-color: #EC4899;       /* Rose accent */
--accent-light: #F472B6;       /* Rose clair */
```

**Utilisation** :
- `--primary-color` : Boutons, liens, éléments actifs
- `--primary-hover` : État hover des éléments primaires
- `--accent-color` : Éléments d'accentuation, badges

### Couleurs de Fond

```css
/* Backgrounds */
--bg-color: #0B0F1A;           /* Fond principal (dark) */
--sidebar-bg: linear-gradient(180deg, #111827 0%, #1F2937 100%);
--card-bg: rgba(31, 41, 55, 0.6);
--card-hover-bg: rgba(31, 41, 55, 0.8);
```

### Couleurs de Texte

```css
/* Text */
--text-color: #F9FAFB;         /* Texte principal */
--text-muted: #9CA3AF;         /* Texte secondaire */
--text-secondary: #D1D5DB;     /* Texte tertiaire */
```

### Couleurs d'État

```css
/* Success / Info / Warning / Error */
--success-color: #22c55e;      /* Vert */
--info-color: #6366f1;         /* Bleu indigo */
--warning-color: #f59e0b;      /* Orange */
--error-color: #ef4444;        /* Rouge */
```

---

## 📐 Espacement

### Système d'Espacement

```css
--spacing-xs: 0.25rem;   /* 4px */
--spacing-sm: 0.5rem;    /* 8px */
--spacing-md: 1rem;      /* 16px */
--spacing-lg: 1.5rem;    /* 24px */
--spacing-xl: 2rem;      /* 32px */
```

**Convention de nommage** :
- `.mb-4` : margin-bottom de 1.5rem
- Classes utilitaires disponibles

---

## 🔤 Typographie

### Police Principale

```css
--font-main: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
```

**Poids** :
```css
--font-weight-normal: 400;
--font-weight-medium: 500;
--font-weight-semibold: 600;
--font-weight-bold: 700;
--font-weight-extrabold: 800;
```

### Hiérarchie des Titres

```css
h1 {
  font-size: 2.25rem;      /* 36px */
  font-weight: 800;
  letter-spacing: -0.02em;
}

h2 {
  font-size: 1.875rem;     /* 30px */
  font-weight: 700;
}

h3 {
  font-size: 1.5rem;       /* 24px */
  font-weight: 700;
}
```

### Tailles de Texte

- **Body** : 15px (0.9375rem)
- **Small** : 13px (0.8125rem)
- **Tiny** : 11px (0.6875rem)

---

## 🎭 Effets & Ombres

### Shadows

```css
--shadow-soft: 0 4px 6px -1px rgba(0, 0, 0, 0.3);
--shadow-md: 0 10px 15px -3px rgba(0, 0, 0, 0.4);
--shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.5);
```

### Glow

```css
--glow-primary: 0 0 20px rgba(124, 58, 237, 0.3);
```

**Utilisation** : Éléments en focus, boutons importants

### Glassmorphism

```css
background: rgba(31, 41, 55, 0.6);
backdrop-filter: blur(20px);
border: 1px solid rgba(255, 255, 255, 0.08);
```

---

## 🔘 Composants

### Boutons

#### Bouton Principal
```css
.btn {
  background: linear-gradient(135deg, var(--primary-color), var(--primary-hover));
  color: white;
  padding: 0.875rem 1.5rem;
  border-radius: 12px;
  font-weight: 600;
  box-shadow: 0 4px 12px rgba(124, 58, 237, 0.3);
  transition: all 0.3s;
}

.btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(124, 58, 237, 0.5);
}
```

#### Bouton Petit
```css
.btn-sm {
  padding: 0.625rem 1.125rem;
  font-size: 0.875rem;
}
```

### Cards

```css
.card {
  background: var(--card-bg);
  backdrop-filter: blur(20px);
  border: var(--glass-border);
  border-radius: 20px;
  padding: var(--spacing-xl);
  box-shadow: var(--shadow-soft);
  transition: all 0.3s;
}

.card:hover {
  transform: translateY(-4px);
  box-shadow: var(--shadow-lg);
  background: var(--card-hover-bg);
}
```

### Inputs

```css
input, textarea, select {
  background: rgba(15, 23, 42, 0.6);
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 10px;
  padding: 0.875rem 1rem;
  color: var(--text-color);
  font-size: 0.9375rem;
  transition: all 0.3s;
}

input:focus {
  outline: none;
  border-color: var(--primary-color);
  box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.1);
}
```

### Badges

```css
.badge {
  background: rgba(124, 58, 237, 0.3);
  color: var(--primary-light);
  padding: 0.25rem 0.625rem;
  border-radius: 999px;
  font-size: 0.625rem;
  font-weight: 700;
}
```

---

## 🌓 Mode Clair

### Override des Variables

```css
body.light-mode {
  --bg-color: #F8FAFC;
  --sidebar-bg: linear-gradient(180deg, #FFFFFF 0%, #F1F5F9 100%);
  --card-bg: rgba(255, 255, 255, 0.8);
  --text-color: #0F172A;
  --text-muted: #64748B;
  --glass-border: 1px solid rgba(0, 0, 0, 0.08);
}
```

---

## 📱 Responsive Design

### Breakpoints

```css
/* Mobile */
@media (max-width: 640px) { /* Smartphones */ }

/* Tablet */
@media (max-width: 968px) { /* Tablettes */ }

/* Desktop */
@media (max-width: 1024px) { /* Petits écrans */ }

/* Large Desktop */
@media (min-width: 1440px) { /* Grands écrans */ }
```

### Mobile-First

Tous les styles sont pensés **mobile-first** :
```css
/* Mobile par défaut */
.element {
  width: 100%;
}

/* Desktop ensuite */
@media (min-width: 968px) {
  .element {
    width: 50%;
  }
}
```

---

## ✨ Animations

### Transitions Standard

```css
transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
```

**Durées recommandées** :
- Micro-interactions : `0.2s`
- Hover effects : `0.3s`
- Modales : `0.4s`
- Page transitions : `0.5s`

### Animations Clés

#### Fade In
```css
@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}
```

#### Slide In
```css
@keyframes slideIn {
  from {
    opacity: 0;
    transform: translateY(-100px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
```

#### Shimmer
```css
@keyframes shimmer {
  0% {
    transform: translateX(-100%) rotate(45deg);
  }
  100% {
    transform: translateX(100%) rotate(45deg);
  }
}
```

---

## 🎯 Principes de Design

### 1. Cohérence
- Utiliser **toujours** les variables CSS
- Respecter la hiérarchie des espacements
- Réutiliser les composants existants

### 2. Accessibilité
- Contraste minimum 4.5:1 pour le texte
- Focus visible sur tous les éléments interactifs
- Labels sur tous les inputs

### 3. Performance
- Utiliser `transform` plutôt que `top/left`
- Préférer `opacity` à `visibility`
- Lazy load les images et scripts lourds

### 4. Mobile-First
- Commencer par le mobile
- Progressive enhancement
- Touch-friendly (min 44px pour les boutons)

---

## 🧩 Classes Utilitaires

### Display
```css
.flex-between {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: var(--spacing-xl);
}
```

### Text
```css
.text-center { text-align: center; }
.text-muted { color: var(--text-muted); }
```

### Spacing
```css
.mb-4 { margin-bottom: var(--spacing-lg); }
```

---

## 🎨 Palette Étendue

### Couleurs Sémantiques

```css
/* Priorités */
--priority-low: #22c55e;      /* Vert */
--priority-medium: #f59e0b;   /* Orange */
--priority-high: #ef4444;     /* Rouge */

/* Statuts */
--status-todo: #6b7280;       /* Gris */
--status-progress: #3b82f6;   /* Bleu */
--status-done: #22c55e;       /* Vert */

/* Activités */
--activity-code: #6366f1;     /* Indigo */
--activity-sport: #f59e0b;    /* Orange */
--activity-coran: #ec4899;    /* Rose */
--activity-school: #22c55e;   /* Vert */
```

---

## 📐 Layout System

### Sidebar
```css
--sidebar-width: 280px;
```

### Container Max-Width
```css
.content-wrapper {
  max-width: 1400px;
  margin: 0 auto;
}
```

### Grid Templates
```css
/* Dashboard 2 colonnes */
.dashboard-grid {
  grid-template-columns: 2fr 1fr;
}

/* Responsive auto-fit */
.responsive-grid {
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
}
```

---

## 🔧 Comment Utiliser

### 1. Toujours utiliser les variables

❌ **Mauvais** :
```css
.mon-element {
  color: #F9FAFB;
  padding: 16px;
}
```

✅ **Bon** :
```css
.mon-element {
  color: var(--text-color);
  padding: var(--spacing-md);
}
```

### 2. Réutiliser les composants

❌ **Mauvais** :
```html
<div style="background: #7C3AED; padding: 10px; border-radius: 8px;">
  Cliquez ici
</div>
```

✅ **Bon** :
```html
<button class="btn">
  Cliquez ici
</button>
```

### 3. Suivre la hiérarchie

- **h1** : Titre de page unique
- **h2** : Titres de sections
- **h3** : Sous-sections
- **Texte normal** : Contenu

---

## 📚 Ressources

### Inspirations Design
- [Raycast](https://raycast.com/) - Command Palette
- [Linear](https://linear.app/) - Interface moderne
- [Google Calendar](https://calendar.google.com/) - Calendrier
- [Notion](https://notion.so/) - Cards & Layout

### Outils Utilisés
- **Fonts** : Google Fonts (Inter)
- **Icons** : Font Awesome 6.4
- **Charts** : Chart.js 4.4
- **Calendar** : FullCalendar 6.1

---

## 🎯 Checklist Design

Avant de créer un nouveau composant :

- [ ] Utilise-t-il les variables CSS ?
- [ ] Est-il responsive ?
- [ ] A-t-il des états hover/focus ?
- [ ] Respecte-t-il l'accessibilité ?
- [ ] Est-il performant ?
- [ ] Fonctionne-t-il en mode clair ET sombre ?
- [ ] Est-il documenté ?

---

**Guide créé le 27/12/2025**  
*Pour tout complément, consulter `assets/css/style.css`*
