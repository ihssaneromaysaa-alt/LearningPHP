<?php
declare(strict_types=1);

namespace Requests;

// limpia y valida los datos del formulario de producto
final class ProductoRequest
{
    private array $datos;
    private array $errores = [];

    // limpia los datos recibidos y los valida
    public function __construct(array $post)
    {
        $this->datos = [];
        foreach (['nombre', 'descripcion', 'categoria_id', 'precio', 'stock'] as $campo) {
            $this->datos[$campo] = trim((string) ($post[$campo] ?? ''));
        }
        $this->validar();
    }

    // apunta un error por cada campo incorrecto
    private function validar(): void
    {
        if ($this->datos['nombre'] === '' || mb_strlen($this->datos['nombre']) > 150) {
            $this->errores['nombre'] = 'El nombre es obligatorio (máximo 150 caracteres).';
        }
        if (filter_var($this->datos['categoria_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
            $this->errores['categoria_id'] = 'La categoría no es válida.';
        }
        if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', $this->datos['precio'])) {
            $this->errores['precio'] = 'El precio no es válido.';
        }
        if (filter_var($this->datos['stock'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) === false) {
            $this->errores['stock'] = 'El stock no es válido.';
        }
    }

    // indica si no hay errores
    public function esValido(): bool { return $this->errores === []; }

    // devuelve los errores
    public function errores(): array { return $this->errores; }

    // devuelve los datos limpios
    public function datos(): array { return $this->datos; }
}
