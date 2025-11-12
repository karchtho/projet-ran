---
title: Gestion des Modales
author: T. KARCHER
creator: Typora inc.
subject: Documentation
header:
footer: Gestion des Modales - T. KARCHER - Page "${pageNo}" / "${totalPages}"

---

# Gestion des Modales

---

**Date de création :** 01/09/2025 - T. KARCHER
**Date de modification :** 12/11/2025 - T. KARCHER (Mise à jour conformité)
**Matière :** Documentation

---

## Sommaire

> [TOC]

<div style="page-break-after:always"></div>

## Architecture Générale

Le système de gestion des modales est basé sur trois fichiers JS principaux :

1. **main.js** - Gestion des événements et logique métier
2. **renderModale.js** - Rendu HTML et gestion du DOM
3. **starHover.js** - Système d'interaction pour les étoiles de notation

Fichiers supportants :
- **handleDelete.js** - Gestion des requêtes DELETE
- **handleForm.js** - Gestion des soumissions de formulaire
- **handleRating.js** - Gestion de la notation des séances
- **getAdherentsList.js** - Récupération de la liste des adhérents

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
- `data-action` : type d'action (add, edit, delete, cancel, confirm, submit, rate)
- `data-type` : catégorie (activite, adherent, seance, participant)

L'`actionKey` combine ces deux pour une clé unique (ex: `delete-activite`).

**Convention HTML** : Les attributs utilisent la notation kebab-case (ex: `data-num-adherent`), qui sont automatiquement convertis en camelCase par JavaScript (ex: `button.dataset.numAdherent`).

### Messages centralisés

```javascript
const MSG = {
    activiteDelete: 'Cette action supprimera l\'activité...',
    adherentDelete: 'Etes-vous sûrs de vouloir supprimer l\'adhérent ?...',
    participantDelete: (nom) => `Êtes-vous sûr de vouloir retirer ${nom}...`,
    seanceDelete: 'Êtes-vous sûr de vouloir supprimer cette séance ?',
    networkError: 'Une erreur réseau est survenue...',
    parsingError: 'Impossible de traiter la réponse du serveur',
    serverError: 'Erreur serveur, veuillez réessayer',
    validationError: 'Données invalides.',
    sessionExpired: 'Session expirée, Redirection...',
    success: 'Opération réussie !',
    adherentDeleted: 'Adhérent supprimé avec succès.',
    activiteDeleted: 'Activité supprimée avec succès',
    seanceDeleted: 'Séance supprimée avec succès',
    participantDeleted: 'Participant supprimé avec succès',
    genericError: 'Une erreur est survenue',
    doubleConfirm: '<span class="bold">ATTENTION</span> : Cette action est <span class="bold">IRRÉVERSIBLE</span>. Voulez-vous vraiment continuer ?'
};
```

Les messages sont définis une seule fois au début du listener, améliorant la maintenabilité.

### Switch des Actions (Lignes 46-151)

Le premier switch gère les **actions de type CRUD** :

```javascript
switch (actionKey) {
    case "add-activite":
        // Affichage modale d'ajout
        overlay.classList.add('show-modale');
        body.classList.add('no-scroll');
        renderActivitesModale();
        break;

    case "edit-activite":
        // Affichage modale de modification avec données pré-remplies
        overlay.classList.add('show-modale');
        body.classList.add('no-scroll');
        renderActivitesModale("Modifier", button.dataset);
        break;

    case "delete-activite":
        // Affichage modale de confirmation avec stockage de l'action
        showDeleteConfirmation(
            MSG.activiteDelete,
            {
                action: actionKey,
                numActivite: button.dataset.numActivite
            }
        );
        break;
    // ... autres cas similaires
}
```

**Actions disponibles (27 cas traités)** :

1. **Add/Edit (non-suppression)** : 
   - Affichage direct de la modale de formulaire
   - Les données pré-existantes sont passées en paramètre

2. **Delete** : 
   - Affichage d'une modale de confirmation avec stockage de données
   - Contexte supplémentaire inclus (ex: numActivite pour seance)

3. **Rate (notation)** : 
   - Affichage modale de succès
   - Appel immédiat à handleRating()

### Switch des Confirmations (Lignes 154-214)

Le deuxième switch gère les **actions simples** (boutons de la modale) :

