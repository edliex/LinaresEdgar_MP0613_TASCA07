<?php
$stats = $biblioteca->obtenirEstadistiques();
?>
<h1>Benvingut a <?= htmlspecialchars($biblioteca->getNom()) ?></h1>
<p>Resum general de l'estat actual del sistema.</p>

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
        <h3>Usuaris</h3>
        <span class="number"><?= count($biblioteca->getUsuaris()) ?></span>
    </div>
    <div class="stat-card">
        <h3>Multes pendents</h3>
        <span class="number"><?= number_format($stats['multesPendents'], 2) ?> €</span>
    </div>
</div>

<h2>Materials per tipus</h2>
<ul class="list-group">
    <li class="list-item">Llibres: <strong><?= $stats['perTipus']['Llibre'] ?></strong> — <a href="index.php?page=materials&type=llibre">Veure llibres</a></li>
    <li class="list-item">Revistes: <strong><?= $stats['perTipus']['Revista'] ?></strong> — <a href="index.php?page=materials&type=revista">Veure revistes</a></li>
    <li class="list-item">DVDs: <strong><?= $stats['perTipus']['DVD'] ?></strong> — <a href="index.php?page=materials&type=dvd">Veure DVDs</a></li>
</ul>