<?php
// ✅ Affichage des erreurs PHP
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

use App\Controllers\DashboardClientController;
use App\Controllers\ReservationController;
use App\Controllers\TrajetClientController;
use App\Controllers\HistoriqueController;

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/Controllers/DashboardClientController.php';
require_once __DIR__ . '/../app/Controllers/ReservationController.php';
require_once __DIR__ . '/../app/Controllers/TrajetClientController.php';
require_once __DIR__ . '/../app/Controllers/HistoriqueController.php';

// 🔐 Redirection si non connecté
if (!isset($_SESSION['user'])) {
    header('Location: index.php?page=login');
    exit;
}

// 🔐 Redirection si l'utilisateur n'est pas un client
if ($_SESSION['user']['role_id'] != 4) {
    echo "<div class='alert alert-danger'>Accès refusé. Réservé aux clients.</div>";
    exit;
}

// ✅ Routing
$page = $_GET['page'] ?? 'dashboard_client';
$action = $_REQUEST['action'] ?? null;

// 🧭 Inclure la sidebar
require_once __DIR__ . '/../app/Views/layout/sidebar.php';

// 💡 Zone de contenu (style Bootstrap ou custom)
echo '<div class="main-content" style="margin-left: 250px; padding: 20px;">';

try {
    switch ($page) {
        case 'dashboard_client':
            $controller = new DashboardClientController();
            $controller->index();
            break;

        case 'trajets_client':
            $controller = new TrajetClientController();
            $controller->index();
            break;



 case'historique': 
    $controller = new HistoriqueController();
    $controller->index();
    break;
 



        case 'reservation':
            $controller = new ReservationController();
            if ($action === 'reserve') {
                // ➕ Réservation avec retour JSON si ajax
                $controller->reserve();
            } else {
                $controller->showForm();
            }
            break;

        case 'logout':
            session_destroy();
            header('Location: index.php?page=login');
            exit;

        default:
            echo "<div class='alert alert-warning'>Page inconnue : <strong>$page</strong></div>";
            break;
    }
} catch (\Throwable $e) {
    echo "<div class='alert alert-danger'>Erreur serveur : " . $e->getMessage() . "</div>";
}

echo '</div>'; // ✅ Fin de .main-content