```javascript
switch (action) {
    case "cancel":
        resetPendingAction();
        closeModale();
        break;

    case "confirm":
        // Logique de double confirmation
        const pendingData = overlay.dataset.pendingAction 
            ? JSON.parse(overlay.dataset.pendingAction) 
            : null;
        
        if (doubleConfirmActions.includes(action)) {
            if (!confirmed) {
                // Première confirmation
                overlay.data.pendingAction = JSON.stringify({ ...pendingData, confirmed: true });
            } else if (confirmed) {
                // Deuxième confirmation → exécution
                handleDelete(endpoint, pendingData);
                resetPendingAction();
            }
        } else {
            // Pas de double confirmation
            handleDelete(endpoint, pendingData);
            resetPendingAction();
        }
        break;

    case "submit":
        handleForm(form, endpoint);
        break;
}
```

### Système de Double Confirmation

#### Actions critiques (avec double confirmation)

Les actions suivantes demandent **deux confirmations** :
- `delete-seance`
- `delete-activite`
- `delete-adherent`

#### Flux détaillé pour delete-activite :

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
Appel handleDelete() avec fetch vers le serveur
```

**Code d'implémentation** (lignes 175-189) :

```javascript
const doubleConfirmActions = ['delete-seance', 'delete-activite', 'delete-adherent'];

if (doubleConfirmActions.includes(action)) {
    if (!confirmed) {
        // Première confirmation : afficher 2e modale
        overlay.classList.add('show-modale', 'error');
        renderWarningModale(MSG.doubleConfirm);
        overlay.dataset.pendingAction = JSON.stringify({ ...pendingData, confirmed: true });
    } else if (confirmed) {
        // Deuxième confirmation reçue
        const endpoint = getDeleteEndpoint(action);
        handleDelete(endpoint, pendingData);
        resetPendingAction();
    }
}
```

#### Actions sans double confirmation

- `delete-participant`
- `rate-seance`

Ces actions s'exécutent directement après une seule confirmation.

### Stockage de l'état (JSON)

```javascript
overlay.dataset.pendingAction = JSON.stringify(pendingActionData);
```

Les données d'action sont stockées en **JSON** dans l'attribut data de l'overlay pour persistence à travers les mises à jour du DOM. 

**Structure d'exemple** :

```json
{
  "action": "delete-activite",
  "numActivite": "1",
  "confirmed": false
}
```

**Après 1ère confirmation** :

```json
{
  "action": "delete-activite",
  "numActivite": "1",
  "confirmed": true
}
```

La structure JSON est flexible et peut inclure d'autres données selon le contexte (ex: `numSeance`, `numActivite` ensemble).

---

## renderModale.js - Rendu et Gestion du DOM

### closeModale()

Réinitialise complètement l'overlay :

```javascript
function closeModale() {
    if (closeModaleTimeout) {
        clearTimeout(closeModaleTimeout);
        closeModaleTimeout = null;
    }

    overlay.classList.remove('show-modale', 'error', 'success', 'danger');
    body.classList.remove('no-scroll');
    overlay.innerHTML = '';
    location.reload();  // ← Rechargement de la page après fermeture
}
```

**Important** : La fonction appelle `location.reload()` pour actualiser l'affichage après une opération (création/modification/suppression).

### closeModaleDelayed(delay = 3000)

Ferme la modale après un délai avec gestion du timeout :

```javascript
function closeModaleDelayed(delay = 3000) {
    // Annuler tout timeout précédent
    if (closeModaleTimeout) {
        clearTimeout(closeModaleTimeout);
    }

    // Créer un nouveau timeout
    closeModaleTimeout = setTimeout(() => {
        closeModale();
        closeModaleTimeout = null;
        location.reload();
    }, delay);
}
```

**Utilisée pour** : Afficher un message de succès/erreur pendant quelques secondes avant de recharger.

### Fonctions render*(action, data)

Génériques pour tous les formulaires. Prennent deux paramètres :

- **action** : "Ajouter" ou "Modifier" (affecte le texte du bouton)
- **data** : objet avec valeurs pré-remplies (pour modification)

**Exemple (renderAdherentModale)** :

```javascript
function renderAdherentModale(action = 'Ajouter', data = {}) {
    const titre = data.numAdherent 
        ? 'Modification d\'un adhérent' 
        : 'Ajout d\'un adhérent';
    const adherentModale = /* html */ `<div id="modale" ...>
        <h3>${titre}</h3>
        <form action="" method="post" class="form" 
              data-action="${data.numAdherent ? 'edit' : 'add'}" 
              data-type="adherent">
            ${data.numAdherent ? `<input type="hidden" name="numAdherent" value="${data.numAdherent}">` : ''}
            <!-- Champs du formulaire pré-remplis avec data.* -->
        </form>
    </div>`;
    overlay.innerHTML = adherentModale;
}
```

**Fonctions disponibles** :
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

**Paramètres** :
- `message` : Texte à afficher dans la modale
- `pendingActionData` : Objet JS avec action, id, et contexte supplémentaire

### renderWarningModale(message, titre)

Génère une modale d'alerte avec deux boutons :
- "Non" → `data-action="cancel"` → ferme la modale
- "Oui" → `data-action="confirm"` → déclenche la confirmation

### renderMessageModale(message, titre)

Génère une modale informative avec un bouton "Compris" pour confirmer la lecture.

### setPendingAction() et resetPendingAction()

```javascript
function resetPendingAction() {
    overlay.dataset.pendingAction = '';
    // Nettoyage complet des attributs
}
```

**Note** : `setPendingAction()` est une ancienne implémentation et n'est plus utilisée. Privilégier `JSON.stringify()` directement.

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

L'attribut `data-rating` contient la note actuelle enregistrée (0-5).

### Événements

**mouseenter sur une étoile** :
```javascript
star.addEventListener("mouseenter", () => {
    highlightStars(stars, index);
});
```

Remplit visuellement les étoiles jusqu'à celle survolée en ajoutant la classe `hover-highlight` et en passant à `fa-solid`.

**mouseleave du conteneur** :
```javascript
rating.addEventListener('mouseleave', () => {
    resetStars(rating, stars);
});
```

Restaure l'état précédent basé sur `data-rating`.

### highlightStars(stars, maxIndex)

Ajoute la classe `hover-highlight` et passe les étoiles à `fa-solid` jusqu'à `maxIndex` inclus.

**Effet visuel** : Les étoiles jusqu'à l'index deviennent pleines.

### resetStars(rating, stars)

Restaure l'affichage selon la note enregistrée dans `data-rating` :

```javascript
const currentRating = parseInt(rating.dataset.rating) || 0;
```

Les étoiles pleines (fa-solid) correspondent au nombre de la note enregistrée.

---

## Fichiers auxiliaires JavaScript

### handleDelete.js

Gère les requêtes DELETE pour les suppressions :

```javascript
function getDeleteEndpoint(action) {
    const [actionType, actionAction] = action.split('-');
    const pluralAction = actionAction + 's';
    return `/${pluralAction}/${actionType}`;
}

