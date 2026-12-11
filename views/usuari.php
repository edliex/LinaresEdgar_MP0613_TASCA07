<?php
$id = (int) ($_GET['id'] ?? 0);
$action = $_GET['action'] ?? 'perfil';

// Si l'usuari no existeix, llança UsuariNoTrobatException (capturada a index.php)
$usuari = $biblioteca->cercarUsuari($id);
$notificacions = $usuari->obtenirNotificacions();
?>

<h1>Perfil de l'Usuari #<?= $usuari->id ?></h1>
<p><strong>Resum (__toString):</strong> <?= htmlspecialchars((string) $usuari) ?></p>

<?php if (!empty($notificacions)): ?>
    <div class="alert-ok" style="margin-bottom: 16px;">
        <strong>Notificacions pendents:</strong>
        <ul style="margin: 8px 0 0;">
            <?php foreach ($notificacions as $notif): ?>
                <li><?= htmlspecialchars($notif) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<ul class="list-group">
    <li class="list-item"><strong>ID:</strong> <?= $usuari->id ?></li>
    <li class="list-item"><strong>Nom:</strong> <?= htmlspecialchars($usuari->nom) ?></li>
    <li class="list-item"><strong>Email:</strong> <?= htmlspecialchars($usuari->email) ?></li>
    <li class="list-item"><strong>Data de registre:</strong> <?= $usuari->dataRegistre->format('d/m/Y H:i') ?></li>
    <li class="list-item"><strong>Préstecs actius:</strong> <?= $usuari->getNumeroMaterialsPrestats() ?></li>
</ul>

<p style="margin: 16px 0;">
    <a class="btn <?= $action === 'perfil' ? '' : 'btn-secondary' ?>" href="index.php?page=usuari&id=<?= $usuari->id ?>">Préstecs actius</a>
    <a class="btn <?= $action === 'prestecs' ? '' : 'btn-secondary' ?>" href="index.php?page=usuari&id=<?= $usuari->id ?>&action=prestecs">Historial complet de préstecs</a>
</p>

<?php if ($action === 'prestecs'): ?>
    <?php $historialPrestecs = $biblioteca->llistarPrestecsUsuari($usuari->id); ?>
    <h2>Historial complet de préstecs</h2>
    <?php if (empty($historialPrestecs)): ?>
        <p>Aquest usuari no té cap préstec registrat.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Material</th>
                    <th>Data préstec</th>
                    <th>Data retorn</th>
                    <th>Estat</th>
                    <th>Multa</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($historialPrestecs as $prestec): ?>
                    <tr>
                        <td>
                            <a href="index.php?page=material&id=<?= $prestec->getMaterial()->getId() ?>">
                                <?= htmlspecialchars($prestec->getMaterial()->getTitol()) ?>
                            </a>
                        </td>
                        <td><?= $prestec->getDataPrestec()->format('d/m/Y') ?></td>
                        <td><?= $prestec->getDataRetorn() ? $prestec->getDataRetorn()->format('d/m/Y') : '—' ?></td>
                        <td>
                            <?php if ($prestec->estaActiu()): ?>
                                <?= $prestec->estaVencut() ? '<span class="badge-error">Vençut</span>' : '<span class="badge-ok">Actiu</span>' ?>
                            <?php else: ?>
                                Retornat
                            <?php endif; ?>
                        </td>
                        <td><?= number_format($prestec->calcularMulta(), 2) ?> €</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
<?php else: ?>
    <?php $materialsPrestats = $usuari->getMaterialsPrestats(); ?>
    <h2>Materials actualment prestats</h2>
    <?php if (empty($materialsPrestats)): ?>
        <p>Aquest usuari no té cap material prestat actualment.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tipus</th>
                    <th>Títol</th>
                    <th>Accions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($materialsPrestats as $material): ?>
                    <tr>
                        <td>#<?= $material->getId() ?></td>
                        <td><?= htmlspecialchars($material->getTipus()) ?></td>
                        <td><?= htmlspecialchars($material->getTitol()) ?></td>
                        <td>
                            <a class="btn" href="index.php?page=material&id=<?= $material->getId() ?>">Veure detall</a>
                            <a class="btn btn-danger" href="index.php?page=retorn&material_id=<?= $material->getId() ?>">Retornar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
<?php endif; ?>

<p><a class="btn btn-secondary" href="index.php?page=usuaris">Tornar al llistat d'usuaris</a></p>