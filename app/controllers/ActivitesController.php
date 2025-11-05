<?php

require_once __DIR__ . './../models/Activites.php';
require_once __DIR__ . './../models/Seances.php';
require_once __DIR__ . './../models/Participants.php';

class ActivitesController extends BaseController
{

    // Vue d'ensemble de toutes les activités
    public function index()
    {
        // Vérification de l'authentification
        if (!Auth::isAuthenticated()) {
            header('Location: /auth/login');
            exit;
        }

        // Récupérer les infos pour le select
        $allActivites = $this->getActivitesData();

        // Vérifier si une activité a été sélectionnée dans le select
        $activiteId = $_GET['activite_id'] ?? null;

        // Si une activité est sélectionnée, rediriger vers la page détails
        if ($activiteId) {
            header('Location: /activites/show/' . $activiteId);
            exit;
        }

        // Récupérer les infos d l'utilisateur connecté
        $user = $this->getUser();

        // Sinon, afficher toutes les activités
        $viewData = [
            'pageTitle' => 'Gestion des Activités - Loisirs&Co',
            'pageContext' => 'activites',
            'bodyId' => 'activites-page',
            'currentPage' => 'activites',
            'h1' => 'Activités',
            'isAuthenticated' => Auth::isAuthenticated(),

            // Données pour la liste (toutes les activités)
            'activites' => $allActivites,

            // Données pour le select du pageheader (générique)
            'selectOptions' => $allActivites,
            'filtreActif' => null,

            'searchConfig' => [
                'action' => '/activites',
                'type' => 'd\'activité',
                'data-type' => 'activite',
                'add' => 'une activité',
                'id' => 'activite',
                'option' => 'Toutes les activités',
            ],
            'user' => $user
        ];

        $this->loadView('activites/index', $viewData);
    }

    // Vue détaillée d'une activité spécifique avec ses séances
    public function show($activiteId)
    {
        // Vérification de l'authentification
        if (!Auth::isAuthenticated()) {
            header('Location: /auth/login');
            exit;
        }

        // Récupération de toutes les activités pour le select
        $allActivites = $this->getActivitesData();

        // Vérifier si une nouvelle activité a été sélectionnée via le select
        $nouvelleActiviteId = $_GET['activite_id'] ?? null;

        // Si "Toutes les activités" est sélectionné (valeur vide), retourner à la liste
        if (isset($_GET['activite_id']) && $_GET['activite_id'] === '') {
            header('Location: /activites');
            exit;
        }

        // Si une nouvelle activité est sélectionnée, rediriger vers cette activité
        if ($nouvelleActiviteId && $nouvelleActiviteId != $activiteId) {
            header('Location: /activites/show/' . $nouvelleActiviteId);
            exit;
        }

        // Récupération des données de l'activité spécifique
        $activite = $this->getActiviteById($activiteId);

        // Si l'activité n'existe pas, redirection vers la liste
        if (!$activite) {
            header('Location: /activites');
            exit;
        }

        // Récupération des séances futures et passées
        $seancesAVenir = $this->getSeancesByActiviteAvenir($activiteId);
        $seancesPassees = $this->getSeancesByActivitePassees($activiteId);

        // Ajouter les participants à chaque séance
        foreach ($seancesAVenir as &$seance) {
            $seance['listeParticipants'] = $this->getParticipantsBySeance($seance['numSeance']);
        }

        foreach ($seancesPassees as &$seance) {
            $seance['listeParticipants'] = $this->getParticipantsBySeance($seance['numSeance']);
        }

        $viewData = [
            'pageTitle' => $activite['nomDisplay'] . ' - Détails de l\'activité',
            'pageContext' => 'activites',
            'bodyId' => 'activite-details-page',
            'currentPage' => 'activites',
            'h1' => $activite['nomDisplay'],
            'isAuthenticated' => Auth::isAuthenticated(),
            'activite' => $activite,
            'seancesAVenir' => $seancesAVenir,
            'seancesPassees' => $seancesPassees,

            // Données pour le select du pageheader (générique)
            'selectOptions' => $allActivites,
            'filtreActif' => $activiteId,

            'searchConfig' => [
                'action' => '/activites/show/' . $activiteId,
                'type' => 'd\'activité',
                'data-type' => 'activite',
                'button-type' => 'seance',
                'add' => 'une séance',
                'id' => 'activite',
                'option' => 'Toutes les activités',
                'placeholder' => 'Changer d\'activité'
            ],
            //  Utilisateur loggé 
            'user' => $this->getUser()
        ];

        $this->loadView('activites/details', $viewData);
    }


    private function getSeancesByActiviteAvenir($activiteId)
    {
        $seanceModel = new Seances();
        return $seanceModel->getUpcomingByActivite($activiteId);
    }

    private function getSeancesByActivitePassees($activiteId)
    {
        $seanceModel = new Seances();
        return $seanceModel->getPastWithStatsByActivite($activiteId);
    }
    private function getActivitesData()
    {
        $activitesModel = new Activites();
        $activites = $activitesModel->getAll();

        // Enrichir chaque activité avec les noms formatés ET les infos de prochaine séance
        foreach ($activites as &$activite) {
            $activite['nomDisplay'] = $this->formatActiviteNameForDisplay($activite['nomActivite']);

            // Ajouter les infos de prochaine séance pour chaque activité
            $activiteWithSeance = $activitesModel->getActiviteWithNextSeance($activite['numActivite']);
            if ($activiteWithSeance) {
                $activite['prochaine_seance_date'] = $activiteWithSeance['prochaine_seance_date'];
                $activite['prochaine_seance_heure'] = $activiteWithSeance['prochaine_seance_heure'];
            }
        }

        return $activites;
    }

    /**
     * Formate le nom de l'activité depuis le format base de données (lowercase avec _)
     * vers un format d'affichage lisible (Ucfirst avec espaces)
     *
     * Exemples :
     * - "escalade" → "Escalade"
     * - "rock_acro" → "Rock acro"
     * - "yoga" → "Yoga"
     *
     * @param string $activiteName Nom de l'activité en base (ex: "rock_acro")
     * @return string Nom formaté pour affichage (ex: "Rock acro")
     */
    private function formatActiviteNameForDisplay($activiteName)
    {
        // Remplace les underscores par des espaces
        $formatted = str_replace('-', ' ', $activiteName);
        // Met la première lettre en majuscule
        return ucfirst($formatted);
    }


    // Récupération d'une activité spécifique par son ID
    private function getActiviteById($id)
    {
        $activitesModel = new Activites();
        $activite = $activitesModel->getActiviteWithNextSeance($id);
        if ($activite) {
            $activite['nomDisplay'] = $this->formatActiviteNameForDisplay($activite['nomActivite']);
            return $activite;
        }
        return null; // Activité non trouvée
    }

    // Récupération des séances d'une activité spécifique
    //Obsolète, on récupère en triant directement en SQL
    // private function getSeancesByActivite($activiteId)
    // {

    //     $seanceModel = new Seances();
    //     $seances = $seanceModel->getByActivite($activiteId);
    //     return $seances;
    // }

    /**
     * Récupère les participants d'une séance spécifique
     * Combine les données adhérents + participations
     * 
     * @param int $seanceId L'ID de la séance
     * @return array Liste des participants avec leurs infos et notes
     */
    private function getParticipantsBySeance($seanceId)
    {
        $participantsModel = new Participants();
        $participants = $participantsModel->getAdherentsBySeance($seanceId);
        return $participants;
    }
}
