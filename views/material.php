<?php
use App\Exceptions\MaterialNoTrobatException;
use App\Interfaces\Reservable;
use App\Models\DVD;
use App\Models\Llibre;
use App\Models\Revista;

$id = (int) ($_GET['id'] ?? 0);
$material = $biblioteca->cercarPerId($id);

if ($material === null) {
    throw new MaterialNoTrobatException("No existeix cap material amb ID {$id}.");
}

$usuaris = $biblioteca->getUsuaris();
$historial = $material->obtenirHistorial();
?>

<h1>Detall del Material #<?= $material->getId() ?></h1>
<p><strong>Resum (__toString):</strong> <?= htmlspecialchars((string) $material) ?></p>

<ul class="list-group">
    <li class="list-item"><strong>Tipus:</strong> <?= htmlspecialchars($material->getTipus()) ?></li>
    <li class="list-item"><strong>Títol:</strong> <?= htmlspecialchars($material->getTitol()) ?></li>
    <li class="list-item"><strong>Autor:</strong> <?= htmlspecialchars($material->getAutor()) ?></li>
    <li class="list-item"><strong>Any de publicació:</strong> <?= $material->getAnyPublicacio() ?></li>

    <?php if ($material instanceof Llibre): ?>
        <li class="list-item"><strong>Número de pàgines:</strong> <?= $material->getNumeroPagines() ?></li>
    <?php elseif ($material instanceof Revista): ?>
        <li class="list-item"><strong>Número d'edició:</strong> <?= $material->getNumeroEdicio() ?></li>
    <?php elseif ($material instanceof DVD): ?>
        <li class="list-item"><strong>Duració:</strong> <?= htmlspecialchars($material->getDuracioFormatada()) ?> (<?= $material->getDuracio() ?> min)</li>
    <?php endif; ?>

    <li class="list-item">
        <strong>Estat:</strong>
        <?= $material->isDisponible() ? '<span class="badge-ok">Disponible</span>' : '<span class="badge-error">Prestat</span>' ?>
    </li>

    <?php if ($material instanceof Reservable): ?>
        <li class="list-item">
            <strong>Reserva:</strong>
            <?= $material->estaReservat() ? 'Reservat per ' . htmlspecialchars($material->getUsuariReserva()) : 'Cap reserva activa' ?>
        </li>
    <?php endif; ?>
</ul>

<h2>Accions ràpides</h2>
<div style="display: flex; flex-wrap: wrap; gap: 16px; margin-bottom: 24px; align-items: center;">
    <form method="GET" action="index.php" style="display: flex; gap: 8px; align-items: center;">
        <input type="hidden" name="page" value="prestec">
        <input type="hidden" name="material_id" value="<?= $material->getId() ?>">
        <select name="usuari_id">
            <?php foreach ($usuaris as $u): ?>
                <option value="<?= $u->id ?>"><?= htmlspecialchars($u->nom) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn">Prestar</button>
    </form>

    <form method="GET" action="index.php" style="display: flex; gap: 8px; align-items: center;">
        <input type="hidden" name="page" value="reserva">
        <input type="hidden" name="material_id" value="<?= $material->getId() ?>">
        <select name="usuari_id">
            <?php foreach ($usuaris as $u): ?>
                <option value="<?= $u->id ?>"><?= htmlspecialchars($u->nom) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-secondary">Reservar</button>
    </form>

    <?php if (!$material->isDisponible()): ?>
        <a class="btn btn-danger" href="index.php?page=retorn&material_id=<?= $material->getId() ?>">Retornar material</a>
    <?php endif; ?>
</div>

<h2>Historial d'auditoria</h2>
<?php if (empty($historial)): ?>
    <p>Encara no hi ha accions registrades per a aquest material.</p>
<?php else: ?>
    <table class="table">
        <thead>
            <tr>
                <th>Data</th>
                <th>Acció</th>
                <th>Detalls</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($historial as $entrada): ?>
                <tr>
                    <td><?= htmlspecialchars($entrada['data']) ?></td>
                    <td><?= htmlspecialchars($entrada['accio']) ?></td>
                    <td><?= htmlspecialchars($entrada['detalls']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<p><a class="btn btn-secondary" href="index.php?page=materials">Tornar al catàleg</a></p>