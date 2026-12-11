<?php
$registres = [];

foreach ($biblioteca->getMaterials() as $material) {
    foreach ($material->obtenirHistorial() as $entrada) {
        $registres[] = [
            'data' => $entrada['data'],
            'material_id' => $material->getId(),
            'material_titol' => $material->getTitol(),
            'material_tipus' => $material->getTipus(),
            'accio' => $entrada['accio'],
            'detalls' => $entrada['detalls'],
        ];
    }
}

// Ordenem de més recent a més antic
usort($registres, fn(array $a, array $b): int => strcmp($b['data'], $a['data']));
?>

<h1>Auditoria General</h1>
<p>Historial complet d'accions registrades a tots els materials de la biblioteca.</p>

<?php if (empty($registres)): ?>
    <p>Encara no s'ha registrat cap acció d'auditoria.</p>
<?php else: ?>
    <table class="table">
        <thead>
            <tr>
                <th>Data i hora</th>
                <th>Material</th>
                <th>Tipus</th>
                <th>Acció</th>
                <th>Detalls</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($registres as $reg): ?>
                <tr>
                    <td><?= htmlspecialchars($reg['data']) ?></td>
                    <td>
                        <a href="index.php?page=material&id=<?= $reg['material_id'] ?>">
                            #<?= $reg['material_id'] ?> <?= htmlspecialchars($reg['material_titol']) ?>
                        </a>
                    </td>
                    <td><?= htmlspecialchars($reg['material_tipus']) ?></td>
                    <td><strong><?= htmlspecialchars($reg['accio']) ?></strong></td>
                    <td><?= htmlspecialchars($reg['detalls']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>