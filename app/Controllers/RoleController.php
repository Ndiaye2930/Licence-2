<?php
namespace App\Controllers;

use App\Models\Role;

class RoleController {
    private $model;

    public function __construct() {
        $this->model = new Role();
    }

    public function index() {
        $roles = $this->model->all();
        require_once __DIR__ . '/../Views/roles/liste.php';
    }

    public function store() {
        $libelle = trim($_POST['libelle'] ?? '');
        if (!$libelle) {
            echo json_encode(['success' => false, 'message' => 'Libellé requis']);
            return;
        }

        $this->model->create($libelle);
        echo json_encode(['success' => true]);
    }

    public function delete() {
        $id = $_POST['id'] ?? null;
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'ID manquant']);
            return;
        }

        $this->model->delete($id);
        echo json_encode(['success' => true]);
    }

    public function edit() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'ID manquant']);
            return;
        }

        $role = $this->model->find($id);
        if (!$role) {
            echo json_encode(['success' => false, 'message' => 'Rôle introuvable']);
            return;
        }

        echo json_encode(['success' => true, 'role' => $role]);
    }

    public function update() {
        $id = $_POST['id'] ?? null;
        $libelle = trim($_POST['libelle'] ?? '');

        if (!$id || !$libelle) {
            echo json_encode(['success' => false, 'message' => 'ID ou libellé manquant']);
            return;
        }

        $this->model->update($id, $libelle);
        echo json_encode(['success' => true]);
    }
}
