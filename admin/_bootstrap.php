<?php
require_once __DIR__ . "/../php/sesion.php";
if (session_status() !== PHP_SESSION_ACTIVE) {
    iniciarSesionSegura();
}
if (empty($_SESSION["id_personal"])) {
    header("Location: login.php");
    exit();
}
require_once __DIR__ . "/../php/conexion.php";

// Refresca el estado y los permisos en cada solicitud administrativa. Así,
// una cuenta desactivada o un permiso revocado surte efecto inmediatamente.
$stmtAcceso = dbPrepare(
    $conexion,
    "SELECT p.nombre, p.apellido, p.email, p.activo, r.nombre_rol,
            r.permiso_gestionar_roles, r.permiso_ver_finanzas,
            r.permiso_gestionar_aparatos, r.permiso_gestionar_clases,
            r.permiso_registrar_asistencia
       FROM personal p
       JOIN roles r ON r.id_rol = p.id_rol
      WHERE p.id_personal = ?
      LIMIT 1"
);
dbBindParam($stmtAcceso, "i", $_SESSION["id_personal"]);
dbExecute($stmtAcceso);
$accesoActual = dbFetchAssoc($stmtAcceso);
dbStmtClose($stmtAcceso);

if (!$accesoActual || (int)$accesoActual["activo"] !== 1) {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $cookie = session_get_cookie_params();
        setcookie(session_name(), "", time() - 42000, $cookie["path"], $cookie["domain"], $cookie["secure"], $cookie["httponly"]);
    }
    session_destroy();
    header("Location: login.php?error=cuenta_inactiva");
    exit();
}

$_SESSION["personal_nombre"] = $accesoActual["nombre"] . " " . $accesoActual["apellido"];
$_SESSION["personal_email"] = $accesoActual["email"];
$_SESSION["personal_rol"] = $accesoActual["nombre_rol"];
$_SESSION["permisos"] = [
    "gestionar_roles" => (bool)$accesoActual["permiso_gestionar_roles"],
    "ver_finanzas" => (bool)$accesoActual["permiso_ver_finanzas"],
    "gestionar_aparatos" => (bool)$accesoActual["permiso_gestionar_aparatos"],
    "gestionar_clases" => (bool)$accesoActual["permiso_gestionar_clases"],
    "registrar_asistencia" => (bool)$accesoActual["permiso_registrar_asistencia"],
];
dbClose($conexion);

function adminEscape($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}

function adminRequirePermission(string $permission): void
{
    if (empty($_SESSION["permisos"][$permission])) {
        http_response_code(403);
        exit("No tienes permiso para realizar esta operación.");
    }
}

function adminIsManager(): bool
{
    return !empty($_SESSION["permisos"]["gestionar_roles"]);
}

function adminCsrfToken(): string
{
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf_token"];
}

function adminVerifyCsrf(): void
{
    $token = $_POST["csrf_token"] ?? "";
    if (!is_string($token) || !hash_equals($_SESSION["csrf_token"] ?? "", $token)) {
        http_response_code(400);
        exit("La solicitud expiró. Recarga la página e inténtalo de nuevo.");
    }
}

function adminRedirect(string $page, string $status): never
{
    header("Location: " . $page . "?estado=" . rawurlencode($status));
    exit();
}