async function handleDelete(endpoint, pendingData) {
    // Envoie une requête DELETE avec le JSON des données
    const response = await fetch(endpoint, {
        method: 'DELETE',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(pendingData)
    });
    // Traite les réponses et affiche les messages appropriés
}
```

**Endpoints générés** :
- `delete-activite` → `/activites/delete`
- `delete-adherent` → `/adherents/delete`
- `delete-seance` → `/seances/delete`
- `delete-participant` → `/participants/delete`

### handleForm.js

Gère la validation et la soumission des formulaires :

```javascript
function handleForm(form, endpoint = null) {
    const errors = validateForm(form);
    displayErrors(form, errors);
    addRealTimeValidation(form);

    if (Object.keys(errors).length === 0 && endpoint) {
        submitForm(endpoint, form);
    }
}

function getFormEndpoint(form) {
    const action = form.dataset.action;  // 'add' ou 'edit'
    const type = form.dataset.type;       // 'adherent', 'activite', etc.
    
    const endpoints = {
        'add-adherent': '/adherents/create',
        'edit-adherent': '/adherents/update',
        'add-activite': '/activites/create',
        'edit-activite': '/activites/update',
        'add-seance': '/seances/create',
        'edit-seance': '/seances/update',
        'add-participant': '/participants/create',
        'edit-participant': '/participants/update'
    };
    
    return endpoints[`${action}-${type}`] || null;
}
```

**Validations implémentées** :
- Champs obligatoires
- Code postal (5 chiffres)
- Format de date
- Nombres positifs
- Prix (format monétaire)
- Comparaison coût vs prix (unitaire)

### handleRating.js

Gère l'envoi de la notation d'une séance :

```javascript
async function handleRating(endpoint, data = {}) {
    const response = await fetch(endpoint, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    });
    // Affiche confirmation ou erreur
}
```

**Endpoint** : `/participants/update`

**Données envoyées** :
```json
{
    "action": "rate-seance",
    "numAdherent": 5,
    "numSeance": 12,
    "noteAppreciation": 4
}
```

### getAdherentsList.js

Récupère la liste des adhérents disponibles pour l'ajouter à une séance :

```javascript
async function getAdherentsList(endpoint) {
    const response = await fetch(endpoint);
    return await response.json();
}
```

**Endpoint** : `/adherents/list`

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
│ 3. SWITCH ACTIONKEY (main.js:46-151)                         │
├────────────────────┬────────────────────┬─────────────────────┤
│ ADD/EDIT           │ DELETE             │ RATE/AUTRES         │
│ renderXxxModale()  │ showDeleteConfirm()│ renderMessageModale │
│                    │ + JSON.stringify   │ + handleRating()    │
└────────────────────┴────────────────────┴─────────────────────┘
                      ↓
┌──────────────────────────────────────────────────────────────┐
│ 4. CLIC BOUTON MODALE (cancel/confirm/submit)               │
└─────────────────────┬────────────────────────────────────────┘
                      ↓
┌──────────────────────────────────────────────────────────────┐
│ 5. SWITCH ACTION (main.js:154-214)                           │
├─────────────┬──────────────────────┬──────────────────────────┤
│ CANCEL      │ CONFIRM              │ SUBMIT                  │
│ closeModale │ Double confirmation? │ handleForm()            │
│             │ ├─ Non confirmé →    │ handleRating()          │
│             │ │   Affiche 2 modal  │                         │
│             │ ├─ Confirmé 2x →     │                         │
│             │ │   handleDelete()   │                         │
│             │ └─ Pas double →      │                         │
│             │   handleDelete()     │                         │
└─────────────┴──────────────────────┴──────────────────────────┘
                      ↓
┌──────────────────────────────────────────────────────────────┐
│ 6. FETCH VERS LE SERVEUR                                     │
│ - DELETE /ressources/delete                                  │
│ - POST /ressources/create                                    │
│ - POST /ressources/update                                    │
│ - POST /participants/update (rating)                         │
└──────────────────────────────────────────────────────────────┘
                      ↓
┌──────────────────────────────────────────────────────────────┐
│ 7. AFFICHAGE MESSAGE SUCCÈS/ERREUR                           │
│ - closeModaleDelayed()                                       │
│ - location.reload()                                          │
└──────────────────────────────────────────────────────────────┘
```

