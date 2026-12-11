<?php
$materialId = (int) ($_GET['material_id'] ?? 0);

$multa = $biblioteca->retornarMaterial($materialId);
$material = $biblioteca->cercarPerId($materialId);
?>

<h1>Material Retornat</h1>

<div class="alert-ok">
    El material <strong><?= htmlspecialchars($material->getTitol()) ?></strong> s'ha retornat correctament.
    <?php if ($multa > 0): ?>
        <br><br>
        <span class="badge-error">Multa per retard aplicada: <?= number_format($multa, 2) ?> €</span>
    <?php else: ?>
        <br>Retornat dins de termini (sense multa).
    <?php endif; ?>
</div>

<p style="margin-top: 16px;">
    <a class="btn" href="index.php?page=prestecs">Veure préstecs actius</a>
    <a class="btn btn-secondary" href="index.php?page=materials">Tornar al catàleg</a>
</p>