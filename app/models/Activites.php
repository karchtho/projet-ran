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


    /**
     * Récupère toutes les activités
     */
    public function getAll()
    {
        $sql = "SELECT
                numActivite,
                nomActivite,
                coutUnitaire,
                prixUnitaire,
                photo,
                icone
                FROM Activites";
        $stmt = $this->db->query($sql);
        return $this->db->fetchAll($stmt);
    }

    /** 
     * Récupère une activité par son ID
     * @param int $id
     */
    public function getById($id)
    {
        $sql = "SELECT * FROM Activites WHERE numActivite = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $this->db->fetchOne($stmt);
    }

    /**
     * Récupère un activité par son id et la prochaine séance, pour l'affichage (dans détails.php)
     * @param int $id
     */
    public function getActiviteWithNextSeance($id)
    {
        $sql = "SELECT a.*,
                        MIN(s.dateDebut) as prochaine_seance_date,
                        (SELECT heureDebut FROM Seances
                        WHERE numActivite = a.numActivite
                        AND dateDebut >= CURDATE()
                        ORDER BY dateDebut ASC LIMIT 1) as prochaine_seance_heure
        FROM Activites a
        LEFT JOIN Seances s ON a.numActivite = s.numActivite
            AND s.dateDebut >= CURDATE()
        WHERE a.numActivite = :id
        GROUP BY a.numActivite";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $this->db->fetchOne($stmt);
    }

    public function create($data)
    {
        $data = $this->formatData($data);

        $sql = "INSERT INTO Activites (nomActivite, coutUnitaire, prixUnitaire, photo, icone) 
                VALUES (:nomActivite, :coutUnitaire, :prixUnitaire, :photo, :icone)";
        $stmt = $this->db->prepare($sql);

        $stmt->bindParam(':nomActivite', $data['nomActivite']);
        $stmt->bindParam(':coutUnitaire', $data['coutUnitaire']);
        $stmt->bindParam(':prixUnitaire', $data['prixUnitaire']);
        $stmt->bindParam(':photo', $data['photo']);
        $stmt->bindParam(':icone', $data['icone']);

        $stmt->execute();
        return $this->db->lastInsertId();
    }

    public function update($id, $data)
    {
        $data = $this->formatData($data);

        $sql = "UPDATE Activites SET
                    nomActivite = :nomActivite,
                    coutUnitaire = :coutUnitaire,
                    prixUnitaire = :prixUnitaire,
                    photo = :photo,
                    icone = :icone
                WHERE numActivite = :id";
        $stmt = $this->db->prepare($sql);

        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':nomActivite', $data['nomActivite']);
        $stmt->bindParam(':coutUnitaire', $data['coutUnitaire']);
        $stmt->bindParam(':prixUnitaire', $data['prixUnitaire']);
        $stmt->bindParam(':photo', $data['photo']);
        $stmt->bindParam(':icone', $data['icone']);

        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    public function delete($id)
    {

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
            'prixUnitaire' => $data['prixUnitaire'],
            'photo' => $data['photo'],
            'icone' => $data['icone']
        ];
    }

    /**
     * Compte le nombre d'adhérents distincts ayant participé par activité (30 derniers jours)
     * @return array
     */
    public function getRecentActiveByAdherents()
    {
        $sql = "SELECT a.nomActivite,
                    COUNT(p.numAdherent) as nbAdherents
                FROM Activites a
                INNER JOIN Seances s
                    ON a.numActivite = s.numActivite
                LEFT JOIN Participe p
                    ON s.numSeance = p.numSeance
                WHERE s.dateDebut >= DATE_SUB(CURRENT_DATE(), INTERVAL 30 DAY)
                    AND s.dateDebut <= CURRENT_DATE()
                GROUP BY a.nomActivite
                ORDER BY a.nomActivite  LIMIT 5;";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $this->db->fetchAll($stmt);
    }
}