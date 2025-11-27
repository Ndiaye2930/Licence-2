<?php
// models/User.php
require_once 'utils/database.php';
require_once 'utils/validator.php';
class User {
    private $db;
    public function __construct() {
        $this->db = new PDO("mysql:host=localhost;dbname=crud_modal_mvc", "root", "");
    }

    public function all() {
        return $this->db->query("SELECT * FROM users")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO users (nom, prenom, email, age, telephone, genre, photo) VALUES (?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$data['nom'], $data['prenom'], $data['email'], $data['age'], $data['telephone'], $data['genre'], $data['photo']]);
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE users SET nom=?, prenom=?, email=?, age=?, telephone=?, genre=?, photo=? WHERE id=?");
        return $stmt->execute([$data['nom'], $data['prenom'], $data['email'], $data['age'], $data['telephone'], $data['genre'], $data['photo'], $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
