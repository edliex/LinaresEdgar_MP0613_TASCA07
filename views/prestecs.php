<?php
$prestecsActius = $biblioteca->llistarPrestecsActius();
?>

<h1>Préstecs Actius</h1>

<?php if (empty($prestecsActius)): ?>
    <p>Actualment no hi ha cap préstec actiu.</p>
<?php else: ?>
    <table class="table">
        <thead>
            <tr>
                <th>Material</th>
                <th>Usuari</th>
                <th>Data préstec</th>
                <th>Estat / Dies</th>
                <th>Multa actual</th>
                <th>Accions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($prestecsActius as $prestec): ?>
                <?php
                $material = $prestec->getMaterial();
                $usuari = $prestec->getUsuari();
                $vencut = $prestec->estaVencut();
                ?>
                <tr style="<?= $vencut ? 'background: #fef2f2;' : '' ?>">
                    <td>
                        <a href="index.php?page=material&id=<?= $material->getId() ?>">
                            #<?= $material->getId() ?> <?= htmlspecialchars($material->getTitol()) ?>
                        </a>
                    </td>
                    <td>
                        <a href="index.php?page=usuari&id=<?= $usuari->id ?>">
                            <?= htmlspecialchars($usuari->nom) ?>
                        </a>
                    </td>
                    <td><?= $prestec->getDataPrestec()->format('d/m/Y') ?></td>
                    <td>
                        <?php if ($vencut): ?>
                            <span class="badge-error">Vençut (<?= $prestec->calcularDiesRetard() ?> dies de retard)</span>
                        <?php else: ?>
                            <span class="badge-ok">En termini (queden <?= $prestec->getDiesPendents() ?> dies)</span>
                        <?php endif; ?>
                    </td>
                    <td><?= number_format($prestec->calcularMulta(), 2) ?> €</td>
                    <td>
                        <a class="btn btn-danger" href="index.php?page=retorn&material_id=<?= $material->getId() ?>">Retornar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>