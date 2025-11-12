---
title: Documentation de l'API REST
author: T. KARCHER
creator: Typora inc.
subject: Documentation
header:
footer: Documentation de l'API REST - T. KARCHER - Page "${pageNo}" / "${totalPages}"

---

# Documentation de l'API REST

---

**Date de création :** 01/09/2025 - T. KARCHER
**Date de modification :** 12/11/2025 - T. KARCHER
**Matière :** Documentation

---

## Sommaire

> [TOC]

<div style="page-break-after:always"></div>

## 1. Introduction

L'application Loisirs&Co dispose d'une API REST pour les opérations CRUD (Create, Read, Update, Delete) sur les ressources principales. L'API utilise JSON pour les requêtes et les réponses.

**Contraintes :**
- Authentification obligatoire (session PHP)
- Toutes les requêtes doivent contenir un corps JSON valide
- Les réponses sont au format JSON

---

## 2. Architecture de l'API

### Contrôleur API

**Fichier :** [app/core/ApiController.php](../../app/core/ApiController.php)

**Responsabilité :** Traiter les requêtes API POST/PUT/DELETE et les opérations de lecture spécialisées.

### Flux d'une requête API

```
Requête HTTP → Router (détecte route API) → ApiController::handleRequest()
    ↓
Vérification authentification (Auth::isAuthenticated())
    ↓
Parsing JSON du body
    ↓
Validation des données selon le modèle
    ↓
Appel du modèle (create/update/delete)
    ↓
Réponse JSON (succès ou erreur)
```

---

## 3. Authentification

Toute requête API nécessite une **session utilisateur valide**.

**Vérification :**
```php
if (!Auth::isAuthenticated()) {
    return 401 Unauthorized
}
```

**Comment s'authentifier :**
1. Accéder à `/auth/login` et se connecter
2. La session PHP est créée automatiquement
3. Les requêtes ultérieures incluent le cookie de session

---

## 4. Endpoints API

### 4.1 Format des URLs

```
[MÉTHODE] /[ressource]/[action]
```

**Ressources disponibles :**
- `adherents` → Modèle `Adherents`
- `activites` → Modèle `Activites`
- `seances` → Modèle `Seances`
- `participants` → Modèle `Participants`

**Actions disponibles :**
- `create` → POST
- `update` → PUT
- `delete` → DELETE
- `list` → GET

---

## 5. Opérations CRUD

### 5.1 CREATE - Ajouter une ressource

**Endpoint :** `POST /[ressource]/create`

**Contenu de la requête :**
```json
{
  "champ1": "valeur1",
  "champ2": "valeur2"
}
```

**Réponse de succès (200) :**
```json
{
  "success": true,
  "message": "Adhérent(e) créé(e) avec succès",
  "data": {
    "id": 42,
    "message": "Adhérent(e) créé(e) avec succès"
  }
}
```

**Réponse d'erreur (400/500) :**
```json
{
  "success": false,
  "error": "Le champ 'nom' est obligatoire"
}
```

#### Exemples par ressource

##### Créer un adhérent

```
POST /adherents/create
```

**Body :**
```json
{
  "nom": "DUPONT",
  "prenom": "Jean",
  "adresse": "15 rue des Vosges",
  "codePostal": "68000",
  "ville": "Colmar",
  "dateNaissance": "1990-05-15"
}
```

**Validation :**
- `nom`, `prenom`, `adresse`, `codePostal`, `ville`, `dateNaissance` obligatoires
- `codePostal` : 5 chiffres exactement
- `dateNaissance` : format YYYY-MM-DD

---

##### Créer une activité

```
POST /activites/create
```

**Body :**
```json
{
  "nomActivite": "escalade",
  "coutUnitaire": 50.00,
  "prixUnitaire": 75.00,
  "photo": "https://example.com/escalade.jpg",
  "icone": "fa-solid fa-mountain-sun"
}
```

**Validation :**
- `nomActivite` obligatoire
- `coutUnitaire`, `prixUnitaire` obligatoires et positifs
- `prixUnitaire` ≥ `coutUnitaire`
- `photo` (optionnel) : URL valide
- `icone` (optionnel) : format Font Awesome

---

##### Créer une séance

```
POST /seances/create
```

**Body :**
```json
{
  "numActivite": 1,
  "dateDebut": "2025-11-20",
  "heureDebut": "14:30:00"
}
```

