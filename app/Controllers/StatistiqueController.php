<?php
namespace App\Controllers;

use App\Models\Statistique;

class StatistiqueController {
    private $model;

    public function __construct() {
        $this->model = new Statistique();
    }
public function index() {
    $date = $_GET['date'] ?? date('Y-m-d');

    $data = [
        'nb_trajets' => $this->model->getNombreTrajets($date),
        'tickets_par_trajet' => $this->model->getTicketsParTrajet($date),
        'total_par_ligne' => $this->model->getMontantParLigne($date),
        'total_par_bus' => $this->model->getMontantParBus($date),
        'bus_en_panne' => $this->model->getBusEnPanne(),
        'lignes_dispo' => $this->model->getLignesDisponibles($date),
        'bus_dispo_par_ligne' => $this->model->getBusDisponiblesParLigne($date),
        'date' => $date
    ];

    require_once __DIR__ . '/../Views/statistiques/liste.php';
}

}
