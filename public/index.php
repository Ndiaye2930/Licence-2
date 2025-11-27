<?php
session_start();

use App\Models\User;
use App\Models\Role;
use App\Controllers\BusController;
use App\Controllers\ConducteurController;
use App\Controllers\LigneController;
use App\Controllers\StationController;
use App\Controllers\ArretController;
use App\Controllers\LigneArretController;
use App\Controllers\TrajetController;
use App\Models\Ligne;
use App\Models\Trajet;
use App\Models\Bus;
use App\Models\Conducteur;
use App\Models\Station;
use App\Controllers\RoleController;
use App\Controllers\UserController;
use App\Controllers\DashboardClientController;
use App\Controllers\StatistiqueController;

require_once __DIR__ . '/../vendor/autoload.php';
// Models
require_once __DIR__ . '/../app/Models/User.php';
require_once __DIR__ . '/../app/Models/Role.php';
require_once __DIR__ . '/../app/Models/Ligne.php';
require_once __DIR__ . '/../app/Models/Trajet.php';
require_once __DIR__ . '/../app/Models/Bus.php';
require_once __DIR__ . '/../app/Models/Conducteur.php';
require_once __DIR__ . '/../app/Models/Station.php';
// Controllers
require_once __DIR__ . '/../app/Controllers/BusController.php';
require_once __DIR__ . '/../app/Controllers/ConducteurController.php';
require_once __DIR__ . '/../app/Controllers/LigneController.php';
require_once __DIR__ . '/../app/Controllers/StationController.php';
require_once __DIR__ . '/../app/Controllers/ArretController.php';
require_once __DIR__ . '/../app/Controllers/LigneArretController.php';
require_once __DIR__ . '/../app/Controllers/TrajetController.php';
require_once __DIR__ . '/../app/Controllers/RoleController.php';
require_once __DIR__ . '/../app/Controllers/UserController.php';
require_once __DIR__ . '/../app/Controllers/DashboardClientController.php';
require_once __DIR__ . '/../app/Controllers/StatistiqueController.php';

// Définir page et action
$page = $_REQUEST['page'] ?? 'dashboard';
$action = $_REQUEST['action'] ?? null;

// --- ROUTAGE AJAX --- //
 
 if ($page === 'ligne_arret') {
    $ligneModel = new Ligne();
    $lignes = $ligneModel->paginate(0, 100);
     

}

  
 


if ($action) {
    

    
    // Routage AJAX de base
    
    switch ($page) {
        case 'bus': $controller = new BusController(); break;
        case 'conducteurs': $controller = new ConducteurController(); break;
        case 'lignes': $controller = new LigneController(); break;
        case 'stations': $controller = new StationController(); break;
        case 'arrets': $controller = new ArretController(); break;

        case 'ligne_arret':
            $ligneModel = new Ligne();
            $lignes = $ligneModel->paginate(0, 100);
            $controller = new LigneArretController();
            switch ($action) {
                case 'get_arrets': $controller->getArrets(); break;
                case 'update_arrets': $controller->updateArrets(); break;
                default: echo json_encode(['error' => 'Action inconnue']); break;
            }
            exit;
        case 'trajets':
            if ($action === 'add') {
                $controller = new TrajetController();
                $controller->enregistrer();
                exit;
            }
            if ($action === 'valider') {
                $controller = new TrajetController();
                $controller->valider();
                exit;
            }
            break;
    }
 
    // Actions communes
    if (isset($controller)) {
        switch ($action) {
            case 'list': $controller->paginate(); break;
            case 'store': $controller->store(); break;
            case 'update': $controller->update(); break;
            case 'delete': $controller->delete(); break;
            case 'get': $controller->edit(); break;
            default:
                http_response_code(400);
                echo json_encode(['error' => 'Action inconnue']);
        }
        exit;
    }
    

    
}
 
// --- Auth obligatoire sauf login/register --- //
if (!isset($_SESSION['user']) && !in_array($page, ['login', 'register'])) {
    header('Location: index.php?page=login');
    exit;
}

