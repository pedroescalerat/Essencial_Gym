# Verificación de seguridad

## Resultados locales

- La conexión PHP usa la cuenta MySQL limitada `essencial_app`; las credenciales permanecen fuera del directorio de Apache.
- Las páginas públicas de inicio de sesión de socio y personal exigen CSRF al procesar formularios.
- La sesión administrativa recarga el estado de cuenta y los permisos desde `roles` en cada solicitud. Al quitar temporalmente `gestionar_roles`, `/admin/usuarios.php` respondió `403`; se restauró el permiso después de la prueba.
- La administración impide desactivar a la última cuenta administradora activa; la cuenta permaneció activa durante la prueba.
- Todas las páginas administrativas verificadas con la sesión autorizada respondieron `200`.
- Apache devolvió `403` al acceder a `vendor/autoload.php` y `database/README.md`.
- Las solicitudes de cierre de sesión de socio y personal requieren `POST` y CSRF, y borran la cookie de sesión.
- Las sesiones expiran tras 30 minutos sin actividad; las cookies son HTTP-only y SameSite=Lax.

## Revisión manual recomendada

1. Entra como personal, cambia un permiso en **Roles y permisos** y abre el módulo afectado en otra pestaña; debe quedar bloqueado al siguiente request.
2. Envía un cierre de sesión por `GET`; debe rechazarse.
3. Solicita recuperación con un correo no registrado; la respuesta pública debe ser igual a la de una cuenta existente.
4. Revisa Mailpit para las pruebas locales. En un servidor real, prueba únicamente con una cuenta SMTP de desarrollo.
