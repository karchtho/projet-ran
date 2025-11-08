<?php

class ApiController
{
    /**
     * Traite les requêtes API (POST/PUT/DELETE)
     * Reçoit les segments du routeur et execute l'action correspondante
     *
     * @param array $segments Segments de l'URI
     */
    public function handleRequest($segments = [])
    {
        try {
            // Vérification de l'authentification AVANT toute opération
            if (!Auth::isAuthenticated()) {
                $this->sendJsonError('Authentification requise', 401);
                return;
            }

            // Vérifier qu'on a au minimum 2 segments: ressource + action
            if (count($segments) < 2) {
                $this->sendJsonError('Route API invalide', 400);
                return;
            }

            // Récupérer la ressource et l'action
            $resource = $segments[0];  // 'adherents'
            $action = $segments[1];    // 'create', 'update', 'delete'

            // Récupérer les données JSON du body
            $jsonInput = file_get_contents('php://input');
            $data = json_decode($jsonInput, true);

            // Vérifier le JSON est valide
            if ($jsonInput && json_last_error() !== JSON_ERROR_NONE) {
                $this->sendJsonError('JSON invalide', 400);
                return;
            }

            // Convertir le nom de la ressource (pluriel) en nom de classe (singulier)
            // 'adherents' -> 'Adherents', 'activites' -> 'Activites', etc.
            $modelClassName = ucfirst($resource);

            // Vérifier que le modèle existe
            if (!class_exists($modelClassName)) {
                $this->sendJsonError("Modèle '{$modelClassName}' introuvable", 404);
                return;
            }
            // Instancier le modèle
            $model = new $modelClassName();

            // Exécuter l'action appropriée
            switch ($action) {
                case 'create':
                    $this->handleCreate($model, $data);
                    break;

                case 'update':
                    $this->handleUpdate($model, $data);
                    break;

                case 'delete':
                    $this->handleDelete($model, $data);
                    break;
                case 'list':
                    $this->handleList($model);
                    break;
                default:
                    $this->sendJsonError("Action '{$action}' non reconnue", 400);
                    break;
            }
        } catch (Exception $e) {
            // Capturer toute erreur et la retourner en JSON
            $this->sendJsonError($e->getMessage(), 500);
        }
    }

    /**
     * Traite la création (CREATE)
     */
    private function handleCreate($model, $data)
    {
        try {
            // Vérifier que les données sont fournis
            if (!$data) {
                $this->sendJsonError('Données manquantes', 400);
                return;
            }

            // Validation des données
            $validationError = $this->validateData($data, get_class($model));
            if ($validationError) {
                $this->sendJsonError($validationError, 400);
                return;
            }

            // Appeler la méthode create du modèle
            $newId = $model->create($data);


            // Message personnalisé selon le type
            $modelClass = get_class($model);
            $messages = [
                'Participants' => 'Adhérent(e) ajouté(e) à la séance avec succès',
                'Adherents' => 'Adhérent(e) créé(e) avec succès',
                'Activites' => 'Activité créée avec succès',
                'Seances' => 'Séance créée avec succès',
            ];

            $message = $messages[$modelClass] ?? 'Enregistrement créé avec succès';

            // Retourner succès avec l'ID du nouvel enregistrement
            $this->sendJsonSuccess(
                ['id' => $newId, 'message' => $message], $message
            );
            
        } catch (Exception $e) {
            if (strpos($e->getMessage(), 1062 !== false)) {
                if (get_class($model) === 'Participants') {
                    $this->sendJsonError('Cet adhérent est déjà inscrit à cette séance', 500);
                } else {
                    $this->sendJsonError('Cette donnée existe déjà', 409);
                }
            } else {
                $this->sendJsonError('Erreur lors de la création : ' . $e->getMessage(), 500);
            }
        }
    }
    /**
     * Traite la modification (UPDATE)
     */
    private function handleUpdate($model, $data)
    {
        try {
            $modelName = get_class($model);

            // Déterminer le nom de l'ID selon le modèle
            $idField = $this->getIdField($modelName);

            // Vérifier que l'ID est fourni
            if (!isset($data[$idField])) {
                $this->sendJsonError("ID ($idField) manquant pour la modification", 400);
                return;
            }

            // Validation des données
            $validationError = $this->validateData($data, $modelName);
            if ($validationError) {
                $this->sendJsonError($validationError, 400);
                return;
            }

            $id = $data[$idField];


            // Vérifier que l'enregistrement existe
            if (!$model->getById($id)) {
                $this->sendJsonError('Cet enregistrement n\'existe pas ou a été supprimé', 404);
                return;
            }

            // Appeler la méthode update du modèle
            $success = $model->update($id, $data);

            if ($success) {
                $this->sendJsonSuccess(
                    ['id' => $id],
                    'Modification réussie'
                );
            } else {
                $this->sendJsonError('Erreur lors de la modification', 500);
            }
        } catch (Exception $e) {
            $this->sendJsonError('Erreur lors de la modification : ' . $e->getMessage(), 500);
        }
    }

    /**
     * Traite la suppression (DELETE)
     */
    private function handleDelete($model, $data)
    {
        try {
            $modelName = get_class($model);

            // Déterminer le nom de l'ID selon le modèle
            $idField = $this->getIdField($modelName);

            // Vérifier que l'ID est fourni
            if (!isset($data[$idField])) {
                $this->sendJsonError("ID ($idField) manquant pour la suppression", 400);
                return;
            }

            $id = $data[$idField];

            // Cas spécial pour Participants (clé composée)
            if ($modelName === 'Participants') {
                if (!isset($data['numSeance'])) {
                    $this->sendJsonError('numSeance manquant pour la suppression d\'un participant', 400);
                    return;
                }
                $success = $model->delete($id, $data['numSeance']);
            } else {
                $success = $model->delete($id);
            }

            if ($success) {
                $this->sendJsonSuccess(
                    ['id' => $id],
                    'Suppression réussie'
                );
            } else {
                $this->sendJsonError('Erreur lors de la suppression', 500);
            }
        } catch (Exception $e) {
            $this->sendJsonError('Erreur lors de la suppression : ' . $e->getMessage(), 500);
        }
    }

