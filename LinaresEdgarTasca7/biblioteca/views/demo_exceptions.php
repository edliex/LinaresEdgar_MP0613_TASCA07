<?php
use App\Exceptions\EmailInvalidException;
use App\Exceptions\MaterialNoDisponibleException;
use App\Exceptions\MaterialNoPrestatException;
use App\Exceptions\MaterialNoTrobatException;
use App\Exceptions\UsuariNoTrobatException;
use App\Models\Usuari;

$proves = [];

// 1. MaterialNoTrobatException
try {
    $biblioteca->prestarMaterial(999, 1);
} catch (MaterialNoTrobatException $e) {
    $proves[] = ['MaterialNoTrobatException', 'Prestar material ID 999 (inexistent)', $e->getMessage()];
}

// 2. UsuariNoTrobatException
try {
    $biblioteca->cercarUsuari(999);
} catch (UsuariNoTrobatException $e) {
    $proves[] = ['UsuariNoTrobatException', 'Cercar usuari ID 999 (inexistent)', $e->getMessage()];
}

// 3. MaterialNoDisponibleException
try {
    $biblioteca->reservarMaterial(5, 1); // ID 5 és una revista
} catch (MaterialNoDisponibleException $e) {
    $proves[] = ['MaterialNoDisponibleException', 'Reservar una revista (ID 5)', (string) $e];
}

// 4. MaterialNoPrestatException
try {
    $biblioteca->retornarMaterial(2); // ID 2 està disponible, no prestat
} catch (MaterialNoPrestatException $e) {
    $proves[] = ['MaterialNoPrestatException', 'Retornar material ID 2 (no prestat)', $e->getMessage()];
}

// 5. EmailInvalidException
try {
    new Usuari(200, 'Test', 'correu-sense-arroba');
} catch (EmailInvalidException $e) {
    $proves[] = ['EmailInvalidException', 'Crear usuari amb email "correu-sense-arroba"', $e->getMessage()];
}
?>

<h1>Demo: Les 5 Excepcions Personalitzades</h1>

<table class="table">
    <thead>
        <tr>
            <th>Excepció</th>
            <th>Prova executada</th>
            <th>Missatge capturat</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($proves as [$nom, $prova, $missatge]): ?>
            <tr>
                <td><strong><?= htmlspecialchars($nom) ?></strong></td>
                <td><?= htmlspecialchars($prova) ?></td>
                <td><span class="badge-error"><?= htmlspecialchars($missatge) ?></span></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>