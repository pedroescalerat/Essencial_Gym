<?php
require_once __DIR__ . "/_bootstrap.php";
if (!adminIsManager()) { http_response_code(403); exit("Solo administración puede modificar membresías."); }
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    adminVerifyCsrf();
    if (($_POST["accion"] ?? "") === "actualizar") {
        $id = filter_var($_POST["id_membresia"] ?? null, FILTER_VALIDATE_INT);
        $nombre = trim($_POST["nombre_plan"] ?? "");
        $dias = filter_var($_POST["duracion_dias"] ?? null, FILTER_VALIDATE_INT);
        $precio = filter_var($_POST["precio"] ?? null, FILTER_VALIDATE_FLOAT);
        $clases = isset($_POST["incluye_clases"]) ? 1 : 0;
        if (!$id || $nombre === "" || strlen($nombre) > 80 || !$dias || $dias < 1 || $precio === false || $precio <= 0) {
            adminRedirect("membresias.php", "datos");
        }
        $stmt = dbPrepare($conexion, "UPDATE membresias SET nombre_plan=?,duracion_dias=?,precio=?,incluye_clases=? WHERE id_membresia=?");
        dbBindParam($stmt, "sidii", $nombre, $dias, $precio, $clases, $id);
        try {
            dbExecute($stmt);
            dbStmtClose($stmt);
            adminRedirect("membresias.php", "actualizada");
        } catch (PDOException $error) {
            dbStmtClose($stmt);
            error_log("Error al actualizar membresía: " . $error->getMessage());
            adminRedirect("membresias.php", "duplicada");
        }
    }
    $nombre = trim($_POST["nombre_plan"] ?? "");
    $dias = filter_var($_POST["duracion_dias"] ?? null, FILTER_VALIDATE_INT);
    $precio = filter_var($_POST["precio"] ?? null, FILTER_VALIDATE_FLOAT);
    $clases = isset($_POST["incluye_clases"]) ? 1 : 0;
    if ($nombre === "" || strlen($nombre) > 80 || !$dias || $dias < 1 || $precio === false || $precio <= 0) {
        adminRedirect("membresias.php", "datos");
    }
    $stmt = dbPrepare($conexion, "INSERT INTO membresias (nombre_plan,duracion_dias,precio,incluye_clases) VALUES (?,?,?,?)");
    dbBindParam($stmt, "sidi", $nombre, $dias, $precio, $clases);
    try {
        dbExecute($stmt);
        dbStmtClose($stmt);
        adminRedirect("membresias.php", "creada");
    } catch (PDOException $error) {
        dbStmtClose($stmt);
        error_log("Error al crear membresía: " . $error->getMessage());
        adminRedirect("membresias.php", "duplicada");
    }
}
$planes = dbQuery($conexion, "SELECT id_membresia,nombre_plan,duracion_dias,precio,incluye_clases FROM membresias ORDER BY duracion_dias,precio");
$tituloAdmin = "Membresías";
require __DIR__ . "/_header.php";
?>
<h1>Membresías</h1>
<p class="subtitle">El catálogo que se muestra en el portal público.</p>
<?php $mensajes=["creada"=>"Membresía creada.","actualizada"=>"Membresía actualizada.","datos"=>"Revisa nombre, duración y precio.","duplicada"=>"Ya existe una membresía con ese nombre."]; $estado=$_GET["estado"]??""; if(isset($mensajes[$estado])): ?><p class="admin-alert" role="status"><?= adminEscape($mensajes[$estado]) ?></p><?php endif; ?>
<section class="admin-panel"><h2>Agregar membresía</h2>
<form method="post" class="admin-form">
<input type="hidden" name="csrf_token" value="<?= adminEscape(adminCsrfToken()) ?>">
<div class="form-group"><label for="nombre_plan">Nombre</label><input class="admin-input" id="nombre_plan" name="nombre_plan" maxlength="80" required></div>
<div class="form-group"><label for="duracion_dias">Duración (días)</label><input class="admin-input" id="duracion_dias" name="duracion_dias" type="number" min="1" required></div>
<div class="form-group"><label for="precio">Precio (MXN)</label><input class="admin-input" id="precio" name="precio" type="number" min="0.01" step="0.01" required></div>
<label><input type="checkbox" name="incluye_clases"> Incluye clases</label><button class="btn btn-primary" type="submit">Crear</button></form></section>
<div class="admin-panel admin-table-wrap"><table class="admin-table"><thead><tr><th>Plan</th><th>Duración</th><th>Precio</th><th>Clases</th><th>Editar</th></tr></thead><tbody>
<?php while($p=dbFetchAssoc($planes)): ?><tr><td><?= adminEscape($p["nombre_plan"]) ?></td><td><?= (int)$p["duracion_dias"] ?> días</td><td>$<?= number_format((float)$p["precio"],2) ?></td><td><?= (int)$p["incluye_clases"] ? "Sí" : "No" ?></td><td><form method="post" class="admin-form">
<input type="hidden" name="csrf_token" value="<?= adminEscape(adminCsrfToken()) ?>"><input type="hidden" name="accion" value="actualizar"><input type="hidden" name="id_membresia" value="<?= (int)$p["id_membresia"] ?>">
<input class="admin-input" name="nombre_plan" maxlength="80" value="<?= adminEscape($p["nombre_plan"]) ?>" required>
<input class="admin-input" type="number" name="duracion_dias" min="1" value="<?= (int)$p["duracion_dias"] ?>" required>
<input class="admin-input" type="number" name="precio" min="0.01" step="0.01" value="<?= number_format((float)$p["precio"],2,'.','') ?>" required>
<label><input type="checkbox" name="incluye_clases" <?= (int)$p["incluye_clases"] ? "checked" : "" ?>> Clases</label>
<button class="btn btn-outline" type="submit">Guardar</button></form></td></tr><?php endwhile; ?>
</tbody></table></div>
<?php dbFreeResult($planes); dbClose($conexion); require __DIR__ . "/_footer.php"; ?>
