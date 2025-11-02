<?php
// En haut du fichier
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../core/Database.php';

class Adherents{
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAll() {
        $sql = "SELECT * FROM Adherents ORDER BY nom ASC";
        $stmt = $this->db->query($sql);
        return $this->db->fetchAll($stmt);
    }

    public function getById($id) {
        $sql = "SELECT * FROM Adherents WHERE numAdherent = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $this->db->fetchOne($stmt);
    }
}