// --- REGISTER --- //
if ($page === 'register') {
    $errors = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $password_confirm = $_POST['password_confirm'] ?? '';
        $role_id = $_POST['role_id'] ?? '';

        if (!$nom) $errors[] = "Nom obligatoire";
        if (!$prenom) $errors[] = "Prénom obligatoire";
        if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email invalide";
        if (strlen($password) < 6) $errors[] = "Mot de passe trop court (min 6 caractères)";
        if ($password !== $password_confirm) $errors[] = "Les mots de passe ne correspondent pas";
        if (!$role_id) $errors[] = "Rôle obligatoire";

        // Upload photo
        $photoPath = null;
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $tmpName = $_FILES['photo']['tmp_name'];
            $filename = basename($_FILES['photo']['name']);
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];

            if (!in_array($ext, $allowed)) {
                $errors[] = "Format de photo non supporté (jpg, jpeg, png, gif)";
            } else {
                $uploadDir = __DIR__ . '/uploads/photos/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                $newFilename = uniqid() . '.' . $ext;
                $targetFile = $uploadDir . $newFilename;
                if (move_uploaded_file($tmpName, $targetFile)) {
                    $photoPath = 'uploads/photos/' . $newFilename;
                } else {
                    $errors[] = "Erreur lors de l'upload de la photo";
                }
            }
        }

        if (empty($errors)) {
            $userModel = new User();
            if ($userModel->findByEmail($email)) {
                $errors[] = "Email déjà utilisé";
            } else {
                $userModel->create([
                    'nom' => $nom,
                    'prenom' => $prenom,
                    'email' => $email,
                    'password' => $password,
                    'role_id' => $role_id,
                    'photo' => $photoPath,
                ]);
                $_SESSION['success'] = "Inscription réussie. Vous pouvez vous connecter.";
                header('Location: index.php?page=login');
                exit;
            }
        }
    }

    require __DIR__ . '/register.php';
    exit;
}

// --- Pages autorisées --- //
$pagesAutorisees = [
    'dashboard', 'bus', 'users', 'conducteurs', 'trajets',
    'stations', 'arrets', 'lignes', 'roles',
    'profile',  'tickets', 'historique', 'statistiques', 'ligne_arret',
];

 

if ($page === 'users') {
     $controller = new UserController();

    switch ($action) {
        case 'list':
        case null: // par défaut, liste des users
            $controller->index();
            break;

        case 'store':
            // Ajout utilisateur (POST)
            $controller->store();
            break;

        case 'update':
            // Modification utilisateur (POST)
            $controller->update();
            break;

        case 'delete':
            // Suppression utilisateur (POST via AJAX)
            $controller->delete();
            break;
 

        default:
            http_response_code(400);
            echo json_encode(['error' => 'Action inconnue']);
            exit;
    }
     // pour éviter d'afficher autre chose
}
// --- Préparation des données spécifiques (ex: trajets) --- //
if ($page === 'trajets') {
    $trajetModel = new Trajet();
    $trajets = $trajetModel->all();

    $ligneModel = new Ligne();
    $lignes = $ligneModel->paginate(0, 100);

    $conducteurModel = new Conducteur();
    $conducteurs = $conducteurModel->paginate(0, 100);

    $busModel = new Bus();
    $bus = $busModel->paginate(0, 100);

    $stationModel = new Station();
    $stations = $stationModel->paginate(0, 100);
}
if ($page === 'statistiques') {
    $controller = new StatistiqueController();
    $controller->index();
     
}
if ($page === 'roles') {
    $controller = new \App\Controllers\RoleController();
    $roleModel = new \App\Models\Role();
    $roles = $roleModel->all();

    if ($action === 'store') { $controller->store(); exit; }
    if ($action === 'update') { $controller->update(); exit; }
    if ($action === 'delete') { $controller->delete(); exit; }
}


 
// --- SIDEBAR --- //
require_once __DIR__ . '/../app/Views/layout/sidebar.php';

?>

<!-- ✅ CONTENU PRINCIPAL -->
<div class="main-content" style="margin-left: 250px; padding: 20px;">
<?php
    if (in_array($page, $pagesAutorisees)) {
        $pagePath = __DIR__ . '/../app/Views/' . $page . '/liste.php';
        if (file_exists($pagePath)) {
            require_once $pagePath;
        } else {
            echo "<div class='alert alert-warning'>Fichier introuvable : <code>$pagePath</code></div>";
        }
    } else {
        echo "<div class='alert alert-danger'>Page introuvable.</div>";
    }
?>
</div>
