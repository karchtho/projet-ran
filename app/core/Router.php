<?php
class Router
{

    // Méthode principale qui gère une demande
    public function handleRequest($uri)
    {
        $cleanUri = $this->cleanUri($uri);
        $segments = $this->parseUri($cleanUri);

        // Vérification des routes spéciales en premier
        $specialRoute = $this->handleSpecialRoutes($segments);

        if ($specialRoute) {
            list($controllerName, $actionName) = $specialRoute;
        } else {
            // Logique standard si aucune route spéciale
            $controllerName = $this->getControllerName($segments);
            $actionName = $this->getActionName($segments);
        }

        $this->executeAction($controllerName, $actionName);
    }

    // Nettoie l'URI en supprimant les paramètres et normalisant le format
    private function cleanUri($uri)
    {
        // Suppression des paramètres GET (tout ce qui suit ?)
        $uri = strtok($uri, '?');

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
            return ['HomeController', 'index'];
        }

        // Gestion spéciale des routes d'authentification
        if ($segments[0] === 'auth') {
            if (count($segments) === 1 || $segments[1] === 'login') {
                // Si c'est un POST, on traite le formulaire, sinon on affiche
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    return ['AuthController', 'processLogin'];
                }
                return ['AuthController', 'showLogin'];
            }

            if ($segments[1] === 'logout') {
                return ['AuthController', 'logout'];
            }
        }

        // Si aucune route spéciale, retourne null pour utiliser la logique standard
        return null;
    }

    // Exécute l'action déterminée
    private function executeAction($controllerName, $actionName)
    {
        // Vérification que le contrôleur existe
        if (!class_exists($controllerName)) {
            $this->handleNotFound();
            return;
        }

        // Création d'une instance du contrôleur
        $controller = new $controllerName();

        // Vérification que la méthode existe
        if (!method_exists($controller, $actionName)) {
            $this->handleNotFound();
            return;
        }

        // Exécution de l'action
        $controller->$actionName();
    }

    // Gestion des erreurs 404
    private function handleNotFound()
    {
        http_response_code(404);
        echo "Page non trouvée";
        // Tu pourras plus tard afficher une vraie page d'erreur
    }
}
