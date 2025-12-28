# 📡 API Documentation - Life Organizer

Documentation complète des endpoints REST de l'application.

---

## 🔐 Authentification

Toutes les requêtes API nécessitent une **session PHP active** avec `user_id` défini.

**Headers requis** :
```
Content-Type: application/json
```

**Session** :
```php
$_SESSION['user_id'] // Doit être défini
```

---

## 📚 Table des Matières

- [Examens/Contrôles](#-examsphp)
- [Tracking d'Activités](#-time_trackingphp)
- [Événements](#-eventsphp)
- [Recherche](#-searchphp)
- [Kanban Board](#-update_boardphp)

---

## ⏰ `/api/exams.php`

Gestion des contrôles et examens.

### **GET** - Récupérer tous les examens

**Endpoint** : `GET /api/exams.php`

**Réponse** :
```json
[
  {
    "id": 1,
    "user_id": 1,
    "subject": "Mathématiques",
    "exam_date": "2025-12-30",
    "coefficient": 2.0,
    "difficulty": "Moyen",
    "status": "À venir",
    "score": null,
    "created_at": "2025-12-27 10:00:00",
    "days_remaining": 3
  },
  {
    "id": 2,
    "user_id": 1,
    "subject": "Physique",
    "exam_date": "2026-01-05",
    "coefficient": 1.5,
    "difficulty": "Difficile",
    "status": "À venir",
    "score": null,
    "created_at": "2025-12-27 11:00:00",
    "days_remaining": 9
  }
]
```

**Codes de statut** :
- `200 OK` : Succès
- `401 Unauthorized` : Non authentifié
- `500 Internal Server Error` : Erreur serveur

---

### **POST** - Ajouter un examen

**Endpoint** : `POST /api/exams.php`

**Body** :
```json
{
  "subject": "Mathématiques",
  "exam_date": "2025-12-30",
  "coefficient": 2.0,
  "difficulty": "Moyen"
}
```

**Paramètres** :
| Champ | Type | Requis | Valeurs |
|-------|------|--------|---------|
| `subject` | string | ✅ | Nom de la matière |
| `exam_date` | date | ✅ | Format: YYYY-MM-DD |
| `coefficient` | float | ❌ | Défaut: 1.0 |
| `difficulty` | enum | ❌ | Facile, Moyen, Difficile |

**Réponse** :
```json
{
  "success": true,
  "id": 3,
  "message": "Contrôle ajouté avec succès"
}
```

**Codes de statut** :
- `200 OK` : Examen créé
- `400 Bad Request` : Données manquantes
- `401 Unauthorized` : Non authentifié
- `500 Internal Server Error` : Erreur serveur

---

### **PUT** - Mettre à jour un examen

**Endpoint** : `PUT /api/exams.php`

**Body** :
```json
{
  "id": 1,
  "subject": "Mathématiques Avancées",
  "exam_date": "2025-12-31",
  "coefficient": 2.5,
  "difficulty": "Difficile",
  "score": 18.5
}
```

**Paramètres** :
| Champ | Type | Requis | Description |
|-------|------|--------|-------------|
| `id` | int | ✅ | ID de l'examen |
| `subject` | string | ❌ | Nouveau nom |
| `exam_date` | date | ❌ | Nouvelle date |
| `coefficient` | float | ❌ | Nouveau coefficient |
| `difficulty` | enum | ❌ | Nouvelle difficulté |
| `score` | float | ❌ | Note obtenue |

**Réponse** :
```json
{
  "success": true,
  "message": "Contrôle mis à jour"
}
```

---

### **DELETE** - Supprimer un examen

**Endpoint** : `DELETE /api/exams.php?id=1`

**Query Params** :
- `id` (int, requis) : ID de l'examen à supprimer

**Réponse** :
```json
{
  "success": true,
  "message": "Contrôle supprimé"
}
```

**Codes de statut** :
- `200 OK` : Examen supprimé
- `400 Bad Request` : ID manquant
- `401 Unauthorized` : Non authentifié
- `500 Internal Server Error` : Erreur serveur

---

## ⚖️ `/api/time_tracking.php`

Suivi des activités pour la roue de l'équilibre.

### **GET** - Récupérer les activités

**Endpoint** : `GET /api/time_tracking.php?days=7`

**Query Params** :
- `days` (int, optionnel) : Nombre de jours à récupérer (défaut: 7)

**Réponse** :
```json
{
  "activities": [
    {
      "activity_type": "Code",
      "total_minutes": 180,
      "date": "2025-12-27"
    },
    {
      "activity_type": "Sport",
      "total_minutes": 45,
      "date": "2025-12-27"
    }
  ],
  "totals": [
    {
      "activity_type": "Code",
      "total_minutes": 780
    },
    {
      "activity_type": "Sport",
      "total_minutes": 240
    },
    {
      "activity_type": "Coran",
      "total_minutes": 120
    },
    {
      "activity_type": "École",
      "total_minutes": 600
    },
    {
      "activity_type": "Anglais",
      "total_minutes": 90
    },
    {
      "activity_type": "Repos",
      "total_minutes": 420
    }
  ]
}
```

---

### **POST** - Ajouter une activité

**Endpoint** : `POST /api/time_tracking.php`

**Body** :
```json
{
  "activity_type": "Code",
  "duration_minutes": 60,
  "date": "2025-12-27",
  "notes": "Travail sur Life Organizer"
}
```

**Paramètres** :
| Champ | Type | Requis | Valeurs |
|-------|------|--------|---------|
| `activity_type` | enum | ✅ | Code, Sport, Coran, École, Anglais, Repos, Autre |
| `duration_minutes` | int | ✅ | Durée en minutes |
| `date` | date | ❌ | Format: YYYY-MM-DD (défaut: aujourd'hui) |
| `notes` | string | ❌ | Notes optionnelles |

**Réponse** :
```json
{
  "success": true,
  "id": 42,
  "message": "Activité enregistrée avec succès"
}
```

**Codes de statut** :
- `200 OK` : Activité enregistrée
- `400 Bad Request` : Données manquantes
- `401 Unauthorized` : Non authentifié
- `500 Internal Server Error` : Erreur serveur

---

### **DELETE** - Supprimer une activité

**Endpoint** : `DELETE /api/time_tracking.php?id=42`

**Query Params** :
- `id` (int, requis) : ID de l'activité

**Réponse** :
```json
{
  "success": true,
  "message": "Activité supprimée"
}
```

---

## 📅 `/api/events.php`

Gestion des événements du calendrier.

### **GET** - Récupérer les événements (FullCalendar)

**Endpoint** : `GET /api/events.php`

**Réponse** :
```json
[
  {
    "id": "1",
    "title": "Rendez-vous médical",
    "start": "2025-12-28T14:00:00",
    "end": "2025-12-28T15:00:00",
    "description": "Check-up annuel"
  },
  {
    "id": "2",
    "title": "Cours de sport",
    "start": "2025-12-29T18:00:00",
    "end": "2025-12-29T19:30:00",
    "description": "Musculation"
  }
]
```

**Format** : Compatible FullCalendar JSON

---

## 🔍 `/api/search.php`

Recherche globale dans l'application.

### **GET** - Rechercher

**Endpoint** : `GET /api/search.php?q=maths`

**Query Params** :
- `q` (string, requis) : Terme de recherche

**Réponse** :
```json
{
  "tasks": [
    {
      "id": 5,
      "title": "Exercices de maths chapitre 3",
      "category": "Études"
    }
  ],
  "events": [
    {
      "id": 8,
      "title": "DS Maths",
      "start_time": "2025-12-30 08:00:00"
    }
  ],
  "notes": [
    {
      "id": 12,
      "title": "Révisions maths",
      "content": "Formules trigonométrie..."
    }
  ]
}
```

---

## 📊 `/api/update_board.php`

Mise à jour du statut Kanban des tâches.

### **POST** - Changer le statut d'une tâche

**Endpoint** : `POST /api/update_board.php`

**Body** :
```json
{
  "id": 15,
  "status": "in_progress"
}
```

**Paramètres** :
| Champ | Type | Requis | Valeurs |
|-------|------|--------|---------|
| `id` | int | ✅ | ID de la tâche |
| `status` | enum | ✅ | todo, in_progress, done |

**Réponse** :
```json
{
  "success": true
}
```

---

## 🔥 Exemples d'utilisation

### JavaScript (Fetch API)

#### Ajouter un examen
```javascript
async function addExam(subject, date, coef, difficulty) {
  const response = await fetch('api/exams.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      subject,
      exam_date: date,
      coefficient: coef,
      difficulty
    })
  });
  
  const data = await response.json();
  
  if (data.success) {
    console.log('Examen ajouté !', data.id);
  } else {
    console.error('Erreur:', data.error);
  }
}

// Utilisation
addExam('Mathématiques', '2025-12-30', 2.0, 'Moyen');
```

#### Logger une activité
```javascript
async function trackActivity(type, minutes) {
  const response = await fetch('api/time_tracking.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      activity_type: type,
      duration_minutes: minutes,
      date: new Date().toISOString().split('T')[0]
    })
  });
  
  const data = await response.json();
  
  if (data.success) {
    console.log(`${minutes}min de ${type} enregistrés !`);
  }
}

// Utilisation
trackActivity('Code', 90);
trackActivity('Sport', 45);
```

#### Récupérer les examens à venir
```javascript
async function getUpcomingExams() {
  const response = await fetch('api/exams.php');
  const exams = await response.json();
  
  // Filtrer ceux qui sont dans moins de 7 jours
  const urgent = exams.filter(e => e.days_remaining <= 7);
  
  console.log('Examens urgents:', urgent);
}

getUpcomingExams();
```

---

## 🛡️ Gestion des Erreurs

### Codes de réponse HTTP

| Code | Signification | Action |
|------|---------------|--------|
| `200` | OK | Requête réussie |
| `400` | Bad Request | Vérifier les paramètres |
| `401` | Unauthorized | Se reconnecter |
| `404` | Not Found | Vérifier l'URL |
| `405` | Method Not Allowed | Vérifier la méthode HTTP |
| `500` | Server Error | Contacter l'admin |

### Format d'erreur standard

```json
{
  "error": "Description de l'erreur"
}
```

### Exemple de gestion d'erreur

```javascript
async function safeApiCall(url, options) {
  try {
    const response = await fetch(url, options);
    
    if (!response.ok) {
      const error = await response.json();
      throw new Error(error.error || 'Erreur inconnue');
    }
    
    return await response.json();
  } catch (err) {
    console.error('Erreur API:', err.message);
    ToastManager.show(err.message, 'error');
    return null;
  }
}
```

---

## 📊 Limites et Quotas

### Actuelles
- Aucune limite de requêtes
- Session PHP expire après 24h d'inactivité
- Taille max requête : 2MB

### Recommandations
- Éviter les requêtes en boucle serrée
- Implémenter un debounce pour la recherche
- Utiliser le cache local quand possible

---

## 🔮 Futures Améliorations

### Prochainement
- [ ] Authentification JWT
- [ ] Rate limiting
- [ ] Webhooks pour notifications
- [ ] GraphQL endpoint
- [ ] API versioning
- [ ] Pagination des résultats

---

## 🆘 Support

Pour toute question sur l'API :
1. Vérifier cette documentation
2. Consulter le code source dans `/api/`
3. Tester avec Postman/Insomnia
4. Vérifier les logs PHP

---

**Documentation générée le 27/12/2025**  
**Version API : 1.0.0**
