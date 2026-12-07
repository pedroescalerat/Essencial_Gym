<?php
require_once __DIR__ . "/php/sesion.php";
iniciarSesionSegura();
$mensajes = [
    "pendiente" => "Tu cuenta se creó. Paga tu membresía en recepción para activarla y poder iniciar sesión.",
    "credenciales" => "Correo, contraseña o membresía no válidos.",
    "servidor" => "No se pudo validar el acceso. Inténtalo de nuevo más tarde.",
    "csrf" => "El formulario expiró. Inténtalo de nuevo.",
    "restablecida" => "Tu contraseña se actualizó. Inicia sesión con la nueva contraseña.",
];
$mensaje = $mensajes[$_GET["error"] ?? ""] ?? "";
if (($_GET["registro"] ?? "") === "pendiente") {
    $mensaje = $mensajes["pendiente"];
}
$e = static fn($valor) => htmlspecialchars((string)$valor, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Essencial Gym | Iniciar sesión</title>
    <link rel="stylesheet" href="css/tailwind.css?v=essencial-20261206">
    <link rel="stylesheet" href="css/global.css?v=essencial-20261206">
    <link rel="stylesheet" href="css/auth.css?v=essencial-20261206">
</head>
<body class="antialiased">
    <nav class="navbar">
        <a href="index.html" class="logo"><img class="logo-image" src="img/logo_essencial.jpeg" alt="Essencial Gym"></a>
        <ul class="nav-links">
            <li><a href="index.html">Inicio</a></li>
            <li><a href="planes.php">Planes</a></li>
            <li><a href="registro.php" class="btn btn-primary">Inscribirse</a></li>
        </ul>
    </nav>
    <main class="auth-container">
        <section class="auth-card mx-auto w-full">
            <h1>Bienvenido de nuevo</h1>
            <p class="subtitle">Ingresa tus credenciales para acceder a tu cuenta.</p>
            <?php if ($mensaje !== ""): ?>
                <p class="form-message" role="status"><?= $e($mensaje) ?></p>
            <?php endif; ?>
            <form action="php/validar.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?= $e(obtenerTokenCsrf()) ?>">
                <div class="form-group">
                    <label for="correo">Correo electrónico</label>
                    <input type="email" id="correo" name="correo" placeholder="ejemplo@correo.com" autocomplete="username" maxlength="100" required>
                </div>
                <div class="form-group">
                    <label for="contrasena">Contraseña</label>
                    <input type="password" id="contrasena" name="contrasena" autocomplete="current-password" required>
                </div>
                <p class="auth-footer" style="margin: -.25rem 0 1rem; text-align: right"><a href="recuperar.php">¿Olvidaste tu contraseña?</a></p>
                <button type="submit" class="btn btn-primary focus-visible:ring-2 focus-visible:ring-gym-gold">Entrar</button>
            </form>
            <div class="auth-footer">¿Aún no eres socio? <a href="registro.php">Regístrate aquí</a></div>
        </section>
    </main>
    <footer><p>&copy; 2026 Essencial Gym. Todos los derechos reservados.</p></footer>
</body>
</html>
