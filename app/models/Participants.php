<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../core/Database.php';

class Participants
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    /**
     * Récupère tous les participations
     */
    public function getAll()
    {
        $sql = "SELECT * FROM Participe";
        $stmt = $this->db->query($sql);
        return $this->db->fetchAll($stmt);
    }

    /**
     * Récupère les participants d'une séance avec les infos des adhérents
     */
    public function getBySeance($seanceId)
    {
        $sql = "SELECT Adherents.numAdherent, noteAppreciation, nom, prenom 
                FROM Participe 
                    INNER JOIN Adherents 
                        ON Adherents.numAdherent = Participe.numAdherent
                WHERE numSeance = :id";

        $stmt = $this->db->prepare($sql);

        $stmt->bindParam(':id', $seanceId);
        $stmt->execute();

        return $this->db->fetchAll($stmt);
    }

    /**
     * Récupère tous les participations d'un adhérent
     */
    public function getByAdherent($adherentId)
    {
        $sql = "SELECT Participe.numSeance, noteAppreciation, dateDebut, heureDebut, nomActivite
                FROM Participe
                    INNER JOIN Seances 
                        ON Participe.numSeance = Seances.numSeance
                            INNER JOIN Activites 
                                ON Seances.numActivite = Activites.numActivite
                WHERE numAdherent = :id
                ORDER BY dateDebut DESC";

        $stmt = $this->db->prepare($sql);

        $stmt->bindParam(':adherentId', $adherentId);
        $stmt->execute();

        return $this->db->fetchAll($stmt);
    }

    /**
     * Récupère la participation d'un adhérent à une séance
     */
    public function getById($adherentId, $seanceId)
    {
        $sql = "SELECT * FROM Participe 
                WHERE numAdherent = :adherentId AND numSeance = :seanceId";

        $stmt = $this->db->prepare($sql);

        $stmt->bindParam(':adherentId', $adherentId);
        $stmt->bindParam(':seanceId', $seanceId);
        $stmt->execute();

        return $this->db->fetchOne($stmt);
    }

    /**
     * Ajoute un adhérent à une séance
     */
    public function create($data)
    {
        $data = $this->formatData($data);

        $sql = "INSERT INTO Participe (numAdherent, numSeance, noteAppreciation)
                VALUES (:numAdherent, :numSeance, :noteAppreciation)";
        $stmt = $this->db->prepare($sql);

        $stmt->bindParam(':numAdherent', $data['numAdherent']);
        $stmt->bindParam(':numSeance', $data['numSeance']);
        $stmt->bindParam(':noteAppreciation', $data['noteAppreciation']);

        $stmt->execute();
        return true; // Retourner true puisque pas de lastInsertId pour clé composée
    }

    /**
     * Modifie une participation (ex: mettre une note)
     */
    public function update($adherentId, $data)
    {
        $noteAppreciation = $data['noteAppreciation'] ?? null;

        $sql = "UPDATE Participe SET
                    noteAppreciation = :noteAppreciation
                WHERE numAdherent = :adherentId AND numSeance = :numSeance";
        $stmt = $this->db->prepare($sql);

        $stmt->bindParam(':adherentId', $adherentId);
        $stmt->bindParam(':numSeance', $data['numSeance']);
        $stmt->bindParam(':noteAppreciation', $noteAppreciation);

        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    public function delete($adherentId, $seanceId)
    {
        $sql = "DELETE FROM Participe
            WHERE numAdherent = :adherentId AND numSeance = :seanceId";

        $stmt = $this->db->prepare($sql);

        $stmt->bindParam(':adherentId', $adherentId);
        $stmt->bindParam(':seanceId', $seanceId);

        $stmt->execute();
        return $stmt->rowCount();
    }

    private function formatData($data)
    {
        return [
            'numAdherent' => $data['numAdherent'] ?? null,
            'numSeance' => $data['numSeance'] ?? null,
            'noteAppreciation' => $data['noteAppreciation'] ?? null
        ];
    }
}
