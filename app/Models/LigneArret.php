<?php
namespace App\Models;

use App\Models\BaseModel;
use PDO;

class LigneArret extends BaseModel {
    protected $table = 'ligne_arret';

    public function attach($ligneId, $arretId) {
        $stmt = $this->pdo->prepare("INSERT INTO $this->table (ligne_id, arret_id) VALUES (:ligne_id, :arret_id)");
        return $stmt->execute([
            'ligne_id' => $ligneId,
            'arret_id' => $arretId
        ]);
    }

    public function detach($ligneId, $arretId) {
        $stmt = $this->pdo->prepare("DELETE FROM $this->table WHERE ligne_id = :ligne_id AND arret_id = :arret_id");
        return $stmt->execute([
            'ligne_id' => $ligneId,
            'arret_id' => $arretId
        ]);
    }

    public function getArretsByLigne($ligneId) {
        $stmt = $this->pdo->prepare("
            SELECT a.*, 
            CASE WHEN la.arret_id IS NOT NULL THEN true ELSE false END AS associe
            FROM arrets a
            LEFT JOIN ligne_arret la ON a.id = la.arret_id AND la.ligne_id = :ligne_id
        ");
        $stmt->execute(['ligne_id' => $ligneId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateArretsForLigne($ligneId, $arretIds = []) {
        $this->pdo->beginTransaction();
        $this->pdo->prepare("DELETE FROM $this->table WHERE ligne_id = ?")->execute([$ligneId]);
        $stmt = $this->pdo->prepare("INSERT INTO $this->table (ligne_id, arret_id) VALUES (?, ?)");
        foreach ($arretIds as $arretId) {
            $stmt->execute([$ligneId, $arretId]);
        }
        $this->pdo->commit();
    }

public function getArretsAssocies($ligneId) {
    $db = \App\Core\Database::getInstance()->getConnection();
    $stmt = $db->prepare("
        SELECT a.* 
        FROM arrets a
        INNER JOIN ligne_arret la ON la.arret_id = a.id
        WHERE la.ligne_id = ?
        ORDER BY a.nom
    ");
    $stmt->execute([$ligneId]);
    return $stmt->fetchAll(\PDO::FETCH_ASSOC);
}

}
