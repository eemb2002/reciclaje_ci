<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Dashboard'; ?></title>
    <link href="<?= base_url('bootstrap/css/bootstrap.min.css'); ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?= site_url('dashboard'); ?>">Reciclaje</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="<?= site_url('dashboard'); ?>">Inicio</a></li>
                <?php if(isset($rol) && $rol === 'admin'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('clientes'); ?>">Clientes</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('proveedores'); ?>">Proveedores</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('materiales'); ?>">Materiales</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('empleados'); ?>">Empleados</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('centros'); ?>">Centros de Acopio</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('transportes'); ?>">Transportes</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('recolecciones'); ?>">Recolecciones</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('pagos'); ?>">Pagos</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('usuarios'); ?>">Usuarios</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('recolecciones'); ?>">Mis Recolecciones</a></li>
                <?php endif; ?>
            </ul>
            <span class="navbar-text me-3">Hola, <?= $username ?> (<?= ucfirst($rol) ?>)</span>
            </span>
            <a href="<?= site_url('logout'); ?>" class="btn btn-outline-light">Salir</a>
        </div>
    </div>
</nav>
<div class="container mt-4">
