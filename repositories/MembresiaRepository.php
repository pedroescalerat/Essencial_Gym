<?php
declare(strict_types=1);

final class MembresiaRepository
{
    public function __construct(private PDO $conexion)
    {
    }

    public function listarPublicas(): array
    {
        $stmt = $this->conexion->query(
            "SELECT id_membresia, nombre_plan, duracion_dias, precio, incluye_clases
             FROM membresias
             ORDER BY duracion_dias, precio"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarDuracion(int $idMembresia): ?array
    {
        $stmt = $this->conexion->prepare(
            "SELECT id_membresia, duracion_dias
             FROM membresias
             WHERE id_membresia = :id_membresia"
        );
        $stmt->execute(["id_membresia" => $idMembresia]);
        $membresia = $stmt->fetch(PDO::FETCH_ASSOC);
        return $membresia ?: null;
    }
}
