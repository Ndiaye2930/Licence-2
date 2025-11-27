<?php
namespace App\Controllers;

use App\Models\Ligne;

class LigneController {
    private $model;

    public function __construct() {
        $this->model = new Ligne();
    }

    public function paginate() {
        $page = max(1, (int)($_GET['currentPage'] ?? 1));
        $perPage = 5;
        $offset = ($page - 1) * $perPage;
        $lignes = $this->model->paginate($offset, $perPage);
        $total = $this->model->countAll();
        $totalPages = ceil($total / $perPage);

        ob_start();
        foreach ($lignes as $ligne): ?>
            <tr>
                <td><?= htmlspecialchars($ligne['numero']) ?></td>
                <td><?= htmlspecialchars($ligne['kilometrage']) ?></td>
                <td><?= htmlspecialchars($ligne['tarif']) ?> FCFA</td>
                <td>
                    <button class="btn btn-sm btn-warning btn-edit" data-id="<?= $ligne['id'] ?>">✏️</button>
                    <button class="btn btn-sm btn-danger btn-delete" data-id="<?= $ligne['id'] ?>">🗑️</button>
                </td>
            </tr>
        <?php endforeach;
        $tableHtml = ob_get_clean();

        ob_start();
        if ($totalPages > 1): ?>
            <nav><ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                        <a href="#" class="page-link" data-page="<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul></nav>
        <?php endif;
        $paginationHtml = ob_get_clean();

        header('Content-Type: application/json');
        echo json_encode(['table' => $tableHtml, 'pagination' => $paginationHtml]);
        exit;
    }

    public function store() {
        $data = [
            'numero' => $_POST['numero'],
            'kilometrage' => $_POST['kilometrage'],
            'tarif' => $_POST['tarif']
        ];

        try {
            $this->model->create($data);
            echo json_encode(['success' => true]);
        } catch (\PDOException $e) {
            echo json_encode(['success' => false, 'errors' => ['Erreur : ' . $e->getMessage()]]);
        }
    }

    public function edit() {
        echo json_encode($this->model->find($_GET['id']));
    }

    public function update() {
        $data = [
            'numero' => $_POST['numero'],
            'kilometrage' => $_POST['kilometrage'],
            'tarif' => $_POST['tarif']
        ];
        $this->model->update($_POST['id'], $data);
        echo json_encode(['success' => true]);
    }

    public function delete() {
        $this->model->delete($_POST['id']);
        echo json_encode(['success' => true]);
    }
}
