<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Role {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function all(): array {
        $stmt = $this->pdo->query("SELECT * FROM roles ORDER BY libelle ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function create($libelle): bool {
    $stmt = $this->pdo->prepare("INSERT INTO roles (libelle) VALUES (:libelle)");
    return $stmt->execute(['libelle' => $libelle]);
}

public function delete($id): bool {
    $stmt = $this->pdo->prepare("DELETE FROM roles WHERE id = :id");
    return $stmt->execute(['id' => $id]);
}
public function find($id): ?array {
    $stmt = $this->pdo->prepare("SELECT * FROM roles WHERE id = :id");
    $stmt->execute(['id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

public function update($id, $libelle): bool {
    $stmt = $this->pdo->prepare("UPDATE roles SET libelle = :libelle WHERE id = :id");
    return $stmt->execute([
        'libelle' => $libelle,
        'id' => $id
    ]);
}

}
