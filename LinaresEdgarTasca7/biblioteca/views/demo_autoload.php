<?php
$totesLesClasses = get_declared_classes();
$classesApp = array_values(array_filter(
    $totesLesClasses,
    fn(string $classe): bool => str_starts_with($classe, 'App\\')
));
sort($classesApp);
?>

<h1>Demo: Autoloading PSR-4 amb Composer</h1>
<p>Classes del namespace <code>App\</code> carregades automàticament en aquesta petició (total: <strong><?= count($classesApp) ?></strong>):</p>

<ul class="list-group">
    <?php foreach ($classesApp as $classe): ?>
        <li class="list-item"><code><?= htmlspecialchars($classe) ?></code></li>
    <?php endforeach; ?>
</ul>