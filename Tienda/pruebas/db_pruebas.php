<?php 
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
require BASE_PATH . '/autoloader.php';
require BASE_PATH . '/config/config.php';
require BASE_PATH . '/config/database.php';
require BASE_PATH . '/config/routes.php';
require_once BASE_PATH . '/src/Core/helpers.php';
use Core\DataBase;




$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_DATABASE . ';charset=' . DB_CHARSET;
try {
    $conexion = new PDO($dsn, DB_USER, DB_PASSWORD, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    throw new RuntimeException('no se pudo conectar con la base de datos', 0, $e);
}

echo "conexion realizada";

/**
 * 
 * primer ejemplo
 * 
 * try {
 *  $stmt = $conexion->query('SELECT nombre, precio FROM productos WHERE activo = 1');
 *  echo '<ul>';
 *  foreach ($stmt as $fila) {
 *  echo '<li>' . e($fila['nombre']) . ' - '
 *  . number_format((float) $fila['precio'], 2, ',', '.') . ' €</li>';
 *  }
 *  echo '</ul>';
 *  } catch (PDOException $e) {
 *  error_log('Error en la consulta: ' . $e->getMessage());
 *  echo 'No se pudo cargar el catálogo.';
 *  }

 */

/*

echo "<h1>bindValue</h1>";
$precioMaximo = 100;
$categoriaId = 2;
$stmt = $conexion->prepare(
 'SELECT id, nombre, precio
 FROM productos
 WHERE categoria_id = :categoria
 AND precio < :precio
 ORDER BY precio ASC'
);
$stmt->bindValue(':categoria', $categoriaId, PDO::PARAM_INT);
$stmt->bindValue(':precio', $precioMaximo, PDO::PARAM_STR);
$stmt->execute();
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC); // trae todos los valores resultantes en un array

foreach($productos as $producto){
    echo "<p>";
    print_r($producto);
    echo "</p>";

}

echo "<h1>bindParam</h1>";



$categoriaId = 1;
$stmt = $conexion->prepare(
 'SELECT id, nombre, precio
 FROM productos
 WHERE categoria_id = :categoria'
);
// Vinculamos la variable por referencia. 
$stmt->bindParam(':categoria', $categoriaId, PDO::PARAM_INT);

// Primera consulta: categoría 1 (Portátiles).
$stmt->execute();
$portatiles = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "<h2>primera consulta</h2>";
foreach($portatiles as $producto){
    echo "<p>";
    print_r($producto);
    echo "</p>";

}

// Cambiamos el valor de la variable.
// no hace falta que prepares de nuevo la consulta
$categoriaId = 2;
// Segunda consulta: categoría 2 (Periféricos).
$stmt->execute();
$perifericos = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "<h2>segunda consulta</h2>";

foreach($perifericos as $producto){
    echo "<p>";
    print_r($producto);
    echo "</p>";

}
    */

// ejemplo transaccion
/*
function transferir(PDO $conexion, int $origen, int $destino, string $importe): void
{
    if ($origen === $destino
    || !preg_match('/^\d{1,10}(\.\d{1,2})?$/', $importe)
    || (float) $importe <= 0) {
        throw new InvalidArgumentException('Datos de transferencia no válidos.');
    }
    try {
        $conexion->beginTransaction();
        // 1. Bloquear ambas cuentas, siempre en el mismo orden (por id)
        $stmt = $conexion->prepare(
            'SELECT id FROM demo_cuentas WHERE id IN (:a, :b) ORDER BY id FOR UPDATE'
        );
        $stmt->execute([':a' => $origen, ':b' => $destino]);
        if (count($stmt->fetchAll()) !== 2) {
            throw new RuntimeException('Alguna de las cuentas no existe.');
        }
        // 2. Restar al origen solo si hay saldo suficiente
        $stmt = $conexion->prepare(
            'UPDATE demo_cuentas SET saldo = saldo - :importe WHERE id = :id AND saldo >= :minimo'
        );
        $stmt->execute([':importe' => $importe, ':minimo' => $importe, ':id' => $origen]);
        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException('Saldo insuficiente en la cuenta de origen.');
        }
        // 3. Sumar al destino
        $stmt = $conexion->prepare('UPDATE demo_cuentas SET saldo = saldo + :importe WHERE id = :id');
        $stmt->execute([':importe' => $importe, ':id' => $destino]);
        $conexion->commit();
    } catch (Throwable $e) {
        if ($conexion->inTransaction()) {
            $conexion->rollBack();
        }
        throw $e; // la función que llama decide qué mostrar
    }
}

try {
    transferir($conexion, 1, 2, '100.00');
    echo 'Transferencia realizada.';
} catch (PDOException $e) {
error_log('Error en la transferencia: ' . $e->getMessage());
    echo 'No se pudo realizar la transferencia.';
} catch (InvalidArgumentException | RuntimeException $e) {
    echo e($e->getMessage()); // mensajes propios: seguros para el usuario
}*/
// sí lanza excepción
/*

$db = DataBase::getInstancia();

// Prueba 1: parámetro con valor array → debe lanzar InvalidArgumentException
try {
    $db->execute(
        'SELECT id, nombre FROM categorias WHERE id = :id',
        [':id' => ['value' => 1]]
    );
    echo 'FALLO: debería haber lanzado InvalidArgumentException' . PHP_EOL;
} catch (InvalidArgumentException $e) {
    echo 'OK: InvalidArgumentException lanzada correctamente (valor array)' . PHP_EOL;
}

// Prueba 2: tabla que no existe → debe lanzar PDOException
try {
    $db->execute('SELECT * FROM tabla_que_no_existe');
    echo 'FALLO: debería lanzar PDOException' . PHP_EOL;
} catch (PDOException $e) {
    echo 'OK: PDOException capturada (la clase no la oculta)' . PHP_EOL;
}

// Prueba 3: formato de parámetro (si tienes más validaciones)
try {
    $db->execute('SELECT id FROM categorias WHERE id = :x', [':x' => 5]);
    echo 'OK: parámetros con formato correcto aceptados' . PHP_EOL;
} catch (InvalidArgumentException $e) {
    echo 'FALLO: no debería lanzar InvalidArgumentException con formato correcto' . PHP_EOL;
}*/

/*
echo "<br>";
$db = DataBase::getInstancia();
$db->execute('SELECT id, nombre FROM categorias ORDER BY id');
$categorias = $db->fetchAll();
echo "<br>";

echo (count($categorias) >= 3 ? 'OK' : 'FALLO') . ': fetchAll devuelve las categorías' . PHP_EOL;
echo "<br>";

echo (isset($categorias[0]['nombre']) ? 'OK' : 'FALLO') . ': las filas son arrays asociativos' . PHP_EOL;
echo "<br>";

echo ($db->fetchAll() === [] ? 'OK' : 'FALLO') . ': sin consulta activa devuelve []' . PHP_EOL;
$db->execute('SELECT id FROM categorias ORDER BY id');
$n = 0;
while ($db->fetchRow() !== null) {
     $n++;
}
echo "<br>";

echo ($n === count($categorias) ? 'OK' : 'FALLO') . ': fetchRow recorre todas las filas' . PHP_EOL;*/

$db = DataBase::getInstancia();
/*
$db->execute('INSERT INTO categorias (nombre, descripcion) VALUES (:n, :d)',
 [':n' => ['value' => 'Prueba DataBase'], ':d' => ['value' => null]]);
$id = $db->lastInsertId();
echo ($id > 0 ? 'OK' : 'FALLO') . ': lastInsertId = ' . $id . PHP_EOL;
$db->execute('UPDATE categorias SET descripcion = :d WHERE id = :id',
 [':d' => ['value' => 'cambiada'], ':id' => ['value' => $id]]);
echo ($db->affectedRows() === 1 ? 'OK' : 'FALLO') . ': UPDATE afectó 1 fila' . PHP_EOL;
$db->execute('UPDATE categorias SET descripcion = :d WHERE id = :id',
 [':d' => ['value' => 'cambiada'], ':id' => ['value' => $id]]);
echo ($db->affectedRows() === 0 ? 'OK' : 'FALLO') . ': mismos valores = 0 filas' . PHP_EOL;
$db->execute('DELETE FROM categorias WHERE id = :id', [':id' => ['value' => $id]]);
echo ($db->affectedRows() === 1 ? 'OK' : 'FALLO') . ': DELETE afectó 1 fila' . PHP_EOL;

$db->close();
$nueva = DataBase::getInstancia();
echo ($nueva !== $db ? 'OK' : 'FALLO') . ': tras close() se crea una instancia nueva' . PHP_EOL;
try {
 $db->execute('SELECT 1');
 echo 'FALLO: la instancia cerrada debería lanzar excepción' . PHP_EOL;
} catch (RuntimeException $e) {
 echo 'OK: ' . $e->getMessage() . PHP_EOL;
}*/