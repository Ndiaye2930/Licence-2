<?php
namespace App\Controllers;

use App\Models\Trajet;

class TrajetClientController
{
    public function index()
    {
        $trajetModel = new Trajet();
        $trajetsDisponibles = $trajetModel->getAvailableTrips();

        require __DIR__ . '/../Views/trajets_client/liste.php';
    }
}
