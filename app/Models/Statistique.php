<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Statistique {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function getNombreTrajets($date) {
        $sql = "SELECT COUNT(*) AS total FROM trajets WHERE date = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$date]);
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function getTicketsParTrajet($date) {
        $sql = "SELECT t.id, l.numero AS ligne, COUNT(*) AS nb_tickets
                FROM tickets tk
                JOIN trajets t ON tk.trajet_id = t.id
                JOIN lignes l ON t.ligne_id = l.id
                WHERE t.date = ?
                GROUP BY t.id, l.numero";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$date]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMontantParLigne($date) {
        $sql = "SELECT l.numero, SUM(tk.montant) AS total
                FROM tickets tk
                JOIN trajets t ON tk.trajet_id = t.id
                JOIN lignes l ON t.ligne_id = l.id
                WHERE t.date = ?
                GROUP BY l.numero";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$date]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMontantParBus($date) {
        $sql = "SELECT b.immatriculation, SUM(tk.montant) AS total
                FROM tickets tk
                JOIN trajets t ON tk.trajet_id = t.id
                JOIN bus b ON t.bus_id = b.id
                WHERE t.date = ?
                GROUP BY b.immatriculation";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$date]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getBusEnPanne() {
        $sql = "SELECT COUNT(*) AS total FROM bus WHERE etat = 'Hors circulation'";
        return $this->pdo->query($sql)->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function getLignesDisponibles($date) {
        $sql = "SELECT l.numero FROM lignes l
                JOIN trajets t ON l.id = t.ligne_id
                WHERE t.date = ?
                GROUP BY l.numero";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$date]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getBusDisponiblesParLigne($date) {
        $sql = "SELECT l.numero, COUNT(DISTINCT t.bus_id) AS nb_bus
                FROM trajets t
                JOIN lignes l ON t.ligne_id = l.id
                WHERE t.date = ?
                GROUP BY l.numero";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$date]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
