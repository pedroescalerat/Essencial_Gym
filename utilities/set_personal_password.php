<?php
// Solo CLI: asigna un hash a una cuenta de personal existente sin almacenar la contraseña en el código.
if (PHP_SAPI !== "cli") {
    http_response_code(404);
    exit("No encontrado.");
}

$email = strtolower(trim($argv[1] ?? ""));
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Uso: php utilities/set_personal_password.php correo@dominio.com\n");
    exit(2);
}

require_once __DIR__ . "/../php/conexion.php";

$stmt = dbPrepare($conexion, "SELECT id_personal FROM personal WHERE email=? AND activo=1 LIMIT 1");
dbBindParam($stmt, "s", $email);
dbExecute($stmt);
$employee = dbFetchAssoc(dbStmtGetResult($stmt));
dbStmtClose($stmt);

if (!$employee) {
    fwrite(STDERR, "No existe una cuenta de personal activa con ese correo.\n");
    dbClose($conexion);
    exit(1);
}

fwrite(STDOUT, "Contraseña nueva (mínimo 12 caracteres): ");
$password = rtrim((string)fgets(STDIN), "\r\n");
fwrite(STDOUT, "Confirma la contraseña: ");
$confirmation = rtrim((string)fgets(STDIN), "\r\n");

if (strlen($password) < 12 || !hash_equals($password, $confirmation)) {
    fwrite(STDERR, "No coinciden o no alcanzan 12 caracteres; no se cambió la cuenta.\n");
    dbClose($conexion);
    exit(1);
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$update = dbPrepare($conexion, "UPDATE personal SET password_hash=? WHERE id_personal=?");
$id = (int)$employee["id_personal"];
dbBindParam($update, "si", $hash, $id);
dbExecute($update);
dbStmtClose($update);
dbClose($conexion);

fwrite(STDOUT, "Contraseña actualizada. Entra en /essencial/admin/login.php\n");
