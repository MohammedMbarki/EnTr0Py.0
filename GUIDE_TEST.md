# 🧪 Guide de Test - Life Organizer

## Étapes pour Tester les Nouvelles Fonctionnalités

### 1. Accéder à l'Application
```
URL: http://localhost:8000
```

Si pas encore connecté, utilisez vos identifiants.

---

## ✅ Test 1: Sidebar Réorganisée

### Ce que vous devriez voir :

```
┌─────────────────────────────┐
│   [Logo Life Organizer]     │
├─────────────────────────────┤
│                             │
│ 📊 VUE D'ENSEMBLE          │
│   🏠 Dashboard              │
│                             │
│ ✅ GESTION DES TÂCHES       │
│   ✓ Tâches & Progression [3]│
│   ▦ Kanban Board            │
│                             │
│ 📅 PLANNING & TEMPS         │
│   📆 Planning Hebdo         │
│   📅 Calendrier             │
│                             │
│ 🎯 PRODUCTIVITÉ            │
│   🧠 Focus Hub [Pomodoro]   │
│   📖 Journal                │
│                             │
│ 🏆 GAMIFICATION            │
│   🏆 Badges & XP [Nv.5]     │
│   👤 Mon Profil             │
│                             │
│ ⚙️ CONFIGURATION           │
│   ⚙️ Paramètres             │
│   🌙 Mode Sombre            │
│   🚪 Déconnexion            │
│                             │
└─────────────────────────────┘
```

### Points à Vérifier :
- [ ] Les sections sont bien séparées et organisées
- [ ] Les emojis s'affichent correctement
- [ ] Le badge de comptage des tâches apparaît
- [ ] Le badge niveau (Nv.X) s'affiche en doré

---

## ✅ Test 2: Page Tâches avec Progression

### Naviguer vers :
```
http://localhost:8000/index.php?page=tasks
```

### Ce que vous devriez voir :

#### **Cartes de Statistiques** (en haut):
```
┌──────────────┬──────────────┬──────────────┬──────────────┐
│  Total: 15   │ Complétées:5 │  En Cours:10 │   Moy: 65%   │
│   Tâches     │              │              │  Progression │
└──────────────┴──────────────┴──────────────┴──────────────┘
```

#### **Formulaire de Création** (à gauche):
```
┌─────────────────────────────┐
│ ➕ Nouvelle Tâche           │
├─────────────────────────────┤
│ Titre *                     │
│ [_________________]         │
│                             │
│ Priorité                    │
│ [🟡 Moyenne (25 XP) ▼]     │
│                             │
│ Catégorie                   │
│ [_________________]         │
│                             │
│ XP: [25]  Temps: [0] min   │
│                             │
│ Date: [__/__/____]          │
│                             │
│ ☐ ⭐ Tâche Importante       │
│                             │
│ [➕ Ajouter]                │
└─────────────────────────────┘
```

#### **Liste des Tâches** (à droite):
```
┌─────────────────────────────────────────────────────┐
│ ⭐ Finir le projet de site web 🏷️ Développement   │
│ 📅 31 Dec 2024 | ⏱️ 120 min                         │
│                                          🎯 XP:      │
│ ███████░░░ 70%                        37/50         │
│                                     [✓] [📈] [🗑️]  │
├─────────────────────────────────────────────────────┤
│ Réviser les maths 🏷️ École                        │
│ 📅 05 Jan 2025                                      │
│                                          🎯 XP:      │
│ ████░░░░░░ 40%                        10/25         │
│                                     [✓] [📈] [🗑️]  │
└─────────────────────────────────────────────────────┘
```

### Points à Vérifier :
- [ ] Les 4 cartes de statistiques s'affichent
- [ ] Le formulaire permet de personnaliser l'XP
- [ ] Les tâches affichent une barre de progression
- [ ] Le badge XP est visible (ex: 37/50)
- [ ] L'icône ⭐ apparaît pour les milestones
- [ ] Le bouton 📈 est cliquable

