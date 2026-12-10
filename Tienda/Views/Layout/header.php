<?php // cabecera común: abre el html y muestra el menú ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>css/style.css">
</head>
<body>
    <header>
        <strong>Tienda</strong>
        <nav>
            <a href="<?= BASE_URL ?>">Inicio</a>
            <a href="<?= BASE_URL ?>producto">Productos</a>
        </nav>
    </header>
    <main>
