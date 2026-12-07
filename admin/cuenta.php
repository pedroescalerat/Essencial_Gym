<?php
require_once __DIR__ . "/_bootstrap.php";
$error = "";
$exito = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    adminVerifyCsrf();
    $actual = $_POST["contrasena_actual"] ?? "";
    $nueva = $_POST["contrasena_nueva"] ?? "";
    $confirmar = $_POST["confirmar_contrasena"] ?? "";
    $stmt = dbPrepare($conexion, "SELECT password_hash FROM personal WHERE id_personal=? AND activo=1");
    dbBindParam($stmt, "i", $_SESSION["id_personal"]);
    dbExecute($stmt);
    $cuenta = dbFetchAssoc(dbStmtGetResult($stmt));
    dbStmtClose($stmt);

    if (!$cuenta || !password_verify($actual, $cuenta["password_hash"])) {
        $error = "La contraseña actual no es correcta.";
    } elseif (strlen($nueva) < 12 || strlen($nueva) > 255) {
        $error = "La nueva contraseña debe tener entre 12 y 255 caracteres.";
    } elseif (!hash_equals($nueva, $confirmar)) {
        $error = "La confirmación no coincide.";
    } else {
        $hash = password_hash($nueva, PASSWORD_DEFAULT);
        $stmt = dbPrepare($conexion, "UPDATE personal SET password_hash=? WHERE id_personal=?");
        dbBindParam($stmt, "si", $hash, $_SESSION["id_personal"]);
        dbExecute($stmt);
        dbStmtClose($stmt);
        session_regenerate_id(true);
        $exito = "Contraseña actualizada.";
    }
}
$tituloAdmin = "Mi contraseña";
require __DIR__ . "/_header.php";
?>
<h1>Mi contraseña</h1>
<p class="subtitle">Usa una contraseña única de al menos 12 caracteres.</p>
<section class="admin-panel" style="max-width:620px">
    <?php if ($error !== ""): ?><p class="admin-alert" role="alert"><?= adminEscape($error) ?></p><?php endif; ?>
    <?php if ($exito !== ""): ?><p class="admin-alert" role="status"><?= adminEscape($exito) ?></p><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= adminEscape(adminCsrfToken()) ?>">
        <div class="form-group"><label for="contrasena_actual">Contraseña actual</label><input class="admin-input" type="password" id="contrasena_actual" name="contrasena_actual" autocomplete="current-password" required></div>
        <div class="form-group"><label for="contrasena_nueva">Nueva contraseña</label><input class="admin-input" type="password" id="contrasena_nueva" name="contrasena_nueva" minlength="12" maxlength="255" autocomplete="new-password" required></div>
        <div class="form-group"><label for="confirmar_contrasena">Confirmar contraseña</label><input class="admin-input" type="password" id="confirmar_contrasena" name="confirmar_contrasena" minlength="12" maxlength="255" autocomplete="new-password" required></div>
        <button class="btn btn-primary" type="submit">Cambiar contraseña</button>
    </form>
</section>
<?php dbClose($conexion); require __DIR__ . "/_footer.php"; ?>
