<?php
declare(strict_types=1);

function enviarCorreoRestablecimiento(string $destinatario, string $url): void
{
    $autoload = __DIR__ . "/../vendor/autoload.php";
    if (!is_file($autoload)) {
        throw new RuntimeException("No está instalada la dependencia de correo.");
    }
    require_once $autoload;

    $rutaConfig = getenv("ESSENCIAL_MAIL_CONFIG") ?: "C:/laragon/etc/apps/essencial/mail.php";
    if (!is_file($rutaConfig) || !is_readable($rutaConfig)) {
        throw new RuntimeException("No está disponible la configuración privada de correo.");
    }
    $config = require $rutaConfig;
    if (!is_array($config)) {
        throw new RuntimeException("La configuración privada de correo no es válida.");
    }

    $host = trim((string)($config["host"] ?? ""));
    $puerto = (int)($config["port"] ?? 0);
    $remitente = trim((string)($config["from_email"] ?? ""));
    $nombreRemitente = trim((string)($config["from_name"] ?? "Essencial Gym"));
    if ($host === "" || $puerto < 1 || $puerto > 65535 || !filter_var($remitente, FILTER_VALIDATE_EMAIL)) {
        throw new RuntimeException("La configuración privada de correo está incompleta.");
    }

    $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = $host;
    $mail->Port = $puerto;
    $mail->Timeout = 10;
    $mail->SMTPAuth = trim((string)($config["username"] ?? "")) !== "";
    if ($mail->SMTPAuth) {
        $mail->Username = (string)$config["username"];
        $mail->Password = (string)($config["password"] ?? "");
    }

    $cifrado = strtolower((string)($config["encryption"] ?? ""));
    if ($cifrado === "tls") {
        $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
    } elseif ($cifrado === "ssl") {
        $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
    } elseif ($cifrado !== "") {
        throw new RuntimeException("El cifrado SMTP configurado no está soportado.");
    }

    $mail->CharSet = "UTF-8";
    $mail->setFrom($remitente, $nombreRemitente);
    $mail->addAddress($destinatario);
    $mail->isHTML(true);
    $mail->Subject = "Restablece tu contraseña | Essencial Gym";
    $enlace = htmlspecialchars($url, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
    $mail->Body = '<div style="font-family:Arial,sans-serif;color:#102443;max-width:560px;margin:auto">'
        . '<h1>Restablece tu contraseña</h1>'
        . '<p>Recibimos una solicitud para cambiar la contraseña de tu cuenta de Essencial Gym.</p>'
        . '<p><a href="' . $enlace . '" style="display:inline-block;padding:12px 20px;background:#e7bd5b;color:#08172f;text-decoration:none;border-radius:6px">Crear nueva contraseña</a></p>'
        . '<p>El enlace vence en 30 minutos y solo se puede usar una vez. Si no solicitaste el cambio, ignora este mensaje.</p>'
        . '</div>';
    $mail->AltBody = "Abre este enlace para cambiar tu contraseña (vence en 30 minutos): " . $url;
    $mail->send();
}
