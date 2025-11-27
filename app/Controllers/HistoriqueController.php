<?php
namespace App\Controllers;

use App\Models\Ticket;

class HistoriqueController
{
    public function index()
    {
        $userId = $_SESSION['user']['id'];
        $ticketModel = new Ticket();
        $reservations = $ticketModel->findByUser($userId);

        require __DIR__ . '/../Views/historique/liste.php';
    }
}
