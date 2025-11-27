<?php
namespace App\Controllers;

use App\Models\LigneArret;

class LigneArretController {
    private $model;

    public function __construct() {
        $this->model = new LigneArret();
    }

    public function getArrets() {
        $ligneId = $_GET['ligne_id'] ?? null;
        if ($ligneId) {
            $arrets = $this->model->getArretsByLigne($ligneId);
            echo json_encode(['arrets' => $arrets]);
        } else {
            echo json_encode(['error' => 'ID ligne manquant']);
        }
    }

    public function updateArrets() {
        $ligneId = $_POST['ligne_id'] ?? null;
        $arretIds = $_POST['arrets'] ?? [];

        if ($ligneId) {
            $this->model->updateArretsForLigne($ligneId, $arretIds);
            echo json_encode(['success' => true, 'message' => 'Mise à jour effectuée']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Ligne non spécifiée']);
        }
    }
}
