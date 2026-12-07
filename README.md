# Essencial Gym

Portal local en PHP para consultar membresías, registrar socios y administrar la operación básica del gimnasio.

## Entorno usado

- Laragon con Apache.
- PHP 8.3 o compatible con PDO MySQL (`pdo_mysql`).
- MySQL 8.4.
- Base de datos `gimnasio_db`.
- Node.js 20+ para recompilar Tailwind CSS.
- Composer para instalar PHPMailer.

## Conexión privada a MySQL

La aplicación no utiliza `root`. La configuración queda fuera de la carpeta pública de Apache en:

`C:\laragon\etc\apps\essencial\database.php`

El archivo debe devolver un arreglo PHP con `host`, `user`, `password`, `database` y `port`. Usa `database/database.php.example` como plantilla, guárdalo fuera de la carpeta pública con el nombre `database.php` y configura una cuenta limitada. Para usar otra ubicación, define la variable de entorno `ESSENCIAL_DB_CONFIG` en Apache.

No copies el archivo privado al repositorio ni lo publiques. `php/conexion.php` muestra un error general al navegador y registra los detalles técnicos en el log de PHP.

## Abrir el sitio

Inicia Apache y MySQL desde Laragon y visita `http://localhost/essencial/`. Los planes se consultan desde MySQL. El registro crea una cuenta sin activar la membresía; el personal debe registrar el pago para habilitar el acceso.

## Estilos y correo local

El navegador carga `css/tailwind.css`, generado localmente y sin dependencia de Internet. Después de editar clases de Tailwind, ejecuta:

```powershell
npm.cmd install
npm.cmd run build:css
```

La recuperación usa PHPMailer y el Mailpit local de Laragon. Instala la dependencia con `composer install`. Copia `utilities/mail.php.example` a `C:\laragon\etc\apps\essencial\mail.php`; el ejemplo apunta a `127.0.0.1:1025` y no incluye credenciales. Mailpit muestra los mensajes en `http://localhost:8025`. Para publicar el sitio, cambia ese archivo privado al SMTP del proveedor y actualiza `base_url`.

## Instalación en una base vacía

Los archivos de `database/` son para una base nueva y no se deben ejecutar sobre `gimnasio_db` con datos existentes.

1. Crear `gimnasio_db` en MySQL.
2. Ejecutar `database/00_trigger_runner.sql` como administrador, después de reemplazar su contraseña temporal por una clave aleatoria.
3. Ejecutar `database/01_schema_and_automation.sql` para crear tablas, triggers y procedimientos.
4. Ejecutar `database/02_seed_demo.sql` para insertar datos ficticios de demostración.
5. Ejecutar `database/03_application_grants.sql` después de reemplazar las claves de ejemplo. Configura las mismas claves en los archivos privados locales de PHP y respaldos.
6. Asignar una contraseña inicial a la cuenta administrativa del seed con `utilities/set_personal_password.php`.

`database/01_schema_and_automation.sql` se generó sin filas de datos. El dump define triggers con `trigger_runner` y `root`; importa el esquema como administrador MySQL en una instancia local.

## Administración

- Personal: `/essencial/admin/login.php`.
- En la instalación local ya preparada, el acceso temporal del propietario está en `C:\laragon\etc\apps\essencial\admin-first-login.txt`. El correo es `dueno@gym.com`. Cambia la clave desde **Mi contraseña** y elimina el archivo después.
- En una base creada desde el seed, asigna la primera contraseña a la cuenta administrativa indicada en `database/02_seed_demo.sql` con `utilities/set_personal_password.php`.
- Después del primer acceso, cambia la clave desde **Mi contraseña**. Un administrador puede restablecer la clave de otras cuentas en **Personal**.
- Los socios pueden recuperar el acceso desde **¿Olvidaste tu contraseña?**. El enlace vence en 30 minutos y solo se usa una vez; la respuesta no confirma si el correo está registrado.
- Las operaciones de creación y actualización requieren token CSRF; los accesos a módulos se comprueban en PHP según los permisos guardados en `roles`.

## Respaldos

Los respaldos se guardan fuera del directorio web, en `%USERPROFILE%\EssencialBackups`. Configura `C:\laragon\etc\apps\essencial\mysql-backup.cnf` con el usuario `essencial_backup` y usa:

```powershell
powershell -ExecutionPolicy Bypass -File .\utilities\backup.ps1
```

El script incluye tablas, triggers y procedimientos. Para ensayar recuperación, prepara un archivo administrativo local `mysql-restore.cnf`, fuera de la web, revisa `utilities/restore.ps1` y confirma explícitamente el nombre de la nueva base de prueba. El proceso crea una base nueva con nombre fechado; no borra la base actual.

## Notas de seguridad

- No guardes claves en archivos `.sql`, PHP publicados o respaldos del código.
- `database/`, `docs/` y `utilities/` están bloqueados para solicitudes web por `.htaccess`.
- Las claves de personal deben tener al menos 12 caracteres. Las contraseñas se guardan con `password_hash()`.
- El pago que activa la membresía se registra desde recepción; no existe una pasarela de pago en línea.
- `vendor/` y `node_modules/` no son rutas públicas; no publiques la carpeta privada `C:\laragon\etc\apps\essencial\`.

## Clonar desde GitHub

El repositorio contiene el codigo fuente, las migraciones SQL y los archivos de bloqueo de dependencias. No contiene `vendor/`, `node_modules/`, contrasenas locales ni respaldos.

En una copia nueva, ejecuta desde la carpeta del repositorio:

```powershell
composer install --no-dev --prefer-dist
npm.cmd ci
npm.cmd run build:css
```

Despues configura `database.php` y `mail.php` fuera del directorio publicado, como se explica arriba. No subas esos archivos al repositorio. Para la base, consulta `database/README.md`; ejecuta esquema y seed solo en una base nueva, nunca sobre una base que ya tenga datos.
