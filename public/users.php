<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role_id'] != 1) {
    http_response_code(403);
    echo "Accès interdit";
    exit;
}

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/Models/User.php';

use App\Models\User;

$userModel = new User();
$users = $userModel->all();

require_once __DIR__ . '/../app/Views/users/liste.php';
?>