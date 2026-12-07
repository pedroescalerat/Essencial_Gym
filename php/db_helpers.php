<?php
declare(strict_types=1);

function dbQuery(PDO $conexion, string $sql): PDOStatement
{
    return $conexion->query($sql);
}

function dbPrepare(PDO $conexion, string $sql): PDOStatement
{
    return $conexion->prepare($sql);
}

function dbBindParam(PDOStatement $stmt, string $tipos, mixed ...$valores): void
{
    if (strlen($tipos) !== count($valores)) {
        throw new InvalidArgumentException('Cantidad de tipos y parámetros incompatible.');
    }
    foreach ($valores as $indice => $valor) {
        $tipo = $valor === null ? PDO::PARAM_NULL : match ($tipos[$indice]) {
            'i' => PDO::PARAM_INT,
            'b' => PDO::PARAM_LOB,
            default => PDO::PARAM_STR,
        };
        $stmt->bindValue($indice + 1, $valor, $tipo);
    }
}

function dbExecute(PDOStatement $stmt): bool
{
    return $stmt->execute();
}

function dbStmtGetResult(PDOStatement $stmt): PDOStatement
{
    return $stmt;
}

function dbFetchAssoc(PDOStatement|false|null $resultado): array|false
{
    return $resultado instanceof PDOStatement ? $resultado->fetch(PDO::FETCH_ASSOC) : false;
}

function dbFreeResult(PDOStatement|false|null $resultado): void
{
    if ($resultado instanceof PDOStatement) {
        $resultado->closeCursor();
    }
}

function dbStmtClose(PDOStatement $stmt): void
{
    $stmt->closeCursor();
}

function dbAffectedRows(PDOStatement $stmt): int
{
    return $stmt->rowCount();
}

function dbBeginTransaction(PDO $conexion): bool
{
    return $conexion->beginTransaction();
}

function dbCommit(PDO $conexion): bool
{
    return $conexion->commit();
}

function dbRollback(PDO $conexion): bool
{
    return $conexion->inTransaction() ? $conexion->rollBack() : false;
}

function dbClose(PDO $conexion): void
{
    // La conexión se libera al salir del ámbito que la creó.
}
?>
