<?php // listado de productos. recibe: $productos ?>
<h1>Productos</h1>
<a href="<?= BASE_URL ?>producto/crear">Nuevo producto</a>

<?php if (empty($productos)): ?>
    <p>No hay productos.</p>
<?php else: ?>
    <table>
        <tr><th>Nombre</th><th>Precio</th><th>Stock</th><th></th></tr>
        <?php foreach ($productos as $producto): ?>
            <tr>
                <td><?= e($producto->getNombre()) ?></td>
                <td><?= number_format((float) $producto->precioFinal(), 2, ',', '.') ?> €</td>
                <td><?= $producto->getStock() ?></td>
                <td><a href="<?= BASE_URL ?>producto/ver/<?= $producto->getId() ?>">Ver</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
