<?php
class HomeController {
    
    // Point d'entrée principal de la page d'accueil
    public function index() {
        // Simple vérification et redirection appropriée
        if (!Auth::isAuthenticated()) {
            // Redirection vers le contrôleur d'authentification
            header('Location: /auth/login');
            exit;
        }
        
        // Si authentifié, affichage du dashboard
        $this->showDashboard();
    }
    
    private function showDashboard() {
        $dashboardData = $this->getDashboardData();
        $this->loadView('home/dashboard', $dashboardData);
    }
    
    // Récupération des données pour alimenter le dashboard
    private function getDashboardData() {
        // Pour l'instant, données statiques pour tester la structure
        // Plus tard, tu appelleras tes modèles pour récupérer les vraies données
        return [
            'pageTitle' => 'Tableau de bord - Loisirs&Co',
            'currentPage' => 'home',
            'isAuthenticated' => Auth::isAuthenticated(),
            'userName' => $_SESSION['user_name'] ?? 'Utilisateur',
            'activitesCount' => 12, // Sera récupéré du modèle Activite
            'adherentsCount' => 125, // Sera récupéré du modèle Adherent
            'prochaines_seances' => [] // Sera récupéré du modèle Seance
        ];
    }
    
    // Méthode utilitaire pour charger les vues avec header et footer
    private function loadView($viewPath, $data = []) {
        // Extraction des données pour les rendre disponibles dans la vue
        extract($data);

        // Construction du chemin vers le fichier de vue
        $viewFile = "../app/views/{$viewPath}.php";

        // Vérification que le fichier de vue existe
        if (file_exists($viewFile)) {
            require_once "../app/views/layout/header.php";
            require_once $viewFile;
            require_once "../app/views/layout/footer.php";
        } else {
            // Gestion d'erreur si la vue n'existe pas
            echo "Erreur : Vue '{$viewPath}' introuvable";
        }
    }
}
?>