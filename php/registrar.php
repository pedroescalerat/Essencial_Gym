<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Método no permitido.");
}

require_once __DIR__ . "/sesion.php";
iniciarSesionSegura();
if (!validarTokenCsrf()) {
    http_response_code(400);
    exit("La solicitud expiró. Recarga el formulario e inténtalo de nuevo.");
}

require_once __DIR__ . "/conexion.php";
require_once __DIR__ . "/../repositories/MembresiaRepository.php";
require_once __DIR__ . "/../repositories/UsuarioRepository.php";

$nombre = trim($_POST["nombre"] ?? "");
$apellido = trim($_POST["apellido"] ?? "");
$correo = strtolower(trim($_POST["correo"] ?? ""));
$telefono = trim($_POST["telefono"] ?? "");
$id_membresia = filter_var($_POST["id_membresia"] ?? null, FILTER_VALIDATE_INT);
$contrasena = $_POST["contrasena"] ?? "";

if (
    $nombre === "" || strlen($nombre) > 100 ||
    $apellido === "" || strlen($apellido) > 100 ||
    !filter_var($correo, FILTER_VALIDATE_EMAIL) || strlen($correo) > 100 ||
    $telefono === "" || strlen($telefono) > 20 ||
    !$id_membresia || strlen($contrasena) < 12
) {
    dbClose($conexion);
    header("Location: ../registro.php?error=datos");
    exit();
}

$transaccionIniciada = false;

try {
    $membresia = (new MembresiaRepository($conexion))->buscarDuracion((int)$id_membresia);

    if (!$membresia) {
        dbClose($conexion);
        header("Location: ../registro.php?error=plan");
        exit();
    }

    $fecha_vencimiento = null;
    $hash_contrasena = password_hash($contrasena, PASSWORD_DEFAULT);

    dbBeginTransaction($conexion);
    $transaccionIniciada = true;

    (new UsuarioRepository($conexion))->crearSocio([
        "nombre" => $nombre,
        "apellido" => $apellido,
        "email" => $correo,
        "telefono" => $telefono,
        "id_membresia" => (int)$id_membresia,
        "fecha_vencimiento" => $fecha_vencimiento,
        "password_hash" => $hash_contrasena,
    ]);

    dbCommit($conexion);
    dbClose($conexion);
    header("Location: ../login.php?registro=pendiente");
    exit();
} catch (PDOException $error) {
    if ($transaccionIniciada) {
        dbRollback($conexion);
    }
    error_log("Error al registrar usuario: " . $error->getMessage());
    dbClose($conexion);

    if ((int)($error->errorInfo[1] ?? 0) === 1062) {
        header("Location: ../registro.php?error=duplicado");
    } else {
        header("Location: ../registro.php?error=registro");
    }
    exit();
}
