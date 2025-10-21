<?php
class AuthController {
    
    // Affichage du formulaire de connexion
    public function showLogin() {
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
            'isAuthenticated' => false, // Pas authentifié sur la page de login
            'errorMessage' => $errorMessage
        ];

        // Chargement de la vue avec les données préparées
        $this->loadView('auth/login', $viewData);
    }
    
    // Traitement des données du formulaire de connexion
    public function processLogin() {
        // Vérification que la demande vient bien d'un formulaire POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectToLogin('Méthode non autorisée');
            return;
        }
        
        // Récupération et nettoyage des données du formulaire
        $identifier = trim($_POST['identifier'] ?? '');
        $password = $_POST['password'] ?? '';
        
        // Validation de base des données reçues
        if (empty($identifier) || empty($password)) {
            $this->redirectToLogin('Veuillez remplir tous les champs');
            return;
        }
        
        // Tentative d'authentification de l'utilisateur
        $user = $this->authenticateUser($identifier, $password);
        
        if ($user) {
            // Succès : création de la session et redirection vers le dashboard
            Auth::login($user['id'], $user['nom']);
            $this->redirectToDashboard();
        } else {
            // Échec : redirection vers le formulaire avec message d'erreur
            $this->redirectToLogin('Identifiants incorrects');
        }
    }
    
    // Vérification des identifiants contre la base de données
    private function authenticateUser($identifier, $password) {
        // AUTHENTIFICATION SIMPLIFIÉE POUR LE DÉVELOPPEMENT
        // N'importe quel identifiant/mot de passe fonctionne
        // TODO: Remplacer par une vraie authentification en production

        if (!empty($identifier) && !empty($password)) {
            return [
                'id' => 1,
                'nom' => ucfirst($identifier) // Utilise l'identifiant comme nom
            ];
        }

        return false;

        /* VERSION SÉCURISÉE (à réactiver plus tard) :
        $validUsers = [
            'admin' => [
                'id' => 1,
                'nom' => 'Administrateur',
                'password' => password_hash('admin123', PASSWORD_DEFAULT)
            ]
        ];

        if (!isset($validUsers[$identifier])) {
            return false;
        }

        $user = $validUsers[$identifier];

        if (password_verify($password, $user['password'])) {
            return [
                'id' => $user['id'],
                'nom' => $user['nom']
            ];
        }

        return false;
        */
    }
    
    // Déconnexion de l'utilisateur
    public function logout() {
        // Utilisation de la classe Auth pour nettoyer la session
        Auth::logout();
        
        // Redirection vers la page de connexion avec un message de confirmation
        $_SESSION['login_message'] = 'Vous avez été déconnecté avec succès';
        $this->redirectToLogin();
    }
    
    // Redirection vers le formulaire de connexion avec un message d'erreur optionnel
    private function redirectToLogin($errorMessage = null) {
        if ($errorMessage) {
            $_SESSION['login_error'] = $errorMessage;
        }
        
        // Redirection HTTP vers la route de connexion
        header('Location: /auth/login');
        exit;
    }
    
    // Redirection vers le dashboard après connexion réussie
    private function redirectToDashboard() {
        header('Location: /');
        exit;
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
            echo "Erreur : Vue '{$viewPath}' introuvable";
        }
    }
}
?>