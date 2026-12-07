<?php
require_once __DIR__ . "/php/sesion.php";
iniciarSesionSegura();
header("Referrer-Policy: no-referrer");
header("X-Robots-Tag: noindex, nofollow");

$mensaje = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $correo = strtolower(trim((string)($_POST["correo"] ?? "")));
    if (!validarTokenCsrf()) {
        http_response_code(400);
        $mensaje = "El formulario expiró. Recarga la página e inténtalo de nuevo.";
    } else {
        $enlaceGenerico = "Si el correo corresponde a una cuenta, enviaremos instrucciones para restablecer la contraseña.";
        $mensaje = $enlaceGenerico;
        if (filter_var($correo, FILTER_VALIDATE_EMAIL) && strlen($correo) <= 100) {
            require_once __DIR__ . "/php/conexion.php";
            try {
                $stmt = dbPrepare($conexion, "SELECT id_usuario, email FROM usuarios WHERE email=? AND password_hash IS NOT NULL LIMIT 1");
                dbBindParam($stmt, "s", $correo);
                dbExecute($stmt);
                $usuario = dbFetchAssoc($stmt);
                dbStmtClose($stmt);

                if ($usuario) {
                    dbBeginTransaction($conexion);
                    $stmt = dbPrepare($conexion, "SELECT id_usuario FROM usuarios WHERE id_usuario=? FOR UPDATE");
                    dbBindParam($stmt, "i", $usuario["id_usuario"]);
                    dbExecute($stmt);
                    $usuarioBloqueado = dbFetchAssoc($stmt);
                    dbStmtClose($stmt);
                    if (!$usuarioBloqueado) {
                        throw new RuntimeException("La cuenta ya no está disponible.");
                    }

                    $stmt = dbPrepare($conexion, "SELECT COUNT(*) AS cantidad FROM recuperacion_contrasenas WHERE id_usuario=? AND fecha_creacion>=DATE_SUB(NOW(), INTERVAL 15 MINUTE)");
                    dbBindParam($stmt, "i", $usuario["id_usuario"]);
                    dbExecute($stmt);
                    $solicitudesRecientes = (int)dbFetchAssoc($stmt)["cantidad"];
                    dbStmtClose($stmt);

                    if ($solicitudesRecientes < 3) {
                        $stmt = dbPrepare($conexion, "UPDATE recuperacion_contrasenas SET usado_en=NOW() WHERE id_usuario=? AND usado_en IS NULL");
                        dbBindParam($stmt, "i", $usuario["id_usuario"]);
                        dbExecute($stmt);
                        dbStmtClose($stmt);

                        $token = bin2hex(random_bytes(32));
                        $hashToken = hash("sha256", $token);
                        $stmt = dbPrepare($conexion, "INSERT INTO recuperacion_contrasenas (id_usuario,token_hash,fecha_expiracion) VALUES (?,?,DATE_ADD(NOW(), INTERVAL 30 MINUTE))");
                        dbBindParam($stmt, "is", $usuario["id_usuario"], $hashToken);
                        dbExecute($stmt);
                        dbStmtClose($stmt);
                        dbCommit($conexion);

                        try {
                            $rutaConfig = getenv("ESSENCIAL_MAIL_CONFIG") ?: "C:/laragon/etc/apps/essencial/mail.php";
                            $configCorreo = is_file($rutaConfig) ? require $rutaConfig : null;
                            $baseUrl = is_array($configCorreo) ? rtrim((string)($configCorreo["base_url"] ?? ""), "/") : "";
                            $partesUrl = $baseUrl !== "" ? parse_url($baseUrl) : false;
                            if (!is_array($partesUrl) || !in_array($partesUrl["scheme"] ?? "", ["http", "https"], true)
                                || empty($partesUrl["host"]) || isset($partesUrl["user"]) || isset($partesUrl["pass"])) {
                                throw new RuntimeException("La URL pública de recuperación no está configurada.");
                            }
                            require_once __DIR__ . "/php/correo.php";
                            $url = $baseUrl . "/nueva_contrasena.php?token=" . rawurlencode($token);
                            enviarCorreoRestablecimiento((string)$usuario["email"], $url);
                        } catch (Throwable $errorCorreo) {
                            error_log("Essencial: no se pudo enviar el restablecimiento por correo.");
                        }
                    } else {
                        dbCommit($conexion);
                    }
                }
                dbClose($conexion);
            } catch (Throwable $error) {
                if (isset($conexion) && $conexion instanceof PDO) {
                    dbRollback($conexion);
                    dbClose($conexion);
                }
                error_log("Essencial: error al iniciar recuperación de contraseña.");
            }
        }
    }
}
$e = static fn($valor) => htmlspecialchars((string)$valor, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Recuperar contraseña | Essencial Gym</title>
    <link rel="stylesheet" href="css/tailwind.css?v=essencial-20261206">
    <link rel="stylesheet" href="css/global.css?v=essencial-20261206">
    <link rel="stylesheet" href="css/auth.css?v=essencial-20261206">
</head>
<body class="antialiased">
    <nav class="navbar">
        <a href="index.html" class="logo"><img class="logo-image" src="img/logo_essencial.jpeg" alt="Essencial Gym"></a>
        <a class="btn btn-outline" href="login.php">Volver a iniciar sesión</a>
    </nav>
    <main class="auth-container">
        <section class="auth-card mx-auto w-full">
            <h1>Recupera tu acceso</h1>
            <p class="subtitle">Te enviaremos un enlace de un solo uso que vence en 30 minutos.</p>
            <?php if ($mensaje !== ""): ?><p class="form-message" role="status"><?= $e($mensaje) ?></p><?php endif; ?>
            <form method="post" action="recuperar.php">
                <input type="hidden" name="csrf_token" value="<?= $e(obtenerTokenCsrf()) ?>">
                <div class="form-group">
                    <label for="correo">Correo electrónico</label>
                    <input type="email" id="correo" name="correo" maxlength="100" autocomplete="email" required>
                </div>
                <button class="btn btn-primary focus-visible:ring-2 focus-visible:ring-gym-gold" type="submit">Enviar instrucciones</button>
            </form>
        </section>
    </main>
    <footer><p>&copy; 2026 Essencial Gym. Todos los derechos reservados.</p></footer>
</body>
</html>
