<?php
require_once __DIR__ . "/_bootstrap.php";
if (!adminIsManager()) {
    http_response_code(403);
    exit("Solo administración puede cambiar el estado de socios.");
}
$mensaje = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    adminVerifyCsrf();
    $id = filter_var($_POST["id_usuario"] ?? null, FILTER_VALIDATE_INT);
    $estado = $_POST["estado"] ?? "";
    if (!$id || !in_array($estado, ["Activa", "Vencida", "Suspendida"], true)) {
        $mensaje = "Datos no válidos.";
    } else {
        $stmt = dbPrepare($conexion, "UPDATE usuarios SET estado_membresia = ? WHERE id_usuario = ?");
        dbBindParam($stmt, "si", $estado, $id);
        dbExecute($stmt);
        dbStmtClose($stmt);
        adminRedirect("usuarios.php", "guardado");
    }
}
$usuarios = dbQuery($conexion, "SELECT u.id_usuario,u.nombre,u.apellido,u.email,u.telefono,u.estado_membresia,u.fecha_vencimiento,m.nombre_plan FROM usuarios u LEFT JOIN membresias m ON m.id_membresia=u.id_membresia ORDER BY u.id_usuario DESC");
$tituloAdmin = "Socios";
require __DIR__ . "/_header.php";
?>
<h1>Socios</h1>
<p class="subtitle">Consulta cuentas y actualiza su estado de membresía. El historial no se elimina.</p>
<?php if (($_GET["estado"] ?? "") === "guardado"): ?><p class="admin-alert" role="status">Estado actualizado.</p><?php endif; ?>
<div class="admin-panel admin-table-wrap"><table class="admin-table">
<thead><tr><th>Socio</th><th>Correo</th><th>Membresía</th><th>Vence</th><th>Estado</th><th>Actualizar</th></tr></thead><tbody>
<?php while ($u = dbFetchAssoc($usuarios)): ?>
<tr><td><?= adminEscape($u["nombre"] . " " . $u["apellido"]) ?></td><td><?= adminEscape($u["email"] ?? "") ?></td><td><?= adminEscape($u["nombre_plan"] ?? "Sin membresía") ?></td><td><?= adminEscape($u["fecha_vencimiento"] ?? "—") ?></td><td><?= adminEscape($u["estado_membresia"]) ?></td><td>
<form method="post" class="admin-form" action="usuarios.php">
<input type="hidden" name="csrf_token" value="<?= adminEscape(adminCsrfToken()) ?>">
<input type="hidden" name="id_usuario" value="<?= (int)$u["id_usuario"] ?>">
<select class="admin-select" name="estado" aria-label="Estado" required>
<?php foreach (["Activa","Vencida","Suspendida"] as $estado): ?><option value="<?= $estado ?>" <?= $u["estado_membresia"] === $estado ? "selected" : "" ?>><?= $estado ?></option><?php endforeach; ?>
</select><button class="btn btn-primary" type="submit">Guardar</button>
</form></td></tr>
<?php endwhile; ?>
</tbody></table></div>
<?php dbFreeResult($usuarios); dbClose($conexion); require __DIR__ . "/_footer.php"; ?>
