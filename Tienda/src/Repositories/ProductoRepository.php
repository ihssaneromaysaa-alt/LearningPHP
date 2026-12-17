<?php
declare(strict_types=1);

namespace Repositories;

use Core\DataBase;
use Models\Producto;

// aquí va todo el sql de los productos
final class ProductoRepository implements ProductoRepositoryInterface
{
    private DataBase $db;
    private const string COLUMNS = 'id, categoria_id, nombre, descripcion, precio, precio_oferta, stock, activo, imagen'; 

    // recibe la conexión o usa la de siempre
    public function __construct(?DataBase $db = null)
    {
        $this->db = $db ?? DataBase::getInstancia();
    }

    // devuelve los productos activos ordenados por nombre
    public function findAllActivos(): array
    {
        /*$this->db->execute('SELECT * FROM productos WHERE activo = 1 ORDER BY nombre');
        $filas = $this->db->fetchAll();
        return array_map($this->hydrate(...), $filas);*/

        $sql = 'SELECT '.self::COLUMNS.' FROM productos where activo = 1 ORDER BY nombre';
        $this->db->execute($sql);
        return array_map(
            fn(array $fila): Producto => $this->hydrate($fila),
            $this->db->fetchAll()
        );
    }

    // busca un producto por su id, null si no existe
    public function findById(int $id): ?Producto
    {
        $this->db->execute('SELECT * FROM productos WHERE id = :id', [
            ':id' =>['value' => $id]]);
        $rows = $this->db->fetchRow();
        return $rows === null ? null : $this->hydrate($rows[0]);
    }
    // convierte una fila de la base de datos en un objeto Producto
    private function hydrate(array $fila): Producto
    {
        return new Producto(
            id: (int) $fila['id'],
            categoriaId: (int) $fila['categoria_id'],
            nombre: $fila['nombre'],
            descripcion: $fila['descripcion'],
            precio: (string) $fila['precio'],
            precioOferta: $fila['precio_oferta'] !== null ? (string) $fila['precio_oferta'] : null,
            stock: (int) $fila['stock'],
            activo: (bool) $fila['activo'],
            imagen: $fila['imagen']
        );
    }

    // inserta un producto y devuelve su id
    public function create(Producto $producto): int
    {
        $this->db->execute(
            'INSERT INTO productos (categoria_id, nombre, descripcion, precio, stock)
             VALUES (:categoria_id, :nombre, :descripcion, :precio, :stock)',
            [
                ':categoria_id' => ['value' => $producto->getCategoriaId()],
                ':nombre'       => ['value' => $producto->getNombre()],
                ':descripcion'  => ['value' => $producto->getDescripcion()],
                ':precio'       => ['value' => $producto->getPrecio()],
                ':stock'        => ['value' => $producto->getStock()],
            ]
        );
        return $this->db->lastInsertId();
    }
}
