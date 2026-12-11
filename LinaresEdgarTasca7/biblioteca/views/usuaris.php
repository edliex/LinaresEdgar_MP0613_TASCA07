<?php
$usuaris = $biblioteca->getUsuaris();
?>

<h1>Llistat d'Usuaris</h1>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Data de registre</th>
            <th>Préstecs actius</th>
            <th>Accions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($usuaris as $usuari): ?>
            <tr>
                <td>#<?= $usuari->id ?></td>
                <td><?= htmlspecialchars($usuari->nom) ?></td>
                <td><?= htmlspecialchars($usuari->email) ?></td>
                <td><?= $usuari->dataRegistre->format('d/m/Y H:i') ?></td>
                <td><?= $usuari->getNumeroMaterialsPrestats() ?></td>
                <td>
                    <a class="btn" href="index.php?page=usuari&id=<?= $usuari->id ?>">Veure perfil</a>
                    <a class="btn btn-secondary" href="index.php?page=usuari&id=<?= $usuari->id ?>&action=prestecs">Historial</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>