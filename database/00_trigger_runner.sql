-- Ejecutar antes del esquema; solo crea la cuenta DEFINER.
-- Usa una contraseña aleatoria que no se reutilice en otras cuentas.
CREATE USER IF NOT EXISTS 'trigger_runner'@'localhost'
    IDENTIFIED BY 'REPLACE_WITH_RANDOM_TRIGGER_RUNNER_PASSWORD';