---

## ✅ Test 3: Modal de Progression

### Action :
Cliquer sur l'icône 📈 sur une tâche

### Ce que vous devriez voir :
```
┌─────────────────────────────────────────────────┐
│  📊 Finir le projet de site web            [X]  │
├─────────────────────────────────────────────────┤
│                                                 │
│  ┌──────────────────────┬──────────────────┐   │
│  │ Progression Actuelle │   XP Gagné       │   │
│  │       70%            │   37/50          │   │
│  └──────────────────────┴──────────────────┘   │
│  ███████░░░░░░░░░░░░░░░░░░░░░░░░░░░          │
│                                                 │
│  Nouvelle Progression (%)                      │
│  ════════════○════════════                     │
│           75%                                   │
│                                                 │
│  [25%] [50%] [75%] [100%]                      │
│                                                 │
│  Note (optionnel)                              │
│  ┌─────────────────────────────────────┐      │
│  │ Complété les chapitres 1-3...       │      │
│  └─────────────────────────────────────┘      │
│                                                 │
│         [✅ Mettre à Jour]                     │
└─────────────────────────────────────────────────┘
```

### Test Interactif :
1. Déplacer le slider à 80%
2. Voir la valeur changer en temps réel
3. Cliquer sur "75%" pour test rapide
4. Ajouter une note
5. Cliquer sur "Mettre à Jour"

### Ce qui devrait se passer :
```
┌─────────────────────────────────────┐
│  ✅ Progression mise à jour : 80%   │
│     (+5 XP 🎉)                      │
└─────────────────────────────────────┘
```

- [ ] Le modal s'ouvre avec les bonnes données
- [ ] Le slider fonctionne
- [ ] Les boutons rapides fonctionnent
- [ ] La notification de succès apparaît
- [ ] L'XP gagné est affiché
- [ ] La page se recharge avec les nouvelles valeurs

---

## ✅ Test 4: Planning Hebdomadaire

### Naviguer vers :
```
http://localhost:8000/index.php?page=planning
```

### Configuration du Planning :
1. Aller dans **Paramètres → Planning Hebdo**
```
http://localhost:8000/index.php?page=settings
```

2. Cliquer sur l'onglet "📅 Planning Hebdo"

3. Cliquer sur une cellule (ex: Lundi 08:00)

4. Entrer "Révision Maths" dans le prompt

5. Cliquer sur "💾 Sauvegarder le Planning"

### Ce qui devrait se passer :
```
┌─────────────────────────────────────┐
│  ✅ Planning sauvegardé !           │
└─────────────────────────────────────┘
```

### Retourner à la page Planning

### Ce que vous devriez voir :
```
┌────────┬────────┬────────┬────────┬────────┬────────┬────────┬────────┐
│        │ Lundi  │ Mardi  │ Mercr. │ Jeudi  │ Vendr. │ Samedi │ Diman. │
├────────┼────────┼────────┼────────┼────────┼────────┼────────┼────────┤
│ 08:00  │Révision│        │        │        │        │        │        │
│        │ Maths  │        │        │        │        │        │        │
├────────┼────────┼────────┼────────┼────────┼────────┼────────┼────────┤
│ 09:00  │        │        │        │        │        │        │        │
├────────┼────────┼────────┼────────┼────────┼────────┼────────┼────────┤
│ ...    │        │        │        │        │        │        │        │
└────────┴────────┴────────┴────────┴────────┴────────┴────────┴────────┘
```

### Points à Vérifier :
- [ ] Le planning se charge sans erreur
- [ ] Les activités sauvegardées s'affichent
- [ ] Pas de message d'erreur dans la console du navigateur

---

## 🧪 Test 5: Compléter une Tâche

### Action :
1. Retourner à la page Tâches
2. Cliquer sur le bouton ✓ d'une tâche

