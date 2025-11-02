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

            // Appeler la méthode create du modèle
            $newId = $model->create($data);

            // Retourner succès avec l'ID du nouvel enregistrement
            $this->sendJsonSuccess(
                [
                    'id' => $newId,
                    'message' => 'Enregistrement créé avec succès'
                ],
                'Création réussie'
            );
        } catch (Exception $e) {
            $this->sendJsonError('Erreur lors de la création : ' . $e->getMessage(), 500);
        }
    }
    /**
     * Traite la modification (UPDATE)
     */
    private function handleUpdate($model, $data)
    {
        try {
            // Vérifier que l'ID est fourni
            if (!isset($data['id']) && !isset($data['numAdherent'])) {
                $this->sendJsonError('ID manquant pour la modification', 400);
                return;
            }

            // Récupérer l'ID (peut être 'id' ou 'numAdherent' selon la ressource)
            $id = $data['id'] ?? $data['numAdherent'];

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
            // Vérifier que l'ID est fourni
            if (!isset($data['id']) && !isset($data['numAdherent'])) {
                $this->sendJsonError('ID manquant pour la suppression', 400);
                return;
            }

            // Récupérer l'ID
            $id = $data['id'] ?? $data['numAdherent'];

            // Appeler la méthode delete du modèle
            $success = $model->delete($id);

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
}
