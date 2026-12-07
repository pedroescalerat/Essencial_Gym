<?php
require_once __DIR__ . "/../php/sesion.php";
iniciarSesionSegura();
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !validarTokenCsrf()) {
    http_response_code(400);
    exit("Solicitud no válida.");
}
$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), "", time() - 42000, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
}
session_destroy();
header("Location: login.php");
exit();
