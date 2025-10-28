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
            'bodyId' => 'dashboard',
            'h1' => 'Tableau de bord',
            'isAuthenticated' => Auth::isAuthenticated(),
            'userName' => $_SESSION['user_name'] ?? 'Utilisateur',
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
