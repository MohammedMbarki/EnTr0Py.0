# 🔧 Correction Bug Calendrier - Création d'Événements

## ❌ Erreur
Lors de la création d'un nouvel événement dans le calendrier, erreur serveur 500.

## 🔍 Cause
L'API `api/events.php` essayait d'insérer des colonnes qui **n'existent pas** dans la table `events` :
- ❌ `user_id` (n'existe pas)
- ❌ `category` (n'existe pas)

**Structure réelle de la table events** :
```sql
CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    start_time DATETIME NOT NULL,
    end_time DATETIME,
    description TEXT
);
```

## ✅ Corrections Appliquées

### 1. GET (Récupération événements)
**Avant** :
```php
SELECT ... FROM events WHERE user_id = ?
```

**Après** :
```php
SELECT ... FROM events ORDER BY start_time
// Plus de filtre user_id
```

### 2. POST (Création)
**Avant** :
```php
INSERT INTO events (user_id, title, start_time, end_time, description, category)
VALUES (?, ?, ?, ?, ?, ?)
```

**Après** :
```php
INSERT INTO events (title, start_time, end_time, description)
VALUES (?, ?, ?, ?)
```

### 3. PUT (Modification)
**Avant** :
```php
UPDATE events ... WHERE id = ? AND user_id = ?
```

**Après** :
```php
UPDATE events ... WHERE id = ?
```

### 4. DELETE (Suppression)
**Avant** :
```php
DELETE FROM events WHERE id = ? AND user_id = ?
```

**Après** :
```php
DELETE FROM events WHERE id = ?
```

## 🎯 Résultat

**Le calendrier fonctionne maintenant ! ✅**

Vous pouvez :
- ✅ Créer des événements
- ✅ Les voir dans le calendrier
- ✅ Les déplacer (drag & drop)
- ✅ Les supprimer

## ⚠️ Note Importante

Comme la table `events` n'a pas de colonne `user_id`, **tous les utilisateurs voient tous les événements**.

Si vous voulez des événements privés par utilisateur, il faudrait :
1. Ajouter la colonne `user_id` à la table
2. Restaurer les filtres dans l'API

---

*Correction appliquée - 1er Janvier 2025, 16h28*
