# Gestion des Modales - Documentation Technique

## Architecture Générale

Le système de gestion des modales est basé sur trois fichiers JS principaux :

1. **main.js** - Gestion des événements et logique métier
2. **renderModale.js** - Rendu HTML et gestion du DOM
3. **starHover.js** - Système d'interaction pour les étoiles de notation

### Flux global

```
Clic sur bouton → Récupération action/type → Switch principal →
Affichage modale + Stockage action → Clic Oui/Non → Double confirmation (si nécessaire) → Exécution
```

---

## main.js - Cœur du système

### Structure générale

```javascript
const body = document.body;
const overlay = document.querySelector('.overlay');
```

L'overlay est l'élément qui contient la modale et sert de conteneur pour les données persistantes.

### Event Listener Principal

Un **unique** event listener écoute tous les clics sur les boutons :

```javascript
body.addEventListener('click', (e) => {
    const button = e.target.closest('button');
```

Cela permet de traiter les actions de manière centralisée, peu importe où le bouton est dans le DOM.

### Extraction des données

```javascript
const { action, type } = button.dataset;
const actionKey = `${action}-${type}`;
```

Chaque bouton possède deux attributs data :
- `data-action` : type d'action (add, edit, delete)
- `data-type` : catégorie (activite, adherent, seance, participant)

L'`actionKey` combine ces deux pour une clé unique (ex: `delete-activite`).

### Messages centralisés

```javascript
const msg = {
    activiteDelete: '...',
    adherentDelete: '...',
    participantDelete: '...',
    seanceDelete: '...'
};
```

Les messages sont définis une seule fois au début du listener, améliorant la maintenabilité.

### Switch des Actions

Le premier switch gère les **actions de type CRUD** :

```javascript
switch (actionKey) {
    case "add-activite":
        // Affichage modale d'ajout
        overlay.classList.add('show-modale');
        body.classList.add('no-scroll');
        renderActivitesModale();
        break;

    case "delete-activite":
        // Affichage modale de confirmation avec stockage de l'action
        showDeleteConfirmation(
            msg.activiteDelete,
            {
                action: actionKey,
                id: button.dataset.activiteId
            }
        );
        break;
}
```

**Trois variantes d'actions :**

1. **Add/Edit (non-suppression)** : Affichage direct de la modale de formulaire
2. **Delete** : Affichage d'une modale de confirmation avec stockage de données
3. **Rate (notation)** : Affichage modale avec données spéciales

### Switch des Confirmations

Le deuxième switch gère les **actions simples** (boutons de la modale) :

```javascript
switch (action) {
    case "cancel":
        resetPendingAction();
        closeModale();
        break;

    case "confirm":
        // Logique de double confirmation
        break;

    case "submit":
        handleForm(form);
        break;
}
```

### Système de Double Confirmation

#### Pour les actions critiques (suppressions) :

**Première confirmation :**
```javascript
if (doubleConfirmActions.includes(action)) {
    if (!confirmed) {
        // Afficher "Êtes-vous VRAIMENT sûr ?"
        overlay.dataset.pendingAction = JSON.stringify({ ...pendingData, confirmed: true });
    }
}
```

**Deuxième confirmation :**
```javascript
    else if (confirmed) {
        // La suppression est confirmée 2x
        console.log(`Suppression confirmée 2x: ${action}`);
        // TODO: fetch vers le serveur
        resetPendingAction();
        closeModale();
    }
}
```

#### Flux de confirmation pour delete-activite :

```
Clic "delete-activite"
  ↓
showDeleteConfirmation() → modale "Êtes-vous sûrs ?"
  ↓
Clic "Oui" (1ère confirmation)
  ↓
modale "ATTENTION : Cette action est IRRÉVERSIBLE. Voulez-vous vraiment continuer ?"
  ↓
Clic "Oui" (2e confirmation)
  ↓
Exécution de la suppression (fetch)
```

#### Pour les autres actions (delete-participant, rate-seance) :

```javascript
else {
    // Pas de double confirmation, exécution directe
    console.log(`Action confirmée: ${action}`);
    resetPendingAction();
    closeModale();
}
```

### Stockage de l'état (JSON)

```javascript
overlay.dataset.pendingAction = JSON.stringify(pendingActionData);
```

Les données d'action sont stockées en JSON pour persistence à travers les mises à jour DOM. Structure exemple :

```json
{
  "action": "delete-activite",
  "id": "1",
  "confirmed": false
}
```

---

## renderModale.js - Rendu et Gestion du DOM

### closeModale()

Réinitialise complètement l'overlay :

```javascript
function closeModale() {
    overlay.classList.remove('show-modale', 'error', 'success', 'danger');
    body.classList.remove('no-scroll');
    overlay.innerHTML = '';
}
```

### Fonctions render*(action, data)

Génériques pour tous les formulaires. Prennent deux paramètres :

- **action** : "Ajouter" ou "Modifier" (affecte le texte du bouton)
- **data** : objet avec valeurs pré-remplies (pour modification)

Exemple (renderAdherentModale) :

```javascript
function renderAdherentModale(action = 'Ajouter', data = {}) {
    const titre = data.adherentId ? 'Modification d\'un adhérent' : 'Ajout d\'un adhérent';
    // Génère le HTML avec les données pré-remplies
    overlay.innerHTML = addModale;
}
```

