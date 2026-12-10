<?php
declare(strict_types=1);

namespace Repositories;

use Models\Producto;

// contrato: qué se puede hacer con los productos
interface ProductoRepositoryInterface
{
    // devuelve los productos activos
    public function findAllActivos(): array;

    // busca un producto por su id
    public function findById(int $id): ?Producto;

    // guarda un producto nuevo y devuelve su id
    public function create(Producto $producto): int;
}
