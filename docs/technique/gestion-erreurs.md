---
title: Gestion des erreurs
author: T. KARCHER
creator: Typora inc.
subject: Documentation
header:
footer: Gestion des erreurs - T. KARCHER - Page "${pageNo}" / "${totalPages}"

---

# Gestion des erreurs

---

**Date de création :** 01/09/2025 - T. KARCHER
**Date de modification :** 12/11/2025 - T. KARCHER (Mise à jour conformité)
**Matière :** Documentation

---

## Sommaire

> [TOC]

<div style="page-break-after:always"></div>

## Vue d'ensemble

Le système de gestion d'erreurs de l'application est conçu sur **deux niveaux** pour offrir une couverture complète et éviter les erreurs non gérées :

1. **Niveau Router** : Gère les erreurs au niveau de l'application (routing, instanciation des contrôleurs)
2. **Niveau BaseController** : Gère les erreurs au niveau métier (vues, logique métier dans les contrôleurs)

Toutes les erreurs sont **loggées** dans un fichier centralisé et affichent des **pages d'erreur personnalisées** à l'utilisateur.

---

## Architecture

### Flux de gestion des erreurs

```
Requête HTTP
    ↓
Router::handleRequest() [try-catch global] (ligne 6-25)
    ↓
Router::executeAction() [try-catch pour instanciation + exécution] (ligne 135-156)
    ↓
Controller::action()
    ↓
BaseController::loadView() [try-catch pour le chargement de vue] (ligne 10-53)
    ↓
Vue affichée
```

**Si une erreur survient à n'importe quel niveau** :
1. Elle est capturée par le try-catch le plus proche
2. Elle est loggée dans `app/logs/errors.log` avec contexte JSON
3. Une page d'erreur appropriée (404 ou 500) est affichée

---

## Types d'erreurs gérées

### Erreurs 404 (Ressource introuvable)

**Gérées par** : `Router::handleNotFound()` (ligne 163-185)

**Cas d'usage** :
- Contrôleur inexistant (ex: `/fakecontroller`)
- Action inexistante dans un contrôleur (ex: `/activites/fakeaction`)

