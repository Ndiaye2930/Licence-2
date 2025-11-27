<?php
// controllers/UserController.php
require_once 'utils/database.php';
require_once 'models/User.php';
require_once 'utils/validator.php';

class UserController {
    private $userModel;
    public function __construct() {
        $this->userModel = new User();
    }

    public function index() {
        $users = $this->userModel->all();
        require 'views/users/index.php';
    }

    public function add() {
        $data = $_POST;
        $data['photo'] = null;
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
            $path = 'uploads/' . time() . '_' . $_FILES['photo']['name'];
            move_uploaded_file($_FILES['photo']['tmp_name'], $path);
            $data['photo'] = $path;
        }
        $errors = validateUser($data);
        if (empty($errors)) {
            $this->userModel->create($data);
        }
        header("Location: index.php");
    }

    public function edit() {
        $id = $_GET['id'];
        $data = $_POST;
        $user = $this->userModel->find($id);
        $data['photo'] = $user['photo'];
        $errors = validateUser($data);
        if (empty($errors)) {
            $this->userModel->update($id, $data);
        }
        header("Location: index.php");
    }

    public function delete() {
        $id = $_GET['id'];
        $this->userModel->delete($id);
        header("Location: index.php");
    }
}
