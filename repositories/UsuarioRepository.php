<?php
declare(strict_types=1);

final class UsuarioRepository
{
    public function __construct(private PDO $conexion)
    {
    }

    public function crearSocio(array $datos): void
    {
        $stmt = $this->conexion->prepare(
            "INSERT INTO usuarios
                (nombre, apellido, email, telefono, fecha_registro,
                 id_membresia, fecha_vencimiento, estado_membresia, password_hash)
             VALUES
                (:nombre, :apellido, :email, :telefono, CURRENT_DATE,
                 :id_membresia, :fecha_vencimiento, 'Vencida', :password_hash)"
        );
        $stmt->execute([
            "nombre" => $datos["nombre"],
            "apellido" => $datos["apellido"],
            "email" => $datos["email"],
            "telefono" => $datos["telefono"],
            "id_membresia" => $datos["id_membresia"],
            "fecha_vencimiento" => $datos["fecha_vencimiento"],
            "password_hash" => $datos["password_hash"],
        ]);
    }

    public function buscarParaAcceso(string $correo): ?array
    {
        $stmt = $this->conexion->prepare(
            "SELECT u.id_usuario, u.nombre, u.apellido, u.email, u.password_hash,
                    u.estado_membresia, u.fecha_vencimiento, m.nombre_plan
             FROM usuarios u
             LEFT JOIN membresias m ON m.id_membresia = u.id_membresia
             WHERE u.email = :email
             LIMIT 1"
        );
        $stmt->execute(["email" => $correo]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        return $usuario ?: null;
    }
}
