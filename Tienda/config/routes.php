<?php
/** LISTA BLANCA DE RUTAS: solo las URLs registradas aquí son accesibles */

use Controllers\ProductoController;
use Core\Pages;
use Core\Router;

Router::add('get', '/', function () {
    new Pages()->render('inicio');
});

Router::add('get',  'producto',         [ProductoController::class, 'index']);
Router::add('get',  'producto/crear',   [ProductoController::class, 'create']);
Router::add('post', 'producto/crear',   [ProductoController::class, 'store']);
Router::add('get',  'producto/ver/:id', [ProductoController::class, 'ver']);
