-- Migración segura para habilitar el acceso de clientes.
-- Puede ejecutarse más de una vez; no modifica la columna si ya existe.
USE gimnasio_db;

SET @password_hash_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'usuarios'
      AND COLUMN_NAME = 'password_hash'
);

SET @password_hash_migration = IF(
    @password_hash_exists = 0,
    'ALTER TABLE usuarios ADD COLUMN password_hash VARCHAR(255) NULL AFTER email',
    'SELECT ''password_hash ya existe; no se realizaron cambios'' AS resultado'
);

PREPARE add_password_hash_if_missing FROM @password_hash_migration;
EXECUTE add_password_hash_if_missing;
DEALLOCATE PREPARE add_password_hash_if_missing;