<?php
require_once 'controllers/UserController.php';
$controller = new UserController();

$action = $_GET['action'] ?? 'index';
if (method_exists($controller, $action)) {
    $controller->$action();
} else {
    echo "Action non trouvée.";
}
