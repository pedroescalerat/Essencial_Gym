<?php
require_once __DIR__ . "/php/sesion.php";
iniciarSesionSegura();
require_once __DIR__ . "/php/conexion.php";
require_once __DIR__ . "/repositories/MembresiaRepository.php";
$planes = (new MembresiaRepository($conexion))->listarPublicas();
dbClose($conexion);

$e = static fn($valor) => htmlspecialchars((string)$valor, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
$planSeleccionado = filter_input(INPUT_GET, "plan", FILTER_VALIDATE_INT) ?: null;
$errores = [
    "datos" => "Revisa los datos y usa una contraseña de al menos 12 caracteres.",
    "plan" => "Selecciona una membresía válida.",
    "duplicado" => "Ese correo ya está registrado.",
    "registro" => "No se pudo completar el registro. Verifica la base de datos e inténtalo de nuevo.",
];
$mensaje = $errores[$_GET["error"] ?? ""] ?? "";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Essencial Gym | Registro</title>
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
            <li><a href="login.php" class="btn btn-outline">Iniciar sesión</a></li>
        </ul>
    </nav>

    <main class="auth-container">
        <div class="auth-card mx-auto w-full">
            <h1>Crea tu cuenta</h1>
            <p class="subtitle">Únete a Essencial y comienza a entrenar hoy.</p>

            <?php if ($mensaje !== ""): ?>
                <p class="form-message" role="alert"><?= $e($mensaje) ?></p>
            <?php endif; ?>

            <?php if (!$planes): ?>
                <p role="status">No hay membresías disponibles. Contacta al gimnasio.</p>
            <?php else: ?>
                <form action="php/registrar.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= $e(obtenerTokenCsrf()) ?>">
                    <div class="form-group">
                        <label for="nombre">Nombre(s)</label>
                        <input type="text" id="nombre" name="nombre" maxlength="100" autocomplete="given-name" required>
                    </div>

                    <div class="form-group">
                        <label for="apellido">Apellidos</label>
                        <input type="text" id="apellido" name="apellido" maxlength="100" autocomplete="family-name" required>
                    </div>

                    <div class="form-group">
                        <label for="correo">Correo electrónico</label>
                        <input type="email" id="correo" name="correo" maxlength="100" autocomplete="email" required>
                    </div>

                    <div class="form-group">
                        <label for="telefono">Teléfono</label>
                        <input type="tel" id="telefono" name="telefono" maxlength="20" autocomplete="tel" required>
                    </div>

                    <div class="form-group">
                        <label for="id_membresia">Membresía</label>
                        <select id="id_membresia" name="id_membresia" required>
                            <?php foreach ($planes as $plan): ?>
                                <option value="<?= (int)$plan["id_membresia"] ?>"
                                    <?= $planSeleccionado === (int)$plan["id_membresia"] ? "selected" : "" ?>>
                                    <?= $e($plan["nombre_plan"]) ?> — $<?= number_format((float)$plan["precio"], 2) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="contrasena">Contraseña</label>
                        <input type="password" id="contrasena" name="contrasena"
                               minlength="12" maxlength="255" autocomplete="new-password" required>
                    </div>

                    <button type="submit" class="btn btn-primary focus-visible:ring-2 focus-visible:ring-gym-gold">Registrarme</button>
                </form>
            <?php endif; ?>

            <div class="auth-footer">
                ¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2026 Essencial Gym. Todos los derechos reservados.</p>
    </footer>
</body>
</html>
