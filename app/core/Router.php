<?php
class Router
{

    // Méthode principale qui gère une demande
    public function handleRequest($uri)
    {
        try {
            $cleanUri = $this->cleanUri($uri);
            $segments = $this->parseUri($cleanUri);

            $specialRoute = $this->handleSpecialRoutes($segments);

            if ($specialRoute) {
                list($controllerName, $actionName, $params) = $specialRoute;
            } else {
                $controllerName = $this->getControllerName($segments);
                $actionName = $this->getActionName($segments);
                $params = [];
            }

            $this->executeAction($controllerName, $actionName, $params);
        } catch (Exception $e) {
            $this->handleError($e);
        }
    }

    // Nettoie l'URI en supprimant les paramètres et normalisant le format
    private function cleanUri($uri)
    {
        // Suppression des paramètres GET (tout ce qui suit ?)
        $uri = strtok($uri, '?');

        // Suppression du préfixe /projet-ran/public/ si présent
        $uri = str_replace('/projet-ran/public/', '', $uri);

        // Suppression du préfixe /public/ si présent (au cas où)
        $uri = str_replace('/public/', '', $uri);

        // Suppression des slashes en début et fin pour normaliser
        return trim($uri, '/');
    }

    // Découpe l'URI en segments logiques
    private function parseUri($cleanUri)
    {
        // Si l'URI est vide, on est sur la page d'accueil
        if (empty($cleanUri)) {
            return [];
        }

        // Sinon, on découpe par les slashes
        return explode('/', $cleanUri);
    }

    // Détermine le nom du contrôleur à partir des segments
    private function getControllerName($segments)
    {
        // Si pas de segments, on est sur la page d'accueil
        if (empty($segments)) {
            return 'HomeController';
        }

        // Sinon, le premier segment détermine le contrôleur
        // Par exemple, 'activites' devient 'ActivitesController'
        return ucfirst($segments[0]) . 'Controller';
    }

    // Détermine le nom de l'action à partir des segments
    private function getActionName($segments)
    {
        // Si moins de 2 segments, action par défaut 'index'
        if (count($segments) < 2) {
            return 'index';
        }

        // Sinon, le deuxième segment détermine l'action
        return $segments[1];
    }

    // Gestion des routes spécials, type login
    private function handleSpecialRoutes($segments)
    {



        // Si pas de segments, c'est la page d'accueil
        if (empty($segments)) {
            return ['HomeController', 'index', []];
        }

        // Gestion spéciale des routes d'authentification
        if ($segments[0] === 'auth') {
            if (count($segments) === 1 || $segments[1] === 'login') {
                // Si c'est un POST, on traite le formulaire, sinon on affiche
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    return ['AuthController', 'processLogin', []];
                }
                return ['AuthController', 'showLogin', []];
            }

            if ($segments[1] === 'logout') {
                return ['AuthController', 'logout', []];
            }
        }

        // Gestion des routes API (POST/PUT/DELETE)
        if (in_array($_SERVER['REQUEST_METHOD'], ['POST', 'PUT', 'DELETE'])) {
            // Les routes API doivent avoir au moins 2 segments: /ressource/action
            if (count($segments) >= 2) {
                return ['ApiController', 'handleRequest', [$segments]];
            }
        }

        if (
            $_SERVER['REQUEST_METHOD'] === "GET"
            && count($segments) >= 2
            && $segments[1] === 'list')
            {
                return ['ApiController', 'handleRequest', [$segments]];
        }

        // Gestion des routes avec paramètres (ex: /activites/show/1)
        if (count($segments) >= 3) {
            $controllerName = ucfirst($segments[0]) . 'Controller';
            $actionName = $segments[1];
            // Tous les segments après l'action sont des paramètres
            $params = array_slice($segments, 2);
            return [$controllerName, $actionName, $params];
        }

