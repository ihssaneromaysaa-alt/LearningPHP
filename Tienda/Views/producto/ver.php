<?php // detalle de un producto. recibe: $producto ?>
<h1><?= e($producto->getNombre()) ?></h1>
<p><?= e($producto->getDescripcion() ?? '') ?></p>

<?php if ($producto->enOferta()): ?>
    <p><del><?= number_format((float) $producto->getPrecio(), 2, ',', '.') ?> €</del> ¡Oferta!</p>
<?php endif; ?>

<p><strong><?= number_format((float) $producto->precioFinal(), 2, ',', '.') ?> €</strong></p>
<p>Stock: <?= $producto->getStock() ?></p>
<a href="<?= BASE_URL ?>producto">Volver</a>
