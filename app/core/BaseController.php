<?php
class BaseController
{
    /**
     * Charge et affiche une vue avec le layout (header et footer)
     *
     * @param string $viewPath Chemin vers la vue (ex: 'home/dashboard')
     * @param array $data Données à passer à la vue
     */
    protected function loadView($viewPath, $data = [])
    {
        try {
            // Extraction des données pour les rendre disponibles dans la vue
            extract($data);

            // Construction du chemin vers le fichier de vue
            $viewFile = "../app/views/{$viewPath}.php";

            // Vérification que le fichier de vue existe
            if (!file_exists($viewFile)) {
                throw new Exception("Vue '{$viewPath}' introuvable");
            }

            // Vérification que le fichier de vue existe
            if (isset($data["h1"]) && $data["h1"] === "Connexion") {
                require_once "../app/views/layout/header.php";
                require_once $viewFile;
                require_once "../app/views/layout/footer.php";
            } else {
                require_once "../app/views/layout/header.php";
                require_once '../app/views/layout/pageHeader.php';
                require_once $viewFile;
                require_once "../app/views/layout/footer.php";
            }
        } catch (Exception $e) {
            // Logger l'erreur
            $this->logError("Erreur lors du chargement de la vue '{$viewPath}'", [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            // Affichage d'un message d'erreur simple (pour éviter une boucle infinie)
            http_response_code(500);
            echo "<h1>Erreur 500</h1>";
            echo "<p>Impossible de charger la vue demandée.</p>";
            echo "<pre>";
            echo "Vue demandée : {$viewPath}\n";
            echo "Erreur : " . $e->getMessage() . "\n";
            echo "Fichier : " . $e->getFile() . ":" . $e->getLine();
            echo "</pre>";
        }
    }

    /**
     * Récupère les informations complètes de l'utilisateur connecté
     * 
     * @return array|null Tableau avec les infos de l'utilisateur ou null si non connecte
     */
    protected function getUser()
    {
        $user = Auth::getCurrentUser();

        if (!$user) {
            return null;
        }
        return [
            'id' => $user['id'],
            'name' => $user['name'],
            'username' => $user['name'], // Alias pour la compatibilité
            'role' => $user['role'],   
            'photo' => $user['photo']
        ];
    }


    /**
     * Enregistre une erreur dans le fichier de log
     * 
     * @param string $message Le message d'erreur
     * @param array $context Contexte supplémentaire (fichier, ligne, trace, etc)
     */
    protected function logError($message, $context = [])
    {
        $logFile = __DIR__ . '/../logs/errors.log';

        //Format de la date
        $date = date('Y-m-d H:i:s');

        //Construction du message de log
        $logMessage = "[{$date}] {$message}";

        //Ajout du contexte si présent
        // On utilise .=, opérateur de concaténation ($logMessage = $logMessage . "contenu")
        if (!empty($context)) {
            $logMessage .= " | Context: " . json_encode($context, JSON_UNESCAPED_UNICODE);
        }

        $logMessage .= PHP_EOL;

        // Écriture dans le fichier (mode append)
        file_put_contents($logFile, $logMessage, FILE_APPEND);
    }

    /**
     * Gère une exception en loggant les détails et en affichant un message à l'utilisateur
     * 
     * @param Exception $exception L'exception capturée
     * @param string $userMessage Message personnalisé à afficher à l'utilisateur
     */
    protected function handleException($exception, $userMessage = 'Une erreur est survenue')
    {
        //Préparer le contexte pour les logs
        $context = [
            'type' => get_class($exception),
            'message' => $exception->getMessage(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'trace' => $exception->getTraceAsString()
        ];

        //Logger l'erreur avec tout les détails
        $this->logError($userMessage, $context);

        //Afficher une page d'erreur 500
        $this->showErrorPage(500, $userMessage, $exception);
    }

    /**
     * Affiche une page d'erreur
     * 
     * @param int $code Code HTTP de l'erreur (404, 500, etc.)
     * @param string $message Message à afficher à l'utilisateur
     * @param Exception|null $exception Exception pour afficher les détails techniques
     */
    protected function showErrorPage($code, $message, $exception = null)
    {
        http_response_code($code);

        //Données pour la vue d'erreur
        $data = [
            'pageTitle' => "Erreur {$code}",
            'bodyId' => 'error',
            'errorCode' => $code,
            'errorMessage' => $message,
            'technicalDetails' => null
        ];

        //Ajouter les détails techniques si on a une exception
        if ($exception) {
            $data['technicalDetails'] = [
                'type' => get_class($exception),
                'message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'trace' => $exception->getTraceAsString()
            ];
        }

        //Charger la vue d'erreur
        $this->loadView("errors/{$code}", $data);
    }
}
?>
<!-- TODO: ajouter requireAuth() -->