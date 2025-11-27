<?php
namespace App\Controllers;

use App\Models\Trajet;

class TrajetController {
    private $model;

    public function __construct() {
        $this->model = new Trajet();
    }

    public function lister() {
    $trajets = $this->model->all();

    $ligneModel = new \App\Models\Ligne();
    $lignes = $ligneModel->paginate(0, 100);

    $conducteurModel = new \App\Models\Conducteur();
    $conducteurs = $conducteurModel->paginate(0, 100);

    $busModel = new \App\Models\Bus();
    $bus = $busModel->paginate(0, 100);

    $stationModel = new \App\Models\Station();
    $stations = $stationModel->paginate(0, 100);

    require_once __DIR__ . '/../Views/trajets/liste.php';
}


    public function enregistrer() {
        $data = [
            'date' => $_POST['date'],
            'type' => $_POST['type'],
            'nb_tickets_dispo' => $_POST['nb_tickets_dispo'],
            'ligne_id' => $_POST['ligne_id'],
            'conducteur_id' => $_POST['conducteur_id'],
            'bus_id' => $_POST['bus_id'],
            'station_depart_id' => $_POST['station_depart_id'],
            'station_arrivee_id' => $_POST['station_arrivee_id'],
        ];
        $this->model->create($data);
        header("Location: index.php?page=trajets");
 $this->lister();
    exit;
    }

   public function valider() {
    $id = $_POST['trajet_id'] ?? null;
    $nb = $_POST['nb_tickets'] ?? null;

    if ($id && $nb !== null) {
        $model = new Trajet();
        $model->valider($id, $nb);
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Données manquantes']);
    }
    exit;
}

}
