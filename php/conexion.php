<?php
declare(strict_types=1);

require_once __DIR__ . "/db_helpers.php";

date_default_timezone_set("America/Mexico_City");

$configPath = getenv('ESSENCIAL_DB_CONFIG') ?: 'C:/laragon/etc/apps/essencial/database.php';
if (!is_file($configPath) || !is_readable($configPath)) {
    error_log('Essencial: falta el archivo privado de configuración de base de datos.');
    http_response_code(500);
    exit('El sistema no está configurado. Contacta al administrador.');
}

$config = require $configPath;
if (!is_array($config)) {
    error_log('Essencial: la configuración privada de base de datos no es válida.');
    http_response_code(500);
    exit('El sistema no está configurado. Contacta al administrador.');
}

$host = (string)($config['host'] ?? '127.0.0.1');
$usuario = (string)($config['user'] ?? '');
$contrasena = (string)($config['password'] ?? '');
$baseDatos = (string)($config['database'] ?? 'gimnasio_db');
$puerto = (int)($config['port'] ?? 3306);

if ($usuario === '' || $contrasena === '') {
    error_log('Essencial: la cuenta de aplicación no tiene credenciales configuradas.');
    http_response_code(500);
    exit('El sistema no está configurado. Contacta al administrador.');
}

try {
    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $host, $puerto, $baseDatos);
    $conexion = new PDO($dsn, $usuario, $contrasena, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    // Mantiene CURRENT_DATE/NOW() de MySQL alineados con las fechas del portal.
    $conexion->exec("SET time_zone = '-06:00'");
} catch (PDOException $error) {
    error_log('Essencial: error de conexión a la base de datos: ' . $error->getMessage());
    http_response_code(500);
    exit('No se pudo conectar con la base de datos. Contacta al administrador.');
}
?>
