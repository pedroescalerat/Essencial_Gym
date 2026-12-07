<?php
require_once __DIR__ . "/_bootstrap.php";
adminRequirePermission("gestionar_aparatos");
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    adminVerifyCsrf();
    $id = filter_var($_POST["id_aparato"] ?? null, FILTER_VALIDATE_INT);
    $estado = $_POST["estado"] ?? "";
    $validos = ["Funcional", "En Mantenimiento", "Fuera de Servicio"];
    if (!$id || !in_array($estado, $validos, true)) {
        adminRedirect("aparatos.php", "datos");
    }
    $responsable = (int)$_SESSION["id_personal"];
    $stmt = dbPrepare($conexion, "UPDATE aparatos SET estado=?, id_admin_responsable=? WHERE id_aparato=?");
    dbBindParam($stmt, "sii", $estado, $responsable, $id);
    dbExecute($stmt);
    dbStmtClose($stmt);
    adminRedirect("aparatos.php", "guardado");
}
$aparatos = dbQuery($conexion, "SELECT a.id_aparato,a.nombre,a.marca,a.zona,a.estado,a.fecha_ultimo_mantenimiento,p.nombre AS responsable FROM aparatos a LEFT JOIN personal p ON p.id_personal=a.id_admin_responsable ORDER BY a.nombre");
$tituloAdmin = "Aparatos";
require __DIR__ . "/_header.php";
?>
<h1>Aparatos</h1><p class="subtitle">Estado y mantenimiento del equipo.</p>
<?php if (($_GET["estado"] ?? "") === "guardado"): ?><p class="admin-alert" role="status">Aparato actualizado.</p><?php endif; ?>
<div class="admin-panel admin-table-wrap"><table class="admin-table"><thead><tr><th>Aparato</th><th>Marca</th><th>Zona</th><th>Estado</th><th>Último mantenimiento</th><th>Responsable</th><th>Actualizar</th></tr></thead><tbody>
<?php while($a=dbFetchAssoc($aparatos)): ?><tr><td><?= adminEscape($a["nombre"]) ?></td><td><?= adminEscape($a["marca"]) ?></td><td><?= adminEscape($a["zona"]) ?></td><td><?= adminEscape($a["estado"]) ?></td><td><?= adminEscape($a["fecha_ultimo_mantenimiento"] ?? "—") ?></td><td><?= adminEscape($a["responsable"] ?? "—") ?></td><td><form method="post" class="admin-form"><input type="hidden" name="csrf_token" value="<?= adminEscape(adminCsrfToken()) ?>"><input type="hidden" name="id_aparato" value="<?= (int)$a["id_aparato"] ?>"><select class="admin-select" name="estado"><?php foreach(["Funcional","En Mantenimiento","Fuera de Servicio"] as $op): ?><option <?= $a["estado"]===$op?"selected":"" ?>><?= $op ?></option><?php endforeach; ?></select><button class="btn btn-primary" type="submit">Guardar</button></form></td></tr><?php endwhile; ?>
</tbody></table></div>
<?php dbFreeResult($aparatos); dbClose($conexion); require __DIR__ . "/_footer.php"; ?>
