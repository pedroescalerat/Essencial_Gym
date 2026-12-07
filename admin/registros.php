<?php
require_once __DIR__ . "/_bootstrap.php";
adminRequirePermission("registrar_asistencia");
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    adminVerifyCsrf();
    $tipo = $_POST["tipo_registro"] ?? "";
    $idUsuario = filter_var($_POST["id_usuario"] ?? null, FILTER_VALIDATE_INT);
    $idClase = filter_var($_POST["id_clase"] ?? null, FILTER_VALIDATE_INT);
    if (!$idUsuario || !in_array($tipo, ["Entrada Gym","Asistencia Clase","Pago Mensualidad"], true)) {
        adminRedirect("registros.php", "datos");
    }
    try {
        dbBeginTransaction($conexion);
        $stmt = dbPrepare($conexion, "SELECT u.estado_membresia,u.fecha_vencimiento,u.id_membresia,m.duracion_dias,m.precio,m.incluye_clases FROM usuarios u LEFT JOIN membresias m ON m.id_membresia=u.id_membresia WHERE u.id_usuario=? FOR UPDATE");
        dbBindParam($stmt, "i", $idUsuario);
        dbExecute($stmt);
        $socio = dbFetchAssoc(dbStmtGetResult($stmt));
        dbStmtClose($stmt);
        if (!$socio) { throw new RuntimeException("Socio no encontrado."); }
        if ($tipo !== "Pago Mensualidad" && (
            $socio["estado_membresia"] !== "Activa"
            || empty($socio["fecha_vencimiento"])
            || $socio["fecha_vencimiento"] < date("Y-m-d")
        )) {
            throw new RuntimeException("El socio no tiene una membresía vigente.");
        }
        $monto = 0.0;
        $clase = null;
        if ($tipo === "Pago Mensualidad") {
            if (!$socio["id_membresia"]) { throw new RuntimeException("El socio no tiene membresía asignada."); }
            $monto = (float)$socio["precio"];
        } elseif ($tipo === "Asistencia Clase") {
            if (!$idClase || !(int)$socio["incluye_clases"]) { throw new RuntimeException("La membresía no incluye clases o falta seleccionar una clase."); }
            $stmt = dbPrepare($conexion, "SELECT cupo_maximo FROM clases WHERE id_clase=? FOR UPDATE");
            dbBindParam($stmt, "i", $idClase);
            dbExecute($stmt);
            $claseData = dbFetchAssoc(dbStmtGetResult($stmt));
            dbStmtClose($stmt);
            if (!$claseData) { throw new RuntimeException("La clase no existe."); }

            $stmt = dbPrepare($conexion, "SELECT COUNT(*) AS inscritos FROM registros WHERE id_clase=? AND tipo_registro='Asistencia Clase' AND DATE(fecha_hora)=CURRENT_DATE");
            dbBindParam($stmt, "i", $idClase);
            dbExecute($stmt);
            $inscritosHoy = (int)dbFetchAssoc(dbStmtGetResult($stmt))["inscritos"];
            dbStmtClose($stmt);
            if ($inscritosHoy >= (int)$claseData["cupo_maximo"]) { throw new RuntimeException("La clase ya alcanzó su cupo de hoy."); }

            $stmt = dbPrepare($conexion, "SELECT id_registro FROM registros WHERE id_usuario=? AND id_clase=? AND tipo_registro='Asistencia Clase' AND DATE(fecha_hora)=CURRENT_DATE LIMIT 1");
            dbBindParam($stmt, "ii", $idUsuario, $idClase);
            dbExecute($stmt);
            $asistenciaExistente = dbFetchAssoc(dbStmtGetResult($stmt));
            dbStmtClose($stmt);
            if ($asistenciaExistente) { throw new RuntimeException("El socio ya tiene asistencia registrada a esta clase hoy."); }
            $clase = $idClase;
        }
        $idPersonal = (int)$_SESSION["id_personal"];
        $stmt = dbPrepare($conexion, "INSERT INTO registros (tipo_registro,monto,id_usuario,id_clase,id_personal_registro) VALUES (?,?,?,?,?)");
        dbBindParam($stmt, "sdiii", $tipo, $monto, $idUsuario, $clase, $idPersonal);
        dbExecute($stmt);
        dbStmtClose($stmt);


        dbCommit($conexion);
        adminRedirect("registros.php", "guardado");
    } catch (Throwable $error) {
        dbRollback($conexion);
        error_log("Error en operación del gimnasio: " . $error->getMessage());
        adminRedirect("registros.php", "error");
    }
}
$usuarios = dbQuery($conexion, "SELECT id_usuario,nombre,apellido FROM usuarios ORDER BY nombre,apellido");
$clases = dbQuery($conexion, "SELECT id_clase,nombre_clase,horario FROM clases ORDER BY horario");
$historial = dbQuery($conexion, "SELECT r.fecha_hora,r.tipo_registro,r.monto,u.nombre,u.apellido,c.nombre_clase FROM registros r JOIN usuarios u ON u.id_usuario=r.id_usuario LEFT JOIN clases c ON c.id_clase=r.id_clase ORDER BY r.fecha_hora DESC LIMIT 50");
$tituloAdmin = "Registros"; require __DIR__ . "/_header.php";
?>
<h1>Operaciones</h1><p class="subtitle">Registra entradas, asistencias y pagos confirmados en efectivo.</p>
<?php if(($_GET["estado"]??"")==="guardado"): ?><p class="admin-alert" role="status">Operación registrada.</p><?php elseif(isset($_GET["estado"])): ?><p class="admin-alert" role="alert">No se pudo completar la operación. Revisa estado del socio, plan y cupo de la clase.</p><?php endif; ?>
<section class="admin-panel"><form method="post" class="admin-form">
<input type="hidden" name="csrf_token" value="<?= adminEscape(adminCsrfToken()) ?>">
<div class="form-group"><label>Operación</label><select class="admin-select" name="tipo_registro"><?php foreach(["Entrada Gym","Asistencia Clase","Pago Mensualidad"] as $t): ?><option><?= adminEscape($t) ?></option><?php endforeach; ?></select></div>
<div class="form-group"><label>Socio</label><select class="admin-select" name="id_usuario" required><?php while($u=dbFetchAssoc($usuarios)): ?><option value="<?= (int)$u["id_usuario"] ?>"><?= adminEscape($u["nombre"]." ".$u["apellido"]) ?></option><?php endwhile; ?></select></div>
<div class="form-group"><label>Clase (solo asistencia)</label><select class="admin-select" name="id_clase"><option value="">—</option><?php while($c=dbFetchAssoc($clases)): ?><option value="<?= (int)$c["id_clase"] ?>"><?= adminEscape($c["nombre_clase"]." ".$c["horario"]) ?></option><?php endwhile; ?></select></div>
<button class="btn btn-primary" type="submit">Registrar</button>
</form></section>
<div class="admin-panel admin-table-wrap"><h2>Últimos movimientos</h2><table class="admin-table"><thead><tr><th>Fecha</th><th>Socio</th><th>Tipo</th><th>Clase</th><th>Monto</th></tr></thead><tbody>
<?php while($r=dbFetchAssoc($historial)): ?><tr><td><?= adminEscape($r["fecha_hora"]) ?></td><td><?= adminEscape($r["nombre"]." ".$r["apellido"]) ?></td><td><?= adminEscape($r["tipo_registro"]) ?></td><td><?= adminEscape($r["nombre_clase"]??"—") ?></td><td>$<?= number_format((float)$r["monto"],2) ?></td></tr><?php endwhile; ?>
</tbody></table></div>
<?php dbFreeResult($usuarios); dbFreeResult($clases); dbFreeResult($historial); dbClose($conexion); require __DIR__ . "/_footer.php"; ?>
