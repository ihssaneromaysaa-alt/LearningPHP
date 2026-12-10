<?php
declare(strict_types=1);

namespace Repositories;

use Core\DataBase;
use Models\Producto;

// aquí va todo el sql de los productos
final class ProductoRepository implements ProductoRepositoryInterface
{
    private DataBase $db;

    // recibe la conexión o usa la de siempre
    public function __construct(?DataBase $db = null)
    {
        $this->db = $db ?? DataBase::getInstancia();
    }

    // devuelve los productos activos ordenados por nombre
    public function findAllActivos(): array
    {
        $filas = $this->db->fetchAll('SELECT * FROM productos WHERE activo = 1 ORDER BY nombre');
        return array_map(Producto::fromArray(...), $filas);
    }

    // busca un producto por su id, null si no existe
    public function findById(int $id): ?Producto
    {
        $fila = $this->db->fetchRow('SELECT * FROM productos WHERE id = :id', [':id' => $id]);
        return $fila === null ? null : Producto::fromArray($fila);
    }

    // inserta un producto y devuelve su id
    public function create(Producto $producto): int
    {
        $this->db->execute(
            'INSERT INTO productos (categoria_id, nombre, descripcion, precio, stock)
             VALUES (:categoria_id, :nombre, :descripcion, :precio, :stock)',
            [
                ':categoria_id' => $producto->getCategoriaId(),
                ':nombre'       => $producto->getNombre(),
                ':descripcion'  => $producto->getDescripcion(),
                ':precio'       => $producto->getPrecio(),
                ':stock'        => $producto->getStock(),
            ]
        );
        return $this->db->lastInsertId();
    }
}
