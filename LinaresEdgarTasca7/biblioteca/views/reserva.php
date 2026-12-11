<?php
$materialId = (int) ($_GET['material_id'] ?? 0);
$usuariId = (int) ($_GET['usuari_id'] ?? 0);

$exit = $biblioteca->reservarMaterial($materialId, $usuariId);
$material = $biblioteca->cercarPerId($materialId);
$usuari = $biblioteca->cercarUsuari($usuariId);
?>

<h1>Gestió de Reserva</h1>

<?php if ($exit): ?>
    <div class="alert-ok">
        Reserva confirmada: <strong><?= htmlspecialchars($material->getTitol()) ?></strong>
        ha quedat reservat per a <strong><?= htmlspecialchars($usuari->nom) ?></strong>.
    </div>
<?php else: ?>
    <div class="alert-error">
        No s'ha pogut fer la reserva perquè el material ja estava reservat per un altre usuari.
    </div>
<?php endif; ?>

<p style="margin-top: 16px;">
    <a class="btn" href="index.php?page=reserves">Veure reserves actives</a>
    <a class="btn btn-secondary" href="index.php?page=material&id=<?= $material->getId() ?>">Tornar al material</a>
</p>