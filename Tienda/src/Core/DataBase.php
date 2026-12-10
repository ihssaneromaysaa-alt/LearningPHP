<?php
declare(strict_types=1);

namespace Core;

use PDO;
use PDOException;
use PDOStatement;
use RuntimeException;

// única clase que habla con pdo
final class DataBase
{
    private static ?DataBase $instancia = null;
    private ?PDO $conexion;

    // abre la conexión con los datos de config/database.php
    private function __construct()
    {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_DATABASE . ';charset=' . DB_CHARSET;

        try {
            $this->conexion = new PDO($dsn, DB_USER, DB_PASSWORD, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            throw new RuntimeException('no se pudo conectar con la base de datos', 0, $e);
        }
    }

    // devuelve siempre el mismo objeto (patrón singleton)
    public static function getInstancia(): self
    {
        return self::$instancia ??= new self();
    }

    // prepara y ejecuta una consulta con sus parámetros
    public function execute(string $sql, array $parametros = []): PDOStatement
    {
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute($parametros);
        return $stmt;
    }

    // devuelve todas las filas
    public function fetchAll(string $sql, array $parametros = []): array
    {
        return $this->execute($sql, $parametros)->fetchAll();
    }

    // devuelve una fila o null si no hay ninguna
    public function fetchRow(string $sql, array $parametros = []): ?array
    {
        $fila = $this->execute($sql, $parametros)->fetch();
        return $fila === false ? null : $fila;
    }

    // devuelve cuántas filas ha cambiado una consulta
    public function affectedRows(string $sql, array $parametros = []): int
    {
        return $this->execute($sql, $parametros)->rowCount();
    }

    // devuelve el id del último registro insertado
    public function lastInsertId(): int
    {
        return (int) $this->conexion->lastInsertId();
    }

    // empieza una transacción
    public function beginTransaction(): void
    {
        $this->conexion->beginTransaction();
    }

    // confirma los cambios de la transacción
    public function commit(): void
    {
        $this->conexion->commit();
    }

    // deshace los cambios de la transacción
    public function rollBack(): void
    {
        $this->conexion->rollBack();
    }

    // cierra la conexión
    public function close(): void
    {
        $this->conexion = null;
        self::$instancia = null;
    }
}
