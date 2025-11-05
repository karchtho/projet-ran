<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../core/Database.php';

class Seances
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    /**
     * Récupère toutes les séances
     */
    public function getAll()
    {
        $sql = "SELECT * FROM Seances ORDER BY dateDebut DESC";
        $stmt = $this->db->query($sql);
        return $this->db->fetchAll($stmt);
    }

    public function getById($id)
    {

        $sql = "SELECT * FROM Seances WHERE numSeance = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        return $this->db->fetchOne($stmt);
    }

    // public function getByActivite($activiteId)
    // {
    //     $sql = "SELECT * FROM Seances WHERE numActivite = :activiteId ORDER BY dateDebut DESC";

    //     $stmt = $this->db->prepare($sql);
    //     $stmt->bindParam(':activiteId', $activiteId);
    //     $stmt->execute();

    //     return $this->db->fetchAll($stmt);
    // }

    /**
     * Récupère les séances futures d'une activité
     */
    public function getUpcomingByActivite($activiteId)
    {
        $sql = "SELECT 
            s.*,
            COUNT(p.numAdherent) as nbParticipants
        FROM Seances s
            LEFT JOIN Participe p 
                ON s.numSeance = p.numSeance
        WHERE s.numActivite = :activiteId 
        AND s.dateDebut >= CURDATE()
        GROUP BY s.numSeance
        ORDER BY s.dateDebut ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':activiteId', $activiteId);
        $stmt->execute();

        return $this->db->fetchAll($stmt);
    }

    /**
     * Récupère les séances passées d'une activité
     */
    public function getPastWithStatsByActivite($activiteId)
    {
        $sql =  "SELECT 
            s.*,
            COUNT(p.numAdherent) as nbParticipants,
            ROUND(AVG(CASE WHEN p.noteAppreciation IS NOT NULL 
                THEN p.noteAppreciation ELSE NULL END), 1) as moyenne_notes
        FROM Seances s
            LEFT JOIN Participe p 
                ON s.numSeance = p.numSeance
        WHERE s.numActivite = :activiteId 
        AND s.dateDebut < CURDATE()
        GROUP BY s.numSeance
        ORDER BY s.dateDebut DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':activiteId', $activiteId);
        $stmt->execute();

        return $this->db->fetchAll($stmt);
    }

    public function create($data)
    {
        $data = $this->formatData($data);

        $sql = "INSERT INTO Seances (numActivite, dateDebut, heureDebut)
                VALUES (:numActivite, :dateDebut, :heureDebut)";
        $stmt = $this->db->prepare($sql);

        $stmt->bindParam(':numActivite', $data['numActivite']);
        $stmt->bindParam(':dateDebut', $data['dateDebut']);
        $stmt->bindParam(':heureDebut', $data['heureDebut']);

        if (!$stmt->execute()) {
            throw new Exception('Erreur lors de l\'insertion de la séance');
        }

        return $this->db->lastInsertId();
    }

    /**
     * Fonction pour chnager les infos d'une séance, non utilisée pour l'insant
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data)
    {
        $data = $this->formatData($data);

        $sql = "UPDATE Seances SET
                    numActivite = :numActivite,
                    dateDebut = :dateDebut,
                    heureDebut = :heureDebut
                WHERE numSeance = :id";
        $stmt = $this->db->prepare($sql);

        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':numActivite', $data['numActivite']);
        $stmt->bindParam(':dateDebut', $data['dateDebut']);
        $stmt->bindParam(':heureDebut', $data['heureDebut']);

        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    public function delete($id)
    {
        $sql = "DELETE FROM Seances WHERE numSeance = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }
    private function formatData($data)
    {
        return [
            'numActivite' => $data['numActivite'] ?? null,
            'dateDebut' => $data['dateDebut'] ?? null,
            'heureDebut' => $data['heureDebut'] ?? null
        ];
    }
}
