<?php
require_once __DIR__ . '/../../config/database.php';

class Participants
{
    private $pdo;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    /**
     * Récupère tous les participations
     */
    public function getAll()
    {
        $sql = "SELECT * FROM Participe";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère les adhérents participants d'une séance
     */
    public function getAdherentsBySeance($seanceId)
    {
        $sql = "SELECT Adherents.numAdherent, noteAppreciation, nom, prenom
                FROM Participe
                    INNER JOIN Adherents
                        ON Adherents.numAdherent = Participe.numAdherent
                WHERE numSeance = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $seanceId);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère tous les participations d'un adhérent
     */
    public function getSeancesByAdherent($adherentId)
    {
        $sql = "SELECT Participe.numSeance, noteAppreciation, dateDebut, heureDebut, nomActivite
                FROM Participe
                    INNER JOIN Seances
                        ON Participe.numSeance = Seances.numSeance
                            INNER JOIN Activites
                                ON Seances.numActivite = Activites.numActivite
                WHERE numAdherent = :id
                ORDER BY dateDebut DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':adherentId', $adherentId);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère une participation par ID adhérent (pour vérification d'existence)
     * Note: Participants a une clé composée, mais cette méthode vérifie juste l'existence d'un adhérent
     * @param int $adherentId
     */
    public function getById($adherentId)
    {
        $sql = "SELECT * FROM Participe
                WHERE numAdherent = :adherentId LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':adherentId', $adherentId);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère une participation spécifique (adhérent + séance)
     */
    public function getParticipation($adherentId, $seanceId)
    {
        $sql = "SELECT * FROM Participe
                WHERE numAdherent = :adherentId AND numSeance = :seanceId";

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindParam(':adherentId', $adherentId);
        $stmt->bindParam(':seanceId', $seanceId);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Ajoute un adhérent à une séance
     */
    public function create($data)
    {
        $data = $this->formatData($data);

        $sql = "INSERT INTO Participe (numAdherent, numSeance, noteAppreciation)
                VALUES (:numAdherent, :numSeance, :noteAppreciation)";
        $stmt = $this->pdo->prepare($sql);

        $stmt->bindParam(':numAdherent', $data['numAdherent']);
        $stmt->bindParam(':numSeance', $data['numSeance']);
        $stmt->bindParam(':noteAppreciation', $data['noteAppreciation']);

        $stmt->execute();
        return true; // Retourner true puisque pas de lastInsertId pour clé composée
    }

    /**
     * Met à jour une participation (note d'appréciation)
     * Nom un peu générique, essentiel par rapport a la conception de l'API controlleur
     */
    public function update($adherentId, $data)
    {
        $noteAppreciation = $data['noteAppreciation'] ?? null;

        $sql = "UPDATE Participe SET
                    noteAppreciation = :noteAppreciation
                WHERE numAdherent = :adherentId AND numSeance = :numSeance";
        $stmt = $this->pdo->prepare($sql);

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

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindParam(':adherentId', $adherentId);
        $stmt->bindParam(':seanceId', $seanceId);

        $stmt->execute();
        return $stmt->rowCount() > 0;
    }



/**
 * Récupère les notes récentes (30 derniers jours)
 * @return array
 */
public function getRecentRatings()
{
    $sql = "SELECT valeur_note as noteAppreciation,
    COALESCE(COUNT(p.noteAppreciation), 0) as nombre
        FROM (
            SELECT 1 as valeur_note UNION ALL
            SELECT 2 UNION ALL
            SELECT 3 UNION ALL
            SELECT 4 UNION ALL
            SELECT 5
                    ) as toutes_les_notes
        LEFT JOIN Participe p
            ON p.noteAppreciation = toutes_les_notes.valeur_note
        LEFT JOIN Seances s
            ON p.numSeance = s.numSeance
            AND s.dateDebut >= DATE_SUB(CURRENT_DATE(), INTERVAL 30 DAY)
            AND s.dateDebut <= CURRENT_DATE()
        GROUP BY valeur_note
        ORDER BY valeur_note DESC;";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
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
