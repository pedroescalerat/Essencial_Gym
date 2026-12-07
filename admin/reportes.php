<?php
require_once __DIR__ . "/_bootstrap.php";
adminRequirePermission("ver_finanzas");

function ejecutarReporte(PDO $conexion, string $sql, string $tipos = "", array $parametros = []): array
{
    $stmt = $conexion->prepare($sql);
    if ($tipos !== "") {
        dbBindParam($stmt, $tipos, ...$parametros);
    }
    $stmt->execute();
    $filas = $stmt->columnCount() > 0 ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
    while ($stmt->nextRowset()) {
        if ($stmt->columnCount() > 0) {
            $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }
    $stmt->closeCursor();
    return $filas;
}

$e = static fn($valor) => htmlspecialchars((string)$valor, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
$desde = $_GET["desde"] ?? date("Y-m-01");
$hasta = $_GET["hasta"] ?? date("Y-m-d");
$reporte = $_GET["reporte"] ?? "resumen";
$estadoAparato = $_GET["estado_aparato"] ?? "En Mantenimiento";
$estadosAparato = ["Funcional", "En Mantenimiento", "Fuera de Servicio"];
$titulos = [
    "resumen" => "Resumen del gimnasio",
    "ganancias" => "Ganancias por período",
    "ingresos_membresia" => "Ingresos por membresía",
    "asistencias" => "Asistencias a clases",
    "carga_coaches" => "Carga de coaches",
    "aparatos" => "Estado de aparatos",
    "socios_sin_registros" => "Socios sin registros",
];
$filas = [];
$columnas = [];
$errorReporte = "";
$fechasValidas = preg_match('/^\d{4}-\d{2}-\d{2}$/', $desde)
    && preg_match('/^\d{4}-\d{2}-\d{2}$/', $hasta)
    && $desde <= $hasta
    && checkdate((int)substr($desde, 5, 2), (int)substr($desde, 8, 2), (int)substr($desde, 0, 4))
    && checkdate((int)substr($hasta, 5, 2), (int)substr($hasta, 8, 2), (int)substr($hasta, 0, 4));

if (!isset($titulos[$reporte])) {
    $errorReporte = "Selecciona un reporte válido.";
} elseif (in_array($reporte, ["resumen", "ganancias", "ingresos_membresia", "asistencias"], true) && !$fechasValidas) {
    $errorReporte = "Selecciona un rango de fechas válido.";
} elseif ($reporte === "aparatos" && !in_array($estadoAparato, $estadosAparato, true)) {
    $errorReporte = "Selecciona un estado de aparato válido.";
} else {
    try {
        switch ($reporte) {
            case "resumen":
                dbQuery($conexion, "SET @reporte_socios=NULL, @reporte_ingresos=NULL, @reporte_asistencias=NULL");
                ejecutarReporte($conexion, "CALL sp_reporte_resumen_gimnasio(?, ?, @reporte_socios, @reporte_ingresos, @reporte_asistencias)", "ss", [$desde, $hasta]);
                $resultado = dbQuery($conexion, "SELECT @reporte_socios AS socios_activos, @reporte_ingresos AS ingresos_totales, @reporte_asistencias AS asistencias_totales");
                $filas = [dbFetchAssoc($resultado)];
                dbFreeResult($resultado);
                break;
            case "ganancias":
                $filas = ejecutarReporte($conexion, "CALL sp_reporte_ganancias_periodo(?, ?)", "ss", [$desde, $hasta]);
                break;
            case "ingresos_membresia":
                $filas = ejecutarReporte($conexion, "CALL sp_reporte_ingresos_por_membresia(?, ?)", "ss", [$desde, $hasta]);
                break;
            case "asistencias":
                $filas = ejecutarReporte($conexion, "CALL sp_reporte_asistencias_clase(?, ?)", "ss", [$desde, $hasta]);
                break;
            case "carga_coaches":
                $filas = ejecutarReporte($conexion, "CALL sp_reporte_carga_coaches()");
                break;
            case "aparatos":
                $filas = ejecutarReporte($conexion, "CALL sp_reporte_aparatos_estado(?)", "s", [$estadoAparato]);
                break;
            case "socios_sin_registros":
                $filas = ejecutarReporte($conexion, "CALL sp_reporte_socios_sin_registros()");
                break;
        }
        if ($filas) {
            $columnas = array_keys($filas[0]);
        }
    } catch (Throwable $error) {
        error_log("Error al ejecutar reporte " . $reporte . ": " . $error->getMessage());
        $errorReporte = "No se pudo generar el reporte. Verifica que los procedimientos estén instalados.";
    }
}

$etiquetas = [
    "socios_activos" => "Socios activos",
    "ingresos_totales" => "Ingresos totales",
    "asistencias_totales" => "Asistencias",
    "fecha" => "Fecha",
    "num_pagos" => "Pagos",
    "ingreso_total" => "Ingresos",
    "pago_promedio" => "Pago promedio",
    "nombre_plan" => "Membresía",
    "ingresos_plan" => "Ingresos",
    "porcentaje_total" => "Participación",
    "id_clase" => "ID de clase",
    "nombre_clase" => "Clase",
    "horario" => "Horario",
    "dias_semana" => "Días",
    "coach_asignado" => "Coach",
    "total_asistencias" => "Asistencias",
    "id_personal" => "ID de personal",
    "coach" => "Coach",
    "especialidad" => "Especialidad",
    "clases_asignadas" => "Clases asignadas",
    "asistencias_registradas" => "Asistencias registradas",
    "id_aparato" => "ID de aparato",
    "nombre" => "Aparato",
    "marca" => "Marca",
    "zona" => "Zona",
    "estado" => "Estado",
    "fecha_ultimo_mantenimiento" => "Último mantenimiento",
    "admin_responsable" => "Responsable",
    "id_usuario" => "ID de socio",
    "cliente" => "Socio",
    "email" => "Correo",
    "estado_membresia" => "Estado de membresía",
    "fecha_vencimiento" => "Vencimiento",
];
$columnasMonetarias = ["ingresos_totales", "ingreso_total", "pago_promedio", "ingresos_plan"];
$tituloAdmin = "Reportes";
require __DIR__ . "/_header.php";
?>
<h1>Reportes</h1>
<p class="subtitle">Los resultados se generan con los procedimientos almacenados de gimnasio_db.</p>
<section class="admin-panel">
    <form method="get" class="admin-form">
        <div class="form-group">
            <label for="reporte">Reporte</label>
            <select class="admin-select" id="reporte" name="reporte">
                <?php foreach ($titulos as $valor => $etiqueta): ?>
                    <option value="<?= $e($valor) ?>" <?= $reporte === $valor ? "selected" : "" ?>><?= $e($etiqueta) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group"><label for="desde">Desde</label><input class="admin-input" id="desde" name="desde" type="date" value="<?= $e($desde) ?>"></div>
        <div class="form-group"><label for="hasta">Hasta</label><input class="admin-input" id="hasta" name="hasta" type="date" value="<?= $e($hasta) ?>"></div>
        <div class="form-group">
            <label for="estado_aparato">Estado del aparato</label>
            <select class="admin-select" id="estado_aparato" name="estado_aparato">
                <?php foreach ($estadosAparato as $estado): ?>
                    <option value="<?= $e($estado) ?>" <?= $estadoAparato === $estado ? "selected" : "" ?>><?= $e($estado) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button class="btn btn-primary" type="submit">Consultar</button>
    </form>
</section>
<section class="admin-panel admin-table-wrap">
    <h2><?= $e($titulos[$reporte] ?? "Reporte") ?></h2>
    <?php if ($errorReporte !== ""): ?>
        <p class="admin-alert" role="alert"><?= $e($errorReporte) ?></p>
    <?php elseif (!$filas): ?>
        <p role="status">No hay resultados para los filtros seleccionados.</p>
    <?php else: ?>
        <table class="admin-table"><thead><tr>
            <?php foreach ($columnas as $columna): ?><th><?= $e($etiquetas[$columna] ?? ucwords(str_replace("_", " ", $columna))) ?></th><?php endforeach; ?>
        </tr></thead><tbody>
            <?php foreach ($filas as $fila): ?><tr>
                <?php foreach ($columnas as $columna): ?>
                    <?php $valor = $fila[$columna] ?? "—"; if (in_array($columna, $columnasMonetarias, true) && is_numeric($valor)) { $valor = "$" . number_format((float)$valor, 2); } elseif ($columna === "porcentaje_total" && is_numeric($valor)) { $valor = number_format((float)$valor, 2) . "%"; } ?>
                    <td><?= $e($valor) ?></td>
                <?php endforeach; ?>
            </tr><?php endforeach; ?>
        </tbody></table>
    <?php endif; ?>
</section>
<?php dbClose($conexion); require __DIR__ . "/_footer.php"; ?>
