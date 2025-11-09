# Documentation Technique - Architecture de l'Application "Loisirs&Co"

## Table des matières

1. [Point d'entrée de l'application](#1-point-dentrée-de-lapplication)
2. [Système de routing](#2-système-de-routing)
3. [Système d'authentification](#3-système-dauthentification)
4. [Contrôleur de base](#4-contrôleur-de-base)
5. [Contrôleurs spécifiques](#5-contrôleurs-spécifiques)
6. [Flux complet d'une requête](#6-flux-complet-dune-requête)
7. [Système de vues et templates](#7-système-de-vues-et-templates)
8. [Fichiers de configuration](#8-fichiers-de-configuration)
9. [Assets et ressources](#9-assets-et-ressources)
10. [Ordre d'exécution complet](#10-ordre-dexécution-complet)
11. [Diagramme d'architecture](#11-diagramme-darchitecture)
12. [Authentification et sécurité](#12-authentification-et-sécurité)
13. [Points d'amélioration](#13-points-damélioration)
14. [Résumé des fichiers clés](#14-résumé-des-fichiers-clés)
15. [Technologies utilisées](#15-technologies-utilisées)

---

## 1. Point d'entrée de l'application

### Fichier: [public/index.php](../../public/index.php)

C'est le **point d'entrée unique** de l'application. Toutes les requêtes HTTP sont redirigées vers ce fichier grâce au fichier `.htaccess` situé dans le dossier `public/`.

#### Code principal:

```php
<?php
// Démarrage de la session
session_start();

// Chargement de la configuration depuis le .env
require_once '../config/config.php';

// Autoloading des classes
require_once '../app/core/Auth.php';
require_once '../app/core/Router.php';
require_once '../app/core/BaseController.php';
require_once '../app/controllers/AuthController.php';
require_once '../app/controllers/HomeController.php';
require_once '../app/controllers/ActivitesController.php';
require_once '../app/controllers/AdherentsController.php';

// Récupération de l'URL demandée par l'utilisateur
$requestUri = $_SERVER['REQUEST_URI'];

// Création et exécution du routeur
$router = new Router();
$router->handleRequest($requestUri);
```

#### Rôle et fonctionnement:

1. **Initialisation de la session** avec `session_start()` pour gérer les données utilisateur (authentification, messages flash, etc.)
2. **Chargement de la configuration** depuis le fichier `config/config.php`
3. **Inclusion manuelle des classes** - L'application n'utilise pas d'autoloader PSR-4, toutes les classes sont chargées manuellement
4. **Capture de l'URI** via `$_SERVER['REQUEST_URI']` pour savoir quelle page l'utilisateur demande
5. **Instanciation du routeur** qui va analyser l'URL et déterminer quel contrôleur et quelle méthode exécuter
6. **Délégation de la requête** au routeur via `handleRequest()`

#### Flux d'exécution:

```
Requête HTTP → .htaccess → index.php → Router → Controller → View → Réponse HTML
```

---

## 2. Système de routing

### Fichier: [app/core/Router.php](../../app/core/Router.php)

Le **Router** est responsable de l'analyse de l'URL et du dispatching vers le bon contrôleur et la bonne action.

### Architecture du Router

#### Méthode principale: `handleRequest($uri)`

Cette méthode orchestre tout le processus de routing:

```php
public function handleRequest($uri) {
    // 1. Nettoie l'URI
    $cleanUri = $this->cleanUri($uri);

    // 2. Découpe l'URI en segments
    $segments = $this->parseUri($cleanUri);

    // 3. Gère les routes spéciales (auth, etc.)
    $specialRoute = $this->handleSpecialRoutes($segments);

    // 4. Détermine le contrôleur et l'action
    if ($specialRoute) {
        list($controllerName, $actionName, $params) = $specialRoute;
    } else {
        $controllerName = $this->getControllerName($segments);
        $actionName = $this->getActionName($segments);
        $params = [];
    }

    // 5. Exécute l'action du contrôleur
    $this->executeAction($controllerName, $actionName, $params);
}
```

### Méthodes détaillées

| Méthode | Entrée | Sortie | Rôle |
|---------|--------|--------|------|
| `cleanUri($uri)` | URL brute | URL normalisée | Supprime les paramètres GET (`?id=1`), le préfixe `/projet-ran/public/`, et les slashes inutiles |
| `parseUri($cleanUri)` | URL propre | Array de segments | Découpe l'URL par `/`. Ex: `/activites/show/1` → `['activites', 'show', '1']` |
| `handleSpecialRoutes($segments)` | Segments | `[$controller, $action, $params]` ou `null` | Gère les routes spéciales comme `/auth/login` et `/auth/logout` |
| `getControllerName($segments)` | Segments | Nom du contrôleur | Prend le premier segment, le met en PascalCase et ajoute "Controller". Ex: `'activites'` → `'ActivitesController'` |
| `getActionName($segments)` | Segments | Nom de l'action | Prend le deuxième segment ou retourne `'index'` par défaut |
| `executeAction($controller, $action, $params)` | Données de routing | Exécution | Crée l'instance du contrôleur et appelle la méthode avec les paramètres |

### Routes disponibles

```
GET  /                    → HomeController::index()
GET  /auth/login          → AuthController::showLogin()
POST /auth/login          → AuthController::processLogin()
GET  /auth/logout         → AuthController::logout()
GET  /activites           → ActivitesController::index()
GET  /activites/show/{id} → ActivitesController::show($id)
GET  /adherents           → AdherentsController::index()
```

### Logique de détermination du contrôleur

- **URL vide** (`/`) → `HomeController`
- **URL `/nom`** → `NomController` (première lettre en majuscule + "Controller")
- **URL `/nom/action`** → `NomController::action()`
- **URL `/nom/action/param1/param2`** → `NomController::action($param1, $param2)`

### Exemple de routing

```
URL: http://localhost/projet-ran/public/activites/show/1

1. cleanUri('/projet-ran/public/activites/show/1')
   → 'activites/show/1'

2. parseUri('activites/show/1')
   → ['activites', 'show', '1']

3. handleSpecialRoutes(['activites', 'show', '1'])
   → null (pas de route spéciale)

4. getControllerName(['activites', 'show', '1'])
   → 'ActivitesController'

5. getActionName(['activites', 'show', '1'])
   → 'show'

6. executeAction('ActivitesController', 'show', ['1'])
   → Instancie ActivitesController et appelle show(1)
```

---

## 3. Système d'authentification

### Fichier: [app/core/Auth.php](../../app/core/Auth.php)

La classe **Auth** est une classe statique qui gère l'authentification et les sessions utilisateur.

### Constantes

```php
private const SESSION_LIFETIME = 1800; // 30 minutes d'inactivité maximale
```

### Méthodes principales

#### `Auth::isAuthenticated(): bool`

Vérifie si un utilisateur est authentifié.

**Algorithme:**
1. Vérifie la présence de `$_SESSION['user_id']`
2. Si présent, valide que la dernière activité date de moins de 30 minutes
3. Si valide, met à jour `$_SESSION['last_activity']` avec l'heure actuelle
4. Retourne `true` si authentifié et session valide, `false` sinon

```php
public static function isAuthenticated(): bool {
    if (!isset($_SESSION['user_id'])) {
        return false;
    }

    if (isset($_SESSION['last_activity'])) {
        if (time() - $_SESSION['last_activity'] > self::SESSION_LIFETIME) {
            self::logout();
            return false;
        }
    }

    $_SESSION['last_activity'] = time();
    return true;
}
```

#### `Auth::login($userId, $username): void`

Connecte un utilisateur et initialise sa session.

**Étapes:**
1. Régénère l'ID de session pour éviter la fixation de session (sécurité)
2. Stocke les informations utilisateur dans `$_SESSION`
3. Enregistre l'heure de connexion et de dernière activité

```php
public static function login($userId, $username): void {
    session_regenerate_id(true); // Sécurité anti-fixation

    $_SESSION['user_id'] = $userId;
    $_SESSION['user_name'] = $username;
    $_SESSION['last_activity'] = time();
    $_SESSION['login_time'] = time();
}
```

#### `Auth::logout(): void`

Déconnecte l'utilisateur et détruit sa session.

**Étapes:**
1. Vide complètement le tableau `$_SESSION`
2. Supprime le cookie de session du navigateur
3. Détruit la session côté serveur

```php
public static function logout(): void {
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, ...);
    }

    session_unset();
    session_destroy();
}
```

#### `Auth::getCurrentUser(): ?array`

Récupère les informations de l'utilisateur connecté.

**Retour:**
- Si authentifié: `['id' => ..., 'name' => ...]`
- Sinon: `null`

### Variables de session

Après authentification, la session contient:

```php
$_SESSION = [
    'user_id'        => 1,              // ID de l'utilisateur
    'user_name'      => 'Jean Dupont',  // Nom complet
    'last_activity'  => 1729946400,     // Timestamp dernière activité
    'login_time'     => 1729946200,     // Timestamp de connexion
    'login_error'    => null,           // Message d'erreur (temporaire)
    'login_message'  => null            // Message de confirmation (temporaire)
];
```

---

## 4. Contrôleur de base

### Fichier: [app/core/BaseController.php](../../app/core/BaseController.php)

**BaseController** est la classe parente de tous les contrôleurs. Elle fournit des méthodes utilitaires communes.

### Méthode principale: `loadView()`

Cette méthode charge une vue avec le layout (header, footer) et transmet les données.

```php
protected function loadView($viewPath, $data = []) {
    // 1. Extrait les données pour les rendre disponibles dans la vue
    extract($data);

    // 2. Construit le chemin complet du fichier de vue
    $viewFile = "../app/views/{$viewPath}.php";

    // 3. Charge la vue avec le layout
    if (file_exists($viewFile)) {
        // Cas spécial : pas de pageHeader pour la page login
        if ($data["h1"] !== "Connexion") {
            require_once "../app/views/layout/header.php";
            require_once '../app/views/layout/pageHeader.php';
            require_once $viewFile;
            require_once "../app/views/layout/footer.php";
        } else {
            require_once "../app/views/layout/header.php";
            require_once $viewFile;
            require_once "../app/views/layout/footer.php";
        }
    }
}
```

### Fonctionnement

1. **Extraction des données** : `extract($data)` transforme les clés du tableau en variables PHP
   - `['pageTitle' => 'Accueil']` → `$pageTitle = 'Accueil';`
2. **Construction du chemin** : Ajoute le préfixe `../app/views/` et le suffixe `.php`
3. **Inclusion du layout** :
   - `header.php` : Navigation, CSS, balises `<head>`
   - `pageHeader.php` : Titre de la page (`<h1>`), formulaire de recherche (sauf pour login)
   - Vue principale : Contenu spécifique de la page
   - `footer.php` : Scripts JavaScript, balise de fermeture `</body></html>`

### Flux de rendu

```
loadView('activites/index', $data)
    ↓
extract($data) → $pageTitle, $bodyId, $h1, etc.
    ↓
include layout/header.php    → <html>, <head>, <nav>
    ↓
include layout/pageHeader.php → <h1>, <select>
    ↓
include views/activites/index.php → Contenu principal
    ↓
include layout/footer.php    → <footer>, <script>, </html>
```

---

## 5. Contrôleurs spécifiques

### 5.1 AuthController

**Fichier:** [app/controllers/AuthController.php](../../app/controllers/AuthController.php)

Gère l'authentification des utilisateurs (connexion et déconnexion).

#### Méthodes publiques

##### `showLogin(): void`

Affiche le formulaire de connexion.

**Flux:**
1. Vérifie si l'utilisateur est déjà authentifié avec `Auth::isAuthenticated()`
2. Si oui : redirige vers le tableau de bord (`/`)
3. Sinon : affiche le formulaire de connexion via `loadView('auth/login', $data)`

**Données transmises à la vue:**
```php
[
    'pageTitle' => 'Connexion - Loisirs&Co',
    'currentPage' => 'login',
    'bodyId' => 'login',
    'h1' => 'Connexion',
    'isAuthenticated' => false,
    'error' => $_SESSION['login_error'] ?? null,
    'message' => $_SESSION['login_message'] ?? null
]
```

##### `processLogin(): void`

Traite la soumission du formulaire de connexion (méthode POST).

**Algorithme:**
1. Vérifie que la requête est en POST
2. Récupère `username` et `userpass` depuis `$_POST`
3. Valide que les deux champs sont remplis
4. Appelle `authenticateUser($username, $userpass)` pour vérifier les identifiants
5. Si authentification réussie :
   - Appelle `Auth::login($userId, $username)`
   - Redirige vers le tableau de bord
6. Sinon :
   - Stocke un message d'erreur dans `$_SESSION['login_error']`
   - Redirige vers `/auth/login`

##### `logout(): void`

Déconnecte l'utilisateur.

**Flux:**
1. Appelle `Auth::logout()` pour détruire la session
2. Stocke un message de confirmation dans `$_SESSION['login_message']`
3. Redirige vers `/auth/login`

#### Méthodes privées

##### `authenticateUser($identifier, $password): array|false`

**⚠️ Version actuelle (développement) :**

Actuellement, cette méthode accepte **n'importe quel identifiant et mot de passe** et retourne toujours :

```php
return [
    'id' => 1,
    'name' => $identifier
];
```

**🔒 À implémenter (production) :**

```php
private function authenticateUser($identifier, $password) {
    // 1. Se connecter à la base de données
    $db = Database::getInstance();

    // 2. Rechercher l'utilisateur par email ou nom
    $user = $db->query(
        "SELECT * FROM users WHERE email = ? OR username = ?",
        [$identifier, $identifier]
    );

    // 3. Vérifier que l'utilisateur existe
    if (!$user) {
        return false;
    }

    // 4. Vérifier le mot de passe avec password_verify()
    if (!password_verify($password, $user['password_hash'])) {
        return false;
    }

    // 5. Retourner les données utilisateur
    return [
        'id' => $user['id'],
        'name' => $user['name']
    ];
}
```

### Flux complet de connexion

```
1. User accède /auth/login
   ↓
2. Router → AuthController::showLogin()
   ↓
3. Auth::isAuthenticated() ?
   ├─ OUI → Redirection vers /
   └─ NON → Affichage formulaire login.php
   ↓
4. User soumet le formulaire (POST)
   ↓
5. Router → AuthController::processLogin()
   ↓
6. Validation des champs (username, userpass)
   ↓
7. authenticateUser($username, $userpass)
   ├─ SUCCÈS → Auth::login($userId, $username)
   │           Redirection vers /
   └─ ÉCHEC → $_SESSION['login_error'] = "..."
              Redirection vers /auth/login
```

---

### 5.2 HomeController

**Fichier:** [app/controllers/HomeController.php](../../app/controllers/HomeController.php)

Gère l'affichage du tableau de bord (page d'accueil).

#### Méthode: `index()`

Point d'entrée principal pour la page d'accueil.

**Flux:**
1. Vérifie l'authentification avec `Auth::isAuthenticated()`
2. Si non authentifié : redirige vers `/auth/login`
3. Si authentifié : appelle `showDashboard()`

#### Méthode privée: `showDashboard()`

Prépare et affiche le tableau de bord.

**Étapes:**
1. Récupère les données via `getDashboardData()`
2. Appelle `loadView('home/dashboard', $dashboardData)`

#### Méthode privée: `getDashboardData()`

Récupère les données à afficher sur le tableau de bord.

**Données retournées:**

```php
[
    'pageTitle' => 'Tableau de bord - Loisirs&Co',
    'currentPage' => 'home',
    'bodyId' => 'dashboard',
    'h1' => 'Tableau de bord',
    'isAuthenticated' => true,
    'username' => $_SESSION['user_name'],  // Ex: "Jean Dupont"
    'activitesCount' => 12,                 // Nombre total d'activités
    'adherentsCount' => 125,                // Nombre total d'adhérents
    'prochaines_seances' => []              // Liste des prochaines séances
]
```

**⚠️ Note:** Actuellement, les compteurs sont en dur (hardcodés). À terme, ils devront être récupérés depuis la base de données.

---

### 5.3 ActivitesController

**Fichier:** [app/controllers/ActivitesController.php](../../app/controllers/ActivitesController.php)

Gère l'affichage des activités et leurs détails (séances, participants, notations).

#### Méthode: `index()`

Affiche la liste de toutes les activités.

**Flux:**
1. Récupère toutes les activités via `getActivitesData()`
2. Vérifie si un paramètre `activite_id` est présent dans l'URL (`$_GET`)
3. Si oui : redirige vers `/activites/show/{id}`
4. Sinon : affiche la liste via `loadView('activites/index', $viewData)`

**Données transmises:**
```php
[
    'pageTitle' => 'Activités - Loisirs&Co',
    'currentPage' => 'activites',
    'bodyId' => 'activites',
    'h1' => 'Activités',
    'isAuthenticated' => true,
    'username' => $_SESSION['user_name'],
    'activites' => [...],  // Liste des activités
    'searchConfig' => [
        'placeholder' => 'Toutes les activités',
        'options' => [...]
    ]
]
```

#### Méthode: `show($activiteId)`

Affiche les détails d'une activité spécifique avec ses séances et participants.

**Paramètres:**
- `$activiteId` : ID de l'activité à afficher

**Flux:**
1. Récupère l'activité via `getActiviteById($activiteId)`
2. Si activité introuvable : redirige vers `/activites`
3. Récupère les séances via `getSeancesByActivite($activiteId)`
4. Pour chaque séance : récupère les participants via `getParticipantsBySeance($seanceId)`
5. Divise les séances en deux groupes :
   - **Séances à venir** : date >= aujourd'hui
   - **Séances passées** : date < aujourd'hui
6. Affiche la vue `loadView('activites/details', $viewData)`

**Données transmises:**
```php
[
    'pageTitle' => 'Escalade - Loisirs&Co',
    'currentPage' => 'activites',
    'bodyId' => 'activite-details',
    'h1' => 'Escalade',
    'isAuthenticated' => true,
    'username' => $_SESSION['user_name'],
    'activite' => [...],        // Détails de l'activité
    'seancesAVenir' => [...],   // Séances futures
    'seancesPassees' => [...]   // Séances terminées
]
```

#### Méthodes privées importantes

##### `getActivitesData(): array`

Retourne toutes les activités (actuellement hardcodées).

**Structure d'une activité:**
```php
[
    'id' => 1,
    'nom' => 'Escalade',
    'icone' => '<img src="/assets/img/icons/escalade.svg" alt="Escalade">',
    'coutUnitaire' => 8.50,          // Coût pour l'association
    'prixUnitaire' => 20.00,         // Prix facturé à l'adhérent
    'description' => '...',
    'nombreSeances' => 24,           // Séances prévues dans l'année
    'participants' => 45,            // Nombre d'adhérents inscrits
    'prochaine_seance' => '2025-10-30 14:00'
]
```

##### `getSeancesByActivite($activiteId): array`

Retourne les séances d'une activité donnée.

**Structure d'une séance:**
```php
[
    'id' => 4,
    'date' => '2025-10-30',
    'heureDebut' => '14:00',
    'participants' => 8,             // Nombre de participants
    'statut' => 'confirmee',         // ou 'terminee'
    'note' => 0,                     // Note moyenne (0-5 étoiles)
    'listeParticipants' => [...]     // Ajouté dynamiquement
]
```

##### `getParticipantsBySeance($seanceId): array`

Retourne la liste des participants d'une séance.

**Algorithme:**
1. Récupère tous les adhérents via `getAdherentsData()`
2. Récupère toutes les participations via `getParticipationsData()`
3. Filtre les participations pour la séance donnée
4. Combine les données adhérent + participation

**Structure d'un participant:**
```php
[
    'numAdherent' => 1,
    'nom' => 'Dupont',
    'prenom' => 'Jean',
    'noteAppreciation' => 5          // Note donnée par l'adhérent (1-5) ou null
]
```

##### `getIconeForActivite($nomActivite): string`

Mappe le nom d'une activité à son icône correspondante.

**Exemples:**
- `'Escalade'` → `<img src="/assets/img/icons/escalade.svg">`
- `'Cirque'` → `<i class="fa-solid fa-masks-theater"></i>`
- Défaut → `<i class="fa-solid fa-users"></i>`

---

### 5.4 AdherentsController

**Fichier:** [app/controllers/AdherentsController.php](../../app/controllers/AdherentsController.php)

Gère l'affichage de la liste des adhérents.

#### Méthode: `index()`

Affiche la liste de tous les adhérents.

**Flux:**
1. Récupère tous les adhérents via `getAdherentsData()`
2. Affiche la liste via `loadView('adherents/index', $viewData)`

**Données transmises:**
```php
[
    'pageTitle' => 'Adhérents - Loisirs&Co',
    'currentPage' => 'adherents',
    'bodyId' => 'adherents',
    'h1' => 'Adhérents',
    'isAuthenticated' => true,
    'username' => $_SESSION['user_name'],
    'adherents' => [...],
    'searchConfig' => [
        'placeholder' => 'Tous les adhérents',
        'options' => [...]
    ]
]
```

#### Méthode privée: `getAdherentsData()`

Retourne la liste de tous les adhérents (actuellement hardcodés).

**Structure d'un adhérent:**
```php
[
    'id' => 1,
    'nom' => 'Martin',
    'prenom' => 'Sophie',
    'age' => 28,
    'adresse' => '15 rue des Vosges, 68000 Colmar',
    'codePostal' => '68000',
    'ville' => 'Colmar',
    'dateNaissance' => '1996-03-15',
    'activites' => ['Escalade', 'Cirque'],       // Liste des activités
    'derniere_participation' => '2025-10-18'
]
```

---

## 6. Flux complet d'une requête

### Exemple 1: Accès à la page d'accueil (utilisateur authentifié)

```
┌──────────────────────────────────────────────────────────────┐
│ 1. User accède http://localhost/projet-ran/public/          │
└────────────────────────┬─────────────────────────────────────┘
                         │
                         ▼
┌──────────────────────────────────────────────────────────────┐
│ 2. Apache/serveur exécute public/index.php                  │
│    - session_start()                                         │
│    - require config/config.php                               │
│    - require app/core/*.php                                  │
│    - require app/controllers/*.php                           │
│    - $requestUri = '/projet-ran/public/'                     │
│    - new Router()                                            │
└────────────────────────┬─────────────────────────────────────┘
                         │
                         ▼
┌──────────────────────────────────────────────────────────────┐
│ 3. Router::handleRequest('/projet-ran/public/')             │
│    - cleanUri() → ''                                         │
│    - parseUri() → []                                         │
│    - handleSpecialRoutes([]) → ['HomeController', 'index']  │
│    - executeAction('HomeController', 'index', [])            │
└────────────────────────┬─────────────────────────────────────┘
                         │
                         ▼
┌──────────────────────────────────────────────────────────────┐
│ 4. executeAction()                                           │
│    - class_exists('HomeController') ✓                        │
│    - $controller = new HomeController()                      │
│    - method_exists($controller, 'index') ✓                   │
│    - call_user_func_array([$controller, 'index'], [])       │
└────────────────────────┬─────────────────────────────────────┘
                         │
                         ▼
┌──────────────────────────────────────────────────────────────┐
│ 5. HomeController::index()                                   │
│    - Auth::isAuthenticated()                                 │
│      • Vérifie $_SESSION['user_id'] ✓                        │
│      • Vérifie $_SESSION['last_activity'] < 30 min ✓         │
│      • Met à jour $_SESSION['last_activity']                 │
│      • Retourne true                                         │
│    - showDashboard()                                         │
│      • getDashboardData()                                    │
│        - username = $_SESSION['user_name']                   │
│        - activitesCount = 12                                 │
│        - adherentsCount = 125                                │
│      • loadView('home/dashboard', $data)                     │
└────────────────────────┬─────────────────────────────────────┘
                         │
                         ▼
┌──────────────────────────────────────────────────────────────┐
│ 6. BaseController::loadView('home/dashboard', $data)        │
│    - extract($data) → $pageTitle, $username, etc.            │
│    - require layout/header.php                               │
│      → <!DOCTYPE>, <head>, <header>, <nav>                   │
│    - require layout/pageHeader.php                           │
│      → <h1>Tableau de bord</h1>, <select>                    │
│    - require views/home/dashboard.php                        │
│      → Cards avec stats (activités, adhérents)               │
│    - require layout/footer.php                               │
│      → <footer>, <script src="main.js">, </body>, </html>    │
└────────────────────────┬─────────────────────────────────────┘
                         │
                         ▼
┌──────────────────────────────────────────────────────────────┐
│ 7. Navigateur reçoit le HTML complet et affiche la page     │
└──────────────────────────────────────────────────────────────┘
```

### Exemple 2: Affichage des détails d'une activité

```
┌──────────────────────────────────────────────────────────────┐
│ User clique sur "Escalade" → /activites/show/1              │
└────────────────────────┬─────────────────────────────────────┘
                         │
                         ▼
┌──────────────────────────────────────────────────────────────┐
│ Router::handleRequest('/projet-ran/public/activites/show/1')│
│ - cleanUri() → 'activites/show/1'                           │
│ - parseUri() → ['activites', 'show', '1']                   │
│ - getControllerName() → 'ActivitesController'               │
│ - getActionName() → 'show'                                  │
│ - executeAction('ActivitesController', 'show', ['1'])       │
└────────────────────────┬─────────────────────────────────────┘
                         │
                         ▼
┌──────────────────────────────────────────────────────────────┐
│ ActivitesController::show('1')                              │
│ - getActivitesData()                                         │
│ - getActiviteById(1) → ['id' => 1, 'nom' => 'Escalade', ...]│
│ - getSeancesByActivite(1)                                    │
│   → [                                                        │
│       ['id' => 4, 'date' => '2025-10-30', ...],             │
│       ['id' => 5, 'date' => '2025-10-15', ...]              │
│     ]                                                        │
│                                                              │
│ - Pour chaque séance:                                        │
│   • getParticipantsBySeance($seance['id'])                  │
│     - getAdherentsData()                                     │
│     - getParticipationsData()                                │
│     - Filtre et combine les données                          │
│     → [                                                      │
│         ['numAdherent' => 1, 'nom' => 'Dupont', ...],       │
│         ['numAdherent' => 5, 'nom' => 'Martin', ...]        │
│       ]                                                      │
│   • $seance['listeParticipants'] = participants             │
│                                                              │
│ - Divise les séances:                                        │
│   • seancesAVenir: date >= aujourd'hui                      │
│   • seancesPassees: date < aujourd'hui                      │
│                                                              │
│ - loadView('activites/details', $viewData)                  │
└────────────────────────┬─────────────────────────────────────┘
                         │
                         ▼
┌──────────────────────────────────────────────────────────────┐
│ BaseController::loadView('activites/details', $data)        │
│ - Inclut header, pageHeader                                 │
│ - Inclut views/activites/details.php                        │
│   → Affiche:                                                 │
│     • Card avec infos activité (coût, prix, prochaine)      │
│     • Section "Séances à venir" avec participants           │
│     • Système de notation par étoiles (1-5)                 │
│     • Section "Séances passées" avec notes données          │
│ - Inclut footer                                              │
└────────────────────────┬─────────────────────────────────────┘
                         │
                         ▼
┌──────────────────────────────────────────────────────────────┐
│ Page affichée avec toutes les séances et leurs participants │
└──────────────────────────────────────────────────────────────┘
```

---

## 7. Système de vues et templates

### Structure des vues

```
app/views/
├── layout/
│   ├── header.php          Navigation et début du HTML
│   ├── pageHeader.php      En-tête de page avec titre et select
│   ├── footer.php          Fermeture du HTML, scripts
│   └── modale.php           modales réutilisables
├── home/
│   └── dashboard.php       Tableau de bord
├── auth/
│   └── login.php           Formulaire de connexion
├── activites/
│   ├── index.php           Liste des activités
│   └── details.php         Détails d'une activité
└── adherents/
    └── index.php           Liste des adhérents
```

### Components du layout

#### 1. [layout/header.php](../../app/views/layout/header.php)

Rôle: En-tête HTML, navigation principale

**Contenu:**
- Doctype HTML5
- Balise `<head>` avec:
  - Meta charset, viewport
  - Liens vers les CSS (`main.css`, `style.css`)
  - FontAwesome 7.0.1 (CDN)
  - `<title><?= $pageTitle ?></title>`
- Balise `<header>` avec logo
- Navigation `<nav>` (affichée uniquement si `$isAuthenticated === true`)
  - Dashboard
  - Activités
  - Adhérents
  - Déconnexion

**Variables utilisées:**
- `$pageTitle` : Titre de la page affiché dans l'onglet
- `$isAuthenticated` : Booléen pour afficher/masquer la navigation
- `$currentPage` : Page active (pour surligner le lien)
- `$bodyId` : ID de la balise `<body>`

#### 2. [layout/pageHeader.php](../../app/views/layout/pageHeader.php)

Rôle: Titre de la page et barre de recherche/filtres

**Contenu:**
```php
<div id="page-header">
    <h1><?= $h1 ?></h1>

    <?php if (isset($searchConfig)): ?>
    <form>
        <select>
            <option><?= $searchConfig['placeholder'] ?></option>
            <?php foreach ($searchConfig['options'] as $option): ?>
                <option value="<?= $option['value'] ?>">
                    <?= $option['label'] ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="button">Ajouter</button>
    </form>
    <?php endif; ?>
</div>
```

**Variables utilisées:**
- `$h1` : Titre principal de la page
- `$searchConfig` (optionnel) : Configuration du select et du bouton

#### 3. [layout/footer.php](../../app/views/layout/footer.php)

Rôle: Pied de page et scripts JavaScript

**Contenu:**
- Inclusion de `modale.php` (modales)
- `<footer>` avec copyright
- `<script src="/assets/js/main.js"></script>`
- Fermeture `</body>` et `</html>`

#### 4. [layout/modale.php](../../app/views/layout/modale.php)

Rôle: modales réutilisables (ajout activité, adhérent, etc.)

---

### Passage de données aux vues

Les données sont transmises via le tableau `$data` passé à `loadView()`:

```php
// Dans le contrôleur
$data = [
    'pageTitle' => 'Activités - Loisirs&Co',  // <title>
    'bodyId' => 'activites',                  // <body id="">
    'h1' => 'Activités',                      // <h1>
    'currentPage' => 'activites',             // Lien actif dans nav
    'isAuthenticated' => true,                // Affichage de la nav
    'username' => 'Jean Dupont',              // Nom utilisateur
    'activites' => [...],                     // Données spécifiques
    'searchConfig' => [...]                   // Config du select
];

$this->loadView('activites/index', $data);
```

**Dans la vue**, grâce à `extract($data)`, toutes les clés deviennent des variables:

```php
<!-- views/activites/index.php -->
<h2>Bonjour <?= $username ?></h2>

<?php foreach ($activites as $activite): ?>
    <div class="card">
        <h3><?= $activite['nom'] ?></h3>
        <p><?= $activite['description'] ?></p>
    </div>
<?php endforeach; ?>
```

---

## 8. Fichiers de configuration

### [config/config.php](../../config/config.php)

Fichier de configuration principale (actuellement vide ou minimal).

**À implémenter:**
```php
<?php
// Configuration de l'environnement
define('APP_ENV', 'development');  // ou 'production'
define('APP_URL', 'http://localhost/projet-ran/public');

// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'loisirs_co');
define('DB_USER', 'root');
define('DB_PASS', '');

// Configuration de la session
define('SESSION_LIFETIME', 1800);  // 30 minutes

// Timezone
date_default_timezone_set('Europe/Paris');
```

### [config/database.php](../../config/database.php)

Fichier de configuration de la base de données (actuellement vide).

**À implémenter:**
```php
<?php
class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        try {
            $this->pdo = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        } catch (PDOException $e) {
            die("Erreur de connexion : " . $e->getMessage());
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function query($sql, $params = []) {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
}
```

---

## 9. Assets et ressources

### CSS

- [public/assets/css/main.css](../../public/assets/css/main.css) : Styles principaux de l'application
- [public/assets/css/style.css](../../public/assets/css/style.css) : Styles additionnels

**Technologies:**
- CSS Grid et Flexbox pour le layout
- Variables CSS pour les couleurs
- Media queries pour le responsive

### JavaScript

- [public/assets/js/main.js](../../public/assets/js/main.js) : Scripts interactifs

**Fonctionnalités:**
- Gestion des modales
- Système de notation par étoiles
- Filtres et recherche dynamique

### Images et icônes

- **Dossier:** `public/assets/img/`
- **FontAwesome 7.0.1** (via CDN) pour les icônes
- **Images SVG** pour les icônes d'activités personnalisées

---

## 10. Ordre d'exécution complet

Pour une requête `GET /activites/show/1` :

```
┌─────────────────────────────────────────────────────────────┐
│ 1. public/index.php                                         │
│    ├── session_start()                                      │
│    ├── require config/config.php                            │
│    ├── require app/core/*.php                               │
│    ├── require app/controllers/*.php                        │
│    └── new Router()                                         │
└────────────────────────┬────────────────────────────────────┘
                         │
                         ▼
┌─────────────────────────────────────────────────────────────┐
│ 2. Router::handleRequest('/activites/show/1')              │
│    ├── cleanUri() → 'activites/show/1'                     │
│    ├── parseUri() → ['activites', 'show', '1']             │
│    ├── handleSpecialRoutes() → null                        │
│    ├── getControllerName() → 'ActivitesController'         │
│    ├── getActionName() → 'show'                            │
│    └── executeAction('ActivitesController', 'show', ['1']) │
└────────────────────────┬────────────────────────────────────┘
                         │
                         ▼
┌─────────────────────────────────────────────────────────────┐
│ 3. executeAction()                                          │
│    ├── class_exists('ActivitesController') ✓                │
│    ├── new ActivitesController()                            │
│    ├── method_exists($controller, 'show') ✓                 │
│    └── call_user_func_array([$controller, 'show'], ['1'])  │
└────────────────────────┬────────────────────────────────────┘
                         │
                         ▼
┌─────────────────────────────────────────────────────────────┐
│ 4. ActivitesController::show('1')                          │
│    ├── getActivitesData()                                   │
│    ├── getActiviteById(1)                                   │
│    ├── getSeancesByActivite(1)                              │
│    ├── Pour chaque séance:                                  │
│    │   └── getParticipantsBySeance($seance['id'])          │
│    │       ├── getAdherentsData()                           │
│    │       ├── getParticipationsData()                      │
│    │       └── Combine et filtre                            │
│    ├── Filtre seancesAVenir / seancesPassees                │
│    ├── Prépare $viewData                                    │
│    └── loadView('activites/details', $viewData)            │
└────────────────────────┬────────────────────────────────────┘
                         │
                         ▼
┌─────────────────────────────────────────────────────────────┐
│ 5. BaseController::loadView('activites/details', $data)    │
│    ├── extract($viewData)                                   │
│    ├── require layout/header.php                            │
│    │   └── Rend: <!DOCTYPE>, <head>, <header>, <nav>       │
│    ├── require layout/pageHeader.php                        │
│    │   └── Rend: <h1>, <form select>, <button add>         │
│    ├── require views/activites/details.php                  │
│    │   └── Rend: Carte activité, participants, notation    │
│    └── require layout/footer.php                            │
│        └── Rend: <footer>, <script>, </body>, </html>       │
└────────────────────────┬────────────────────────────────────┘
                         │
                         ▼
┌─────────────────────────────────────────────────────────────┐
│ 6. Navigateur reçoit le HTML et affiche la page            │
└─────────────────────────────────────────────────────────────┘
```

---

## 11. Diagramme d'architecture

```
┌──────────────────────────────────────────────────────────┐
│                 PUBLIC/INDEX.PHP                         │
│            (Point d'entrée unique)                       │
│  - session_start()                                       │
│  - Chargement config                                     │
│  - Chargement classes                                    │
│  - Instanciation Router                                  │
└────────────────────────┬─────────────────────────────────┘
                         │
                         ▼
        ┌────────────────────────────────────┐
        │      ROUTER (Router.php)           │
        │  ┌──────────────────────────────┐  │
        │  │ 1. cleanUri()                │  │
        │  │ 2. parseUri()                │  │
        │  │ 3. handleSpecialRoutes()     │  │
        │  │ 4. getControllerName()       │  │
        │  │ 5. getActionName()           │  │
        │  │ 6. executeAction()           │  │
        │  └──────────────────────────────┘  │
        └────────────────────────────────────┘
                         │
        ┌────────────────┼────────────────┬───────────────┐
        │                │                │               │
        ▼                ▼                ▼               ▼
  ┌──────────┐    ┌──────────┐    ┌──────────┐    ┌──────────┐
  │ AuthCtrl │    │ HomeCtrl │    │ ActCtrl  │    │ AdhCtrl  │
  │          │    │          │    │          │    │          │
  │ -login   │    │ -index   │    │ -index   │    │ -index   │
  │ -logout  │    │ -dash    │    │ -show    │    │          │
  └──────────┘    └──────────┘    └──────────┘    └──────────┘
        │                │                │               │
        └────────────────┼────────────────┴───────────────┘
                         │
                         ▼
         ┌───────────────────────────────┐
         │  BASECONTROLLER (loadView)    │
         │  ┌─────────────────────────┐  │
         │  │ 1. extract($data)       │  │
         │  │ 2. header.php           │  │
         │  │ 3. pageHeader.php       │  │
         │  │ 4. vue principale       │  │
         │  │ 5. footer.php           │  │
         │  └─────────────────────────┘  │
         └───────────────────────────────┘
                         │
        ┌────────────────┼────────────────┐
        │                │                │
        ▼                ▼                ▼
    ┌────────┐      ┌────────┐      ┌────────┐
    │ Header │      │ Content│      │ Footer │
    │ (nav)  │      │ (.php) │      │ (js)   │
    └────────┘      └────────┘      └────────┘
                         │
                         ▼
                   ┌──────────┐
                   │   HTML   │
                   │ Response │
                   └──────────┘

┌──────────────────────────────────────────────────────────┐
│                    AUTH SYSTEM                           │
└──────────────────────────────────────────────────────────┘
┌──────────────────────────────────────────────────────────┐
│  Auth (classe statique)                                  │
│  ┌────────────────────────────────────────────────────┐  │
│  │ - isAuthenticated(): bool                          │  │
│  │   • Vérifie $_SESSION['user_id']                   │  │
│  │   • Valide last_activity < 30 min                  │  │
│  │   • Met à jour last_activity                       │  │
│  │                                                     │  │
│  │ - login($userId, $username): void                  │  │
│  │   • session_regenerate_id(true)                    │  │
│  │   • Stocke user_id, user_name                      │  │
│  │   • Stocke last_activity, login_time               │  │
│  │                                                     │  │
│  │ - logout(): void                                   │  │
│  │   • Vide $_SESSION                                 │  │
│  │   • Supprime cookie de session                     │  │
│  │   • session_destroy()                              │  │
│  │                                                     │  │
│  │ - getCurrentUser(): ?array                         │  │
│  │   • Retourne ['id' => ..., 'name' => ...]         │  │
│  └────────────────────────────────────────────────────┘  │
└──────────────────────────────────────────────────────────┘
```

---

## 12. Authentification et sécurité

### Flux d'authentification détaillé

```
┌─────────────────────────────────────────┐
│   User accède /auth/login (GET)         │
└────────────────────┬────────────────────┘
                     │
                     ▼
         ┌───────────────────────┐
         │ Auth::isAuthenticated │
         └──────────┬────────────┘
                    │
      ┌─────────────┴──────────────┐
      │                            │
      ▼                            ▼
  OUI: Redir /              NON: Affiche form
                                   │
                                   │
                          ┌────────┴────────┐
                          │ User soumet     │
                          │ formulaire POST │
                          └────────┬────────┘
                                   │
                                   ▼
                    ┌──────────────────────────┐
                    │ AuthController::         │
                    │ processLogin()           │
                    └─────────┬────────────────┘
                              │
                ┌─────────────┴────────────────┐
                │                              │
                ▼                              ▼
         Validation OK             Validation FAIL
                │                              │
                ▼                              ▼
    ┌───────────────────────┐      ┌──────────────────┐
    │ authenticateUser()    │      │ $_SESSION['error']│
    └─────────┬─────────────┘      │ Redir /auth/login│
              │                    └──────────────────┘
    ┌─────────┴──────────┐
    │                    │
    ▼                    ▼
Auth OK             Auth FAIL
    │                    │
    ▼                    │
Auth::login()            │
    ├─ session_regenerate_id(true)
    ├─ $_SESSION['user_id'] = $userId
    ├─ $_SESSION['user_name'] = $username
    ├─ $_SESSION['last_activity'] = time()
    ├─ $_SESSION['login_time'] = time()
    │
    ▼
Redir /
```

### Variables de session

Après une authentification réussie:

```php
$_SESSION = [
    // Données utilisateur
    'user_id'        => 1,
    'user_name'      => 'Jean Dupont',

    // Horodatage
    'last_activity'  => 1729946400,  // Timestamp dernière action
    'login_time'     => 1729946200,  // Timestamp connexion

    // Messages flash (temporaires)
    'login_error'    => null,        // Erreur de connexion
    'login_message'  => null         // Message de confirmation
];
```

### Vérification de session (Auth::isAuthenticated)

```php
public static function isAuthenticated(): bool {
    // 1. Vérifie la présence de user_id
    if (!isset($_SESSION['user_id'])) {
        return false;
    }

    // 2. Vérifie le timeout (30 minutes)
    if (isset($_SESSION['last_activity'])) {
        $elapsed = time() - $_SESSION['last_activity'];
        if ($elapsed > self::SESSION_LIFETIME) {
            self::logout();
            return false;
        }
    }

    // 3. Met à jour last_activity
    $_SESSION['last_activity'] = time();

    return true;
}
```

### Sécurité des mots de passe (à implémenter)

**❌ Version actuelle (développement):**
```php
// Accepte n'importe quel mot de passe
return ['id' => 1, 'name' => $identifier];
```

**✅ Version sécurisée (production):**
```php
private function authenticateUser($identifier, $password) {
    // 1. Récupérer l'utilisateur depuis la base
    $db = Database::getInstance();
    $stmt = $db->query(
        "SELECT * FROM users WHERE email = ? OR username = ?",
        [$identifier, $identifier]
    );
    $user = $stmt->fetch();

    // 2. Vérifier que l'utilisateur existe
    if (!$user) {
        return false;
    }

    // 3. Vérifier le mot de passe avec password_verify()
    if (!password_verify($password, $user['password_hash'])) {
        return false;
    }

    // 4. Retourner les données
    return [
        'id' => $user['id'],
        'name' => $user['name']
    ];
}
```

**Création d'un compte (à implémenter):**
```php
// Lors de l'inscription
$passwordHash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

$db->query(
    "INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)",
    [$name, $email, $passwordHash]
);
```

---

## 13. Points d'amélioration

### 🔴 Critiques

1. **[BaseController.php:20](../../app/core/BaseController.php#L20) - Logique du layout basée sur le titre**
   - Problème: `if ($data["h1"] !== "Connexion")` pour déterminer si on affiche le `pageHeader`
   - Solution: Implémenter un système de layout flexible ou un paramètre dédié

2. **[AuthController.php:65](../../app/controllers/AuthController.php#L65) - Authentification simplifiée**
   - Problème: Accepte n'importe quel identifiant/mot de passe
   - Solution: Implémenter une vraie vérification avec base de données et `password_verify()`

3. **Pas de middleware d'authentification**
   - Problème: Seul `HomeController` vérifie l'authentification, les autres pages sont accessibles sans login
   - Solution: Implémenter un middleware `requireAuth()` dans `BaseController` ou le `Router`

4. **[index.php:24](../../public/index.php#L24) - Chemins relatifs**
   - Problème: Utilisation de chemins relatifs (`../config/...`)
   - Solution: Utiliser `__DIR__` pour des chemins absolus

### 🟡 À améliorer

5. **Pas d'autoloader PSR-4**
   - Problème: Toutes les classes sont chargées manuellement dans `index.php`
   - Solution: Implémenter Composer avec autoloading PSR-4

6. **Données hardcodées**
   - Problème: Toutes les données (activités, adhérents, séances) sont en dur dans les contrôleurs
   - Solution: Créer des modèles et utiliser une base de données

7. **Pas de validation de formulaires**
   - Problème: Les données POST ne sont pas validées ni nettoyées
   - Solution: Implémenter une classe `Validator` avec règles de validation

8. **Pas de gestion d'erreurs**
   - Problème: Aucun try/catch, aucune page d'erreur personnalisée
   - Solution: Implémenter un système de gestion d'exceptions

9. **Pas de protection CSRF**
   - Problème: Les formulaires ne sont pas protégés contre les attaques CSRF
   - Solution: Implémenter des tokens CSRF

10. **Pas de logging**
    - Problème: Aucune trace des erreurs ou actions importantes
    - Solution: Implémenter un système de logs (Monolog, etc.)

### 🟢 Bonnes pratiques à ajouter

11. **Variables d'environnement**
    - Implémenter un fichier `.env` avec `vlucas/phpdotenv`

12. **Séparation des responsabilités**
    - Créer une couche de services entre contrôleurs et modèles

13. **Injection de dépendances**
    - Utiliser un conteneur DI pour gérer les dépendances

---

## 14. Résumé des fichiers clés

| Fichier | Rôle | Lignes |
|---------|------|--------|
| [public/index.php](../../public/index.php) | Point d'entrée unique | 24 |
| [app/core/Router.php](../../app/core/Router.php) | Système de routing | 141 |
| [app/core/BaseController.php](../../app/core/BaseController.php) | Classe parente des contrôleurs | 38 |
| [app/core/Auth.php](../../app/core/Auth.php) | Gestion d'authentification | 83 |
| [app/controllers/AuthController.php](../../app/controllers/AuthController.php) | Contrôleur d'authentification | 131 |
| [app/controllers/HomeController.php](../../app/controllers/HomeController.php) | Contrôleur tableau de bord | 39 |
| [app/controllers/ActivitesController.php](../../app/controllers/ActivitesController.php) | Contrôleur activités | 471 |
| [app/controllers/AdherentsController.php](../../app/controllers/AdherentsController.php) | Contrôleur adhérents | 88 |
| [app/views/layout/header.php](../../app/views/layout/header.php) | Template d'en-tête | 51 |
| [app/views/layout/pageHeader.php](../../app/views/layout/pageHeader.php) | Template en-tête de page | 22 |
| [app/views/layout/footer.php](../../app/views/layout/footer.php) | Template pied de page | 7 |
| [public/assets/css/main.css](../../public/assets/css/main.css) | CSS principal | - |
| [public/assets/js/main.js](../../public/assets/js/main.js) | JavaScript principal | - |

---

## 15. Technologies utilisées

### Backend
- **PHP 7.x+** - Langage serveur
- **Session PHP** - Gestion de l'authentification et des données utilisateur

### Frontend
- **HTML5** - Structure des pages
- **CSS3** - Styles et mise en page
  - CSS Grid & Flexbox pour le layout
  - Variables CSS pour les couleurs
  - Media queries pour le responsive
- **JavaScript ES6+** - Interactivité
- **Bootstrap 5** (classes utilitaires) - Grille responsive
- **FontAwesome 7.0.1** - Icônes (via CDN)

### Outils
- **Git** - Gestion de version
- **Apache** - Serveur web (avec `.htaccess` pour le routing)

---

## Conclusion

Cette application utilise une **architecture MVC simplifiée** avec un **routing personnalisé** et un **système d'authentification par session**.

Le flux général est le suivant:

1. **Requête HTTP** → `.htaccess` redirige vers `index.php`
2. **Router** analyse l'URL et détermine le contrôleur/action
3. **Contrôleur** récupère les données et appelle la vue
4. **BaseController** charge la vue avec le layout (header + contenu + footer)
5. **Vue** affiche le HTML avec les données extraites
6. **Réponse HTML** envoyée au navigateur

L'authentification est gérée par la classe statique `Auth` qui utilise les sessions PHP avec une durée de vie de 30 minutes.

Les principales améliorations à apporter concernent:
- L'implémentation d'une base de données
- La vérification sécurisée des mots de passe
- L'ajout d'un middleware d'authentification
- L'autoloading PSR-4
- La validation et la sécurisation des formulaires
