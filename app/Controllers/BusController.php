<?php
namespace App\Controllers;

use App\Models\Bus;

class BusController {
    private $model;

    public function __construct() {
        $this->model = new Bus();
    }

    public function paginate() {
    $page = max(1, (int)($_GET['currentPage'] ?? 1));  // ✅ utilise currentPage au lieu de page
        $perPage = 5;
        $offset = ($page - 1) * $perPage;
        $buses = $this->model->paginate($offset, $perPage);
        $total = $this->model->countAll();
        $totalPages = ceil($total / $perPage);

        ob_start();
        foreach ($buses as $bus): ?>
            <tr>
                <td><?= htmlspecialchars($bus['immatriculation']) ?></td>
                <td><?= htmlspecialchars($bus['type']) ?></td>
                <td><?= htmlspecialchars($bus['kilometrage']) ?></td>
                <td><?= htmlspecialchars($bus['nombre_places']) ?></td>
                <td><?= htmlspecialchars($bus['etat']) ?></td>
                <td>
                    <button class="btn btn-sm btn-warning btn-edit" data-id="<?= $bus['id'] ?>">✏️</button>
                    <button class="btn btn-sm btn-danger btn-delete" data-id="<?= $bus['id'] ?>">🗑️</button>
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
            'immatriculation' => $_POST['immatriculation'] ?? '',
            'type' => $_POST['type'] ?? '',
            'kilometrage' => $_POST['kilometrage'] ?? '',
            'nombre_places' => $_POST['nombre_places'] ?? '',
            'etat' => $_POST['etat'] ?? 'En circulation'
        ];

        try {
            $this->model->create($data);
            echo json_encode(['success' => true]);
        } catch (\PDOException $e) {
            echo json_encode([
                'success' => false,
                'errors' => ['Erreur lors de l\'ajout du bus : ' . $e->getMessage()]
            ]);
        }
    }

    public function edit() {
        echo json_encode($this->model->find($_GET['id']));
    }

    public function update() {
        $id = $_POST['id'];
        $data = [
            'immatriculation' => $_POST['immatriculation'],
            'type' => $_POST['type'],
            'kilometrage' => $_POST['kilometrage'],
            'nombre_places' => $_POST['nombre_places'],
            'etat' => $_POST['etat']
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
