<?php
declare(strict_types=1);

namespace Controllers;

use Core\Pages;
use Models\Producto;
use PDOException;
use Repositories\ProductoRepository;
use Repositories\ProductoRepositoryInterface;
use Requests\ProductoRequest;

// recibe las peticiones de productos y elige la vista
final class ProductoController
{
    private ProductoRepositoryInterface $productos;

    // recibe el repositorio o crea el normal
    public function __construct(?ProductoRepositoryInterface $productos = null)
    {
        $this->productos = $productos ?? new ProductoRepository();
    }

    // muestra el listado
    public function index(): void
    {
        new Pages()->render('producto/index', ['productos' => $this->productos->findAllActivos()]);
    }

    // muestra un producto o la página 404
    public function ver(string $id): void
    {
        $producto = $this->productos->findById((int) $id);

        if ($producto === null) {
            http_response_code(404);
            ErrorController::show_error404();
            return;
        }
        new Pages()->render('producto/ver', ['producto' => $producto]);
    }

    // muestra el formulario vacío
    public function create(): void
    {
        new Pages()->render('producto/crear');
    }

    // valida el formulario y guarda el producto
    public function store(): void
    {
        $request = new ProductoRequest($_POST);
        $datos = $request->datos();

        if (!$request->esValido()) {
            new Pages()->render('producto/crear', ['errores' => $request->errores(), 'datos' => $datos]);
            return;
        }

        $producto = new Producto(
            null,
            (int) $datos['categoria_id'],
            $datos['nombre'],
            $datos['descripcion'],
            $datos['precio'],
            null,
            (int) $datos['stock']
        );

        try {
            $id = $this->productos->create($producto);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            new Pages()->render('producto/crear', [
                'errores' => ['No se pudo guardar. Revisa que la categoría exista.'],
                'datos'   => $datos,
            ]);
            return;
        }

        // redirige para que al recargar no se guarde dos veces
        header('Location: ' . BASE_URL . 'producto/ver/' . $id);
        exit;
    }
}