### Ce qui devrait se passer :
1. La tâche passe à "complétée"
2. La barre de progression devient 100%
3. L'XP restant est attribué automatiquement
4. Les statistiques se mettent à jour
5. Le badge niveau peut augmenter

### Vérification :
- [ ] La tâche est marquée comme complétée
- [ ] L'XP total a augmenté
- [ ] Les statistiques sont à jour

---

## 🎨 Test 6: Effets Visuels

### Hover Effects (Survol):
1. Survoler une carte de tâche
   - [ ] Fond change légèrement
   - [ ] Légère translation vers la droite

2. Survoler un élément de la sidebar
   - [ ] Fond s'illumine
   - [ ] Icon grossit légèrement

### Animations:
- [ ] Les barres de progression s'animent
- [ ] Les badges brillent
- [ ] Le gradient de fond est visible

---

## 📊 Vérification Base de Données

### Commande MySQL :
```bash
mysql -u admin_life -p'Password123!' life_organizer
```

### Requêtes de Test :
```sql
-- Vérifier les nouvelles colonnes
SHOW COLUMNS FROM tasks;

-- Vérifier les nouvelles tables
SHOW TABLES LIKE 'task_%';

-- Voir les tâches avec progression
SELECT id, title, current_progress, xp_earned, xp_value 
FROM tasks 
WHERE deleted_at IS NULL 
LIMIT 5;

-- Voir l'historique de progression
SELECT * FROM task_progress_history 
ORDER BY created_at DESC 
LIMIT 5;
```

### Résultats attendus :
- [ ] Colonne `current_progress` existe
- [ ] Colonne `xp_value` existe
- [ ] Colonne `xp_earned` existe
- [ ] Table `task_milestones` existe
- [ ] Table `task_progress_history` existe

---

## 🐛 Résolution de Problèmes

### Problème: Planning ne se charge pas

**Vérification** :
```bash
# Check browser console (F12) for errors
```

**Solution** :
1. Vérifier les logs PHP
2. Tester l'API directement:
```bash
curl http://localhost:8000/api/get_planning.php
```

### Problème: Les statistiques sont à 0

**Solution** :
1. Créer au moins une tâche
2. Actualiser la page

### Problème: L'XP ne s'incrémente pas

**Vérification** :
```sql
SELECT * FROM user_gamification WHERE user_id = 1;
```

**Solution** :
1. S'assurer que la table existe
2. Vérifier que l'utilisateur a une entrée

---

## ✅ Checklist Finale

### Fonctionnalités Principales :
- [ ] Sidebar organisée par sections
- [ ] Tâches avec progression visuelle
- [ ] Modal de progression fonctionnel
- [ ] Planning sauvegardable et affichable
- [ ] XP automatiquement attribué
- [ ] Statistiques en temps réel
- [ ] Design moderne et fluide

### Performance :
- [ ] Pages se chargent rapidement (< 2s)
- [ ] Pas d'erreurs dans la console
- [ ] Animations fluides
- [ ] Responsive sur mobile

### Gamification :
- [ ] Badge niveau visible dans la sidebar
- [ ] XP se cumule correctement
- [ ] Niveau augmente avec l'XP
- [ ] Progression sauvegardée

---

## 📸 Screenshots Recommandés

1. **Sidebar complète** - Montrer toutes les sections
2. **Page Tâches** - Statistiques + liste
3. **Modal Progression** - Slider à 50%
4. **Planning** - Avec quelques activités
5. **Notification** - Toast de succès

---

## 🎯 Résultat Attendu

À la fin des tests, vous devriez avoir :
- ✅ Un Life Organizer pleinement fonctionnel
- ✅ Un système de progression XP opérationnel
- ✅ Un planning hebdomadaire configurable
- ✅ Une interface moderne et engageante
- ✅ Une sidebar bien organisée

**Félicitations ! Votre Life Organizer est maintenant un outil complet de gestion de productivité ! 🎉**
