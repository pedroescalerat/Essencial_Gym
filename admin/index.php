<?php
require_once __DIR__ . "/_bootstrap.php";
$permisos = $_SESSION["permisos"] ?? [];
$esAdministrador = adminIsManager();
if (!$esAdministrador && !array_filter($permisos)) {
    http_response_code(403);
    exit("No tienes permiso para consultar el panel.");
}

$totales = [];
if ($esAdministrador) {
    $consultas = [
        "socios" => "SELECT COUNT(*) AS total FROM usuarios",
        "socios_activos" => "SELECT COUNT(*) AS total FROM usuarios WHERE estado_membresia='Activa' AND fecha_vencimiento>=CURRENT_DATE",
        "membresias" => "SELECT COUNT(*) AS total FROM membresias",
    ];
} else {
    $consultas = [];
}
if (!empty($permisos["gestionar_clases"])) {
    $consultas["clases"] = "SELECT COUNT(*) AS total FROM clases";
}
if (!empty($permisos["gestionar_aparatos"])) {
    $consultas["aparatos_mantenimiento"] = "SELECT COUNT(*) AS total FROM aparatos WHERE estado<>'Funcional'";
}
if (!empty($permisos["ver_finanzas"])) {
    $consultas["ingresos"] = "SELECT COALESCE(SUM(monto),0) AS total FROM registros WHERE tipo_registro='Pago Mensualidad'";
}
foreach ($consultas as $clave => $sql) {
    $fila = dbFetchAssoc(dbQuery($conexion, $sql));
    $totales[$clave] = $fila["total"];
}
dbClose($conexion);

$nombre = adminEscape($_SESSION["personal_nombre"] ?? "Personal");
$rol = adminEscape($_SESSION["personal_rol"] ?? "");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administración | Essencial Gym</title>
    <link rel="stylesheet" href="../css/tailwind.css?v=essencial-20261206">
    <link rel="stylesheet" href="../css/global.css?v=essencial-20261206">
    <link rel="stylesheet" href="admin.css?v=essencial-20261206">
</head>
<body class="antialiased">
    <nav class="navbar">
        <a href="../index.html" class="logo"><img class="logo-image" src="../img/logo_essencial.jpeg" alt="Essencial Gym"></a>
        <span><?= $nombre ?> · <?= $rol ?></span>
        <form action="logout.php" method="post">
            <input type="hidden" name="csrf_token" value="<?= adminEscape(obtenerTokenCsrf()) ?>">
            <button class="btn btn-outline" type="submit">Cerrar sesión</button>
        </form>
    </nav>
    <main class="admin-wrap">
        <header class="admin-head"><div><h1>Panel del gimnasio</h1><p class="subtitle">Resumen según los permisos de tu cuenta.</p></div></header>
        <section class="admin-grid" aria-label="Resumen">
            <?php if ($esAdministrador): ?>
                <article class="admin-tile">Socios<strong><?= (int)$totales["socios"] ?></strong></article>
                <article class="admin-tile">Membresías activas<strong><?= (int)$totales["socios_activos"] ?></strong></article>
                <article class="admin-tile">Planes<strong><?= (int)$totales["membresias"] ?></strong></article>
            <?php endif; ?>
            <?php if (isset($totales["clases"])): ?><article class="admin-tile">Clases<strong><?= (int)$totales["clases"] ?></strong></article><?php endif; ?>
            <?php if (isset($totales["aparatos_mantenimiento"])): ?><article class="admin-tile">Aparatos en revisión<strong><?= (int)$totales["aparatos_mantenimiento"] ?></strong></article><?php endif; ?>
            <?php if (isset($totales["ingresos"])): ?><article class="admin-tile">Pagos registrados<strong>$<?= number_format((float)$totales["ingresos"], 2) ?></strong></article><?php endif; ?>
        </section>
        <nav class="admin-links" aria-label="Módulos">
            <a class="btn btn-outline" href="../planes.php">Ver planes públicos</a>
            <?php if ($esAdministrador): ?><a class="btn btn-outline" href="roles.php">Roles y permisos</a><a class="btn btn-outline" href="usuarios.php">Socios y membresías</a><a class="btn btn-outline" href="membresias.php">Administrar planes</a><?php endif; ?>
            <?php if (!empty($permisos["gestionar_roles"])): ?><a class="btn btn-outline" href="personal.php">Personal</a><?php endif; ?>
            <?php if (!empty($permisos["gestionar_aparatos"])): ?><a class="btn btn-outline" href="aparatos.php">Aparatos</a><?php endif; ?>
            <?php if (!empty($permisos["gestionar_clases"])): ?><a class="btn btn-outline" href="clases.php">Clases</a><?php endif; ?>
            <?php if (!empty($permisos["registrar_asistencia"])): ?><a class="btn btn-primary" href="registros.php">Registrar entrada, clase o pago</a><?php endif; ?>
            <?php if (!empty($permisos["ver_finanzas"])): ?><a class="btn btn-outline" href="reportes.php">Reportes</a><?php endif; ?>
        </nav>
    </main>
</body>
</html>
