<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Método no permitido.");
}

require_once __DIR__ . "/sesion.php";
iniciarSesionSegura();
if (!validarTokenCsrf()) {
    header("Location: ../login.php?error=csrf");
    exit();
}
require_once __DIR__ . "/conexion.php";
require_once __DIR__ . "/../repositories/UsuarioRepository.php";

$correo = strtolower(trim($_POST["correo"] ?? ""));
$contrasena = $_POST["contrasena"] ?? "";

try {
    $usuario = (new UsuarioRepository($conexion))->buscarParaAcceso($correo);
    dbClose($conexion);
} catch (PDOException $error) {
    error_log("Error al validar usuario: " . $error->getMessage());
    if (isset($conexion) && $conexion instanceof PDO) {
        dbClose($conexion);
    }
    header("Location: ../login.php?error=servidor");
    exit();
}

$hash = $usuario["password_hash"] ?? "";
$membresiaVigente = $usuario
    && !empty($usuario["fecha_vencimiento"])
    && $usuario["fecha_vencimiento"] >= date("Y-m-d");

if (
    !$usuario || $hash === "" || !password_verify($contrasena, $hash) ||
    $usuario["estado_membresia"] !== "Activa" || !$membresiaVigente
) {
    header("Location: ../login.php?error=credenciales");
    exit();
}

session_regenerate_id(true);
$_SESSION["id_usuario"] = $usuario["id_usuario"];
$_SESSION["nombre"] = $usuario["nombre"] . " " . $usuario["apellido"];
$_SESSION["correo"] = $usuario["email"];
$_SESSION["membresia"] = $usuario["nombre_plan"] ?? "Sin membresía";
$_SESSION["estado_membresia"] = $usuario["estado_membresia"];
$_SESSION["vencimiento"] = $usuario["fecha_vencimiento"] ?? "Sin fecha";

header("Location: ../panel.php");
exit();
