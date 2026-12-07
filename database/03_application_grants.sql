-- Antes de ejecutar, reemplaza cada contraseña de ejemplo por una clave
-- aleatoria diferente. No guardes las claves de producción en este archivo.
USE gimnasio_db;

CREATE USER IF NOT EXISTS 'essencial_app'@'127.0.0.1'
    IDENTIFIED BY 'REPLACE_WITH_RANDOM_APP_PASSWORD';

-- La cuenta DEFINER se crea antes del esquema; sus privilegios de tablas se
-- conceden aqui, cuando 01_schema_and_automation.sql ya las ha creado.
GRANT TRIGGER, SELECT ON gimnasio_db.registros TO 'trigger_runner'@'localhost';
GRANT TRIGGER, SELECT, UPDATE ON gimnasio_db.aparatos TO 'trigger_runner'@'localhost';
GRANT SELECT, UPDATE ON gimnasio_db.usuarios TO 'trigger_runner'@'localhost';
GRANT SELECT ON gimnasio_db.membresias TO 'trigger_runner'@'localhost';

GRANT SELECT, INSERT, UPDATE ON gimnasio_db.usuarios TO 'essencial_app'@'127.0.0.1';
GRANT SELECT, INSERT ON gimnasio_db.registros TO 'essencial_app'@'127.0.0.1';
GRANT SELECT, INSERT, UPDATE ON gimnasio_db.membresias TO 'essencial_app'@'127.0.0.1';
GRANT SELECT, INSERT, UPDATE ON gimnasio_db.clases TO 'essencial_app'@'127.0.0.1';
GRANT SELECT, UPDATE ON gimnasio_db.aparatos TO 'essencial_app'@'127.0.0.1';
GRANT SELECT, INSERT, UPDATE ON gimnasio_db.personal TO 'essencial_app'@'127.0.0.1';
GRANT SELECT, INSERT, UPDATE ON gimnasio_db.roles TO 'essencial_app'@'127.0.0.1';
GRANT SELECT, INSERT, UPDATE ON gimnasio_db.recuperacion_contrasenas TO 'essencial_app'@'127.0.0.1';

GRANT EXECUTE ON PROCEDURE gimnasio_db.sp_reporte_aparatos_estado TO 'essencial_app'@'127.0.0.1';
GRANT EXECUTE ON PROCEDURE gimnasio_db.sp_reporte_asistencias_clase TO 'essencial_app'@'127.0.0.1';
GRANT EXECUTE ON PROCEDURE gimnasio_db.sp_reporte_carga_coaches TO 'essencial_app'@'127.0.0.1';
GRANT EXECUTE ON PROCEDURE gimnasio_db.sp_reporte_ganancias_periodo TO 'essencial_app'@'127.0.0.1';
GRANT EXECUTE ON PROCEDURE gimnasio_db.sp_reporte_ingresos_por_membresia TO 'essencial_app'@'127.0.0.1';
GRANT EXECUTE ON PROCEDURE gimnasio_db.sp_reporte_resumen_gimnasio TO 'essencial_app'@'127.0.0.1';
GRANT EXECUTE ON PROCEDURE gimnasio_db.sp_reporte_socios_sin_registros TO 'essencial_app'@'127.0.0.1';

CREATE USER IF NOT EXISTS 'essencial_backup'@'localhost'
    IDENTIFIED BY 'REPLACE_WITH_RANDOM_BACKUP_PASSWORD';
GRANT SELECT, SHOW VIEW, TRIGGER, EVENT ON gimnasio_db.* TO 'essencial_backup'@'localhost';
GRANT SHOW_ROUTINE ON *.* TO 'essencial_backup'@'localhost';

CREATE USER IF NOT EXISTS 'essencial_backup'@'127.0.0.1'
    IDENTIFIED BY 'REPLACE_WITH_RANDOM_BACKUP_PASSWORD';
GRANT SELECT, SHOW VIEW, TRIGGER, EVENT ON gimnasio_db.* TO 'essencial_backup'@'127.0.0.1';
GRANT SHOW_ROUTINE ON *.* TO 'essencial_backup'@'127.0.0.1';
