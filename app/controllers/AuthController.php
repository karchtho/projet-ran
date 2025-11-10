<?php
require_once __DIR__ . '/../models/Users.php';
class AuthController extends BaseController
{

    // Affichage du formulaire de connexion
    public function showLogin()
    {
        // Si l'utilisateur est déjà connecté, pas besoin d'afficher le formulaire
        if (Auth::isAuthenticated()) {
            $this->redirectToDashboard();
            return;
        }

        // Récupération du message d'erreur s'il y en a un depuis la session
        $errorMessage = $_SESSION['login_error'] ?? null;

        // Nettoyage du message d'erreur après récupération pour éviter qu'il persiste
        unset($_SESSION['login_error']);

        // Préparation des données pour la vue de connexion
        $viewData = [
            'pageTitle' => 'Connexion - Loisirs&Co',
            'bodyId' => 'login',
            'isAuthenticated' => false, // Pas authentifié sur la page de login
            'errorMessage' => $errorMessage,
            'h1' => 'Connexion'
        ];

        // Chargement de la vue avec les données préparées
        $this->loadView('auth/login', $viewData);
    }

    // Traitement des données du formulaire de connexion
    public function processLogin()
    {
        // Vérification que la demande vient bien d'un formulaire POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectToLogin('Méthode non autorisée');
            return;
        }

        // Récupération et nettoyage des données du formulaire
        $identifier = trim($_POST['username']);
        $password = $_POST['userpass'] ?? '';

        // Validation de base des données reçues
        if (empty($identifier) || empty($password)) {
            $this->redirectToLogin(errorMessage: 'Veuillez remplir tous les champs');
            return;
        }

        if (strlen($identifier) < 3 || strlen($identifier) > 50) {
            $this->redirectToLogin('Identifiant non conforme, 3-50 caractères requis');
            return;
        }

        if (!preg_match('/^[a-zA-Z0-9_.-]+$/', $identifier)) {
            $this->redirectToLogin(errorMessage: 'Identifiant non conforme, caractères non autorisés');
            return;
        }

        // Tentative d'authentification de l'utilisateur
        $user = $this->authenticateUser($identifier, $password);

        if ($user) {
            // Succès : création de la session et redirection vers le dashboard
            Auth::login($user);
            $this->redirectToDashboard();
        } else {
            // Échec : redirection vers le formulaire avec message d'erreur
            $this->redirectToLogin('Identifiants incorrects');
        }
    }

    /**
     * Cherche l'utilisateur en base de données et vérifie son mot de passe
     * @param mixed $identifier L'identifiant récupéré dans processLogin
     * @param mixed $password Le mot de passe récupéré dans processLogin
     *
     * @return array | bool Si confirmé, l'ensemble des infos de 'lutilisateur, sinon false
     */
    private function authenticateUser($identifier, $password)
    {
        $userModel = new Users();
        $user = $userModel->findByUsername($identifier);

        if (!$user) {
            return false;
        }

        if (!password_verify($password, $user['password'])) {
            return false;
        }

        return $user;
    }

    // Déconnexion de l'utilisateur
    public function logout()
    {
        // Utilisation de la classe Auth pour nettoyer la session
        Auth::logout();

        // Redirection vers la page de connexion avec un message de confirmation
        $_SESSION['login_message'] = 'Vous avez été déconnecté avec succès';
        $this->redirectToLogin();
    }

    // Redirection vers le formulaire de connexion avec un message d'erreur optionnel
    private function redirectToLogin($errorMessage = null)
    {
        if ($errorMessage) {
            $_SESSION['login_error'] = $errorMessage;
        }

        // Redirection HTTP vers la route de connexion
        header('Location: /auth/login');
        exit;
    }

    // Redirection vers le dashboard après connexion réussie
    private function redirectToDashboard()
    {
        header('Location: /');
        exit;
    }
}
