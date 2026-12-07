# Recuperación de contraseña

La recuperación del socio se probó en Laragon con Mailpit. Se creó una cuenta temporal, se solicitó el enlace, se recibió por SMTP local, se abrió, se guardó una nueva clave y se comprobó que el mismo enlace ya no sirve. La cuenta y el mensaje temporal se retiraron al terminar.

Propiedades verificadas:

- La solicitud devuelve el mismo texto para correos existentes y no existentes.
- Se guarda el hash SHA-256 del token, nunca el token original.
- El token vence a los 30 minutos, invalida solicitudes anteriores y se puede usar una sola vez.
- La generación de enlace usa `base_url` de la configuración SMTP privada y no la cabecera Host del navegador.
- La nueva contraseña exige 12 caracteres, CSRF y confirmación.

Para repetir en local, inicia Mailpit desde Laragon, solicita la recuperación y abre `http://localhost:8025`. No uses contraseñas reales en mensajes de prueba.
