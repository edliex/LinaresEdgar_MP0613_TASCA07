<h1>S'ha produït un error</h1>

<div class="alert-error">
    <?= htmlspecialchars($error ?? 'Error desconegut.') ?>
</div>

<p style="margin-top: 16px;">
    <a class="btn btn-secondary" href="javascript:history.back()">Tornar enrere</a>
    <a class="btn" href="index.php">Anar a l'inici</a>
</p>