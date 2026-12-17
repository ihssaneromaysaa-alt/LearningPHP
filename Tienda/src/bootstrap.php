<?php
/** ARCHIVO DE ARRANQUE  */
declare(strict_types=1);

// Ruta absoluta a la raíz del proyecto.
define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/vendor/autoload.php';
require BASE_PATH . '/config/config.php';
require BASE_PATH . '/config/routes.php';

use Core\Router;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(BASE_PATH);
$dotenv->safeLoad();
$dotenv->required(['DB_HOST', 'DB_DATABASE', 'DB_USER', 'DB_PASSWORD']);


// atrapa cualquier error que nadie haya controlado
set_exception_handler(function (Throwable $e): void {
    error_log((string) $e);
    http_response_code(500);
    new Core\Pages()->render('error/error500');
});

// Evalúa la URL recibida y ejecuta la función/controlador asociado
Router::dispatch();
