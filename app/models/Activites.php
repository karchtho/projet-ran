<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../core/Database.php';

class Activites
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getAll()
    {
        $sql = "SELECT
                numActivite,
                nomActivite,
                coutUnitaire,
                prixUnitaire
                FROM Activites";
        $stmt = $this->db->query($sql);
        return $this->db->fetchAll($stmt);
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM Activites WHERE numActivite = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $this->db->fetchOne($stmt);
    }

    public function create($data)
    {
        $data = $this->formatData($data);

        $sql = "INSERT INTO Activites (nomActivite, coutUnitaire, prixUnitaire) 
                VALUES (:nomActivite, :coutUnitaire, :prixUnitaire)";
        $stmt = $this->db->prepare($sql);

        $stmt->bindParam(':nomActivite', $data['nomActivite']);
        $stmt->bindParam(':coutUnitaire', $data['coutUnitaire']);
        $stmt->bindParam(':prixUnitaire', $data['prixUnitaire']);

        $stmt->execute();
        return $this->db->lastInsertId();
    }

    public function update($id, $data)
    {
        $data = $this->formatData($data);

        $sql = "UPDATE Activites SET
                    nomActivite = :nomActivite,
                    coutUnitaire = :coutUnitaire,
                    prixUnitaire = :prixUnitaire
                WHERE numActivite = :id";
        $stmt = $this->db->prepare($sql);

        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':nomActivite', $data['nomActivite']);
        $stmt->bindParam(':coutUnitaire', $data['coutUnitaire']);
        $stmt->bindParam(':prixUnitaire', $data['prixUnitaire']);

        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    public function delete($id) {

        $sql = "DELETE FROM Activites WHERE numActivite = :id";
        $stmt = $this->db->prepare($sql);

        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    public function formatData($data)
    {
        return [
            'nomActivite' => strtolower(str_replace(' ', '-', trim($data['nomActivite']))),
            'coutUnitaire' => $data['coutUnitaire'],
            'prixUnitaire' => $data['prixUnitaire']
        ];
    }
}
