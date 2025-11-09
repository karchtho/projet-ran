<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../core/Database.php';

class Users
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    /**
     * Trouver un utilisateur par son username
     */
    public function findByUsername($username)
    {
        $sql = "SELECT u.*, a.nom, a.prenom 
                FROM Users u
                LEFT JOIN Adherents a 
                    ON u.numAdherent = a.numAdherent
                WHERE u.username = :username
                LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        
        return $this->db->fetchOne($stmt);
    }

        /**
     * Créer un nouvel utilisateur
     */
    // public function create($data)
    // {
    //     $sql = "INSERT INTO Users (username, password, role, numAdherent) 
    //             VALUES (:username, :password, :role, :numAdherent)";
        
    //     $stmt = $this->db->prepare($sql);
    //     $stmt->bindParam(':username', $data['username']);
    //     $stmt->bindParam(':password', $data['password']);
    //     $stmt->bindParam(':role', $data['role'] ?? 'membre');
    //     $stmt->bindParam(':numAdherent', $data['numAdherent'] ?? null);
        
    //     $stmt->execute();
    //     return $this->db->lastInsertId();
    // }

    // /**
    //  * Supprimer un utilisateur
    //  */
    // public function delete($id)
    // {
    //     $sql = "DELETE FROM Users WHERE id = :id";
    //     $stmt = $this->db->prepare($sql);
    //     $stmt->bindParam(':id', $id);
    //     $stmt->execute();
        
    //     return $stmt->rowCount() > 0;
    // }
}