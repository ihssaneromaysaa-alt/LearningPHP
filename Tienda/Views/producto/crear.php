<?php
// formulario de alta. recibe: $errores y $datos (lo que escribió el usuario)
$errores ??= [];
$datos ??= [];
?>
<h1>Nuevo producto</h1>

<?php foreach ($errores as $error): ?>
    <p class="mensaje-error"><?= e($error) ?></p>
<?php endforeach; ?>

<form method="post" action="<?= BASE_URL ?>producto/crear">
    <label>Nombre <input type="text" name="nombre" value="<?= e($datos['nombre'] ?? '') ?>" required></label>
    <label>Descripción <textarea name="descripcion"><?= e($datos['descripcion'] ?? '') ?></textarea></label>
    <label>Id de categoría <input type="number" name="categoria_id" min="1" value="<?= e((string) ($datos['categoria_id'] ?? '')) ?>" required></label>
    <label>Precio <input type="number" name="precio" step="0.01" min="0" value="<?= e((string) ($datos['precio'] ?? '')) ?>" required></label>
    <label>Stock <input type="number" name="stock" min="0" value="<?= e((string) ($datos['stock'] ?? '0')) ?>" required></label>
    <button type="submit">Guardar</button>
</form>
