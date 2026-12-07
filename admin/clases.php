<?php
require_once __DIR__ . "/_bootstrap.php";
adminRequirePermission("gestionar_clases");
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    adminVerifyCsrf();
    $accion=$_POST["accion"]??"crear";
    $nombre=$_POST["nombre_clase"]??""; $horario=$_POST["horario"]??"";
    $dias=trim($_POST["dias_semana"]??""); $cupo=filter_var($_POST["cupo_maximo"]??null,FILTER_VALIDATE_INT);
    $coach=filter_var($_POST["id_coach"]??null,FILTER_VALIDATE_INT);
    if(!in_array($nombre,["Yoga","Pilates","Zumba"],true)||!preg_match('/^([01]\\d|2[0-3]):[0-5]\\d$/',$horario)||$dias===""||strlen($dias)>50||!$cupo||$cupo<1||$cupo>200||!$coach){
        adminRedirect("clases.php","datos");
    }
    $stmt=dbPrepare($conexion,"SELECT COUNT(*) AS valido FROM personal p JOIN roles r ON r.id_rol=p.id_rol WHERE p.id_personal=? AND p.activo=1 AND LOWER(r.nombre_rol) LIKE '%coach%'");
    dbBindParam($stmt,"i",$coach);
    dbExecute($stmt);
    $coachValido=(int)dbFetchAssoc(dbStmtGetResult($stmt))["valido"]===1;
    dbStmtClose($stmt);
    if(!$coachValido) adminRedirect("clases.php","datos");
    if($accion==="actualizar"){
        $id=filter_var($_POST["id_clase"]??null,FILTER_VALIDATE_INT);
        if(!$id) adminRedirect("clases.php","datos");
        $stmt=dbPrepare($conexion,"UPDATE clases SET nombre_clase=?,horario=?,dias_semana=?,cupo_maximo=?,id_coach=? WHERE id_clase=?");
        dbBindParam($stmt,"sssiii",$nombre,$horario,$dias,$cupo,$coach,$id);
        dbExecute($stmt); dbStmtClose($stmt); adminRedirect("clases.php","actualizada");
    }
    $stmt=dbPrepare($conexion,"INSERT INTO clases (nombre_clase,horario,dias_semana,cupo_maximo,id_coach) VALUES (?,?,?,?,?)");
    dbBindParam($stmt,"sssii",$nombre,$horario,$dias,$cupo,$coach);
    dbExecute($stmt); dbStmtClose($stmt); adminRedirect("clases.php","creada");
}
$coachResult=dbQuery($conexion,"SELECT p.id_personal,p.nombre,p.apellido FROM personal p JOIN roles r ON r.id_rol=p.id_rol WHERE p.activo=1 AND (r.nombre_rol LIKE '%Coach%' OR r.nombre_rol LIKE '%coach%') ORDER BY p.nombre");
$coaches=[]; while($coach=dbFetchAssoc($coachResult)) $coaches[]=$coach;
$clases=dbQuery($conexion,"SELECT c.id_clase,c.nombre_clase,c.horario,c.dias_semana,c.cupo_maximo,p.id_personal,p.nombre,p.apellido FROM clases c JOIN personal p ON p.id_personal=c.id_coach ORDER BY c.horario");
$tituloAdmin="Clases"; require __DIR__ . "/_header.php";
?>
<h1>Clases</h1><p class="subtitle">Administra horarios, cupo y coach. No se borran clases con historial asociado.</p>
<?php $msgs=["creada"=>"Clase registrada.","actualizada"=>"Clase actualizada.","datos"=>"Revisa los datos de la clase y el coach."]; $estado=$_GET["estado"]??""; if(isset($msgs[$estado])): ?><p class="admin-alert" role="status"><?= adminEscape($msgs[$estado]) ?></p><?php endif; ?>
<section class="admin-panel"><h2>Agregar clase</h2><form method="post" class="admin-form"><input type="hidden" name="csrf_token" value="<?= adminEscape(adminCsrfToken()) ?>">
<div class="form-group"><label>Actividad</label><select class="admin-select" name="nombre_clase"><?php foreach(["Yoga","Pilates","Zumba"] as $n): ?><option><?= $n ?></option><?php endforeach; ?></select></div>
<div class="form-group"><label>Horario</label><input class="admin-input" type="time" name="horario" required></div><div class="form-group"><label>Días</label><input class="admin-input" name="dias_semana" maxlength="50" placeholder="Lunes, Miércoles" required></div>
<div class="form-group"><label>Cupo</label><input class="admin-input" type="number" name="cupo_maximo" min="1" max="200" value="20" required></div><div class="form-group"><label>Coach</label><select class="admin-select" name="id_coach" required><?php foreach($coaches as $coach): ?><option value="<?= (int)$coach["id_personal"] ?>"><?= adminEscape($coach["nombre"]." ".$coach["apellido"]) ?></option><?php endforeach; ?></select></div>
<button class="btn btn-primary" type="submit">Crear clase</button></form></section>
<div class="admin-panel admin-table-wrap"><table class="admin-table"><thead><tr><th>Actividad</th><th>Horario</th><th>Días</th><th>Cupo</th><th>Coach</th><th>Editar</th></tr></thead><tbody>
<?php while($c=dbFetchAssoc($clases)): ?><tr><td><?= adminEscape($c["nombre_clase"]) ?></td><td><?= adminEscape($c["horario"]) ?></td><td><?= adminEscape($c["dias_semana"]) ?></td><td><?= (int)$c["cupo_maximo"] ?></td><td><?= adminEscape($c["nombre"]." ".$c["apellido"]) ?></td><td><form method="post" class="admin-form"><input type="hidden" name="csrf_token" value="<?= adminEscape(adminCsrfToken()) ?>"><input type="hidden" name="accion" value="actualizar"><input type="hidden" name="id_clase" value="<?= (int)$c["id_clase"] ?>">
<select class="admin-select" name="nombre_clase"><?php foreach(["Yoga","Pilates","Zumba"] as $n): ?><option <?= $c["nombre_clase"]===$n?"selected":"" ?>><?= $n ?></option><?php endforeach; ?></select>
<input class="admin-input" type="time" name="horario" value="<?= adminEscape($c["horario"]) ?>" required><input class="admin-input" name="dias_semana" maxlength="50" value="<?= adminEscape($c["dias_semana"]) ?>" required><input class="admin-input" type="number" name="cupo_maximo" min="1" max="200" value="<?= (int)$c["cupo_maximo"] ?>" required>
<select class="admin-select" name="id_coach"><?php foreach($coaches as $coach): ?><option value="<?= (int)$coach["id_personal"] ?>" <?= (int)$c["id_personal"]===(int)$coach["id_personal"]?"selected":"" ?>><?= adminEscape($coach["nombre"]." ".$coach["apellido"]) ?></option><?php endforeach; ?></select><button class="btn btn-outline" type="submit">Guardar</button></form></td></tr><?php endwhile; ?>
</tbody></table></div>
<?php dbFreeResult($coachResult); dbFreeResult($clases); dbClose($conexion); require __DIR__ . "/_footer.php"; ?>
