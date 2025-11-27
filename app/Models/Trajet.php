<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Trajet {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function all() {
        $stmt = $this->pdo->query("
            SELECT t.*, 
                   l.numero AS ligne_numero, 
                   c.nom AS conducteur_nom, c.prenom AS conducteur_prenom, 
                   b.immatriculation,
                   sd.nom AS station_depart, 
                   sa.nom AS station_arrivee
            FROM trajets t
            JOIN lignes l ON t.ligne_id = l.id
            JOIN conducteurs c ON t.conducteur_id = c.id
            JOIN bus b ON t.bus_id = b.id
            JOIN stations sd ON t.station_depart_id = sd.id
            JOIN stations sa ON t.station_arrivee_id = sa.id
            ORDER BY t.date DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

 //Ajout méthode spécifique pour trajets disponibles à la réservation
    public function getAvailableTrips(): array {
        $stmt = $this->pdo->prepare("
            SELECT t.*, l.numero AS ligne_numero,
       sd.nom AS station_depart, sd.latitude AS station_depart_lat, sd.longitude AS station_depart_lng,
       sa.nom AS station_arrivee, sa.latitude AS station_arrivee_lat, sa.longitude AS station_arrivee_lng
FROM trajets t
JOIN lignes l ON t.ligne_id = l.id
JOIN stations sd ON t.station_depart_id = sd.id
JOIN stations sa ON t.station_arrivee_id = sa.id
WHERE t.date >= CURRENT_DATE
  AND t.nb_tickets_dispo > t.nb_tickets_vendus
 ORDER BY t.date ASC;

        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function create($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO trajets (date, type, nb_tickets_dispo, ligne_id, conducteur_id, bus_id, station_depart_id, station_arrivee_id)
            VALUES (:date, :type, :nb_tickets_dispo, :ligne_id, :conducteur_id, :bus_id, :station_depart_id, :station_arrivee_id)
        ");
        return $stmt->execute($data);
    }

    public function valider($id, $ticketsVendus) {
        $stmt = $this->pdo->prepare("
            UPDATE trajets 
            SET valide = TRUE, nb_tickets_vendus = :nb
            WHERE id = :id
        ");
        return $stmt->execute([
            'nb' => $ticketsVendus,
            'id' => $id
        ]);
    }


    public function findById($id)
{
    $stmt = $this->pdo->prepare("
        SELECT t.*, l.tarif, l.numero AS ligne_numero, 
               sd.nom AS station_depart, sa.nom AS station_arrivee
        FROM trajets t
        JOIN lignes l ON t.ligne_id = l.id
        JOIN stations sd ON t.station_depart_id = sd.id
        JOIN stations sa ON t.station_arrivee_id = sa.id
        WHERE t.id = :id
    ");
    $stmt->execute(['id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

public function incrementTicketsVendus($id, $quantite)
{
    $stmt = $this->pdo->prepare("
        UPDATE trajets
        SET nb_tickets_vendus = nb_tickets_vendus + :quantite
        WHERE id = :id
    ");
    return $stmt->execute(['quantite' => $quantite, 'id' => $id]);
}

}
