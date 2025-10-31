<?php
// Dans app/Controllers/ActivitesController.php - version enrichie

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
                'placeholder' => 'Sélectionner une activité'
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

        // Récupération des séances liées à cette activité
        $seances = $this->getSeancesByActivite($activiteId);

        // Ajouter les participants à chaquez séances
        foreach ($seances as &$seance) { /* &$seance permet de modifier le tableau original*/
            $seance['listeParticipants'] = $this->getParticipantsBySeance($seance['id']);
        }


        $viewData = [
            'pageTitle' => $activite['nom_display'] . ' - Détails de l\'activité',
            'pageContext' => 'activites',
            'bodyId' => 'activite-details-page',
            'currentPage' => 'activites',
            'h1' => $activite['nom_display'],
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
                'data-type' => 'seance',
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

    // Mapping des icônes par nom d'activité
    private function getIconeForActivite($nomActivite)
    {
        $icones = [
            'Escalade' => '<i class="fa-solid fa-mountain-sun"></i>',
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
        $activites = [
            [
                'id' => 1,
                'nom' => 'escalade',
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
                'nom' => 'raquette',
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
                'nom' => 'cirque',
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
                'nom' => 'rock_acro',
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
                'nom' => 'tricot',
                'icone' => $this->getIconeForActivite('Tricot'),
                'coutUnitaire' => 3.00,
                'prixUnitaire' => 8.00,
                'description' => 'Ateliers de tricot créatif et traditionnel',
                'nombreSeances' => 30,
                'participants' => 18,
                'prochaine_seance' => '2025-10-22 14:30'
            ]
        ];

        // Enrichir chaque activité avec les noms formatés
        foreach ($activites as &$activite) {
            $activite['nom_display'] = $this->formatActiviteNameForDisplay($activite['nom']);
            $activite['nom_css'] = $this->formatActiviteNameForCSS($activite['nom']);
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
    private function formatActiviteNameForDisplay($activiteName) {
        // Remplace les underscores par des espaces
        $formatted = str_replace('_', ' ', $activiteName);
        // Met la première lettre en majuscule
        return ucfirst($formatted);
    }

    /**
     * Formate le nom de l'activité pour utilisation en classe CSS
     *
     * Exemples :
     * - "escalade" → "escalade"
     * - "rock_acro" → "rock-acro"
     *
     * @param string $activiteName Nom de l'activité en base (ex: "rock_acro")
     * @return string Nom formaté pour CSS (ex: "rock-acro")
     */
    private function formatActiviteNameForCSS($activiteName) {
        // Remplace les underscores par des tirets pour usage en classe CSS
        return str_replace('_', '-', strtolower($activiteName));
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
                    'id' => 4,
                    'date' => '2025-12-30',
                    'heureDebut' => '14:00',
                    'participants' => 8,
                    'statut' => 'confirmee',
                    'note' => 0,
                    'listeParticipants' => []
                ],
                [
                    'id' => 5,
                    'date' => '2025-12-29',
                    'heureDebut' => '14:00',
                    'participants' => 8,
                    'statut' => 'confirmee',
                    'note' => 0,
                    'listeParticipants' => []
                ],
                [
                    'id' => 1,
                    'date' => '2025-10-18',
                    'heureDebut' => '14:00',
                    'participants' => 10,
                    'statut' => 'terminee',
                    'note' => 0,
                    'listeParticipants' => []

                ]
            ],
            2 => [ // Raquette
                [
                    'id' => 10,
                    'date' => '2025-10-23',
                    'heureDebut' => '09:00',
                    'participants' => 10,
                    'statut' => 'confirmee',
                    'note' => 0,
                    'listeParticipants' => []

                ]
            ],
            3 => [ // Cirque
                [
                    'id' => 3,
                    'date' => '2025-10-22',
                    'heureDebut' => '10:00',
                    'participants' => 15,
                    'note' => 0,
                    'listeParticipants' => []

                ]
            ],
            4 => [ // Rock acrobatique
                [
                    'id' => 2,
                    'date' => '2025-10-21',
                    'heureDebut' => '16:30',
                    'participants' => 12,
                    'note' => 0,
                    'listeParticipants' => []
                ]
            ],
            5 => [ // Tricot
                [
                    'id' => 4,
                    'date' => '2025-10-22',
                    'heureDebut' => '14:30',
                    'participants' => 6,
                    'note' => 0,
                    'listeParticipants' => []
                ]
            ]
        ];

        return $toutesSeances[$activiteId] ?? [];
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
        $adherents = $this->getAdherentsData();
        $participations = $this->getParticipationsData();

        $participants = [];
        // Filtrer les partcicipants de ctte séance
        foreach ($participations as $participation) {
            if ($participation['numSeance'] == $seanceId) {
                //Récupérer les infos de l'adhérent
                $adherent = null;
                foreach ($adherents as $ad) {
                    if ($ad['id'] == $participation['numAdherent']) {
                        $adherent = $ad;
                        break;
                    }
                }
                if ($adherent) {
                    $participants[] = [
                        'numAdherent' => $adherent['id'],
                        'nom' => $adherent['nom'],
                        'prenom' => $adherent['prenom'],
                        'noteAppreciation' => $participation['noteAppreciation']
                    ];
                }
            }
        }
        return $participants;
    }
}
// TODO: private function addParticipantToSeance()