**Validation :**
- `numActivite` obligatoire
- `dateDebut` obligatoire, format YYYY-MM-DD
- `heureDebut` (optionnel) : format HH:MM:SS

---

##### Inscrire un adhérent à une séance (Participant)

```
POST /participants/create
```

**Body :**
```json
{
  "numAdherent": 5,
  "numSeance": 10
}
```

**Validation :**
- `numAdherent` obligatoire
- `numSeance` obligatoire
- Clé composée (numAdherent, numSeance) - erreur 409 si doublon

---

### 5.2 UPDATE - Modifier une ressource

**Endpoint :** `PUT /[ressource]/update`

**Contenu de la requête :**
```json
{
  "[ID_FIELD]": "valeur",
  "champAModifier": "nouvelleValeur"
}
```

**Réponse de succès (200) :**
```json
{
  "success": true,
  "message": "Modification réussie",
  "data": {
    "id": 42
  }
}
```

**Réponse d'erreur (400/404/500) :**
```json
{
  "success": false,
  "error": "Cet enregistrement n'existe pas ou a été supprimé"
}
```

#### Exemples par ressource

**Champs ID selon la ressource :**
- `Adherents` → `numAdherent`
- `Activites` → `numActivite`
- `Seances` → `numSeance`
- `Participants` → `numAdherent` (clé composée)

##### Modifier un adhérent

```
PUT /adherents/update
```

**Body :**
```json
{
  "numAdherent": 5,
  "prenom": "Jacques"
}
```

---

##### Modifier une note d'appréciation (Participant)

```
PUT /participants/update
```

**Body :**
```json
{
  "numAdherent": 5,
  "numSeance": 10,
  "noteAppreciation": 4
}
```

**Validation :**
- `noteAppreciation` : 1-5 ou null

---

### 5.3 DELETE - Supprimer une ressource

**Endpoint :** `DELETE /[ressource]/delete`

**Contenu de la requête :**
```json
{
  "[ID_FIELD]": "valeur"
}
```

**Réponse de succès (200) :**
```json
{
  "success": true,
  "message": "Suppression réussie",
  "data": {
    "id": 42
  }
}
```

**Réponse d'erreur (400/500) :**
```json
{
  "success": false,
  "error": "ID manquant pour la suppression"
}
```

#### Exemples par ressource

##### Supprimer un adhérent

```
DELETE /adherents/delete
```

**Body :**
```json
{
  "numAdherent": 5
}
```

---

##### Retirer un participant d'une séance

```
DELETE /participants/delete
```

**Body :**
```json
{
  "numAdherent": 5,
  "numSeance": 10
}
```

**Note :** Pour Participants (clé composée), les deux IDs sont obligatoires.

---

### 5.4 LIST - Récupérer toutes les ressources

**Endpoint :** `GET /[ressource]/list`

**Réponse de succès (200) :**
```json
{
  "success": true,
  "message": "Liste récupérée",
  "data": [
    { "numAdherent": 1, "nom": "MARTIN", "prenom": "Sophie", ... },
    { "numAdherent": 2, "nom": "DUPONT", "prenom": "Jean", ... }
  ]
}
```

**Réponse d'erreur (500) :**
```json
{
  "success": false,
  "error": "Erreur : ..."
}
```

#### Exemples

```
GET /adherents/list
GET /activites/list
GET /seances/list
GET /participants/list
```

---

## 6. Codes de statut HTTP

| Code | Signification | Cas d'usage |
|------|---------------|-----------|
| 200 | OK | Opération réussie |
| 400 | Bad Request | Données invalides, champs manquants |
| 401 | Unauthorized | Authentification requise |
| 404 | Not Found | Ressource/modèle introuvable |
| 409 | Conflict | Doublon (ex: Participant déjà inscrit) |
| 500 | Internal Server Error | Erreur serveur |

---

## 7. Validation des données

### Adhérents

| Champ | Type | Règles |
|-------|------|--------|
| `nom` | string | Obligatoire |
| `prenom` | string | Obligatoire |
| `adresse` | string | Obligatoire |
| `codePostal` | string | Obligatoire, 5 chiffres |
| `ville` | string | Obligatoire |
| `dateNaissance` | date | Obligatoire, format YYYY-MM-DD |

### Activités

