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
        return $adherentModel->getAllWithUpcomingSeanceCount();
    }
}
