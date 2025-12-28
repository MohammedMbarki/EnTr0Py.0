# 🔄 COMMENT FORCER LE RECHARGEMENT

## Le Terminal ne s'affiche pas ?

Le navigateur a mis en cache l'ancien JavaScript. Voici comment forcer le rechargement :

### Méthode 1 : Hard Refresh (RECOMMANDÉ)
```
Windows/Linux : Ctrl + Shift + R
Mac : Cmd + Shift + R
```

### Méthode 2 : Vider le cache
```
1. Ouvre la console (F12)
2. Clic droit sur le bouton Refresh
3. Sélectionne "Vider le cache et actualiser"
```

### Méthode 3 : Ajouter un paramètre aléatoire
Dans le header.php, change temporairement :
```html
<!-- Avant -->
<script src="assets/js/command-palette.js"></script>

<!-- Après (pour forcer le reload) -->
<script src="assets/js/command-palette.js?v=2"></script>
```

## Vérification

Après le hard refresh, ouvre la console (F12) et tape :
```javascript
LeTerminal
```

Si tu vois l'objet LeTerminal, c'est que le fichier est chargé.

Ensuite appuie sur Ctrl+K et ça devrait marcher !
