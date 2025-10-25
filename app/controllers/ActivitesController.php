<?php
// Dans app/Controllers/ActivitesController.php - version enrichie

class ActivitesController extends BaseController
{

    // Vue d'ensemble de toutes les activités
    public function index()
    {
        // Récupérer les infos pour le select
        $allActivites = $this->getActivitesData();

        // Vérifier si une activité a été sélectionnée dans le select
        $activiteId = $_GET['activite_id'] ?? null;

        // Si une activité est sélectionnée, rediriger vers la page détails
        if ($activiteId) {
            header('Location: /activites/show/' . $activiteId);
            exit;
        }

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
                'add' => 'une activité',
                'id' => 'activite',
                'option' => 'Toutes les activités',
                'placeholder' => 'Sélectionner une activité'
            ]
        ];

        $this->loadView('activites/index', $viewData);
    }

    // Vue détaillée d'une activité spécifique avec ses séances
    public function show($activiteId)
    {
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

        // Récupération des séances liées à cette activité
        $seances = $this->getSeancesByActivite($activiteId);

        $viewData = [
            'pageTitle' => $activite['nom'] . ' - Détails de l\'activité',
            'pageContext' => 'activites',
            'bodyId' => 'activite-details-page',
            'currentPage' => 'activites',
            'h1' => $activite['nom'],
            'isAuthenticated' => Auth::isAuthenticated(),
            'activite' => $activite,
            'seancesAVenir' => array_filter($seances, function ($seance) {
                return strtotime($seance['date']) >= strtotime('today');
            }),
            'seancesPassees' => array_filter($seances, function ($seance) {
                return strtotime($seance['date']) < strtotime('today');
            }),

            // Données pour le select du pageheader (générique)
            'selectOptions' => $allActivites,
            'filtreActif' => $activiteId,

            'searchConfig' => [
                'action' => '/activites/show/' . $activiteId,
                'type' => 'd\'activité',
                'add' => 'une séance',
                'id' => 'activite',
                'option' => 'Toutes les activités',
                'placeholder' => 'Changer d\'activité'
            ]
        ];

        $this->loadView('activites/details', $viewData);
    }

    // Mapping des icônes par nom d'activité
    private function getIconeForActivite($nomActivite)
    {
        $icones = [
            'Escalade' => '<img src="./assets/img/icons/escalade_thick.svg" alt="">',
            'Raquette' => '<i class="fa-solid fa-table-tennis-paddle-ball"></i>',
            'Cirque' => '<i class="fa-solid fa-masks-theater"></i>',
            'Rock acrobatique' => '<i class="fa-solid fa-music"></i>',
            'Tricot' => '<i class="fa-solid fa-scissors"></i>',
            'Yoga' => '<i class="fa-solid fa-spa"></i>',
            'Poterie' => '<i class="fa-solid fa-jar"></i>',
            'Randonnée' => '<i class="fa-solid fa-person-hiking"></i>'
        ];

        return $icones[$nomActivite] ?? 'fa-solid fa-circle-question'; // Icône par défaut si non trouvée
    }

    // Données factices des activités pour le développement
    private function getActivitesData()
    {
        return [
            [
                'id' => 1,
                'nom' => 'Escalade',
                'icone' => $this->getIconeForActivite('Escalade'),
                'coutUnitaire' => 8.50,
                'prixUnitaire' => 20.00,
                'description' => 'Escalade en salle et en extérieur pour tous niveaux',
                'nombreSeances' => 24,
                'participants' => 45,
                'prochaine_seance' => '2025-10-30 14:00'
            ],
            [
                'id' => 2,
                'nom' => 'Raquette',
                'icone' => $this->getIconeForActivite('Raquette'),
                'coutUnitaire' => 5.00,
                'prixUnitaire' => 15.00,
                'description' => 'Randonnées en raquettes dans les Vosges',
                'nombreSeances' => 12,
                'participants' => 28,
                'prochaine_seance' => '2025-10-23 09:00'
            ],
            [
                'id' => 3,
                'nom' => 'Cirque',
                'icone' => $this->getIconeForActivite('Cirque'),
                'coutUnitaire' => 12.00,
                'prixUnitaire' => 25.00,
                'description' => 'Initiation aux arts du cirque : jonglage, acrobaties',
                'nombreSeances' => 18,
                'participants' => 35,
                'prochaine_seance' => '2025-10-22 10:00'
            ],
            [
                'id' => 4,
                'nom' => 'Rock acro',
                'icone' => $this->getIconeForActivite('Rock acrobatique'),
                'coutUnitaire' => 10.00,
                'prixUnitaire' => 22.00,
                'description' => 'Danse rock avec figures acrobatiques',
                'nombreSeances' => 16,
                'participants' => 20,
                'prochaine_seance' => '2025-10-21 16:30'
            ],
            [
                'id' => 5,
                'nom' => 'Tricot',
                'icone' => $this->getIconeForActivite('Tricot'),
                'coutUnitaire' => 3.00,
                'prixUnitaire' => 8.00,
                'description' => 'Ateliers de tricot créatif et traditionnel',
                'nombreSeances' => 30,
                'participants' => 18,
                'prochaine_seance' => '2025-10-22 14:30'
            ]
        ];
    }

    // Récupération d'une activité spécifique par son ID
    private function getActiviteById($id)
    {
        $activites = $this->getActivitesData();

        foreach ($activites as $activite) {
            if ($activite['id'] == $id) {
                return $activite;
            }
        }

        return null; // Activité non trouvée
    }

    // Récupération des séances d'une activité spécifique
    private function getSeancesByActivite($activiteId)
    {
        // Données factices des séances organisées par activité
        $toutesSeances = [
            1 => [ // Escalade
                [
                    'id' => 1,
                    'date' => '2025-10-30',
                    'heureDebut' => '14:00',
                    'participants' => 8,
                    'statut' => 'confirmee',
                    'note' => 0,
                    'liste participants' => [

                    ]
                ],
                [
                    'id' => 7,
                    'date' => '2025-10-29',
                    'heureDebut' => '14:00',
                    'participants' => 8,
                    'statut' => 'confirmee',
                    'note' => 0,
                    'liste participants' => [
                        
                    ]
                ],
                [
                    'id' => 6,
                    'date' => '2025-10-18',
                    'heureDebut' => '14:00',
                    'participants' => 10,
                    'statut' => 'terminee',
                    'note' => 0,
                    'liste participants' => [
                        
                    ]

                ]
            ],
            2 => [ // Raquette
                [
                    'id' => 5,
                    'date' => '2025-10-23',
                    'heureDebut' => '09:00',
                    'participants' => 10,
                    'statut' => 'confirmee',
                    'note' => 0,
                    'liste participants' => [
                        
                    ]

                ]
            ],
            3 => [ // Cirque
                [
                    'id' => 3,
                    'date' => '2025-10-22',
                    'heureDebut' => '10:00',
                    'participants' => 15,
                    'note' => 0,
                    'liste participants' => [
                        
                    ]

                ]
            ],
            4 => [ // Rock acrobatique
                [
                    'id' => 2,
                    'date' => '2025-10-21',
                    'heureDebut' => '16:30',
                    'participants' => 12,
                    'note' => 0,
                    'liste participants' => [
                        
                    ]
                ]
            ],
            5 => [ // Tricot
                [
                    'id' => 4,
                    'date' => '2025-10-22',
                    'heureDebut' => '14:30',
                    'participants' => 6,
                    'note' => 0,
                    'liste participants' => [
                        
                    ]
                ]
            ]
        ];

        return $toutesSeances[$activiteId] ?? [];
    }

    private function getParticipantsBySeance($seanceId) {
        
    }
}
