<?php
require_once __DIR__ . "/_bootstrap.php";
adminRequirePermission("gestionar_roles");
$mensaje = "";
$mensajes = [
    "creado" => "Rol creado.",
    "actualizado" => "Rol actualizado.",
    "datos" => "Revisa el nombre del rol.",
    "duplicado" => "Ya existe un rol con ese nombre.",
    "ultimo_admin" => "No puedes quitar el permiso de administración a la última cuenta administradora activa.",
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    adminVerifyCsrf();
    $accion = $_POST["accion"] ?? "crear";
    $id = filter_var($_POST["id_rol"] ?? null, FILTER_VALIDATE_INT);
    $nombre = trim($_POST["nombre_rol"] ?? "");
    $nombresPermisos = [
        "permiso_gestionar_roles",
        "permiso_ver_finanzas",
        "permiso_gestionar_aparatos",
        "permiso_gestionar_clases",
        "permiso_registrar_asistencia",
    ];
    $permisos = array_map(static fn($campo) => isset($_POST[$campo]) ? 1 : 0, $nombresPermisos);
    if ($nombre === "" || strlen($nombre) > 50 || ($accion === "actualizar" && !$id)) {
        adminRedirect("roles.php", "datos");
    }

    if ($accion === "actualizar" && $permisos[0] === 0) {
        $stmt = dbPrepare($conexion, "SELECT COUNT(*) AS cantidad FROM personal p JOIN roles r ON r.id_rol=p.id_rol WHERE p.activo=1 AND r.permiso_gestionar_roles=1 AND p.id_rol<>?");
        dbBindParam($stmt, "i", $id);
        dbExecute($stmt);
        $administradoresRestantes = (int)dbFetchAssoc(dbStmtGetResult($stmt))["cantidad"];
        dbStmtClose($stmt);
        if ($administradoresRestantes === 0) {
            adminRedirect("roles.php", "ultimo_admin");
        }
    }

    try {
        if ($accion === "actualizar") {
            $stmt = dbPrepare($conexion, "UPDATE roles SET nombre_rol=?, permiso_gestionar_roles=?, permiso_ver_finanzas=?, permiso_gestionar_aparatos=?, permiso_gestionar_clases=?, permiso_registrar_asistencia=? WHERE id_rol=?");
            $valores = array_merge([$nombre], $permisos, [$id]);
            dbBindParam($stmt, "siiiiii", ...$valores);
            dbExecute($stmt);
            dbStmtClose($stmt);
            adminRedirect("roles.php", "actualizado");
        }
        if ($accion !== "crear") {
            adminRedirect("roles.php", "datos");
        }
        $stmt = dbPrepare($conexion, "INSERT INTO roles (nombre_rol, permiso_gestionar_roles, permiso_ver_finanzas, permiso_gestionar_aparatos, permiso_gestionar_clases, permiso_registrar_asistencia) VALUES (?, ?, ?, ?, ?, ?)");
        dbBindParam($stmt, "siiiii", $nombre, ...$permisos);
        dbExecute($stmt);
        dbStmtClose($stmt);
        adminRedirect("roles.php", "creado");
    } catch (PDOException $error) {
        error_log("Error al guardar rol: " . $error->getMessage());
        adminRedirect("roles.php", (int)($error->errorInfo[1] ?? 0) === 1062 ? "duplicado" : "datos");
    }
}

$estado = $_GET["estado"] ?? "";
$mensaje = $mensajes[$estado] ?? "";
$roles = dbQuery($conexion, "SELECT id_rol,nombre_rol,permiso_gestionar_roles,permiso_ver_finanzas,permiso_gestionar_aparatos,permiso_gestionar_clases,permiso_registrar_asistencia FROM roles ORDER BY nombre_rol");
$tituloAdmin = "Roles";
require __DIR__ . "/_header.php";
?>
<h1>Roles y permisos</h1>
<p class="subtitle">Asigna permisos por función. Los roles con personal asociado no se eliminan.</p>
<?php if ($mensaje !== ""): ?><p class="admin-alert" role="status"><?= adminEscape($mensaje) ?></p><?php endif; ?>
<section class="admin-panel">
    <h2>Crear rol</h2>
    <form method="post" class="admin-form">
        <input type="hidden" name="csrf_token" value="<?= adminEscape(adminCsrfToken()) ?>">
        <div class="form-group"><label for="nombre_rol">Nombre</label><input class="admin-input" id="nombre_rol" name="nombre_rol" maxlength="50" required></div>
        <?php foreach (["permiso_gestionar_roles"=>"Gestionar personal y roles","permiso_ver_finanzas"=>"Ver reportes","permiso_gestionar_aparatos"=>"Gestionar aparatos","permiso_gestionar_clases"=>"Gestionar clases","permiso_registrar_asistencia"=>"Registrar operaciones"] as $campo=>$etiqueta): ?>
            <label><input type="checkbox" name="<?= adminEscape($campo) ?>" value="1"> <?= adminEscape($etiqueta) ?></label>
        <?php endforeach; ?>
        <button class="btn btn-primary" type="submit">Crear rol</button>
    </form>
</section>
<div class="admin-panel admin-table-wrap"><table class="admin-table"><thead><tr><th>Rol</th><th>Permisos</th><th>Guardar</th></tr></thead><tbody>
<?php while ($rol = dbFetchAssoc($roles)): ?>
    <tr><td colspan="3">
        <form method="post" class="admin-form">
            <input type="hidden" name="csrf_token" value="<?= adminEscape(adminCsrfToken()) ?>">
            <input type="hidden" name="accion" value="actualizar">
            <input type="hidden" name="id_rol" value="<?= (int)$rol["id_rol"] ?>">
            <div class="form-group"><label>Nombre</label><input class="admin-input" name="nombre_rol" maxlength="50" value="<?= adminEscape($rol["nombre_rol"]) ?>" required></div>
            <?php foreach (["permiso_gestionar_roles"=>"Administrar personal","permiso_ver_finanzas"=>"Reportes","permiso_gestionar_aparatos"=>"Aparatos","permiso_gestionar_clases"=>"Clases","permiso_registrar_asistencia"=>"Operaciones"] as $campo=>$etiqueta): ?>
                <label><input type="checkbox" name="<?= adminEscape($campo) ?>" value="1" <?= (int)$rol[$campo] === 1 ? "checked" : "" ?>> <?= adminEscape($etiqueta) ?></label>
            <?php endforeach; ?>
            <button class="btn btn-outline" type="submit">Guardar</button>
        </form>
    </td></tr>
<?php endwhile; ?>
</tbody></table></div>
<?php dbFreeResult($roles); dbClose($conexion); require __DIR__ . "/_footer.php"; ?>
