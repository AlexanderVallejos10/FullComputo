<?php require_once __DIR__ . "/../config.php"; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema Tienda</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/styles.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark navbar-gradient mb-4">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="dashboard.php">🛒 Sistema Tienda</a>
        <?php if (isset($_SESSION["user_id"])): ?>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="clientes.php">Clientes</a></li>
                <li class="nav-item"><a class="nav-link" href="productos.php">Productos</a></li>
                <li class="nav-item"><a class="nav-link" href="compras.php">Compras</a></li>
                <li class="nav-item"><a class="nav-link" href="inventario.php">Inventario</a></li>
            </ul>
            <span class="navbar-text me-3">
                👤 <?= esc(isset($_SESSION["username"]) ? $_SESSION["username"] : "") ?>
            </span>
            <a href="logout.php" class="btn btn-outline-light btn-animated">Cerrar sesión</a>
        </div>
        <?php endif; ?>
    </div>
</nav>
<div class="container mb-5">
