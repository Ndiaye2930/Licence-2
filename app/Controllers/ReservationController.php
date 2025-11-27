<?php

namespace App\Controllers;

use App\Models\Ticket;
use App\Models\Trajet;

class ReservationController
{
    public function showForm()
    {
        $trajetId = $_GET['trajet_id'] ?? null;
        if (!$trajetId) {
            header('Location: client.php?page=trajets_client');
            exit;
        }

        $trajetModel = new Trajet();
        $trajet = $trajetModel->findById($trajetId);

        if (!$trajet) {
            header('Location: client.php?page=trajets_client');
            exit;
        }

        require __DIR__ . '/../Views/reservation/form.php';
    }

    public function reserve()
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
            exit;
        }

        $userId = $_SESSION['user']['id'];
        $trajetId = $_POST['trajet_id'] ?? null;
        $quantite = (int) ($_POST['quantite'] ?? 1);

        $trajetModel = new Trajet();
        $trajet = $trajetModel->findById($trajetId);

        if (!$trajet) {
            echo json_encode(['success' => false, 'message' => 'Trajet introuvable']);
            exit;
        }

        $ticketsRestants = $trajet['nb_tickets_dispo'] - $trajet['nb_tickets_vendus'];
        if ($quantite > $ticketsRestants) {
            echo json_encode(['success' => false, 'message' => 'Pas assez de tickets disponibles']);
            exit;
        }

        $ticketModel = new Ticket();
        $dernierTicket = null;

        for ($i = 0; $i < $quantite; $i++) {
            $numeroTicket = uniqid('TICKET-');
            $ticketModel->create([
                'user_id' => $userId,
                'trajet_id' => $trajetId,
                'montant' => $trajet['tarif'],
                'numero_ticket' => $numeroTicket,
            ]);
            $dernierTicket = $numeroTicket;
        }

        $trajetModel->incrementTicketsVendus($trajetId, $quantite);

        echo json_encode([
            'success' => true,
            'ticket' => [
                'nom' => $_SESSION['user']['prenom'] . ' ' . $_SESSION['user']['nom'],
                'station_depart' => $trajet['station_depart'],
                'station_arrivee' => $trajet['station_arrivee'],
                'date' => $trajet['date'],
                'type' => $trajet['type'],
                'ligne' => $trajet['ligne_numero'],
                'tarif' => $trajet['tarif'],
                'quantite' => $quantite,
                'numero_ticket' => $dernierTicket
            ]
        ]);
    }
}
