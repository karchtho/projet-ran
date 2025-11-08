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

            // Dashboard data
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

        $activitesModel = new Activites();
        $adherentsModel = new Adherents();
        $seancesModel = new Seances();
        $participantsModel = new Participants();

        return [
            
            // 'userName' => $_SESSION['user_name'] ?? 'Utilisateur',
            // 'userRole' => $_SESSION['user_role'] ?? 'Non défini',
            // 'userPhoto' => '/assets/img/photos/admin.webp',

            // Grapiques rangées 1
            'recentRatings' => $participantsModel->getRecentRatings(),
            'recentActiviteByAdherents' => $activitesModel->getRecentActiveByAdherents(),

            // Graohiques rangées 2
            'activitesByDay' => $seancesModel->getActivitiesByDayOfWeek(),
            'participationsByAge' => $adherentsModel->getParticipationByAgeRange(),
            'prochainesSeances' => $seancesModel->getUpcomingSeances(6)
            // 'attendanceRate' => $this-> $seancesModel->getAttendanceRate(),
        ];
    }

    // TODO: retirer en prod, penser à tester avec home/testError
    public function testError()
{
    throw new Exception("Ceci est une erreur de test !");
}

}
