<?php
use App\Models\Usuari;

$material = $biblioteca->cercarPerId(1);
$usuariDemo = new Usuari(99, 'Demo Usuari', 'demo@mail.com');
?>

<h1>Demo: Mètodes Màgics</h1>

<h2>1. __toString()</h2>
<ul class="list-group">
    <li class="list-item"><strong>Material:</strong> <?= htmlspecialchars((string) $material) ?></li>
    <li class="list-item"><strong>Usuari:</strong> <?= htmlspecialchars((string) $usuariDemo) ?></li>
</ul>

<h2>2. __call() a Biblioteca</h2>
<ul class="list-group">
    <li class="list-item"><code>$biblioteca->getNom()</code> &rarr; <strong><?= htmlspecialchars($biblioteca->getNom()) ?></strong></li>
    <li class="list-item"><code>count($biblioteca->getLlibres())</code> &rarr; <strong><?= count($biblioteca->getLlibres()) ?></strong></li>
    <li class="list-item"><code>count($biblioteca->getRevistes())</code> &rarr; <strong><?= count($biblioteca->getRevistes()) ?></strong></li>
    <li class="list-item"><code>count($biblioteca->getDVDs())</code> &rarr; <strong><?= count($biblioteca->getDVDs()) ?></strong></li>
    <li class="list-item">
        <code>$biblioteca->metodeInexistent()</code> &rarr;
        <?php
        try {
            $biblioteca->metodeInexistent();
        } catch (BadMethodCallException $e) {
            echo '<span class="badge-error">Capturat BadMethodCallException: ' . htmlspecialchars($e->getMessage()) . '</span>';
        }
        ?>
    </li>
</ul>

<h2>3. __get() i __set() a Usuari</h2>
<ul class="list-group">
    <li class="list-item"><code>$usuariDemo->nom</code> (__get) &rarr; <strong><?= htmlspecialchars($usuariDemo->nom) ?></strong></li>
    <li class="list-item"><code>$usuariDemo->email</code> (abans) &rarr; <strong><?= htmlspecialchars($usuariDemo->email) ?></strong></li>
    <?php $usuariDemo->email = 'nou.email@mail.com'; ?>
    <li class="list-item"><code>$usuariDemo->email = 'nou.email@mail.com'</code> (__set permès) &rarr; <span class="badge-ok"><?= htmlspecialchars($usuariDemo->email) ?></span></li>
    <li class="list-item">
        <code>$usuariDemo->nom = 'Hacker'</code> (__set NO permès) &rarr;
        <?php
        try {
            $usuariDemo->nom = 'Hacker';
        } catch (LogicException $e) {
            echo '<span class="badge-error">Capturat LogicException: ' . htmlspecialchars($e->getMessage()) . '</span>';
        }
        ?>
    </li>
</ul>