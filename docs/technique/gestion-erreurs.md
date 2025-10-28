# Gestion des erreurs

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
Router::handleRequest() [try-catch global]
    ↓
Router::executeAction() [try-catch pour instanciation + exécution]
    ↓
Controller::action()
    ↓
BaseController::loadView() [try-catch pour le chargement de vue]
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

**Gérées par** : `Router::handleNotFound()`

**Cas d'usage** :
- Contrôleur inexistant (ex: `/fakecontroller`)
- Action inexistante dans un contrôleur (ex: `/activites/fakeaction`)

**Comportement** :
- Code HTTP 404
- Log de l'URI demandée et de la méthode HTTP
- Affichage de la vue `errors/404.php`
- Pas de détails techniques (ce n'est pas une exception)

**Exemple de log** :
```json
[2025-10-28 10:36:55] [ROUTER] 404 - Contrôleur 'FakecontrollerController' introuvable | Context: {"uri":"/fakecontroller","method":"GET"}
```

---

### Erreurs 500 (Erreur serveur)

**Gérées par** :
- `Router::handleError()` pour les erreurs au niveau routing/exécution
- `BaseController::handleException()` pour les erreurs au niveau métier

**Cas d'usage** :
- Exception levée dans le constructeur d'un contrôleur
- Exception levée dans une action de contrôleur
- Erreur de base de données (future implémentation)
- Vue introuvable
- Toute exception PHP non catchée

**Comportement** :
- Code HTTP 500
- Log complet de l'exception (type, message, fichier, ligne, trace)
- Affichage de la vue `errors/500.php`
- Détails techniques affichés dans un bloc déroulant

**Exemple de log** :
```json
[2025-10-28 10:36:23] [ROUTER] Erreur lors de l'exécution de l'action 'testError' dans HomeController | Context: {"type":"Exception","message":"Ceci est une erreur de test !","file":"/var/www/html/projet-ran/app/controllers/HomeController.php","line":41,"trace":"#0 /var/www/.../Router.php(141): HomeController->testError()\n#1 ..."}
```

---

## Système de logging

### Fichier de log

**Emplacement** : `app/logs/errors.log`

**Format** : `[DATE] [SOURCE] Message | Context: {JSON}`

**Composants** :
- `[DATE]` : Format `Y-m-d H:i:s`
- `[SOURCE]` : `[ROUTER]` ou tag par défaut pour BaseController
- `Message` : Message d'erreur compréhensible
- `Context` : Données structurées en JSON

### Avantages du format JSON

Le contexte en JSON permet :
- **Lisibilité** : Structure claire et facile à lire
- **Parsing automatique** : Analyse des logs par des scripts
- **Intégration** : Compatible avec des outils de monitoring (Grafana, Elasticsearch, Sentry)
- **Données complexes** : Stockage de structures imbriquées

### Configuration des permissions

Pour que le serveur web puisse écrire les logs :
```bash
chmod -R 777 app/logs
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

---

## Méthodes disponibles

### Dans Router (privées)

#### `handleNotFound(string $message)`
Gère les erreurs 404 avec un message personnalisé.

#### `handleError(Exception $e, string $customMessage = null)`
Gère les erreurs 500 avec une exception et un message optionnel.

#### `logError(string $message, array $context = [])`
Enregistre une erreur dans le fichier de log avec contexte JSON.

#### `loadErrorView(string $viewPath, array $data)`
Charge une vue d'erreur sans passer par BaseController (évite les boucles infinies).

---

### Dans BaseController (protected)

#### `handleException(Exception $e, string $userMessage = 'Une erreur est survenue')`
Gère une exception en loggant les détails et en affichant la page d'erreur 500.

**Exemple** :
```php
try {
    $this->processSomething();
} catch (Exception $e) {
    $this->handleException($e, "Impossible de traiter votre demande");
}
```

#### `showErrorPage(int $code, string $message, Exception $exception = null)`
Affiche une page d'erreur avec un code HTTP spécifique.

**Exemple** :
```php
if (!$user->hasPermission('admin')) {
    $this->showErrorPage(403, "Vous n'avez pas les permissions nécessaires");
}
```

#### `logError(string $message, array $context = [])`
Enregistre une erreur dans le fichier de log.

**Exemple** :
```php
$this->logError("Tentative de connexion échouée", [
    'username' => $username,
    'ip' => $_SERVER['REMOTE_ADDR']
]);
```

---

## Vues d'erreur

### Structure

Les vues d'erreur se trouvent dans `app/views/errors/` :
- `404.php` : Page introuvable
- `500.php` : Erreur serveur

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
    'type' => 'Exception',                    // Classe de l'exception
    'message' => 'Message technique',         // Message de l'exception
    'file' => '/path/to/file.php',           // Fichier où l'erreur s'est produite
    'line' => 42,                            // Ligne de l'erreur
    'trace' => 'Stack trace complète...'     // Trace d'exécution
]
```

### Affichage des détails techniques

Les détails techniques sont affichés dans un bloc `<details>` déroulant pour :
- Ne pas surcharger visuellement la page
- Permettre au développeur de déboguer facilement
- Rester accessible aux utilisateurs non techniques

---

## Sécurité et bonnes pratiques

### En développement
- ✅ Afficher les détails techniques pour faciliter le débogage
- ✅ Logger toutes les erreurs avec la stack trace complète
- ✅ Utiliser des messages d'erreur clairs

### En production (à implémenter)
- 🔒 Masquer les détails techniques pour éviter les fuites d'informations
- 🔒 Logger uniquement les informations nécessaires (sans données sensibles)
- 🔒 Afficher des messages génériques aux utilisateurs
- 🔒 Mettre en place des alertes pour les erreurs critiques

### Ne jamais logger
- ❌ Mots de passe (même hashés)
- ❌ Tokens d'authentification
- ❌ Informations de carte bancaire
- ❌ Données personnelles sensibles (RGPD)

---

## Test de la gestion d'erreurs

### Tester une erreur 404

Accéder à un contrôleur inexistant :
```
http://localhost/projet-ran/public/fakecontroller
```

Accéder à une action inexistante :
```
http://localhost/projet-ran/public/activites/fakeaction
```

### Tester une erreur 500

Utiliser la méthode de test dans HomeController :
```
http://localhost/projet-ran/public/home/testError
```

Ou créer une erreur volontaire dans votre code :
```php
public function testError()
{
    throw new Exception("Ceci est une erreur de test !");
}
```

### Vérifier les logs

Consulter le fichier `app/logs/errors.log` pour voir les erreurs loggées.

---

## Évolutions futures

### Court terme
- [ ] Ajouter une page 403 (Accès refusé)
- [ ] Gérer les erreurs de base de données spécifiquement
- [ ] Ajouter un système de notification par email pour les erreurs critiques

### Long terme
- [ ] Implémenter un mode dev/production avec affichage conditionnel des détails
- [ ] Intégrer un outil de monitoring (Sentry, Rollbar)
- [ ] Créer un dashboard d'analyse des erreurs
- [ ] Ajouter des tests unitaires pour la gestion d'erreurs

---

## Références

- [PHP Exception Handling](https://www.php.net/manual/fr/language.exceptions.php)
- [HTTP Status Codes](https://developer.mozilla.org/fr/docs/Web/HTTP/Status)
- [JSON Format](https://www.json.org/json-fr.html)
- [PSR-3: Logger Interface](https://www.php-fig.org/psr/psr-3/)
