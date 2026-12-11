<?php
use App\Interfaces\Reservable;

$type = $_GET['type'] ?? 'tots';

// Filtre obligatori amb match (usa __call de Biblioteca)
$materials = match ($type) {
    'llibre' => $biblioteca->getLlibres(),
    'revista' => $biblioteca->getRevistes(),
    'dvd' => $biblioteca->getDVDs(),
    default => $biblioteca->getMaterials(),
};
?>

<h1>Catàleg de Materials</h1>

<p style="margin-bottom: 16px;">
    <a class="btn <?= $type === 'tots' ? '' : 'btn-secondary' ?>" href="index.php?page=materials">Tots</a>
    <a class="btn <?= $type === 'llibre' ? '' : 'btn-secondary' ?>" href="index.php?page=materials&type=llibre">Llibres</a>
    <a class="btn <?= $type === 'revista' ? '' : 'btn-secondary' ?>" href="index.php?page=materials&type=revista">Revistes</a>
    <a class="btn <?= $type === 'dvd' ? '' : 'btn-secondary' ?>" href="index.php?page=materials&type=dvd">DVDs</a>
</p>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Tipus</th>
            <th>Títol</th>
            <th>Autor</th>
            <th>Any</th>
            <th>Estat</th>
            <th>Accions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($materials as $material): ?>
            <tr>
                <td>#<?= $material->getId() ?></td>
                <td><?= htmlspecialchars($material->getTipus()) ?></td>
                <td><?= htmlspecialchars($material->getTitol()) ?></td>
                <td><?= htmlspecialchars($material->getAutor()) ?></td>
                <td><?= $material->getAnyPublicacio() ?></td>
                <td>
                    <?php if ($material->isDisponible()): ?>
                        <span class="badge-ok">Disponible</span>
                    <?php else: ?>
                        <span class="badge-error">Prestat</span>
                    <?php endif; ?>

                    <?php if ($material instanceof Reservable && $material->estaReservat()): ?>
                        <br><span class="badge-warn">Reservat (<?= htmlspecialchars($material->getUsuariReserva()) ?>)</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a class="btn" href="index.php?page=material&id=<?= $material->getId() ?>">Veure detall</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>