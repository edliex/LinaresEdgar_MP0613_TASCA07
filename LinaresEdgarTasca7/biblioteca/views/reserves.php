<?php
$reserves = $biblioteca->llistarReserves();
?>

<h1>Reserves Actives</h1>

<?php if (empty($reserves)): ?>
    <p>Actualment no hi ha cap reserva activa.</p>
<?php else: ?>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tipus</th>
                <th>Títol</th>
                <th>Reservat per</th>
                <th>Accions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reserves as $material): ?>
                <tr>
                    <td>#<?= $material->getId() ?></td>
                    <td><?= htmlspecialchars($material->getTipus()) ?></td>
                    <td><?= htmlspecialchars($material->getTitol()) ?></td>
                    <td><strong><?= htmlspecialchars($material->getUsuariReserva()) ?></strong></td>
                    <td>
                        <a class="btn" href="index.php?page=material&id=<?= $material->getId() ?>">Veure detall</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>