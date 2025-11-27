<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Ligne {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function paginate($offset, $limit) {
        $stmt = $this->pdo->prepare("SELECT * FROM lignes ORDER BY id DESC LIMIT :limit OFFSET :offset");
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAll() {
        return (int)$this->pdo->query("SELECT COUNT(*) FROM lignes")->fetchColumn();
    }

    public function create($data) {
        $stmt = $this->pdo->prepare("INSERT INTO lignes (numero, kilometrage, tarif) VALUES (:numero, :kilometrage, :tarif)");
        $stmt->execute($data);
    }

    public function find($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM lignes WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $data) {
        $data['id'] = $id;
        $stmt = $this->pdo->prepare("UPDATE lignes SET numero = :numero, kilometrage = :kilometrage, tarif = :tarif WHERE id = :id");
        $stmt->execute($data);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM lignes WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}
