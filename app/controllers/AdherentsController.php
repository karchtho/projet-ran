<?php
// Dans app/Controllers/AdherentsController.php

class AdherentsController {
    
    // Affichage de la liste des adhérents
    public function index() {
        $viewData = [
            'pageTitle' => 'Gestion des Adhérents - Loisirs&Co',
            'pageContext' => 'adherents',
            'bodyClass' => 'adherents-page',
            'currentPage' => 'adherents',
            'isAuthenticated' => Auth::isAuthenticated(),
            'adherents' => $this->getAdherentsData()
        ];

        $this->loadView('adherents/index', $viewData);
    }
    
    // Données factices des adhérents pour le développement
    private function getAdherentsData() {
        return [
            [
                'id' => 1,
                'nom' => 'Martin',
                'prenom' => 'Sophie',
                'age' => 28,
                'adresse' => '15 rue des Vosges, 68000 Colmar',
                'codePostal' => '68000',
                'ville' => 'Colmar',
                'dateNaissance' => '1996-03-15',
                'activites' => ['Escalade', 'Cirque'],
                'derniere_participation' => '2025-10-18'
            ],
            [
                'id' => 2,
                'nom' => 'Dubois',
                'prenom' => 'Jean',
                'age' => 35,
                'adresse' => '8 avenue de la République, 68200 Mulhouse',
                'codePostal' => '68200',
                'ville' => 'Mulhouse',
                'dateNaissance' => '1989-11-22',
                'activites' => ['Rock acrobatique'],
                'derniere_participation' => '2025-10-16'
            ],
            [
                'id' => 3,
                'nom' => 'Schneider',
                'prenom' => 'Marie',
                'age' => 42,
                'adresse' => '23 rue du Général de Gaulle, 67000 Strasbourg',
                'codePostal' => '67000',
                'ville' => 'Strasbourg',
                'dateNaissance' => '1982-07-08',
                'activites' => ['Tricot', 'Raquette'],
                'derniere_participation' => '2025-10-19'
            ],
            [
                'id' => 4,
                'nom' => 'Weber',
                'prenom' => 'Thomas',
                'age' => 31,
                'adresse' => '12 impasse des Tilleuls, 68100 Mulhouse',
                'codePostal' => '68100',
                'ville' => 'Mulhouse',
                'dateNaissance' => '1993-12-03',
                'activites' => ['Escalade', 'Rock acrobatique', 'Cirque'],
                'derniere_participation' => '2025-10-20'
            ]
        ];
    }
    
    // Méthode utilitaire pour charger les vues
    private function loadView($viewPath, $data = []) {
        extract($data);
        
        $viewFile = "../app/views/{$viewPath}.php";
        
        if (file_exists($viewFile)) {
            require_once "../app/views/layout/header.php";
            require_once $viewFile;
            require_once "../app/views/layout/footer.php";
        } else {
            echo "Erreur : Vue '{$viewPath}' introuvable";
        }
    }
}
