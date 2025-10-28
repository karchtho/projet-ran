<?php
class HomeController extends BaseController {
    
    // Point d'entrée principal de la page d'accueil
    public function index() {
        // Simple vérification et redirection appropriée
        if (!Auth::isAuthenticated()) {
            // Redirection vers le contrôleur d'authentification
            header('Location: /auth/login');
            exit;
        }

        $user = $this->getUser();
        $dashboardData = $this->getDashboardData();

        $viewData = [
            'pageTitle' => 'Tableau de bord - Loisirs&Co',
            'currentPage' => 'home',
            'bodyId' => 'dashboard',
            'h1' => 'Tableau de bord',
            'isAuthenticated' => Auth::isAuthenticated(),
            'user' => $user,
            'dashboardData' => $dashboardData
        ];
        
        // Si authentifié, affichage du dashboard
        $this->loadView('home/dashboard', $viewData);
    }
    
    // private function showDashboard() {
    //     $dashboardData = $this->getDashboardData();
    //     $this->loadView('home/dashboard', $dashboardData);
    // }
    
    // Récupération des données pour alimenter le dashboard
    private function getDashboardData() {
        // Pour l'instant, données statiques pour tester la structure
        // Plus tard, tu appelleras tes modèles pour récupérer les vraies données
        return [
            
            // 'userName' => $_SESSION['user_name'] ?? 'Utilisateur',
            // 'userRole' => $_SESSION['user_role'] ?? 'Non défini',
            // 'userPhoto' => '/assets/img/photos/admin.webp',
            'activitesCount' => 12, // Sera récupéré du modèle Activite
            'adherentsCount' => 125, // Sera récupéré du modèle Adherent
            'prochaines_seances' => [] // Sera récupéré du modèle Seance
        ];
    }

    // TODO: retirer en prod, penser à tester avec home/testError
    public function testError()
{
    throw new Exception("Ceci est une erreur de test !");
}

}