| Champ | Type | Règles |
|-------|------|--------|
| `nomActivite` | string | Obligatoire |
| `coutUnitaire` | decimal | Obligatoire, ≥ 0 |
| `prixUnitaire` | decimal | Obligatoire, ≥ coutUnitaire |
| `photo` | string | Optionnel, URL valide |
| `icone` | string | Optionnel, format Font Awesome |

### Séances

| Champ | Type | Règles |
|-------|------|--------|
| `numActivite` | integer | Obligatoire, FK vers Activites |
| `dateDebut` | date | Obligatoire, format YYYY-MM-DD |
| `heureDebut` | time | Optionnel, format HH:MM:SS |

### Participants

| Champ | Type | Règles |
|-------|------|--------|
| `numAdherent` | integer | Obligatoire, FK vers Adherents |
| `numSeance` | integer | Obligatoire, FK vers Seances |
| `noteAppreciation` | integer | Optionnel, 1-5 ou null |

---

## 8. Gestion des erreurs

### Erreurs communes

**Authentification manquante**
```
Status: 401
{
  "success": false,
  "error": "Authentification requise"
}
```

**JSON invalide**
```
Status: 400
{
  "success": false,
  "error": "JSON invalide"
}
```

**Données manquantes**
```
Status: 400
{
  "success": false,
  "error": "Le champ 'nom' est obligatoire"
}
```

**Ressource inexistante**
```
Status: 404
{
  "success": false,
  "error": "Cet enregistrement n'existe pas ou a été supprimé"
}
```

**Doublon**
```
Status: 409
{
  "success": false,
  "error": "Cet adhérent est déjà inscrit à cette séance"
}
```

---

## 9. Exemples de requêtes cURL

### Créer un adhérent

```bash
curl -X POST http://projet-ran.local/adherents/create \
  -H "Content-Type: application/json" \
  -d '{
    "nom": "DUPONT",
    "prenom": "Jean",
    "adresse": "15 rue des Vosges",
    "codePostal": "68000",
    "ville": "Colmar",
    "dateNaissance": "1990-05-15"
  }' \
  -b "PHPSESSID=xxxxx"
```

### Modifier un adhérent

```bash
curl -X PUT http://projet-ran.local/adherents/update \
  -H "Content-Type: application/json" \
  -d '{
    "numAdherent": 5,
    "prenom": "Jacques"
  }' \
  -b "PHPSESSID=xxxxx"
```

### Supprimer un adhérent

```bash
curl -X DELETE http://projet-ran.local/adherents/delete \
  -H "Content-Type: application/json" \
  -d '{"numAdherent": 5}' \
  -b "PHPSESSID=xxxxx"
```

### Récupérer la liste des adhérents

```bash
curl -X GET http://projet-ran.local/adherents/list \
  -b "PHPSESSID=xxxxx"
```

---

## 10. Intégration Frontend

Les modales JavaScript utilisent l'API pour les opérations CRUD.

**Exemple : Créer un adhérent depuis une modale**

```javascript
async function createAdherent(formData) {
    try {
        const response = await fetch('/adherents/create', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(formData)
        });

        const result = await response.json();

        if (result.success) {
            console.log('Adhérent créé : ', result.data.id);
            closeModale();
            // Rafraîchir la liste
            location.reload();
        } else {
            console.error('Erreur : ', result.error);
            showErrorMessage(result.error);
        }
    } catch (error) {
        console.error('Erreur réseau : ', error);
    }
}
```

---

## 11. Limitation et sécurité

### Protection

- **Authentification obligatoire** : Toutes les requêtes API exigent une session valide
- **Prepared statements** : Protection contre l'injection SQL via paramètres nommés
- **Validation côté serveur** : Tous les champs sont validés avant insertion/modification

### À améliorer

- **Tokens CSRF** : Ajouter une protection CSRF pour les requêtes API
- **Rate limiting** : Implémenter un limite de requêtes par IP/utilisateur
- **Logging** : Enregistrer toutes les opérations API pour audit
- **Permissions granulaires** : Contrôle d'accès par entité (admin vs membre)

---

## 12. Évolutions futures

- [ ] Support de filtrage/recherche sur les endpoints LIST
- [ ] Pagination pour les grandes listes
- [ ] Sorting par champs multiples
- [ ] GraphQL comme alternative à REST
- [ ] Documentation OpenAPI/Swagger
- [ ] Support des webhooks

---

*Document réalisé dans le cadre d'une formation en développement web*
