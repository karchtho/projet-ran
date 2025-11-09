<?php
class Auth
{

    // Durée de validité d'une session en secondes (30 minutes par exemple)
    private const SESSION_LIFETIME = 1800;

    // Vérification complète de l'authentification
    public static function isAuthenticated()
    {
        // Vérification de base : la session contient-elle un utilisateur ?
        if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
            return false;
        }

        // Vérification de la validité temporelle de la session
        if (!self::isSessionValid()) {
            self::logout(); // Nettoyage automatique de la session expirée
            return false;
        }

        // Mise à jour du timestamp de dernière activité
        self::updateLastActivity();

        return true;
    }

    // Vérification de la validité temporelle de la session
    private static function isSessionValid()
    {
        if (!isset($_SESSION['last_activity'])) {
            return false;
        }

        $timeSinceLastActivity = time() - $_SESSION['last_activity'];
        return $timeSinceLastActivity < self::SESSION_LIFETIME;
    }

    // Mise à jour du timestamp de dernière activité
    private static function updateLastActivity()
    {
        $_SESSION['last_activity'] = time();
    }

    // Connexion d'un utilisateur avec création de session sécurisée
    public static function login($user)
    {
        // Régénération de l'ID de session pour éviter la fixation de session
        session_regenerate_id(true);

        // Stockage des informations utilisateur
        $_SESSION['user_id'] = $user['userId'];
        if (!empty($user['numAdherent'])) {
            $_SESSION['numAdherent'] = $user['numAdherent'];
        }
        $_SESSION['username'] = $user['username'];
        $_SESSION['nom'] = $user['nom'];
        $_SESSION['prenom'] = $user['prenom'];
        $_SESSION['role'] = $user['role'] ?? 'membre';
        $_SESSION['photo'] = $user['photo'] ?? '/assets/img/photos/default-avatar.jpg';
        $_SESSION['last_activity'] = time();
        $_SESSION['login_time'] = time();
    }

    /**
     * Repasse les données de session dasn la variable $user pour y accéder dans les vues
     *
     * @return array{id: mixed, photo: mixed, role: mixed, username: mixed|null} | null
     */
    public static function getCurrentUser()
    {
        if (!self::isAuthenticated()) {
            return null;
        }
        return [
            'id' => $_SESSION['user_id'],
            'numAdherent' => $_SESSION['numAdherent'] ?? null,
            'username' => $_SESSION['username'],
            'nom' => $_SESSION['nom'],
            'prenom' => $_SESSION['prenom'],
            'role' => $_SESSION['role'],
            'photo' => $_SESSION['photo']
        ];
    }

    // Déconnexion avec nettoyage complet de la session
    public static function logout()
    {
        // Nettoyage de toutes les données de session
        $_SESSION = [];

        // Destruction du cookie de session si il existe
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

        // Destruction finale de la session
        session_unset();
        session_destroy();
    }
}