---

## État d'une Action Suppression

### Avant confirmation
```json
{
  "action": "delete-adherent",
  "numAdherent": "5",
  "confirmed": false
}
```

Stocké dans : `overlay.dataset.pendingAction`

### Après 1ère confirmation
```json
{
  "action": "delete-adherent",
  "numAdherent": "5",
  "confirmed": true
}
```

La modale affiche le message d'avertissement IRRÉVERSIBLE.

### Après 2e confirmation
L'action s'exécute réellement (fetch DELETE vers le serveur), puis la page se recharge.

---

## Points Clés à Retenir

1. **Centralisation** : Un seul event listener gère tous les boutons
2. **JSON pour persistance** : `overlay.dataset.pendingAction` stocke l'état au format JSON
3. **Double confirmation** : Seulement pour les suppressions critiques (activité, adhérent, séance)
4. **Séparation des responsabilités** :
   - **main.js** = logique métier et routage
   - **renderModale.js** = génération HTML
   - **starHover.js** = système de notation indépendant
   - **handleDelete.js** = requêtes DELETE
   - **handleForm.js** = validation et soumission de formulaires
   - **handleRating.js** = notation des séances
5. **Réutilisabilité** : Les fonctions render* sont génériques et réutilisables
6. **Rechargement automatique** : `closeModale()` déclenche un rechargement de page

---

## Prochaines Étapes

- ✅ Suppression confirmée 2x → fetch vers le serveur (implémentée)
- ✅ Logique de `handleForm()` pour les submissions (implémentée)
- ✅ Gestion des erreurs réseau et serveur (implémentée)
- [ ] Tests des différents flux avec la base de données
- [ ] Mode production : limiter l'affichage des erreurs techniques
