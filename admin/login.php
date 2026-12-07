<?php
require_once __DIR__ . "/../php/sesion.php";
iniciarSesionSegura();
require_once __DIR__ . "/../php/conexion.php";

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST" && !validarTokenCsrf()) {
    http_response_code(400);
    $error = "El formulario expiró. Inténtalo de nuevo.";
} elseif ($_SERVER["REQUEST_METHOD"] === "POST") {
    $correo = strtolower(trim($_POST["correo"] ?? ""));
    $contrasena = $_POST["contrasena"] ?? "";

    try {
        $sql = "SELECT p.id_personal, p.nombre, p.apellido, p.email, p.password_hash,
                       p.activo, r.nombre_rol, r.permiso_gestionar_roles,
                       r.permiso_ver_finanzas, r.permiso_gestionar_aparatos,
                       r.permiso_gestionar_clases, r.permiso_registrar_asistencia
                FROM personal p
                JOIN roles r ON r.id_rol = p.id_rol
                WHERE p.email = ? LIMIT 1";
        $stmt = dbPrepare($conexion, $sql);
        dbBindParam($stmt, "s", $correo);
        dbExecute($stmt);
        $personal = dbFetchAssoc(dbStmtGetResult($stmt));
        dbStmtClose($stmt);
        dbClose($conexion);

        if (
            $personal && (int)$personal["activo"] === 1 &&
            password_verify($contrasena, $personal["password_hash"])
        ) {
            session_regenerate_id(true);
            $_SESSION["id_personal"] = (int)$personal["id_personal"];
            $_SESSION["personal_nombre"] = $personal["nombre"] . " " . $personal["apellido"];
            $_SESSION["personal_email"] = $personal["email"];
            $_SESSION["personal_rol"] = $personal["nombre_rol"];
            $_SESSION["permisos"] = [
                "gestionar_roles" => (bool)$personal["permiso_gestionar_roles"],
                "ver_finanzas" => (bool)$personal["permiso_ver_finanzas"],
                "gestionar_aparatos" => (bool)$personal["permiso_gestionar_aparatos"],
                "gestionar_clases" => (bool)$personal["permiso_gestionar_clases"],
                "registrar_asistencia" => (bool)$personal["permiso_registrar_asistencia"],
            ];
            header("Location: index.php");
            exit();
        }
        $error = "Credenciales incorrectas o cuenta inactiva.";
    } catch (PDOException $exception) {
        error_log("Error de acceso de personal: " . $exception->getMessage());
        $error = "No se pudo validar el acceso. Revisa la configuración de la base de datos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Acceso de personal | Essencial Gym</title>
    <link rel="stylesheet" href="../css/tailwind.css?v=essencial-20261206">
    <link rel="stylesheet" href="../css/global.css?v=essencial-20261206">
    <link rel="stylesheet" href="../css/auth.css?v=essencial-20261206">
</head>
<body class="antialiased">
    <main class="auth-container">
        <section class="auth-card mx-auto w-full">
            <h1>Acceso de personal</h1>
            <p class="subtitle">Ingresa con una cuenta activa de personal.</p>
            <?php if ($error !== ""): ?>
                <p class="form-message" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></p>
            <?php endif; ?>
            <form method="POST" action="login.php">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(obtenerTokenCsrf(), ENT_QUOTES, "UTF-8") ?>">
                <div class="form-group">
                    <label for="correo">Correo</label>
                    <input id="correo" name="correo" type="email" autocomplete="username" required>
                </div>
                <div class="form-group">
                    <label for="contrasena">Contraseña</label>
                    <input id="contrasena" name="contrasena" type="password" autocomplete="current-password" required>
                </div>
                <button class="btn btn-primary focus-visible:ring-2 focus-visible:ring-gym-gold" type="submit">Entrar</button>
            </form>
            <div class="auth-footer"><a href="../index.html">Volver al sitio</a></div>
        </section>
    </main>
</body>
</html>
