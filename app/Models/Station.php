<?php
namespace App\Models;

 use PDO;

class Station extends BaseModel {
    protected $table = 'stations';

    public function paginate($offset, $limit) {
        $stmt = $this->pdo->prepare("SELECT * FROM $this->table ORDER BY id DESC LIMIT :limit OFFSET :offset");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countAll() {
        return $this->pdo->query("SELECT COUNT(*) FROM $this->table")->fetchColumn();
    }

    public function create($data) {
        $stmt = $this->pdo->prepare("INSERT INTO $this->table (numero, nom, adresse) VALUES (:numero, :nom, :adresse)");
        return $stmt->execute($data);
    }

    public function find($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM $this->table WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function update($id, $data) {
        $stmt = $this->pdo->prepare("UPDATE $this->table SET numero = :numero, nom = :nom, adresse = :adresse WHERE id = :id");
        $data['id'] = $id;
        return $stmt->execute($data);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM $this->table WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
