<?php
declare(strict_types=1);

namespace Core;

use InvalidArgumentException;
use PDO;
use PDOException;
use PDOStatement;
use RuntimeException;

final class DataBase
{
    private static ?DataBase $instancia = null;
    private ?PDO $conexion;
    private ?PDOStatement $stmt = null;
    private readonly string $host;
    private readonly string $database;
    private readonly string $user;
    private readonly string $password;
    private readonly string $charset;
    private function __construct()
    {
        $this->host     = $_ENV['DB_HOST'];
        $this->database = $_ENV['DB_DATABASE'];
        $this->user     = $_ENV['DB_USER'];
        $this->password = $_ENV['DB_PASSWORD'];
        $this->charset  = $_ENV['DB_CHARSET'] ?? 'utf8mb4';

        $dsn = 'mysql:host=' . $this->host . ';dbname=' . $this->database . ';charset=' . $this->charset;

        try {
            $this->conexion = new PDO($dsn, $this->user, $this->password, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            throw new RuntimeException('no se pudo conectar con la base de datos', 0, $e);
        }

    }

    public static function getInstancia(): self
    {
        return self::$instancia ??= new self();
    }

    public function execute(string $sql, array $parametros = []): PDOStatement
    {
        if ($this->conexion === null) {
            throw new RuntimeException('La conexión está cerrada');
        }

        if (trim($sql) === '') {
            throw new InvalidArgumentException('La consulta SQL no puede estar vacía');
        }

        $this->stmt = $this->conexion->prepare($sql);

        foreach ($parametros as $clave => $data) {
            if (!is_array($data) || !array_key_exists('value', $data)) {
                throw new InvalidArgumentException(
                    "El parámetro '$clave' debe ser un array con la clave 'value'."
                );
            }

            $value = $data['value'];

            $type = $data['type'] ?? match (true) {
                is_int($value)  => PDO::PARAM_INT,
                is_bool($value) => PDO::PARAM_BOOL,
                is_null($value) => PDO::PARAM_NULL,
                default         => PDO::PARAM_STR,
            };

            $this->stmt->bindValue($clave, $value, $type);
        }

        $this->stmt->execute();

        return $this->stmt;
    }

    /** todos los registros del último execute() como array asociativo. */
    public function fetchAll(): array
    {
        if ($this->stmt === null) {
            return [];
        }

        $filas = $this->stmt->fetchAll(PDO::FETCH_ASSOC);
        $this->stmt->closeCursor();
        $this->stmt = null;

        return $filas;
    }

    /** siguiente registro del último execute(), o null si no quedan. */
    public function fetchRow(): ?array
    {
        if ($this->stmt === null) {
            return null;
        }

        $fila = $this->stmt->fetch(PDO::FETCH_ASSOC);

        if ($fila === false) {
            $this->stmt->closeCursor();
            $this->stmt = null;
            return null;
        }

        return $fila;
    }

    public function affectedRows(): int
    {
        return $this->stmt?->rowCount() ?? 0;
    }

    public function lastInsertId(): int
    {
        return (int) $this->conexion->lastInsertId();
    }

    public function beginTransaction(): void
    {
        $this->conexion->beginTransaction();
    }

    public function commit(): void
    {
        $this->conexion->commit();
    }

    public function rollBack(): void
    {
        $this->conexion->rollBack();
    }

    public function close(): void
    {
        $this->stmt = null;
        $this->conexion = null;
        self::$instancia = null;
    }

}