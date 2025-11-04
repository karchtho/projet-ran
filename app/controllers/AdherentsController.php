<?php
require_once __DIR__ . '/../models/Adherents.php';


class AdherentsController extends BaseController
{

    // Affichage de la liste des adhérents
    public function index()
    {
        // Vérification de l'authentification
        if (!Auth::isAuthenticated()) {
            header('Location: /auth/login');
            exit;
        }

        // Récupérer les infos d l'utilisateur connecté
        $user = $this->getUser();

        // $user = $this->getUser();
        $viewData = [
            'pageTitle' => 'Gestion des Adhérents - Loisirs&Co',
            'pageContext' => 'adherents',
            'bodyId' => 'adherents-page',
            'currentPage' => 'adherents',
            'isAuthenticated' => Auth::isAuthenticated(),
            'adherents' => $this->getAdherentsData(),
            'h1' => 'Adhérents',

            // Données pour le select du pageheader (générique)
            'selectOptions' => $this->getAdherentsData(),
            'filtreActif' => null,

            // Search group, pour la barre de recherche d'en-tete
            'searchConfig' => [
                'action' => '/adherents',
                'type' => 'd\'adhérent(e)s',
                'data-type' => 'adherent',
                'add' => 'un(e) adhérent(e)',
                'id' => 'adherent',
                /* TODO: */
                'option' => 'Tout(e)s les adhérent(es)',
            ],
            'user' => $user
        ];

        $this->loadView('adherents/index', $viewData);
    }

    private function getAdherentsData()
    {

        $adherentModel = new Adherents();
        return $adherentModel->getAll();
        // return [
        //     [
        //         'id' => 1,
        //         'nom' => 'Martin',
        //         'prenom' => 'Sophie',
        //         'age' => 28,
        //         'adresse' => '15 rue des Vosges',
        //         'codePostal' => '68000',
        //         'ville' => 'Colmar',
        //         'dateNaissance' => '1996-03-15',
        //         'activites' => ['Escalade', 'Cirque'],
        //         'derniere_participation' => '2025-10-18',
        //         'seances' => "5"
        //     ],
        //     [
        //         'id' => 2,
        //         'nom' => 'Dubois',
        //         'prenom' => 'Jean',
        //         'age' => 35,
        //         'adresse' => '8 avenue de la République',
        //         'codePostal' => '68200',
        //         'ville' => 'Mulhouse',
        //         'dateNaissance' => '1989-11-22',
        //         'activites' => ['Rock acrobatique'],
        //         'derniere_participation' => '2025-10-16',
        //                         'seances' => "0"

        //     ],
        //     [
        //         'id' => 3,
        //         'nom' => 'Schneider',
        //         'prenom' => 'Marie',
        //         'age' => 42,
        //         'adresse' => '23 rue du Général de Gaulle',
        //         'codePostal' => '67000',
        //         'ville' => 'Strasbourg',
        //         'dateNaissance' => '1982-07-08',
        //         'activites' => ['Tricot', 'Raquette'],
        //         'derniere_participation' => '2025-10-19',
        //                         'seances' => "0"

        //     ],
        //     [
        //         'id' => 4,
        //         'nom' => 'Weber',
        //         'prenom' => 'Thomas',
        //         'age' => 31,
        //         'adresse' => '12 impasse des Tilleuls',
        //         'codePostal' => '68100',
        //         'ville' => 'Mulhouse',
        //         'dateNaissance' => '1993-12-03',
        //         'activites' => ['Escalade', 'Rock acrobatique', 'Cirque'],
        //         'derniere_participation' => '2025-10-20',
        //         'seances' => "0"
        //     ]
        // ];
    }
}
