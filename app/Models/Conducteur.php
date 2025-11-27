<?php
namespace App\Models;
use App\Core\Database;
use PDO;

class Conducteur {
    private $pdo;

    public function __construct() {
        $dsn = "pgsql:host=localhost;port=5432;dbname=gestion-bus;";
        $username = "postgres";
        $password = "passer";
        $this->pdo = new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
    }

    public function paginate($offset, $limit) {
        $sql = "SELECT * FROM conducteurs ORDER BY id DESC LIMIT :limit OFFSET :offset";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAll() {
        $sql = "SELECT COUNT(*) FROM conducteurs";
        return (int)$this->pdo->query($sql)->fetchColumn();
    }

    public function create($data) {
        // Génération automatique du matricule (ex: CND-0012)
        $stmt = $this->pdo->query("SELECT nextval('conducteurs_id_seq')");
        $nextId = $stmt->fetchColumn();
        $matricule = 'CND-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

        $sql = "INSERT INTO conducteurs (matricule, nom, prenom, telephone, type_permis)
                VALUES (:matricule, :nom, :prenom, :telephone, :type_permis)";
        $stmt = $this->pdo->prepare($sql);
        $data['matricule'] = $matricule;
        $stmt->execute($data);
    }

    public function find($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM conducteurs WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $data) {
        $data['id'] = $id;
        $sql = "UPDATE conducteurs SET nom = :nom, prenom = :prenom,
                telephone = :telephone, type_permis = :type_permis WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($data);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM conducteurs WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}
