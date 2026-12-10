<?php
/** ARCHIVO DE ARRANQUE  */
declare(strict_types=1);

// Ruta absoluta a la raíz del proyecto.
define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/autoloader.php';
require BASE_PATH . '/config/config.php';
require BASE_PATH . '/config/database.php';
require BASE_PATH . '/config/routes.php';
require_once BASE_PATH . '/src/Core/helpers.php';

use Core\Router;

// atrapa cualquier error que nadie haya controlado
set_exception_handler(function (Throwable $e): void {
    error_log((string) $e);
    http_response_code(500);
    new Core\Pages()->render('error/error500');
});

// Evalúa la URL recibida y ejecuta la función/controlador asociado
Router::dispatch();
