<?php
namespace App\Controllers;

use App\Models\Conducteur;


class ConducteurController {
    private $model;

    public function __construct() {
        $this->model = new Conducteur();
    }

    public function paginate() {
$page = max(1, (int)($_GET['p'] ?? 1));  // ✅ utilise 'p' au lieu de 'page'
        $perPage = 5;
        $offset = ($page - 1) * $perPage;
        $conducteurs = $this->model->paginate($offset, $perPage);
        $total = $this->model->countAll();
        $totalPages = ceil($total / $perPage);

        ob_start();
         foreach ($conducteurs as $c): ?>
            <tr>
                <td><?= htmlspecialchars($c['matricule']) ?></td>
                <td><?= htmlspecialchars($c['nom']) ?></td>
                <td><?= htmlspecialchars($c['prenom']) ?></td>
                <td><?= htmlspecialchars($c['telephone']) ?></td>
                <td><?= htmlspecialchars($c['type_permis']) ?></td>
                <td>
                    <button class="btn btn-sm btn-warning btn-edit" data-id="<?= $c['id'] ?>">✏️</button>
                    <button class="btn btn-sm btn-danger btn-delete" data-id="<?= $c['id'] ?>">🗑️</button>
                </td>
            </tr>
        <?php endforeach;
        $table = ob_get_clean();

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
        $pagination = ob_get_clean();

        header('Content-Type: application/json');
        echo json_encode(['table' => $table, 'pagination' => $pagination]);
    }

    public function store() {
        $data = [
            'nom' => $_POST['nom'],
            'prenom' => $_POST['prenom'],
            'telephone' => $_POST['telephone'],
            'type_permis' => $_POST['type_permis']
        ];
        $this->model->create($data);
        echo json_encode(['success' => true]);
    }

    public function edit() {
        echo json_encode($this->model->find($_GET['id']));
    }

    public function update() {
        $id = $_POST['id'];
        $data = [
            'nom' => $_POST['nom'],
            'prenom' => $_POST['prenom'],
            'telephone' => $_POST['telephone'],
            'type_permis' => $_POST['type_permis']
        ];
        $this->model->update($id, $data);
        echo json_encode(['success' => true]);
    }

    public function delete() {
        $this->model->delete($_POST['id']);
        echo json_encode(['success' => true]);
    }
}
