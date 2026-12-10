<?php
declare(strict_types=1);

namespace Models;

// representa un producto: solo datos y reglas simples, sin sql
final class Producto
{
    // recibe los datos del producto y los guarda en el objeto
    public function __construct(
        private ?int $id,
        private int $categoriaId,
        private string $nombre,
        private ?string $descripcion,
        private string $precio,
        private ?string $precioOferta = null,
        private int $stock = 0,
        private bool $activo = true,
        private ?string $imagen = null
    ) {
    }

    // crea un producto a partir de una fila de la base de datos
    public static function fromArray(array $fila): self
    {
        return new self(
            (int) $fila['id'],
            (int) $fila['categoria_id'],
            $fila['nombre'],
            $fila['descripcion'],
            (string) $fila['precio'],
            $fila['precio_oferta'] !== null ? (string) $fila['precio_oferta'] : null,
            (int) $fila['stock'],
            (bool) $fila['activo'],
            $fila['imagen']
        );
    }

    // devuelve el id (null si aún no está guardado)
    public function getId(): ?int { return $this->id; }

    // devuelve el id de su categoría
    public function getCategoriaId(): int { return $this->categoriaId; }

    // devuelve el nombre
    public function getNombre(): string { return $this->nombre; }

    // devuelve la descripción
    public function getDescripcion(): ?string { return $this->descripcion; }

    // devuelve el precio normal
    public function getPrecio(): string { return $this->precio; }

    // devuelve el precio de oferta (null si no tiene)
    public function getPrecioOferta(): ?string { return $this->precioOferta; }

    // devuelve las unidades disponibles
    public function getStock(): int { return $this->stock; }

    // indica si se muestra en el catálogo
    public function isActivo(): bool { return $this->activo; }

    // devuelve el nombre del fichero de imagen
    public function getImagen(): ?string { return $this->imagen; }

    // indica si el producto está en oferta
    public function enOferta(): bool
    {
        return $this->precioOferta !== null;
    }

    // devuelve el precio que paga el cliente
    public function precioFinal(): string
    {
        return $this->precioOferta ?? $this->precio;
    }
}
