<?php
namespace App\Controllers;

use App\Models\Ticket;

class DashboardClientController
{
    public function index()
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role_id'] != 4) {
            header('Location: index.php?page=login');
            exit;
        }

        $userId = $_SESSION['user']['id'];
        $ticketModel = new Ticket();

        $totalTickets = $ticketModel->countByUser($userId);
        $prochainsTrajets = $ticketModel->getUpcomingTrips($userId);

        require __DIR__ . '/../Views/dashboard_client/liste.php';
    }
}
