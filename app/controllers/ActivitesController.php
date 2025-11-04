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
        return $seanceModel->getByActiviteAvenir($activiteId);
    }

    private function getSeancesByActivitePassees($activiteId)
    {
        $seanceModel = new Seances();
        return $seanceModel->getByActivitePassees($activiteId);
    }
    private function getActivitesData()
    {
        $activitesModel = new Activites();
        $activites = $activitesModel->getAll();

        // Enrichir chaque activité avec les noms formatés ET les infos de prochaine séance
        foreach ($activites as &$activite) {
            $activite['nomDisplay'] = $this->formatActiviteNameForDisplay($activite['nomActivite']);

            // Ajouter les infos de prochaine séance pour chaque activité
            $activiteWithSeance = $activitesModel->getNextSeance($activite['numActivite']);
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
        $activite = $activitesModel->getNextSeance($id);
        if ($activite) {
            $activite['nomDisplay'] = $this->formatActiviteNameForDisplay($activite['nomActivite']);
            return $activite;
        }
        return null; // Activité non trouvée
    }

    // Récupération des séances d'une activité spécifique
    private function getSeancesByActivite($activiteId)
    {

        $seanceModel = new Seances();
        $seances = $seanceModel->getByActivite($activiteId);
        return $seances;
    }


    private function getAdherentsData()
    {
        return [
            ['id' => 1, 'nom' => 'Dupont', 'prenom' => 'Jean',],
            ['id' => 2, 'nom' => 'Martin', 'prenom' => 'Sophie'],
            ['id' => 3, 'nom' => 'Bernard', 'prenom' => 'Luc'],
            ['id' => 4, 'nom' => 'Petit', 'prenom' => 'Marie'],
            ['id' => 5, 'nom' => 'Durand', 'prenom' => 'Paul'],
            ['id' => 6, 'nom' => 'Lambert', 'prenom' => 'Emma'],
            ['id' => 7, 'nom' => 'Moreau', 'prenom' => 'Robert'],
            ['id' => 8, 'nom' => 'Simon', 'prenom' => 'Claire'],
            ['id' => 9, 'nom' => 'Laurent', 'prenom' => 'Thomas'],
            ['id' => 10, 'nom' => 'Leroy', 'prenom' => 'Amélie'],
            ['id' => 11, 'nom' => 'Roux', 'prenom' => 'Julien'],
            ['id' => 12, 'nom' => 'Martinez-Garcia', 'prenom' => 'Carlos'],
            ['id' => 13, 'nom' => 'O\'Sullivan', 'prenom' => 'Patrick'],
            ['id' => 14, 'nom' => 'Ben Hassine', 'prenom' => 'Fatima'],
            ['id' => 15, 'nom' => 'Fontaine', 'prenom' => 'Alexandre'],
        ];
    }

    private function getParticipationsData()
    {
        return [
            // ====== ESCALADE (séances 1-8) ======

            // Séance 1 (passée) : 5 participants
            ['numAdherent' => 1, 'numSeance' => 1, 'noteAppreciation' => 5],
            ['numAdherent' => 2, 'numSeance' => 1, 'noteAppreciation' => 4],
            ['numAdherent' => 3, 'numSeance' => 1, 'noteAppreciation' => 2],
            ['numAdherent' => 4, 'numSeance' => 1, 'noteAppreciation' => null],
            ['numAdherent' => 5, 'numSeance' => 1, 'noteAppreciation' => 1],

            // Séance 2 (passée) : 4 participants
            ['numAdherent' => 1, 'numSeance' => 2, 'noteAppreciation' => 3],
            ['numAdherent' => 3, 'numSeance' => 2, 'noteAppreciation' => 3],
            ['numAdherent' => 8, 'numSeance' => 2, 'noteAppreciation' => 4],
            ['numAdherent' => 15, 'numSeance' => 2, 'noteAppreciation' => 4],

            // Séance 3 (passée) : 4 participants
            ['numAdherent' => 2, 'numSeance' => 3, 'noteAppreciation' => 1],
            ['numAdherent' => 4, 'numSeance' => 3, 'noteAppreciation' => 4],
            ['numAdherent' => 9, 'numSeance' => 3, 'noteAppreciation' => 3],
            ['numAdherent' => 15, 'numSeance' => 3, 'noteAppreciation' => 4],

            // Séance 4 (future) : 4 participants (notes NULL pour futures séances)
            ['numAdherent' => 1, 'numSeance' => 4, 'noteAppreciation' => null],
            ['numAdherent' => 5, 'numSeance' => 4, 'noteAppreciation' => null],
            ['numAdherent' => 10, 'numSeance' => 4, 'noteAppreciation' => null],
            ['numAdherent' => 15, 'numSeance' => 4, 'noteAppreciation' => null],

            // Séance 5 (future) : 4 participants
            ['numAdherent' => 3, 'numSeance' => 5, 'noteAppreciation' => null],
            ['numAdherent' => 4, 'numSeance' => 5, 'noteAppreciation' => null],
            ['numAdherent' => 6, 'numSeance' => 5, 'noteAppreciation' => null],
            ['numAdherent' => 15, 'numSeance' => 5, 'noteAppreciation' => null],

            // Séance 6 (future) : 3 participants
            ['numAdherent' => 1, 'numSeance' => 6, 'noteAppreciation' => null],
            ['numAdherent' => 2, 'numSeance' => 6, 'noteAppreciation' => null],
            ['numAdherent' => 15, 'numSeance' => 6, 'noteAppreciation' => null],

            // Séance 7 (future) : 1 participant
            ['numAdherent' => 15, 'numSeance' => 7, 'noteAppreciation' => null],

            // Séance 8 (future) : aucun participant

            // ====== CIRQUE (séances 9-13) ======

            // Séance 9 (passée) : 4 participants
            ['numAdherent' => 2, 'numSeance' => 9, 'noteAppreciation' => 5],
            ['numAdherent' => 6, 'numSeance' => 9, 'noteAppreciation' => 5],
            ['numAdherent' => 8, 'numSeance' => 9, 'noteAppreciation' => 4],
            ['numAdherent' => 15, 'numSeance' => 9, 'noteAppreciation' => 5],

            // Séance 10 (passée) : 4 participants
            ['numAdherent' => 6, 'numSeance' => 10, 'noteAppreciation' => 5],
            ['numAdherent' => 8, 'numSeance' => 10, 'noteAppreciation' => 4],
            ['numAdherent' => 12, 'numSeance' => 10, 'noteAppreciation' => 3],
            ['numAdherent' => 15, 'numSeance' => 10, 'noteAppreciation' => 4],

            // Séance 11 (future) : 3 participants
            ['numAdherent' => 2, 'numSeance' => 11, 'noteAppreciation' => null],
            ['numAdherent' => 6, 'numSeance' => 11, 'noteAppreciation' => null],
            ['numAdherent' => 15, 'numSeance' => 11, 'noteAppreciation' => null],

            // ====== ROCK ACROBATIQUE (séances 14-17) ======

            // Séance 14 (passée) : 3 participants
            ['numAdherent' => 3, 'numSeance' => 14, 'noteAppreciation' => 5],
            ['numAdherent' => 5, 'numSeance' => 14, 'noteAppreciation' => 5],
            ['numAdherent' => 9, 'numSeance' => 14, 'noteAppreciation' => 4],

            // Séance 15 (future) : 3 participants
            ['numAdherent' => 3, 'numSeance' => 15, 'noteAppreciation' => null],
            ['numAdherent' => 9, 'numSeance' => 15, 'noteAppreciation' => null],
            ['numAdherent' => 15, 'numSeance' => 15, 'noteAppreciation' => null],

            // ====== RAQUETTE (séances 18-20) ======

            // Séance 18 (passée) : 3 participants
            ['numAdherent' => 4, 'numSeance' => 18, 'noteAppreciation' => 3],
            ['numAdherent' => 7, 'numSeance' => 18, 'noteAppreciation' => 3],
            ['numAdherent' => 10, 'numSeance' => 18, 'noteAppreciation' => 4],

            // Séance 19 (future) : 2 participants
            ['numAdherent' => 4, 'numSeance' => 19, 'noteAppreciation' => null],
            ['numAdherent' => 7, 'numSeance' => 19, 'noteAppreciation' => null],

            // ====== TRICOT (séances 21-23) ======

            // Séance 21 (passée) : 3 participants
            ['numAdherent' => 2, 'numSeance' => 21, 'noteAppreciation' => 5],
            ['numAdherent' => 10, 'numSeance' => 21, 'noteAppreciation' => 5],
            ['numAdherent' => 14, 'numSeance' => 21, 'noteAppreciation' => 4],

            // Séance 22 (future) : 2 participants
            ['numAdherent' => 2, 'numSeance' => 22, 'noteAppreciation' => null],
            ['numAdherent' => 14, 'numSeance' => 22, 'noteAppreciation' => null],

            // ====== YOGA (séances 24-25) ======

            // Séance 24 (passée) : 2 participants
            ['numAdherent' => 8, 'numSeance' => 24, 'noteAppreciation' => 5],
            ['numAdherent' => 13, 'numSeance' => 24, 'noteAppreciation' => 4],

            // Séance 25 (future) : 1 participant
            ['numAdherent' => 8, 'numSeance' => 25, 'noteAppreciation' => null],

            // ====== RANDONNÉE (séance 26) ======

            // Séance 26 (future) : 1 participant
            ['numAdherent' => 7, 'numSeance' => 26, 'noteAppreciation' => null],
        ];
    }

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
        $participants = $participantsModel->getBySeance($seanceId);
        return $participants;
    }
}
