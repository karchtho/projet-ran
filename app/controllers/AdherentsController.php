<?php
require_once __DIR__ . '/../models/Adherents.php';


class AdherentsController extends BaseController
{

    // Affichage de la liste des adhérents
    public function index()
    {
        // Vérification de l'authentification
        $this->requireAuth('admin');

        $viewData = [
            'pageTitle' => 'Gestion des Adhérents - Loisirs&Co',
            'description' => "Gestion des adhérents - Loisirs&Co | Créez, modifiez et supprimez les profils. Recherchez facilement vos membres et consultez leur historique de participation aux activités.",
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
                'option' => 'Tout(e)s les adhérent(es)',
            ],
            'user' => Auth::getCurrentUser()
        ];

        $this->loadView('adherents/index', $viewData);
    }

    private function getAdherentsData()
    {

        $adherentModel = new Adherents();
        return $adherentModel->getAllWithUpcomingSeanceCount();
    }
}
