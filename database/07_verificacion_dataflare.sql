-- Essencial Gym: verificacion de solo lectura para revisar desde Dataflare.
-- Selecciona gimnasio_db en Dataflare. Ejecuta cada bloque SELECT por separado.
-- Este archivo no crea, modifica ni elimina objetos o datos.

-- 1) Confirma el servidor y el esquema seleccionados.
SELECT DATABASE() AS base_seleccionada,
       CURRENT_USER() AS cuenta_actual,
       VERSION() AS version_mysql,
       @@character_set_database AS charset_base,
       @@collation_database AS collation_base;

-- 2) Confirma las tablas del gimnasio y la tabla adicional de recuperacion.
SELECT esperado.nombre AS tabla_esperada,
       IF(objeto_db.TABLE_NAME IS NULL, 'FALTA', 'OK') AS estado
FROM (
    SELECT 'aparatos' AS nombre UNION ALL
    SELECT 'clases' UNION ALL
    SELECT 'membresias' UNION ALL
    SELECT 'personal' UNION ALL
    SELECT 'registros' UNION ALL
    SELECT 'roles' UNION ALL
    SELECT 'usuarios' UNION ALL
    SELECT 'recuperacion_contrasenas'
) AS esperado
LEFT JOIN information_schema.TABLES AS objeto_db
       ON objeto_db.TABLE_SCHEMA = DATABASE()
      AND objeto_db.TABLE_NAME = esperado.nombre
ORDER BY esperado.nombre;

-- 3) Confirma los cuatro triggers instalados.
SELECT esperado.nombre AS trigger_esperado,
       IF(objeto_db.TRIGGER_NAME IS NULL, 'FALTA', 'OK') AS estado,
       objeto_db.EVENT_MANIPULATION AS evento,
       objeto_db.EVENT_OBJECT_TABLE AS tabla
FROM (
    SELECT 'tr_aparatos_estado_mantenimiento' AS nombre UNION ALL
    SELECT 'tr_registros_pago_activar_membresia' UNION ALL
    SELECT 'tr_registros_validar_asistencia' UNION ALL
    SELECT 'tr_registros_validar_vigencia_pago'
) AS esperado
LEFT JOIN information_schema.TRIGGERS AS objeto_db
       ON objeto_db.TRIGGER_SCHEMA = DATABASE()
      AND objeto_db.TRIGGER_NAME = esperado.nombre
ORDER BY esperado.nombre;

-- 4) Confirma los siete procedimientos que utiliza el panel de reportes.
SELECT esperado.nombre AS procedimiento_esperado,
       IF(objeto_db.ROUTINE_NAME IS NULL, 'FALTA', 'OK') AS estado
FROM (
    SELECT 'sp_reporte_aparatos_estado' AS nombre UNION ALL
    SELECT 'sp_reporte_asistencias_clase' UNION ALL
    SELECT 'sp_reporte_carga_coaches' UNION ALL
    SELECT 'sp_reporte_ganancias_periodo' UNION ALL
    SELECT 'sp_reporte_ingresos_por_membresia' UNION ALL
    SELECT 'sp_reporte_resumen_gimnasio' UNION ALL
    SELECT 'sp_reporte_socios_sin_registros'
) AS esperado
LEFT JOIN information_schema.ROUTINES AS objeto_db
       ON objeto_db.ROUTINE_SCHEMA = DATABASE()
      AND objeto_db.ROUTINE_TYPE = 'PROCEDURE'
      AND objeto_db.ROUTINE_NAME = esperado.nombre
ORDER BY esperado.nombre;

-- 5) Muestra los índices usados en consultas de socio, pagos y asistencias.
SELECT TABLE_NAME AS tabla,
       INDEX_NAME AS indice,
       GROUP_CONCAT(COLUMN_NAME ORDER BY SEQ_IN_INDEX) AS columnas,
       NON_UNIQUE AS no_unico
FROM information_schema.STATISTICS
WHERE TABLE_SCHEMA = DATABASE()
  AND INDEX_NAME IN (
      'uq_usuarios_email',
      'idx_registros_fecha_tipo',
      'fk_registros_id_usuario_restrict',
      'fk_registros_id_clase',
      'fk_usuarios_id_membresia_restrict'
  )
GROUP BY TABLE_NAME, INDEX_NAME, NON_UNIQUE
ORDER BY TABLE_NAME, INDEX_NAME;

-- 6) Comprueba que el historial de pagos/asistencias y la asignacion de plan
-- no se borren en cascada.
SELECT k.TABLE_NAME AS tabla,
       k.CONSTRAINT_NAME AS llave_foranea,
       rc.DELETE_RULE AS regla_al_borrar
FROM information_schema.KEY_COLUMN_USAGE AS k
JOIN information_schema.REFERENTIAL_CONSTRAINTS AS rc
  ON rc.CONSTRAINT_SCHEMA = k.CONSTRAINT_SCHEMA
 AND rc.TABLE_NAME = k.TABLE_NAME
 AND rc.CONSTRAINT_NAME = k.CONSTRAINT_NAME
WHERE k.CONSTRAINT_SCHEMA = DATABASE()
  AND k.CONSTRAINT_NAME IN (
      'fk_registros_id_usuario_restrict',
      'fk_usuarios_id_membresia_restrict'
  )
ORDER BY k.TABLE_NAME;

-- 7) Revisa privilegios SQL concedidos a las cuentas de servicio.
-- No muestra contrasenas ni hashes.
SELECT GRANTEE AS cuenta,
       TABLE_SCHEMA AS esquema,
       TABLE_NAME AS objeto,
       PRIVILEGE_TYPE AS privilegio
FROM information_schema.TABLE_PRIVILEGES
WHERE TABLE_SCHEMA = DATABASE()
  AND GRANTEE IN (
      "'essencial_app'@'127.0.0.1'",
      "'essencial_backup'@'localhost'",
      "'essencial_backup'@'127.0.0.1'",
      "'trigger_runner'@'localhost'"
  )
ORDER BY cuenta, objeto, privilegio;

-- 8) Muestra los permisos por rol usados por la aplicacion PHP.
SELECT nombre_rol,
       permiso_gestionar_roles,
       permiso_ver_finanzas,
       permiso_gestionar_aparatos,
       permiso_gestionar_clases,
       permiso_registrar_asistencia
FROM roles
ORDER BY nombre_rol;
