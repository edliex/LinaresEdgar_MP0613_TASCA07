<?php
$stats = $biblioteca->obtenirEstadistiques();
$totalUsuaris = count($biblioteca->getUsuaris());
$prestecsActius = count($biblioteca->llistarPrestecsActius());
?>

<h1>Estadístiques de la Biblioteca</h1>

<div class="stats-grid">
    <div class="stat-card">
        <h3>Total materials</h3>
        <span class="number"><?= $stats['total'] ?></span>
    </div>
    <div class="stat-card">
        <h3>Disponibles</h3>
        <span class="number"><?= $stats['disponibles'] ?></span>
    </div>
    <div class="stat-card">
        <h3>Prestats</h3>
        <span class="number"><?= $stats['prestats'] ?></span>
    </div>
    <div class="stat-card">
        <h3>Reservats</h3>
        <span class="number"><?= $stats['reservats'] ?></span>
    </div>
    <div class="stat-card">
        <h3>Usuaris registrats</h3>
        <span class="number"><?= $totalUsuaris ?></span>
    </div>
    <div class="stat-card">
        <h3>Préstecs actius</h3>
        <span class="number"><?= $prestecsActius ?></span>
    </div>
    <div class="stat-card">
        <h3>Multes pendents</h3>
        <span class="number"><?= number_format($stats['multesPendents'], 2) ?> €</span>
    </div>
</div>

<h2>Distribució per tipus de material</h2>
<table class="table">
    <thead>
        <tr>
            <th>Tipus</th>
            <th>Quantitat</th>
            <th>Percentatge</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($stats['perTipus'] as $tipus => $quantitat): ?>
            <?php $percentatge = $stats['total'] > 0 ? round(($quantitat / $stats['total']) * 100, 1) : 0; ?>
            <tr>
                <td><?= htmlspecialchars($tipus) ?></td>
                <td><?= $quantitat ?></td>
                <td><?= $percentatge ?> %</td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>