**Comportement** :
- Code HTTP 404
- Log de l'URI demandée et de la méthode HTTP
- Affichage de la vue `errors/404.php`
- Pas de détails techniques (ce n'est pas une exception)

**Exemple de log** :
```
[2025-11-10 08:52:40] [ROUTER] 404 - Contrôleur 'BkabkController' introuvable | Context: {"uri":"\/bkabk\/blablae","method":"GET"}
```

**Implémentation** (Router.php ligne 163-185) :

```php
private function handleNotFound($message = "Page non trouvée")
{
    http_response_code(404);

    // Logger l'erreur 404
    $this->logError("404 - {$message}", [
        'uri' => $_SERVER['REQUEST_URI'] ?? 'Unknown',
        'method' => $_SERVER['REQUEST_METHOD'] ?? 'Unknown'
    ]);

    // Préparer les données pour la vue d'erreur
    $data = [
        'pageTitle' => 'Page introuvable - 404',
        'bodyId' => 'error',
        'errorCode' => 404,
        'errorMessage' => $message,
        'technicalDetails' => null // Pas de détails techniques
    ];

    // Charger la vue d'erreur 404
    $this->loadErrorView('errors/404', $data);
}
```

---

### Erreurs 500 (Erreur serveur)

**Gérées par** :
- `Router::handleError()` (ligne 193-227) pour les erreurs au niveau routing/exécution
- `BaseController::handleException()` (ligne 105-121) pour les erreurs au niveau métier

**Cas d'usage** :
- Exception levée dans le constructeur d'un contrôleur
- Exception levée dans une action de contrôleur
- Erreur de base de données
- Vue introuvable
- Toute exception PHP non catchée

**Comportement** :
- Code HTTP 500
- Log complet de l'exception (type, message, fichier, ligne, trace)
- Affichage de la vue `errors/500.php`
- Détails techniques affichés dans un bloc déroulant

**Exemple de log** :
```json
[2025-11-08 11:20:14] [ROUTER] Erreur lors de l'exécution de l'action 'show' dans ActivitesController | Context: {"type":"PDOException","message":"SQLSTATE[42S22]: Column not found: 1054 Unknown column 's.numeSeance' in 'SELECT'","file":"\/var\/www\/html\/projet-ran\/app\/models\/Seances.php","line":67,"trace":"#0 \/var\/www\/html\/projet-ran\/app\/models\/Seances.php(67): PDOStatement->execute()..."}
```

**Implémentation** (Router.php ligne 193-227) :

```php
private function handleError($exception, $customMessage = null)
{
    http_response_code(500);

    $userMessage = $customMessage ?? 'Une erreur interne est survenue';

    // Logger l'erreur dans le fichier log
    $this->logError($userMessage, [
        'type' => get_class($exception),
        'message' => $exception->getMessage(),
        'file' => $exception->getFile(),
        'line' => $exception->getLine(),
        'trace' => $exception->getTraceAsString()
    ]);

    // Préparer les données pour la vue d'erreur
    $data = [
        'pageTitle' => 'Erreur 500',
        'bodyId' => 'error',
        'errorCode' => 500,
        'errorMessage' => $userMessage,
        'technicalDetails' => [
            'type' => get_class($exception),
            'message' => $exception->getMessage(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'trace' => $exception->getTraceAsString()
        ]
    ];

    // Essayer de charger la vue d'erreur
    $this->loadErrorView('errors/500', $data);
}
```

---

## Système de logging

### Fichier de log

**Emplacement** : `app/logs/errors.log`

**Format** : `[DATE] [SOURCE] Message | Context: {JSON}`

**Composants** :
- `[DATE]` : Format `Y-m-d H:i:s`
- `[SOURCE]` : `[ROUTER]` pour Router, ou absent pour BaseController
- `Message` : Message d'erreur compréhensible
- `Context` : Données structurées en JSON

### Implémentation du logging

#### Dans Router.php (ligne 235-254)

```php
private function logError($message, $context = [])
{
    $logFile = __DIR__ . '/../logs/errors.log';
    $date = date('Y-m-d H:i:s');

    // Construction du message de log
    $logMessage = "[$date] [ROUTER] {$message}";

    // Ajout du contexte si présent
    if (!empty($context)) {
        $logMessage .= " | Context: " . json_encode($context, JSON_UNESCAPED_UNICODE);
    }

    $logMessage .= PHP_EOL;

    // Écriture dans le fichier log
    file_put_contents($logFile, $logMessage, FILE_APPEND);
}
```

#### Dans BaseController.php (ligne 77-97)

```php
protected function logError($message, $context = [])
{
    $logFile = __DIR__ . '/../logs/errors.log';
    $date = date('Y-m-d H:i:s');

    // Construction du message de log
    $logMessage = "[{$date}] {$message}";

    // Ajout du contexte si présent
    if (!empty($context)) {
        $logMessage .= " | Context: " . json_encode($context, JSON_UNESCAPED_UNICODE);
    }

    $logMessage .= PHP_EOL;

    // Écriture dans le fichier (mode append)
    file_put_contents($logFile, $logMessage, FILE_APPEND);
}
```

**Différence** : Router ajoute le tag `[ROUTER]`, BaseController ne l'ajoute pas (identifiable par le contexte).

### Avantages du format JSON

Le contexte en JSON permet :
- **Lisibilité** : Structure claire et facile à lire
- **Parsing automatique** : Analyse des logs par des scripts
- **Intégration** : Compatible avec des outils de monitoring (Grafana, Elasticsearch, Sentry)
- **Données complexes** : Stockage de structures imbriquées
- **Recherche** : Filtrage sur des champs spécifiques

### Configuration des permissions

Pour que le serveur web puisse écrire les logs :
```bash
chmod -R 777 app/logs
```

**Vérification** :
```bash
ls -la app/logs
# drwxrwxrwx app/logs (au minimum)
# -rw-rw-rw- errors.log
```

Le fichier `.gitignore` dans le dossier empêche les logs d'être commités.

---

## Utilisation dans les contrôleurs

### Méthode 1 : Laisser l'exception se propager (recommandé)

```php
class UserController extends BaseController
{
    public function show($id)
    {
        // Si une erreur se produit, elle sera automatiquement
        // capturée par le try-catch du Router
        $user = User::findOrFail($id); // Lance une exception si non trouvé

        $this->loadView('user/profile', ['user' => $user]);
    }
}
```

**Avantage** : Gestion centralisée, code plus propre.

### Méthode 2 : Gérer l'exception manuellement

```php
class UserController extends BaseController
{
    public function update($id)
    {
        try {
            $user = User::find($id);

            if (!$user) {
                throw new Exception("Utilisateur #{$id} introuvable");
            }

            $user->update($_POST);

            // Redirection après succès
            header('Location: /users');
            exit;

        } catch (Exception $e) {
            // Gestion personnalisée avec message utilisateur
            $this->handleException($e, "Impossible de mettre à jour l'utilisateur");
        }
    }
}
```

**Avantage** : Contrôle fin du message d'erreur affiché à l'utilisateur.

### Méthode 3 : Logger une erreur sans arrêter l'exécution

```php
class PaymentController extends BaseController
{
    public function process()
    {
        try {
            $result = $this->externalPaymentGateway->charge();
        } catch (Exception $e) {
            // Logger l'erreur mais continuer
            $this->logError("Erreur de paiement", [
                'user_id' => Auth::user()->id,
                'amount' => $_POST['amount'],
                'error' => $e->getMessage()
            ]);

            // Afficher un message à l'utilisateur sans page d'erreur
            $_SESSION['error'] = "Le paiement a échoué. Veuillez réessayer.";
            header('Location: /checkout');
            exit;
        }
    }
}
```

**Avantage** : Les erreurs non critiques sont loggées sans interrompre le flux utilisateur.

---

## Méthodes disponibles

### Dans Router (privées)

#### `handleNotFound(string $message)` (ligne 163-185)
Gère les erreurs 404 avec un message personnalisé.

```php
$this->handleNotFound("Contrôleur '{$controllerName}' introuvable");
```

#### `handleError(Exception $e, string $customMessage = null)` (ligne 193-227)
Gère les erreurs 500 avec une exception et un message optionnel.

```php
$this->handleError($e, "Erreur lors de l'initialisation du contrôleur");
```

#### `logError(string $message, array $context = [])` (ligne 235-254)
Enregistre une erreur dans le fichier de log avec contexte JSON.

```php
$this->logError("404 - Contrôleur introuvable", [
    'uri' => $_SERVER['REQUEST_URI'],
    'method' => $_SERVER['REQUEST_METHOD']
]);
```

#### `loadErrorView(string $viewPath, array $data)` (ligne 262-293)
Charge une vue d'erreur sans passer par BaseController (évite les boucles infinies).

```php
$this->loadErrorView('errors/404', $data);
```

---

### Dans BaseController (protected)

#### `handleException(Exception $e, string $userMessage = 'Une erreur est survenue')` (ligne 105-121)
Gère une exception en loggant les détails et en affichant la page d'erreur 500.

```php
try {
    $this->processSomething();
} catch (Exception $e) {
    $this->handleException($e, "Impossible de traiter votre demande");
}
```

**Comportement interne** :
1. Prépare le contexte complet (type, message, fichier, ligne, trace)
2. Appelle `logError()` pour enregistrer
3. Appelle `showErrorPage(500, $userMessage, $e)` pour afficher la page d'erreur

#### `showErrorPage(int $code, string $message, Exception $exception = null)` (ligne 130-156)
Affiche une page d'erreur avec un code HTTP spécifique.

```php
if (!$user->hasPermission('admin')) {
    $this->showErrorPage(403, "Vous n'avez pas les permissions nécessaires");
}
```

**Codes supportés** : 403, 404, 500 (ou autres HTTP codes)

#### `logError(string $message, array $context = [])` (ligne 77-97)
Enregistre une erreur dans le fichier de log.

```php
$this->logError("Tentative de connexion échouée", [
    'username' => $username,
    'ip' => $_SERVER['REMOTE_ADDR']
]);
```

#### `loadView(string $viewPath, array $data = [])` (ligne 10-53)
Charge et affiche une vue avec gestion d'erreurs.

```php
$this->loadView('user/profile', ['user' => $user]);
```

**Spécificités** :
- Try-catch intégré pour la vue (ligne 12-35)
- Charge automatiquement header et footer
- Inclut pageHeader.php sauf pour la page login

#### `requireAuth(string $role = null)` (ligne 56-67)
Vérifie l'authentification et les permissions.

```php
public function adminPanel()
{
    $this->requireAuth('admin');
    // Code sécurisé
}
```

---

## Vues d'erreur

### Structure

Les vues d'erreur se trouvent dans `app/views/errors/` :
- `404.php` : Page introuvable
- `500.php` : Erreur serveur

### Fichiers existants

**Vérification** :
```bash
ls -la app/views/errors/
# 404.php (ligne 1-86)
# 500.php (ligne 1-120)
```

### Variables disponibles dans les vues

```php
$errorCode          // int : Code HTTP (404, 500, etc.)
$errorMessage       // string : Message à afficher à l'utilisateur
$pageTitle          // string : Titre de la page
$bodyId             // string : ID du body (pour le CSS)
$technicalDetails   // array|null : Détails techniques de l'exception
```

### Structure de `$technicalDetails`

```php
[
    'type' => 'PDOException',                    // Classe de l'exception
    'message' => 'SQLSTATE[42S22]...',          // Message de l'exception
    'file' => '/var/www/.../Seances.php',      // Fichier où l'erreur s'est produite
    'line' => 67,                               // Ligne de l'erreur
    'trace' => '#0 /var/www/.../Seances.php...' // Trace d'exécution complète
]
```

### Affichage des détails techniques

Les détails techniques sont affichés dans un bloc `<details>` déroulable pour :
- Ne pas surcharger visuellement la page
- Permettre au développeur de déboguer facilement
- Rester accessible aux utilisateurs non techniques

**Vue 404.php** (ligne 11-21) :
```html
<?php if (isset($technicalDetails) && $technicalDetails): ?>
<details class="technical-details">
    <summary>Détails techniques (debug)</summary>
    <!-- Affiche les détails -->
</details>
<?php endif; ?>
```

**Vue 500.php** (ligne 12-21) :
```html
<?php if (isset($technicalDetails) && $technicalDetails): ?>
<details class="technical-details" open>
    <summary>Détails techniques (debug)</summary>
    <!-- Affiche les détails avec open pour affichage par défaut -->
</details>
<?php endif; ?>
```

---

## Flux complet d'une erreur

### Erreur 404 - Contrôleur inexistant

```
1. Requête HTTP : GET /fakecontroller
                          ↓
2. Router::handleRequest() → cleanUri() → parseUri()
                          ↓
3. executeAction() → class_exists('FakecontrollerController') = false
                          ↓
4. if (!class_exists) → handleNotFound()
                          ↓
5. logError() → app/logs/errors.log
                          ↓
6. loadErrorView('errors/404', $data)
                          ↓
7. Affichage page 404 sans détails techniques
```

### Erreur 500 - Exception dans un contrôleur

```
1. Requête HTTP : GET /activites/show/1
                          ↓
2. Router::handleRequest() → executeAction()
                          ↓
3. $controller = new ActivitesController() [réussit]
                          ↓
4. call_user_func_array([$controller, 'show'], [1])
                          ↓
5. ActivitesController::show(1) lève une Exception
                          ↓
6. catch (Exception $e) → Router::handleError($e)
                          ↓
7. logError() avec trace complète → app/logs/errors.log
                          ↓
8. loadErrorView('errors/500', $data avec technicalDetails)
                          ↓
9. Affichage page 500 avec détails techniques déroulables
```

### Erreur 500 - Vue introuvable

```
1. ActivitesController::show() → $this->loadView('activites/show')
                          ↓
2. BaseController::loadView() → try-catch
                          ↓
3. file_exists('app/views/activites/show.php') = false
                          ↓
4. throw new Exception("Vue 'activites/show' introuvable")
                          ↓
5. catch (Exception $e) → $this->logError()
                          ↓
6. Affiche un message d'erreur simple en HTML (évite boucle infinie)
```

---

## Sécurité et bonnes pratiques

### En développement
- ✅ Afficher les détails techniques pour faciliter le débogage
- ✅ Logger toutes les erreurs avec la stack trace complète
- ✅ Utiliser des messages d'erreur clairs
- ✅ Vérifier les logs régulièrement : `tail -f app/logs/errors.log`

### En production (à implémenter)
- 🔒 Masquer les détails techniques pour éviter les fuites d'informations
- 🔒 Logger uniquement les informations nécessaires (sans données sensibles)
- 🔒 Afficher des messages génériques aux utilisateurs
- 🔒 Mettre en place des alertes pour les erreurs critiques
- 🔒 Implémenter un système de monitoring (Sentry, Rollbar)

### Données à ne jamais logger
- ❌ Mots de passe (même hashés)
- ❌ Tokens d'authentification
- ❌ Informations de carte bancaire
- ❌ Données personnelles sensibles (RGPD)
- ❌ Numéros de téléphone/adresses des utilisateurs

### Exemple de données sûres à logger
```php
$this->logError("Tentative de connexion échouée", [
    'username' => $username,        // OK : nom d'utilisateur public
    'ip' => $_SERVER['REMOTE_ADDR'],  // OK : adresse IP pour sécurité
    'timestamp' => date('Y-m-d H:i:s') // OK : horodatage
]);
```

---

## Test de la gestion d'erreurs

### Tester une erreur 404

Accéder à un contrôleur inexistant :
```
http://localhost/projet-ran/public/fakecontroller
```

Vérifier dans le log :
```bash
tail app/logs/errors.log
# [2025-11-10 08:52:40] [ROUTER] 404 - Contrôleur 'FakecontrollerController' introuvable | Context: {"uri":"\/fakecontroller","method":"GET"}
```

Accéder à une action inexistante :
```
http://localhost/projet-ran/public/activites/fakeaction
```

### Tester une erreur 500

Créer une erreur volontaire dans un contrôleur :
```php
public function testError()
{
    throw new Exception("Ceci est une erreur de test !");
}
```

Accéder via :
```
http://localhost/projet-ran/public/home/testError
```

Vérifier dans le log :
```bash
grep "Ceci est une erreur de test" app/logs/errors.log
```

### Vérifier les logs

Consulter le fichier en temps réel :
```bash
tail -f app/logs/errors.log
```

Filtrer par type d'erreur :
```bash
grep "PDOException" app/logs/errors.log
grep "404" app/logs/errors.log
```

Compter les erreurs :
```bash
wc -l app/logs/errors.log
```

---

## Évolutions futures

### Court terme
- [ ] Ajouter une page 403 (Accès refusé)
- [ ] Gérer les erreurs de base de données spécifiquement
- [ ] Ajouter un système de notification par email pour les erreurs critiques
- [ ] Implémenter la détection automatique du mode dev/production

### Long terme
- [ ] Implémenter un mode dev/production avec affichage conditionnel des détails
- [ ] Intégrer un outil de monitoring (Sentry, Rollbar)
- [ ] Créer un dashboard d'analyse des erreurs
- [ ] Ajouter des tests unitaires pour la gestion d'erreurs
- [ ] Mettre en place des alertes Slack/Discord

---

## Références

- [PHP Exception Handling](https://www.php.net/manual/fr/language.exceptions.php)
- [HTTP Status Codes](https://developer.mozilla.org/fr/docs/Web/HTTP/Status)
- [JSON Format](https://www.json.org/json-fr.html)
- [PSR-3: Logger Interface](https://www.php-fig.org/psr/psr-3/)
- [OWASP: Error Handling](https://owasp.org/www-community/Improper_Error_Handling)

---

## Fichiers importants

| Fichier | Rôle | Lignes clés |
|---------|------|-----------|
| `app/core/Router.php` | Gestion d'erreurs routing | 6-25, 135-156, 163-185, 193-227, 235-254, 262-293 |
| `app/core/BaseController.php` | Gestion d'erreurs métier | 10-53, 56-67, 77-97, 105-121, 130-156 |
| `app/views/errors/404.php` | Vue erreur 404 | - |
| `app/views/errors/500.php` | Vue erreur 500 | - |
| `app/logs/errors.log` | Fichier de log | - |

