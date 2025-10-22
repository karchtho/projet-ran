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
        // Extraction des données pour les rendre disponibles dans la vue
        extract($data);

        // Construction du chemin vers le fichier de vue
        $viewFile = "../app/views/{$viewPath}.php";

        // Vérification que le fichier de vue existe
        if (file_exists($viewFile)) {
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

        } else {
            // Gestion d'erreur si la vue n'existe pas
            echo "Erreur : Vue '{$viewPath}' introuvable";
        }
    }
}
?>
<!-- TODO: ajouter requireAuth() -->
