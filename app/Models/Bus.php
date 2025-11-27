<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Bus {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection(); // ✅ Connexion centralisée
    }

    public function paginate($offset, $limit) {
        $sql = "SELECT * FROM bus ORDER BY id DESC LIMIT :limit OFFSET :offset";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAll() {
        $sql = "SELECT COUNT(*) FROM bus";
        return (int)$this->pdo->query($sql)->fetchColumn();
    }

    public function create($data) {
        $sql = "INSERT INTO bus (immatriculation, type, kilometrage, nombre_places, etat)
                VALUES (:immatriculation, :type, :kilometrage, :nombre_places, :etat)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($data);
    }

    public function find($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM bus WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $data) {
        $sql = "UPDATE bus SET immatriculation = :immatriculation, type = :type,
                kilometrage = :kilometrage, nombre_places = :nombre_places, etat = :etat WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $data['id'] = $id;
        $stmt->execute($data);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM bus WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}
