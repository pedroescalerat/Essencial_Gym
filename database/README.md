# Base de datos gimnasio_db

Este esquema corresponde al dominio del gimnasio: aparatos, clases, membresías, personal, registros, roles y usuarios. No incluye catálogos de farmacia.

## Archivos

- `00_trigger_runner.sql`: crea el usuario técnico que usan dos triggers.
- `01_schema_and_automation.sql`: esquema actual sin registros de datos, cuatro triggers, siete procedimientos y la tabla de tokens de recuperación.
- `02_seed_demo.sql`: cinco roles, tres membresías, cinco empleados de muestra, cinco aparatos y tres clases.
- `03_application_grants.sql`: permisos mínimos de la aplicación y permisos de reportes/respaldo.
- `04_integrity_hardening.sql`: migración para una base existente; agrega validación de vigencia y del monto de pago.
- `05_password_recovery.sql`: agrega la tabla de tokens y sus permisos para la cuenta de aplicación.
- `06_preserve_history.sql`: cambia dos llaves foráneas para impedir borrar pagos y membresías históricas.

El dump de estructura se obtuvo de `gimnasio_db` después de instalar los triggers y procedimientos aprobados. No contiene filas, pero conserva los `DEFINER` locales.

`07_verificacion_dataflare.sql` contiene consultas de solo lectura para validar el estado desde Dataflare.

## Triggers

- `tr_aparatos_estado_mantenimiento`
- `tr_registros_pago_activar_membresia`
- `tr_registros_validar_asistencia`
- `tr_registros_validar_vigencia_pago`

## Procedimientos usados por el panel de reportes

- `sp_reporte_aparatos_estado`
- `sp_reporte_asistencias_clase`
- `sp_reporte_carga_coaches`
- `sp_reporte_ganancias_periodo`
- `sp_reporte_ingresos_por_membresia`
- `sp_reporte_resumen_gimnasio`
- `sp_reporte_socios_sin_registros`

## Instalacion limpia

En una base nueva, crea primero `gimnasio_db` con `utf8mb4` y `utf8mb4_0900_ai_ci`. Ejecuta estos archivos en este orden y solo una vez:

1. `00_trigger_runner.sql`: crea la cuenta DEFINER; reemplaza la clave de ejemplo por una clave aleatoria privada.
2. `01_schema_and_automation.sql`: crea el esquema final, tablas, restricciones, cuatro triggers, siete procedimientos y la tabla de recuperacion.
3. `02_seed_demo.sql`: agrega una sola vez los datos demostrativos.
4. `03_application_grants.sql`: crea las cuentas de aplicacion/respaldo y concede sus privilegios. Sustituye las claves de ejemplo por claves aleatorias distintas.

La cuenta `trigger_runner` se crea antes del esquema para que los triggers puedan usarla como `DEFINER`; sus privilegios sobre tablas se conceden en el paso 4, cuando las tablas ya existen.

## Base local ya instalada

En la instancia local de Laragon, las migraciones de integridad, recuperacion y conservacion del historial ya fueron aplicadas. No vuelvas a ejecutar `01_schema_and_automation.sql`, `02_seed_demo.sql` ni las migraciones `04` a `06` sobre esa base. `01` y el seed no son scripts de actualizacion; `06` reemplaza llaves foraneas y no esta disenado para repetirse.

Para mostrar y revisar el estado actual en Dataflare, selecciona la conexion que apunta a `localhost:3306`, el esquema `gimnasio_db`, abre `07_verificacion_dataflare.sql` como consulta guardada y ejecuta los bloques `SELECT` por separado. Son de solo lectura.

Los archivos guardados en el panel de consultas de Dataflare no reconstruyen retrospectivamente su historial de ejecucion. Las migraciones reflejan el estado actual real de la base; ejecuta ahora la verificacion desde Dataflare para obtener evidencia verificable del estado y la fecha de revision. No declares que una migracion se ejecuto desde Dataflare si se aplico desde otra herramienta.

Para otra instalacion existente, genera un respaldo, inspecciona primero tablas, triggers y llaves foraneas y aplica solo la migracion que corresponda a los objetos que falten.

En una base vacía se usa el archivo `01_schema_and_automation.sql` actualizado. En `gimnasio_db` existente no ejecutes el esquema ni el seed: las migraciones 04, 05 y 06 ya se aplicaron en la instancia local. Antes de repetir una migración o actualizar otra instalación, haz respaldo y confirma el estado de sus objetos.
