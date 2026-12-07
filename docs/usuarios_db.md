# Cuentas de base de datos

La aplicación se conecta como `essencial_app` desde `127.0.0.1`. La cuenta no debe usar `root` y no tiene permisos de borrado ni de administración del servidor.

Permisos concedidos en el esquema del gimnasio:

- Lectura de los catálogos y datos necesarios para los módulos.
- Alta y actualización de socios, membresías, clases y personal.
- Alta de registros operativos.
- Ejecución de los siete procedimientos de reportes.
- Sin privilegios `DROP`, `DELETE`, `CREATE USER` o `GRANT OPTION`.

Los triggers que necesitan permisos de actualización usan `trigger_runner`. Los respaldos usan `essencial_backup`, una cuenta de lectura con acceso a la definición de rutinas.

Las claves locales se guardan en `C:\laragon\etc\apps\essencial\`, fuera del directorio publicado. Los archivos de configuración de ejemplo contienen marcadores y no deben usarse como claves.
