<?php
use App\Models\Usuari;

$usuari = new Usuari(100, 'Clara Serra', 'clara@mail.com');
$usuari->afegirNotificacio('Préstec realitzat');
$usuari->afegirNotificacio('Recordatori de retorn');

$serialitzat = serialize($usuari);
$conteNotificacions = str_contains($serialitzat, 'notificacions');

$restaurat = unserialize($serialitzat);
$notificacionsDespres = $restaurat->obtenirNotificacions();
?>

<h1>Demo: Serialització (__sleep i __wakeup)</h1>

<h2>1. Estat abans de serialitzar</h2>
<ul class="list-group">
    <li class="list-item"><strong>Usuari:</strong> <?= htmlspecialchars((string) $usuari) ?></li>
    <li class="list-item"><strong>Notificacions afegides:</strong> 2 ("Préstec realitzat", "Recordatori de retorn")</li>
</ul>

<h2>2. Resultat de serialize($usuari)</h2>
<pre><?= htmlspecialchars($serialitzat) ?></pre>

<h2>3. Comprovació de __sleep() i __wakeup()</h2>
<ul class="list-group">
    <li class="list-item">
        <strong>Apareix "notificacions" dins el text serialitzat?</strong>
        <?= $conteNotificacions ? '<span class="badge-error">Sí (error)</span>' : '<span class="badge-ok">No (exclòs correctament per __sleep)</span>' ?>
    </li>
    <li class="list-item">
        <strong>Notificacions després de unserialize():</strong>
        <span class="badge-ok"><?= count($notificacionsDespres) ?> notificacions (reinicialitzat a array buit per __wakeup)</span>
    </li>
    <li class="list-item">
        <strong>Dades conservades:</strong> <?= htmlspecialchars((string) $restaurat) ?>
    </li>
</ul>