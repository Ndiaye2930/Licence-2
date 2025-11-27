<h2 class="text-center text-primary my-4"><i class="bi bi-ticket-detailed"></i> Mes Réservations</h2>

<?php
$perPage = 10;
$totalReservations = count($reservations);
$totalPages = ceil($totalReservations / $perPage);
$currentPage = isset($_GET['p']) ? max(1, (int)$_GET['p']) : 1;
$start = ($currentPage - 1) * $perPage;
$pagedReservations = array_slice($reservations, $start, $perPage);
?>

<?php if (empty($reservations)): ?>
    <div class="alert alert-info text-center shadow-sm p-3">
        <i class="bi bi-info-circle"></i> Aucune réservation trouvée pour le moment.
    </div>
<?php else: ?>
    <div class="table-responsive rounded shadow">
        <table class="table table-hover align-middle text-center">
            <thead class="table-primary">
                <tr>
                    <th scope="col"><i class="bi bi-calendar3"></i> Date</th>
                    <th scope="col"><i class="bi bi-geo-alt"></i> Départ</th>
                    <th scope="col"><i class="bi bi-flag"></i> Arrivée</th>
                    <th scope="col"><i class="bi bi-arrows-expand"></i> Type</th>
                    <th scope="col"><i class="bi bi-signpost-2"></i> Ligne</th>
                    <th scope="col"><i class="bi bi-cash-coin"></i> Montant</th>
                    <th scope="col"><i class="bi bi-hash"></i> Ticket #</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pagedReservations as $r): ?>
                    <tr class="bg-light">
                        <td><?= htmlspecialchars($r['date']) ?></td>
                        <td><?= htmlspecialchars($r['station_depart']) ?></td>
                        <td><?= htmlspecialchars($r['station_arrivee']) ?></td>
                        <td><?= htmlspecialchars($r['type']) ?></td>
                        <td><?= htmlspecialchars($r['ligne_numero']) ?></td>
                        <td><span class="badge bg-success"><?= number_format($r['montant'], 2) ?> FCFA</span></td>
                        <td><code><?= htmlspecialchars($r['numero_ticket']) ?></code></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
        <nav class="mt-4">
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= ($i === $currentPage) ? 'active' : '' ?>">
                        <a class="page-link" href="?page=historique&p=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
<?php endif; ?>

<!-- Styles et scripts -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
