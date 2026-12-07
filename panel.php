<?php
require_once __DIR__ . "/php/sesion.php";
iniciarSesionSegura();
if (empty($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit();
}
$nombre = htmlspecialchars($_SESSION["nombre"], ENT_QUOTES, "UTF-8");
$correo = htmlspecialchars($_SESSION["correo"], ENT_QUOTES, "UTF-8");
$plan = htmlspecialchars($_SESSION["membresia"], ENT_QUOTES, "UTF-8");
$estado = htmlspecialchars($_SESSION["estado_membresia"], ENT_QUOTES, "UTF-8");
$vencimiento = htmlspecialchars($_SESSION["vencimiento"], ENT_QUOTES, "UTF-8");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Essencial Gym | Mi cuenta</title>
    <link rel="stylesheet" href="css/tailwind.css?v=essencial-20261206">
    <link rel="stylesheet" href="css/global.css?v=essencial-20261206">
    <link rel="stylesheet" href="css/auth.css?v=essencial-20261206">
</head>
<body class="antialiased">
    <nav class="navbar">
        <a href="index.html" class="logo"><img class="logo-image" src="img/logo_essencial.jpeg" alt="Essencial Gym"></a>
        <ul class="nav-links">
            <li><form action="php/logout.php" method="post"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(obtenerTokenCsrf(), ENT_QUOTES, "UTF-8") ?>"><button class="btn btn-outline" type="submit">Cerrar sesión</button></form></li>
        </ul>
    </nav>
    <main class="auth-container">
        <section class="auth-card">
            <h2>Hola, <?= $nombre ?></h2>
            <p class="subtitle">Tu cuenta de Essencial Gym</p>
            <p><strong>Correo:</strong> <?= $correo ?></p>
            <p><strong>Membresía:</strong> <?= $plan ?></p>
            <p><strong>Estado:</strong> <?= $estado ?></p>
            <p><strong>Vigencia hasta:</strong> <?= $vencimiento ?></p>
        </section>
    </main>
</body>
</html>
