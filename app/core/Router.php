<?php
class Router
{

    // Méthode principale qui gère une demande
    // Adaptation de handleRequest pour gérer le nouveau format de retour
    public function handleRequest($uri)
    {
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
    // Adaptation de executeAction pour gérer les paramètres
    private function executeAction($controllerName, $actionName, $params = [])
    {
        if (!class_exists($controllerName)) {
            $this->handleNotFound();
            return;
        }

        $controller = new $controllerName();

        if (!method_exists($controller, $actionName)) {
            $this->handleNotFound();
            return;
        }

        // Appel de la méthode avec les paramètres extraits de l'URL
        call_user_func_array([$controller, $actionName], $params);
    }
    // Gestion des erreurs 404
    private function handleNotFound()
    {
        http_response_code(404);
        echo "Page non trouvée";
        // TODO:
        // Tu pourras plus tard afficher une vraie page d'erreur
    }
}
