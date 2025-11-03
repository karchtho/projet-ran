<?php
// Démarrage de la session
session_start();

// Chargement de la configuration depuis le .env
require_once __DIR__ . './../config/config.php';

// Autoloading des classes
require_once __DIR__ . './../app/core/Auth.php';
require_once __DIR__ . './../app/core/ApiController.php';
require_once __DIR__ . './../app/core/Router.php';
require_once __DIR__ . './../app/core/BaseController.php';
require_once __DIR__ . './../app/controllers/AuthController.php';
require_once __DIR__ . './../app/controllers/HomeController.php';
require_once __DIR__ . './../app/controllers/ActivitesController.php';
require_once __DIR__ . './../app/controllers/AdherentsController.php';

// Récupération de l'URL demandée par l'utilisateur
$requestUri = $_SERVER['REQUEST_URI'];

// Création et exécution du routeur
$router = new Router();
$router->handleRequest($requestUri);

// TODO: ajouter les __DIR__ dans les require_once là ou c'est pertinent (ici et dans BaseController)