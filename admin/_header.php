<?php
$tituloAdmin = $tituloAdmin ?? "Administración";
$adminNombre = adminEscape($_SESSION["personal_nombre"] ?? "Personal");
$adminPermisos = $_SESSION["permisos"] ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= adminEscape($tituloAdmin) ?> | Essencial Gym</title>
    <link rel="stylesheet" href="../css/tailwind.css?v=essencial-20261206">
    <link rel="stylesheet" href="../css/global.css?v=essencial-20261206">
    <link rel="stylesheet" href="admin.css?v=essencial-20261206">
</head>
<body class="antialiased">
<nav class="navbar">
    <a href="../index.html" class="logo"><img class="logo-image" src="../img/logo_essencial.jpeg" alt="Essencial Gym"></a>
    <span><?= $adminNombre ?> · <?= adminEscape($_SESSION["personal_rol"] ?? "") ?></span>
    <form action="logout.php" method="post"><input type="hidden" name="csrf_token" value="<?= adminEscape(adminCsrfToken()) ?>"><button class="btn btn-outline" type="submit">Cerrar sesión</button></form>
</nav>
<main class="admin-shell">
<nav class="admin-nav" aria-label="Administración">
    <a href="index.php">Resumen</a>
    <a href="cuenta.php">Mi contraseña</a>
    <?php if (adminIsManager()): ?>
        <a href="roles.php">Roles</a>
        <a href="usuarios.php">Socios</a>
        <a href="membresias.php">Membresías</a>
    <?php endif; ?>
    <?php if (!empty($adminPermisos["gestionar_roles"])): ?><a href="personal.php">Personal</a><?php endif; ?>
    <?php if (!empty($adminPermisos["gestionar_clases"])): ?><a href="clases.php">Clases</a><?php endif; ?>
    <?php if (!empty($adminPermisos["gestionar_aparatos"])): ?><a href="aparatos.php">Aparatos</a><?php endif; ?>
    <?php if (!empty($adminPermisos["registrar_asistencia"])): ?><a href="registros.php">Registros</a><?php endif; ?>
    <?php if (!empty($adminPermisos["ver_finanzas"])): ?><a href="reportes.php">Reportes</a><?php endif; ?>
</nav>
