<?php
$materialId = (int) ($_GET['material_id'] ?? 0);
$usuariId = (int) ($_GET['usuari_id'] ?? 0);

// Si falla qualsevol validació, llança una excepció que captura index.php
$prestec = $biblioteca->prestarMaterial($materialId, $usuariId);
$material = $prestec->getMaterial();
$usuari = $prestec->getUsuari();
?>

<h1>Préstec Realitzat</h1>

<div class="alert-ok">
    S'ha prestat <strong><?= htmlspecialchars($material->getTitol()) ?></strong> a
    <strong><?= htmlspecialchars($usuari->nom) ?></strong> correctament.
</div>

<p style="margin-top: 16px;">
    <a class="btn" href="index.php?page=usuari&id=<?= $usuari->id ?>">Veure perfil de l'usuari</a>
    <a class="btn btn-secondary" href="index.php?page=prestecs">Anar a préstecs actius</a>
</p>