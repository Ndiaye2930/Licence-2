<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Ticket
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function countByUser(int $userId): int
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM tickets WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $userId]);
        return (int) $stmt->fetchColumn();
    }

    public function getUpcomingTrips(int $userId): array
    {
        $stmt = $this->pdo->prepare("
            SELECT t.id, t.date, t.type, l.numero as ligne_numero, tr.numero_ticket
            FROM tickets tr
            JOIN trajets t ON tr.trajet_id = t.id
            JOIN lignes l ON t.ligne_id = l.id
            WHERE tr.user_id = :user_id AND t.date >= CURRENT_DATE
            ORDER BY t.date ASC
            LIMIT 5
        ");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function create(array $data)
{
    $stmt = $this->pdo->prepare("
        INSERT INTO tickets (user_id, trajet_id, montant, numero_ticket)
        VALUES (:user_id, :trajet_id, :montant, :numero_ticket)
    ");
    return $stmt->execute([
        'user_id' => $data['user_id'],
        'trajet_id' => $data['trajet_id'],
        'montant' => $data['montant'],
        'numero_ticket' => $data['numero_ticket'],
    ]);
}

public function findByUser(int $userId): array
{
    $stmt = $this->pdo->prepare("
        SELECT tr.date, tr.type, tr.ligne_id, 
               sd.nom AS station_depart, 
               sa.nom AS station_arrivee, 
               l.numero AS ligne_numero, 
               t.montant, t.numero_ticket
        FROM tickets t
        JOIN trajets tr ON t.trajet_id = tr.id
        JOIN lignes l ON tr.ligne_id = l.id
        JOIN stations sd ON tr.station_depart_id = sd.id
        JOIN stations sa ON tr.station_arrivee_id = sa.id
        WHERE t.user_id = :user_id
        ORDER BY tr.date DESC
    ");
    $stmt->execute(['user_id' => $userId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


}