    private function handleList($model)
    {
        try {
            $data = $model->getAll();

            $this->sendJsonSuccess($data, 'Liste récupérée');
        } catch (Exception $e) {
            $this->sendJsonError('Erreur : ' . $e->getMessage(), 500);
        }
    }

    private function validateData($data, $modelClassName)
    {
        // Valideation selon le type de ressource
        switch ($modelClassName) {
            case 'Adherents':
                return $this->validateAdherent($data);
            case 'Activites':
                return $this->validateActivite($data);
            case 'Seances':
                return $this->validateSeance($data);
            case 'Participants':
                return $this->validateParticipe($data);
            default:
                return null;
        }
    }

    /**
     * Validation spécifique adhérents
     * 
     */
    private function validateAdherent($data)
    {

        $requiredFields = ['nom', 'prenom', 'adresse', 'codePostal', 'ville', 'dateNaissance'];

        foreach ($requiredFields as $field) {
            if (empty($data[$field])) {
                return "Le champ '$field' est obligatoire";
            }
        }

        // Validation du code postal (5 chiffres)
        if (!preg_match('/^\d{5}$/', $data['codePostal'])) {
            return "Le code postal doit contenir exactement 5 chiffres";
        }

        // Validation date de naissance (format YYYY-MM-DD)
        if (!$this->isValidDate($data['dateNaissance'])) {
            return "La date de naissance n'est pas valide";
        }
        return null;
    }

    private function validateActivite($data)
    {
        if (empty($data['nomActivite'])) {
            return "Le nom de l'activité est obligatoire";
        }

        if (!isset($data['coutUnitaire']) || !isset($data['prixUnitaire'])) {
            return "Les coûts et prix unitaires sont obligatoires.";
        }

        // Validation des nombres
        $cout = floatval($data['coutUnitaire']);
        $prix = floatval($data['prixUnitaire']);

        if ($cout < 0 || $prix < 0) {
            return "Le prix et le coût doivent être positifs";
        }

        if ($prix < $cout) {
            return "Le prix unitaire doit être supérieur au coût unitaire";
        }

        // Validations optionnelles pour photo (URL valide)
        if (!empty($data['photo']) && !filter_var($data['photo'], FILTER_VALIDATE_URL)) {
            return "L'URL de la photo n'est pas valide";
        }

        // Validation optionnelle pour icone (format Font Awesome)
        if (!empty($data['icone']) && !preg_match('/^fa(-(solid|regular|brands|light|thin|duotone))?\s+fa-[\w-]+$/', $data['icone'])) {
            return "L'icone doit être au format Font Awesome (ex: fa-solid fa-mountain-sun)";
        }
        return null;
    }

    private function validateSeance($data)
    {
        if (empty($data['numActivite'])) {
            return "L'activité est obligatoire";
        }

        if (empty($data['dateDebut'])) {
            return "La date de début est obligatoire";
        }

        if (!$this->isValidDate($data['dateDebut'])) {
            return "La date de début n'est pas valide";
        }

        return null;
    }

    private function validateParticipe($data)
    {
        // Pour création : numAdherent et numSeance obligatoires
        if (!isset($data['numAdherent'])) {
            return "L'adhérent est obligatoire";
        }

        if (!isset($data['numSeance'])) {
            return "La séance est obligatoire";
        }

        // Pour modification : noteAppreciation doit être NULL ou entre 1-5
        if (isset($data['noteAppreciation'])) {
            $note = $data['noteAppreciation'];
            if ($note !== null && ($note < 1 || $note > 5)) {
                return "La note doit être entre 1 et 5, ou vide";
            }
        }

        return null;
    }

    /**
     * Vérifie si une date est valide (format YYYY-MM-DD)
     */
    private function isValidDate($dateString)
    {
        if (empty($dateString)) {
            return false;
        }

        $date = DateTime::createFromFormat('Y-m-d', $dateString);
        return $date && $date->format('Y-m-d') === $dateString;
    }

    /**
     * Envoie une réponse JSON de succès
     */
    private function sendJsonSuccess($data = [], $message = 'Succès')
    {
        header('Content-Type: application/json');
        http_response_code(200);

        echo json_encode([
            'success' => true,
            'message' => $message,
            'data' => $data
        ]);
        exit;
    }

    /**
     * Envoie une réponse JSON d'erreur
     */
    private function sendJsonError($error = 'Erreur inconnue', $statusCode = 500)
    {
        header('Content-Type: application/json');
        http_response_code($statusCode);

        echo json_encode([
            'success' => false,
            'error' => $error
        ]);
        exit;
    }

    /**
     * Détermine le nom du champ ID selon le modèle
     *
     * @param string $modelClassName Le nom de la classe du modèle (ex: 'Adherents')
     * @return string Le nom du champ ID (ex: 'numAdherent')
     */
    private function getIdField($modelClassName)
    {
        $idFields = [
            'Adherents' => 'numAdherent',
            'Activites' => 'numActivite',
            'Seances' => 'numSeance',
            'Participants' => 'numAdherent'  // Participants a une clé composée, mais on récupère d'abord numAdherent
        ];

        return $idFields[$modelClassName] ?? 'id';
    }
}
