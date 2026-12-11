<?php

/**
 * Punt d'entrada únic (router) de la Biblioteca Digital.
 * Gestiona l'autoloading, la persistència a la sessió, l'enrutament amb match i les excepcions.
 */

require_once __DIR__ . '/vendor/autoload.php'; // Sempre ABANS de session_start()

use App\Data\DataGenerator;
use App\Exceptions\MaterialNoDisponibleException;

session_start();

$page = $_GET['page'] ?? 'inici';

// Reinici de la sessió abans d'enviar cap HTML al navegador
if ($page === 'reset') {
    session_destroy();
    header('Location: index.php');
    exit;
}

if (!isset($_SESSION['biblioteca'])) {
    $_SESSION['biblioteca'] = DataGenerator::crear();
}

$biblioteca = $_SESSION['biblioteca'];
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($biblioteca->getNom()) ?></title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: system-ui, -apple-system, sans-serif; margin: 0; background: #f4f6f8; color: #222; }
        .navbar { background: #1e293b; padding: 12px 24px; display: flex; flex-wrap: wrap; gap: 14px; align-items: center; }
        .navbar a { color: #e2e8f0; text-decoration: none; font-weight: 500; font-size: 0.95rem; }
        .navbar a:hover { color: #38bdf8; }
        .subnav { background: #e2e8f0; padding: 8px 24px; display: flex; flex-wrap: wrap; gap: 12px; font-size: 0.85rem; }
        .subnav a { color: #334155; text-decoration: none; }
        .subnav a:hover { text-decoration: underline; }
        main { max-width: 1100px; margin: 24px auto; padding: 24px; background: #fff; border-radius: 8px; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
        h1, h2 { margin-top: 0; color: #0f172a; }
        .table { width: 100%; border-collapse: collapse; margin: 16px 0; }
        .table th, .table td { border: 1px solid #cbd5e1; padding: 10px 12px; text-align: left; }
        .table th { background: #f1f5f9; }
        .list-group { list-style: none; padding: 0; margin: 16px 0; }
        .list-item { padding: 10px 14px; border: 1px solid #e2e8f0; margin-bottom: -1px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 16px; margin: 16px 0; }
        .stat-card { background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px; padding: 16px; text-align: center; }
        .stat-card h3 { margin: 0 0 8px; font-size: 0.95rem; color: #475569; }
        .stat-card .number { font-size: 1.8rem; font-weight: 700; color: #0f172a; }
        .btn { display: inline-block; padding: 5px 10px; border-radius: 4px; background: #2563eb; color: #fff; text-decoration: none; font-size: 0.85rem; }
        .btn:hover { background: #1d4ed8; }
        .btn-danger { background: #dc2626; }
        .btn-danger:hover { background: #b91c1c; }
        .btn-secondary { background: #64748b; }
        .badge-ok { color: #15803d; font-weight: 600; }
        .badge-warn { color: #b45309; font-weight: 600; }
        .badge-error { color: #dc2626; font-weight: 600; }
        .alert-error { background: #fee2e2; border: 1px solid #ef4444; color: #991b1b; padding: 14px; border-radius: 6px; }
        .alert-ok { background: #dcfce7; border: 1px solid #22c55e; color: #166534; padding: 14px; border-radius: 6px; }
        pre { background: #0f172a; color: #e2e8f0; padding: 14px; border-radius: 6px; overflow-x: auto; }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="index.php">Inici</a>
        <a href="index.php?page=materials">Materials</a>
        <a href="index.php?page=usuaris">Usuaris</a>
        <a href="index.php?page=prestecs">Préstecs</a>
        <a href="index.php?page=reserves">Reserves</a>
        <a href="index.php?page=estadistiques">Estadístiques</a>
        <a href="index.php?page=auditoria">Auditoria</a>
    </nav>
    <div class="subnav">
        <strong>Demos:</strong>
        <a href="index.php?page=demo_magic">Mètodes màgics</a>
        <a href="index.php?page=demo_serialization">Serialització</a>
        <a href="index.php?page=demo_exceptions">Excepcions</a>
        <a href="index.php?page=demo_autoload">Autoload</a>
        <a href="index.php?page=reset" style="margin-left:auto; color:#dc2626;">Reiniciar dades</a>
    </div>
    <main>
        <?php
        try {
            $vista = match ($page) {
                'inici' => 'views/inici.php',
                'materials' => 'views/materials.php',
                'material' => 'views/material.php',
                'usuaris' => 'views/usuaris.php',
                'usuari' => 'views/usuari.php',
                'prestecs' => 'views/prestecs.php',
                'prestec' => 'views/prestec.php',
                'retorn' => 'views/retorn.php',
                'reserves' => 'views/reserves.php',
                'reserva' => 'views/reserva.php',
                'estadistiques' => 'views/estadistiques.php',
                'auditoria' => 'views/auditoria.php',
                'demo_magic' => 'views/demo_magic.php',
                'demo_serialization' => 'views/demo_serialization.php',
                'demo_exceptions' => 'views/demo_exceptions.php',
                'demo_autoload' => 'views/demo_autoload.php',
                default => 'views/404.php',
            };

            require $vista;
        } catch (MaterialNoDisponibleException $e) {
            $error = (string) $e; // Usa el __toString() personalitzat
            require 'views/error.php';
        } catch (Exception $e) {
            $error = $e->getMessage();
            require 'views/error.php';
        }
        ?>
    </main>
</body>
</html>