**Fonctions disponibles :**
- `renderAdherentModale()` - Formulaire adhérent
- `renderActivitesModale()` - Formulaire activité
- `renderSeanceModale()` - Formulaire séance
- `renderSelectAdherentModale()` - Sélection adhérent pour séance
- `renderMessageModale()` - Message informatif
- `renderWarningModale()` - Modale de confirmation

### showDeleteConfirmation(message, pendingActionData)

Affiche une modale de confirmation de suppression et stocke les données en JSON :

```javascript
function showDeleteConfirmation(message, pendingActionData = null) {
    overlay.classList.add('show-modale', 'error');
    body.classList.add('no-scroll');

    if (pendingActionData) {
        const pendingActionJSON = JSON.stringify(pendingActionData);
        overlay.dataset.pendingAction = pendingActionJSON;
    }

    renderWarningModale(message);
}
```

**Paramètres :**
- `message` : Texte à afficher dans la modale
- `pendingActionData` : Objet JS avec action, id, et contexte

### renderWarningModale(message, titre)

Génère une modale d'alerte avec deux boutons :
- "Non" → ferme la modale
- "Oui" → déclenche l'action confirm

### setPendingAction() et resetPendingAction()

```javascript
function setPendingAction(data = {}) {
    // Ancienne méthode : stockait dans des attributs data séparés
    // Maintenant remplacée par JSON.stringify dans showDeleteConfirmation
    overlay.dataset.pendingAction = action;
}

function resetPendingAction() {
    overlay.dataset.pendingAction = '';
    // Nettoyage complet
}
```

---

## starHover.js - Système de Notation

### Initialisation

```javascript
document.addEventListener("DOMContentLoaded", () => {
    const ratings = document.querySelectorAll(".rating-interactive");
```

Cible tous les éléments avec la classe `rating-interactive`.

### Structure HTML attendue

```html
<div class="rating-interactive" data-rating="0">
    <i class="star fa-regular fa-star"></i>
    <i class="star fa-regular fa-star"></i>
    <i class="star fa-regular fa-star"></i>
    <i class="star fa-regular fa-star"></i>
    <i class="star fa-regular fa-star"></i>
</div>
```

### Événements

**mouseenter sur une étoile :**
```javascript
star.addEventListener("mouseenter", () => {
    highlightStars(stars, index);
});
```

Remplit visuellement les étoiles jusqu'à celle survolée (classe `fa-solid`).

**mouseleave du conteneur :**
```javascript
rating.addEventListener('mouseleave', () => {
    resetStars(rating, stars);
});
```

Restaure l'état précédent basé sur `data-rating`.

### highlightStars(stars, maxIndex)

Ajoute la classe `hover-highlight` et passe les étoiles à `fa-solid` jusqu'à `maxIndex` inclus.

### resetStars(rating, stars)

Restaure l'affichage selon la note enregistrée dans `data-rating` :

```javascript
const currentRating = parseInt(rating.dataset.rating) || 0;
```

---

## Diagramme du Flux Complet

```
┌─────────────────────────────────────────────────────────────┐
│ 1. CLIC SUR BOUTON (data-action, data-type)                │
└─────────────────────┬───────────────────────────────────────┘
                      ↓
┌─────────────────────────────────────────────────────────────┐
│ 2. EXTRACTION ACTIONKEY (action-type)                       │
└─────────────────────┬───────────────────────────────────────┘
                      ↓
┌──────────────────────────────────────────────────────────────┐
│ 3. SWITCH ACTIONKEY                                          │
├────────────────────┬────────────────────┬─────────────────────┤
│ ADD/EDIT           │ DELETE             │ RATE/AUTRES         │
│ renderXxxModale()  │ showDeleteConfirm()│ renderWarningModale │
│                    │ + JSON.stringify   │                     │
└────────────────────┴────────────────────┴─────────────────────┘
                      ↓
┌──────────────────────────────────────────────────────────────┐
│ 4. CLIC BOUTON MODALE (cancel/confirm/submit)               │
└─────────────────────┬────────────────────────────────────────┘
                      ↓
┌──────────────────────────────────────────────────────────────┐
│ 5. SWITCH ACTION                                             │
├─────────────┬──────────────────────┬──────────────────────────┤
│ CANCEL      │ CONFIRM              │ SUBMIT                  │
│ closeModale │ Double confirmation? │ handleForm()            │
│             │ ├─ Oui → Affiche 2   │                         │
│             │ │   modale IRREV     │                         │
│             │ └─ Oui → fetch       │                         │
│             │   closeModale        │                         │
└─────────────┴──────────────────────┴──────────────────────────┘
```

---

## État d'une Action

### Avant confirmation
```json
{
  "action": "delete-adherent",
  "id": "5",
  "confirmed": false
}
```

### Après 1ère confirmation
```json
{
  "action": "delete-adherent",
  "id": "5",
  "confirmed": true
}
```

Lors du 2e confirm, l'action s'exécute réellement (fetch vers le serveur).

---

## Points Clés à Retenir

1. **Centralisation** : Un seul event listener gère tous les boutons
2. **JSON pour persistance** : overlay.dataset.pendingAction stocke l'état au format JSON
3. **Double confirmation** : Seulement pour les suppressions critiques
4. **Séparation des responsabilités** :
   - main.js = logique métier
   - renderModale.js = génération HTML
   - starHover.js = système de notation indépendant
5. **Réutilisabilité** : Les fonctions render* sont génériques et réutilisables

---

## Prochaines Étapes

- Ajouter les fetch vers le serveur dans les cas "Suppression confirmée 2x"
- Implémenter la logique de `handleForm()` pour les submissions
- Tester les différents flux avec la base de données
