<?php
require_once __DIR__ . "/php/sesion.php";
iniciarSesionSegura();
header("Referrer-Policy: no-referrer");
header("X-Robots-Tag: noindex, nofollow");
require_once __DIR__ . "/php/conexion.php";

$token = (string)($_POST["token"] ?? $_GET["token"] ?? "");
$tokenValido = preg_match('/\A[a-f0-9]{64}\z/', $token) === 1;
$hashToken = $tokenValido ? hash("sha256", $token) : "";
$error = "";
$exito = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!validarTokenCsrf()) {
        http_response_code(400);
        $error = "El formulario expiró. Recarga la página e inténtalo de nuevo.";
    } else {
        $nueva = (string)($_POST["contrasena_nueva"] ?? "");
        $confirmar = (string)($_POST["confirmar_contrasena"] ?? "");
        if (!$tokenValido) {
            $error = "El enlace no es válido o ya venció. Solicita uno nuevo.";
        } elseif (strlen($nueva) < 12 || strlen($nueva) > 255) {
            $error = "La contraseña debe tener entre 12 y 255 caracteres.";
        } elseif (!hash_equals($nueva, $confirmar)) {
            $error = "La confirmación no coincide.";
        } else {
            try {
                dbBeginTransaction($conexion);
                $stmt = dbPrepare($conexion, "SELECT id_usuario FROM recuperacion_contrasenas WHERE token_hash=? AND usado_en IS NULL AND fecha_expiracion>NOW() LIMIT 1 FOR UPDATE");
                dbBindParam($stmt, "s", $hashToken);
                dbExecute($stmt);
                $recuperacion = dbFetchAssoc($stmt);
                dbStmtClose($stmt);
                if (!$recuperacion) {
                    dbRollback($conexion);
                    $error = "El enlace no es válido o ya venció. Solicita uno nuevo.";
                } else {
                    $hashContrasena = password_hash($nueva, PASSWORD_DEFAULT);
                    $stmt = dbPrepare($conexion, "UPDATE usuarios SET password_hash=? WHERE id_usuario=?");
                    dbBindParam($stmt, "si", $hashContrasena, $recuperacion["id_usuario"]);
                    dbExecute($stmt);
                    dbStmtClose($stmt);

                    $stmt = dbPrepare($conexion, "UPDATE recuperacion_contrasenas SET usado_en=NOW() WHERE id_usuario=? AND usado_en IS NULL");
                    dbBindParam($stmt, "i", $recuperacion["id_usuario"]);
                    dbExecute($stmt);
                    dbStmtClose($stmt);
                    dbCommit($conexion);
                    $exito = true;
                }
            } catch (Throwable $exception) {
                dbRollback($conexion);
                error_log("Essencial: no se pudo completar la recuperación de contraseña.");
                $error = "No se pudo actualizar la contraseña. Solicita un enlace nuevo e inténtalo otra vez.";
            }
        }
    }
} elseif ($tokenValido) {
    try {
        $stmt = dbPrepare($conexion, "SELECT id_recuperacion FROM recuperacion_contrasenas WHERE token_hash=? AND usado_en IS NULL AND fecha_expiracion>NOW() LIMIT 1");
        dbBindParam($stmt, "s", $hashToken);
        dbExecute($stmt);
        $tokenValido = (bool)dbFetchAssoc($stmt);
        dbStmtClose($stmt);
    } catch (Throwable $exception) {
        error_log("Essencial: no se pudo comprobar el enlace de recuperación.");
        $tokenValido = false;
    }
}
dbClose($conexion);

$e = static fn($valor) => htmlspecialchars((string)$valor, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nueva contraseña | Essencial Gym</title>
    <link rel="stylesheet" href="css/tailwind.css?v=essencial-20261206">
    <link rel="stylesheet" href="css/global.css?v=essencial-20261206">
    <link rel="stylesheet" href="css/auth.css?v=essencial-20261206">
</head>
<body class="antialiased">
    <nav class="navbar"><a href="index.html" class="logo"><img class="logo-image" src="img/logo_essencial.jpeg" alt="Essencial Gym"></a></nav>
    <main class="auth-container">
        <section class="auth-card mx-auto w-full">
            <?php if ($exito): ?>
                <h1>Contraseña actualizada</h1>
                <p class="subtitle">Ya puedes iniciar sesión con tu nueva contraseña.</p>
                <a class="btn btn-primary" href="login.php?restablecida=1">Ir a iniciar sesión</a>
            <?php elseif ($tokenValido): ?>
                <h1>Elige una contraseña nueva</h1>
                <p class="subtitle">Usa al menos 12 caracteres. El enlace se invalida después de guardar.</p>
                <?php if ($error !== ""): ?><p class="form-message" role="alert"><?= $e($error) ?></p><?php endif; ?>
                <form method="post" action="nueva_contrasena.php">
                    <input type="hidden" name="csrf_token" value="<?= $e(obtenerTokenCsrf()) ?>">
                    <input type="hidden" name="token" value="<?= $e($token) ?>">
                    <div class="form-group"><label for="contrasena_nueva">Nueva contraseña</label><input type="password" id="contrasena_nueva" name="contrasena_nueva" minlength="12" maxlength="255" autocomplete="new-password" required></div>
                    <div class="form-group"><label for="confirmar_contrasena">Confirma la contraseña</label><input type="password" id="confirmar_contrasena" name="confirmar_contrasena" minlength="12" maxlength="255" autocomplete="new-password" required></div>
                    <button class="btn btn-primary focus-visible:ring-2 focus-visible:ring-gym-gold" type="submit">Guardar contraseña</button>
                </form>
            <?php else: ?>
                <h1>Enlace no válido</h1>
                <p class="subtitle">El enlace venció, ya se utilizó o no existe. Solicita uno nuevo para continuar.</p>
                <a class="btn btn-primary" href="recuperar.php">Solicitar otro enlace</a>
            <?php endif; ?>
        </section>
    </main>
    <footer><p>&copy; 2026 Essencial Gym. Todos los derechos reservados.</p></footer>
</body>
</html>
