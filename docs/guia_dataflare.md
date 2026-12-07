# Revisar Essencial Gym desde Dataflare

## Antes de abrir las consultas

Verifica que Dataflare use la instancia local de Laragon (`localhost`, puerto `3306`) y la base `gimnasio_db`. La base que revisará el docente debe ser la misma a la que se conecta `http://localhost/essencial`. Para ver metadatos de triggers y privilegios, usa la conexión administrativa que ya tienes configurada en Dataflare; la cuenta limitada de la web no puede consultar toda esa metadata.

## Consulta de verificación

1. Abre `database/07_verificacion_dataflare.sql` en VS Code.
2. En Dataflare, crea una consulta SQL nueva, pega el contenido y guárdala como `07_verificacion_dataflare`.
3. Ejecuta los bloques `SELECT` uno por uno. El primer resultado muestra la base, versión, charset y collation seleccionados.
4. Guarda capturas de los resultados que muestran tablas, triggers, procedimientos, índices, llaves foráneas y permisos.

El archivo es de solo lectura: no altera filas ni objetos. Fue comprobado contra la base local y sus consultas devuelven los objetos esperados.

La consulta 7 lista los privilegios de cuentas MySQL. La consulta 8 muestra los permisos de los roles del gimnasio, que la aplicación verifica desde PHP. Son dos capas distintas.

## Qué hacer con las migraciones anteriores

Los cambios de integridad, recuperación de contraseñas y conservación del historial ya están aplicados en la instancia local. Sus archivos fuente son `database/04_integrity_hardening.sql`, `database/05_password_recovery.sql` y `database/06_preserve_history.sql`. Puedes guardar esos archivos como consultas para tenerlos documentados en el panel de Dataflare, pero no los vuelvas a ejecutar sobre la base actual: no son una secuencia repetible y la migración 06 ya sustituyó las llaves foráneas originales.

Las consultas guardadas muestran el SQL que se puede revisar y ejecutar en el futuro; no reconstruyen el historial de qué herramienta aplicó cambios antes. Para evidenciar el estado real, ejecuta ahora la verificación desde Dataflare y conserva sus resultados.

## Orden para una instalacion nueva

Solo si se prepara otra base vacía: crea `gimnasio_db`, luego ejecuta `00_trigger_runner.sql`, `01_schema_and_automation.sql`, `02_seed_demo.sql` y `03_application_grants.sql`, en ese orden. Reemplaza las claves de ejemplo por claves privadas distintas y ejecuta el seed una sola vez. Las migraciones `04` a `06` son para actualizar una base anterior que aún no contiene esos cambios.
