<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../core/Database.php';

class Adherents
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getAll()
    {
        $sql = "SELECT 
                *,
                TIMESTAMPDIFF(YEAR, dateNaissance, CURDATE()) AS age
            FROM Adherents 
            ORDER BY nom ASC";
        $stmt = $this->db->query($sql);
        return $this->db->fetchAll($stmt);
    }

    /**
     * Récurpère tout les adherents avec toutes leurs informations
     * et le nombre de séances quxquelles ils sont inscrits
     * @return void
     */
    public function getAllWithUpcomingSeanceCount()
    {
        $sql = "SELECT 
                a.*,
                TIMESTAMPDIFF(YEAR, a.dateNaissance, CURDATE()) AS age,
                COUNT(DISTINCT CASE WHEN s.dateDebut >= CURDATE() THEN p.numSeance ELSE NULL END) as seances
            FROM Adherents a
            LEFT JOIN Participe p ON a.numAdherent = p.numAdherent
            LEFT JOIN Seances s ON p.numSeance = s.numSeance
            GROUP BY a.numAdherent
            ORDER BY a.nom ASC";

        $stmt = $this->db->query($sql);
        return $this->db->fetchAll($stmt);
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM Adherents WHERE numAdherent = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $this->db->fetchOne($stmt);
    }

    public function create($data)
    {
        $data = $this->formatData($data);

        $sql = "INSERT INTO Adherents (nom, prenom, adresse, codePostal, ville, dateNaissance) 
                VALUES (:nom, :prenom, :adresse, :codePostal, :ville, :dateNaissance)";
        $stmt = $this->db->prepare($sql);

        $stmt->bindParam(':nom', $data['nom']);
        $stmt->bindParam(':prenom', $data['prenom']);
        $stmt->bindParam(':adresse', $data['adresse']);
        $stmt->bindParam(':codePostal', $data['codePostal']);
        $stmt->bindParam(':ville', $data['ville']);
        $stmt->bindParam(':dateNaissance', $data['dateNaissance']);

        $stmt->execute();
        return $this->db->lastInsertId();
    }

    public function update($id, $data)
    {
        $data = $this->formatData($data);

        $sql = "UPDATE Adherents SET
                    nom = :nom,
                    prenom = :prenom,
                    adresse = :adresse, 
                    codePostal = :codePostal, 
                    ville = :ville, 
                    dateNaissance = :dateNaissance 
                WHERE numAdherent = :id";
        $stmt = $this->db->prepare($sql);

        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':nom', $data['nom']);
        $stmt->bindParam(':prenom', $data['prenom']);
        $stmt->bindParam(':adresse', $data['adresse']);
        $stmt->bindParam(':codePostal', $data['codePostal']);
        $stmt->bindParam(':ville', $data['ville']);
        $stmt->bindParam(':dateNaissance', $data['dateNaissance']);

        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    public function delete($id)
    {
        $sql = "DELETE FROM Adherents WHERE numAdherent = :id";
        $stmt = $this->db->prepare($sql);

        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->rowCount() > 0; // Retourne true si au moins une ligne a été supprimée
    }

    private function formatData($data)
    {
        return [
            'nom' => strtoupper(trim($data['nom'])),
            'prenom' => ucfirst(strtolower(trim($data['prenom']))),
            'adresse' => ucfirst(strtolower(trim($data['adresse']))),
            'codePostal' => trim($data['codePostal']),
            'ville' => ucfirst(strtolower(trim($data['ville']))),
            'dateNaissance' => $data['dateNaissance'] // Pas besoin de formater une date
        ];
    }
}
