<?php
namespace App\Controllers;

use App\Models\User;
use App\Models\Role;

class UserController {
    private $userModel;
    private $roleModel;

    public function __construct() {
        $this->userModel = new User();
        $this->roleModel = new Role();
    }

    public function index() {
        $users = $this->userModel->all();
        $roles = $this->roleModel->all();
        require_once __DIR__ . '/../Views/users/liste.php';
    }

    public function store() {
        $data = $_POST;
        $data['photo'] = null;

        // Gérer la photo
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $tmpName = $_FILES['photo']['tmp_name'];
            $filename = basename($_FILES['photo']['name']);
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array($ext, $allowed)) {
                $uploadDir = __DIR__ . '/../../public/uploads/photos/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                $newName = uniqid() . '.' . $ext;
                move_uploaded_file($tmpName, $uploadDir . $newName);
                $data['photo'] = 'uploads/photos/' . $newName;
            }
        }

        $success = $this->userModel->create($data);
        echo json_encode(['success' => $success]);
        exit;
    }

    public function update() {
        $id = $_POST['id'] ?? null;
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'ID manquant']);
            exit;
        }

        $user = $this->userModel->findById($id);
        if (!$user) {
            echo json_encode(['success' => false, 'message' => 'Utilisateur non trouvé']);
            exit;
        }

        $data = [
            'nom' => $_POST['nom'] ?? '',
            'prenom' => $_POST['prenom'] ?? '',
            'email' => $_POST['email'] ?? '',
            'role_id' => $_POST['role_id'] ?? '',
            'password' => $_POST['password'] ?? '',
            'photo' => $user['photo'] // valeur par défaut
        ];

        // Gérer nouvelle photo si existante
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $tmpName = $_FILES['photo']['tmp_name'];
            $filename = basename($_FILES['photo']['name']);
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array($ext, $allowed)) {
                $uploadDir = __DIR__ . '/../../public/uploads/photos/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                $newName = uniqid() . '.' . $ext;
                move_uploaded_file($tmpName, $uploadDir . $newName);
                $data['photo'] = 'uploads/photos/' . $newName;
            }
        }

        $success = $this->userModel->update($id, $data);
        echo json_encode(['success' => $success]);
        exit;
    }

    public function delete() {
        $id = $_POST['id'] ?? null;
        if ($id) {
            $success = $this->userModel->delete($id);
            echo json_encode(['success' => $success]);
        } else {
            echo json_encode(['success' => false, 'message' => 'ID manquant']);
        }
        exit;
    }
}
