<?php
require_once __DIR__ . "/_bootstrap.php";
if (empty($_SESSION["permisos"]["gestionar_roles"])) {
    http_response_code(403);
    exit("No tienes permiso para gestionar personal.");
}
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    adminVerifyCsrf();
    $accion = $_POST["accion"] ?? "";
    $id = filter_var($_POST["id_personal"] ?? null, FILTER_VALIDATE_INT);
    if ($accion === "estado" && $id) {
        $activo = filter_var($_POST["activo"] ?? null, FILTER_VALIDATE_INT);
        if (!in_array($activo, [0,1], true)) { adminRedirect("personal.php", "datos"); }
        if ($activo === 0) {
            $stmt = dbPrepare($conexion, "SELECT COUNT(*) AS cantidad FROM personal p JOIN roles r ON r.id_rol=p.id_rol WHERE p.activo=1 AND r.permiso_gestionar_roles=1 AND p.id_personal<>?");
            dbBindParam($stmt, "i", $id);
            dbExecute($stmt);
            $administradoresRestantes = (int)dbFetchAssoc(dbStmtGetResult($stmt))["cantidad"];
            dbStmtClose($stmt);
            if ($administradoresRestantes === 0) {
                adminRedirect("personal.php", "ultimo_admin");
            }
        }
        $stmt = dbPrepare($conexion, "UPDATE personal SET activo=? WHERE id_personal=?");
        dbBindParam($stmt, "ii", $activo, $id);
        dbExecute($stmt);
        dbStmtClose($stmt);
        adminRedirect("personal.php", "guardado");
    }
    if ($accion === "password" && $id) {
        $nueva = $_POST["contrasena"] ?? "";
        if (strlen($nueva) < 12 || strlen($nueva) > 255) {
            adminRedirect("personal.php", "password_datos");
        }
        $hash = password_hash($nueva, PASSWORD_DEFAULT);
        $stmt = dbPrepare($conexion, "UPDATE personal SET password_hash=? WHERE id_personal=? AND activo IN (0,1)");
        dbBindParam($stmt, "si", $hash, $id);
        dbExecute($stmt);
        $actualizados = dbAffectedRows($stmt);
        dbStmtClose($stmt);
        adminRedirect("personal.php", $actualizados === 1 ? "password_actualizada" : "password_datos");
    }
    $nombre=trim($_POST["nombre"]??""); $apellido=trim($_POST["apellido"]??"");
    $email=strtolower(trim($_POST["email"]??"")); $password=$_POST["contrasena"]??"";
    $telefono=trim($_POST["telefono"]??""); $especialidad=trim($_POST["especialidad"]??"");
    $rol=filter_var($_POST["id_rol"]??null,FILTER_VALIDATE_INT);
    if ($nombre==="" || strlen($nombre)>100 || $apellido==="" || strlen($apellido)>100 ||
        !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>100 ||
        strlen($telefono)>20 || strlen($especialidad)>100 || !$rol || strlen($password)<12) {
        adminRedirect("personal.php","datos");
    }
    $hash=password_hash($password,PASSWORD_DEFAULT);
    $stmt=dbPrepare($conexion,"INSERT INTO personal (nombre,apellido,email,password_hash,telefono,especialidad,activo,id_rol) VALUES (?,?,?,?,?,?,1,?)");
    dbBindParam($stmt,"ssssssi",$nombre,$apellido,$email,$hash,$telefono,$especialidad,$rol);
    try {
        dbExecute($stmt); dbStmtClose($stmt); adminRedirect("personal.php","creado");
    } catch(PDOException $error) {
        dbStmtClose($stmt); error_log("Error al crear personal: ".$error->getMessage()); adminRedirect("personal.php","duplicado");
    }
}
$roles=dbQuery($conexion,"SELECT id_rol,nombre_rol FROM roles ORDER BY nombre_rol");
$personal=dbQuery($conexion,"SELECT p.id_personal,p.nombre,p.apellido,p.email,p.telefono,p.especialidad,p.activo,r.nombre_rol FROM personal p JOIN roles r ON r.id_rol=p.id_rol ORDER BY p.apellido,p.nombre");
$tituloAdmin="Personal"; require __DIR__ . "/_header.php";
?>
<h1>Personal y roles</h1><p class="subtitle">Crea cuentas con contraseña cifrada y desactiva accesos sin borrar historial.</p>
<?php $msgs=["creado"=>"Cuenta creada.","guardado"=>"Estado de acceso actualizado.","datos"=>"Revisa los datos. La contraseña debe tener al menos 12 caracteres.","duplicado"=>"Ese correo ya pertenece a una cuenta.","password_actualizada"=>"Contraseña actualizada.","password_datos"=>"No se pudo actualizar la contraseña. Usa al menos 12 caracteres y verifica la cuenta.","ultimo_admin"=>"No puedes desactivar a la última cuenta administradora activa."]; $estado=$_GET["estado"]??""; if(isset($msgs[$estado])): ?><p class="admin-alert" role="status"><?= adminEscape($msgs[$estado]) ?></p><?php endif; ?>
<section class="admin-panel"><h2>Agregar personal</h2><form method="post" class="admin-form">
<input type="hidden" name="csrf_token" value="<?= adminEscape(adminCsrfToken()) ?>">
<div class="form-group"><label>Nombre</label><input class="admin-input" name="nombre" maxlength="100" required></div>
<div class="form-group"><label>Apellido</label><input class="admin-input" name="apellido" maxlength="100" required></div>
<div class="form-group"><label>Correo</label><input class="admin-input" type="email" name="email" maxlength="100" required></div>
<div class="form-group"><label>Teléfono</label><input class="admin-input" name="telefono" maxlength="20"></div>
<div class="form-group"><label>Especialidad</label><input class="admin-input" name="especialidad" maxlength="100"></div>
<div class="form-group"><label>Rol</label><select class="admin-select" name="id_rol" required><?php while($r=dbFetchAssoc($roles)): ?><option value="<?= (int)$r["id_rol"] ?>"><?= adminEscape($r["nombre_rol"]) ?></option><?php endwhile; ?></select></div>
<div class="form-group"><label>Contraseña inicial (12+ caracteres)</label><input class="admin-input" type="password" name="contrasena" minlength="12" autocomplete="new-password" required></div>
<button class="btn btn-primary" type="submit">Crear cuenta</button></form></section>
<div class="admin-panel admin-table-wrap"><table class="admin-table"><thead><tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Especialidad</th><th>Acceso</th><th>Estado</th><th>Restablecer contraseña</th></tr></thead><tbody>
<?php while($p=dbFetchAssoc($personal)): ?><tr><td><?= adminEscape($p["nombre"]." ".$p["apellido"]) ?></td><td><?= adminEscape($p["email"]) ?></td><td><?= adminEscape($p["nombre_rol"]) ?></td><td><?= adminEscape($p["especialidad"]??"—") ?></td><td><?= (int)$p["activo"]===1?"Activo":"Inactivo" ?></td><td><form method="post"><input type="hidden" name="csrf_token" value="<?= adminEscape(adminCsrfToken()) ?>"><input type="hidden" name="accion" value="estado"><input type="hidden" name="id_personal" value="<?= (int)$p["id_personal"] ?>"><input type="hidden" name="activo" value="<?= (int)$p["activo"]===1?0:1 ?>"><button class="btn btn-outline" type="submit"><?= (int)$p["activo"]===1?"Desactivar":"Activar" ?></button></form></td><td><form method="post" class="admin-form"><input type="hidden" name="csrf_token" value="<?= adminEscape(adminCsrfToken()) ?>"><input type="hidden" name="accion" value="password"><input type="hidden" name="id_personal" value="<?= (int)$p["id_personal"] ?>"><input class="admin-input" type="password" name="contrasena" minlength="12" maxlength="255" autocomplete="new-password" placeholder="Nueva contraseña (12+)" required><button class="btn btn-outline" type="submit">Actualizar</button></form></td></tr><?php endwhile; ?>
</tbody></table></div>
<?php dbFreeResult($roles); dbFreeResult($personal); dbClose($conexion); require __DIR__ . "/_footer.php"; ?>