        // Si aucune route spéciale, retourne null pour utiliser la logique standard
        return null;
    }

    // Exécute l'action déterminée
    private function executeAction($controllerName, $actionName, $params = [])
    {
        if (!class_exists($controllerName)) {
            $this->handleNotFound("Contrôleur '{$controllerName}' introuvable");
            return;
        }

        try {

            // Instanciation du contrôleur (peut échouer si le constructeur plante)
            $controller = new $controllerName();
        } catch (Exception $e) {

            // Erreur lors de l'instanciation du contrôleur
            $this->handleError($e, "Erreur lors de l'initialisation du contrôleur '{$controllerName}'");
            return;
        }

        if (!method_exists($controller, $actionName)) {
            $this->handleNotFound("Action '{$actionName}' introuvable dans {$controllerName}");
            return;
        }

        try {
            // Appel de la méthode avec les paramètres extraits de l'URL
            call_user_func_array([$controller, $actionName], $params);
        } catch (Exception $e) {
            // Erreur lors de l'exécution de l'action
            $this->handleError($e, "Erreur lors de l'exécution de l'action '{$actionName}' dans {$controllerName}");
        }
    }
    /**
     * Gestion des erreur 404
     * 
     * @param string $message Message d'erreur personnalisé
     */
    private function handleNotFound($message = "Page non trouvée")
    {
        //Définir le code HTTP 404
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
            'technicalDetails' => null // Pas de détails techniques pour une 404
        ];

        // Charger la vue d'erreur 404
        $this->loadErrorView('errors/404', $data);
    }

    /**
     * Gestion des erreurs serveur (500)
     * 
     * @param Exception $exception L'exception capturée
     * @param string $customMessage Message personnalisé (optionnel)
     */
    private function handleError($exception, $customMessage = null)
    {
        //Définir le code HTTP 500
        http_response_code(500);

        //Préparer le message utilisateur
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

    /**
     * Enregistre une erreur dans le fichier log
     * 
     * @param string $message Le message d'erreur
     * @param array $context Contexte supplémentaire
     */
    private function logError($message, $context = [])
    {
        $logFile = __DIR__ . '/../logs/errors.log';

        //Format de la date
        $date = date('Y-m-d H:i:s');

        //Construction du message de log
        $logMessage = "[$date] [ROUTER] {$message}";

        //Ajout du contexte si présent
        if (!empty($context)) {
            $logMessage .= " | Context: " . json_encode($context, JSON_UNESCAPED_UNICODE);
        }

        $logMessage .= PHP_EOL;

        // Ecriture dans le fichier log
        file_put_contents($logFile, $logMessage, FILE_APPEND);
    }

    /**
     * Charge une vue d'erreur de manière sécurisée  (sans passer par BaseController.php)
     * 
     * @param string $viewPath Chemin vers la vue
     * @param array $data Données à passer
     */
    private function loadErrorView($viewPath, $data = [])
    {
        extract($data);
        $viewFile = "../app/views/{$viewPath}.php";

        if (file_exists($viewFile)) {

            // Ajouter la variable d'authenfication pour l'afficahge
            $isAuthenticated = Auth::isAuthenticated();

            //Charger avec le layout
            require_once '../app/views/layout/header.php';
            require_once $viewFile;
            require_once '../app/views/layout/footer.php';
        } else {
            // Affichage basique si la vue n'existe pas
            echo "<h1>Erreur {$errorCode}</h1>";
            echo "<p>{$errorMessage}</p>";

            if (isset($technicalDetails)) {
                echo "<details open>";
                echo "<summary>Détails techniques</summary>";
                echo "<pre>";
                echo "Type: " . htmlspecialchars($technicalDetails['type']) . "\n";
                echo "Message: " . htmlspecialchars($technicalDetails['message']) . "\n";
                echo "Fichier: " . htmlspecialchars($technicalDetails['file']) . ":" . $technicalDetails['line'] . "\n";
                echo "Trace:\n" . htmlspecialchars($technicalDetails['trace']);
                echo "</pre>";
                echo "</details>";
            }
        }
    }
}
