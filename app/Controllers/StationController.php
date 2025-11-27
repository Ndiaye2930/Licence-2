<?php
namespace App\Controllers;

use App\Models\Station;

class StationController {
    private $model;

    public function __construct() {
        $this->model = new Station();
    }

    public function paginate() {
        $page = max(1, (int)($_GET['currentPage'] ?? 1));
        $perPage = 5;
        $offset = ($page - 1) * $perPage;
        $stations = $this->model->paginate($offset, $perPage);
        $total = $this->model->countAll();
        $totalPages = ceil($total / $perPage);

        ob_start();
        foreach ($stations as $station): ?>
            <tr>
                <td><?= htmlspecialchars($station['numero']) ?></td>
                <td><?= htmlspecialchars($station['nom']) ?></td>
                <td><?= htmlspecialchars($station['adresse']) ?></td>
                <td>
                    <button class="btn btn-warning btn-sm btn-edit" data-id="<?= $station['id'] ?>">✏️</button>
                    <button class="btn btn-danger btn-sm btn-delete" data-id="<?= $station['id'] ?>">🗑️</button>
                </td>
            </tr>
        <?php endforeach;
        $tableHtml = ob_get_clean();

        ob_start();
        if ($totalPages > 1): ?>
            <nav>
                <ul class="pagination justify-content-center">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                            <a href="#" class="page-link" data-page="<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif;
        $paginationHtml = ob_get_clean();

        header('Content-Type: application/json');
        echo json_encode(['table' => $tableHtml, 'pagination' => $paginationHtml]);
        exit;
    }

    public function store() {
        $data = [
            'numero' => $_POST['numero'] ?? '',
            'nom' => $_POST['nom'] ?? '',
            'adresse' => $_POST['adresse'] ?? ''
        ];

        try {
            $this->model->create($data);
            echo json_encode(['success' => true]);
        } catch (\PDOException $e) {
            echo json_encode([
                'success' => false,
                'errors' => ['Erreur lors de l\'ajout de la station : ' . $e->getMessage()]
            ]);
        }
    }

    public function edit() {
        echo json_encode($this->model->find($_GET['id']));
    }

    public function update() {
        $id = $_POST['id'];
        $data = [
            'numero' => $_POST['numero'],
            'nom' => $_POST['nom'],
            'adresse' => $_POST['adresse']
        ];

        try {
            $this->model->update($id, $data);
            echo json_encode(['success' => true]);
        } catch (\PDOException $e) {
            echo json_encode([
                'success' => false,
                'errors' => ['Erreur lors de la mise à jour : ' . $e->getMessage()]
            ]);
        }
    }

    public function delete() {
        $this->model->delete($_POST['id']);
        echo json_encode(['success' => true]);
    }
}
