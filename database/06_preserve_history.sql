USE gimnasio_db;

-- Evita que borrar un socio elimine sus pagos y asistencias en cascada.
ALTER TABLE registros
    DROP FOREIGN KEY fk_registros_id_usuario,
    ADD CONSTRAINT fk_registros_id_usuario_restrict
        FOREIGN KEY (id_usuario) REFERENCES usuarios (id_usuario)
        ON DELETE RESTRICT ON UPDATE CASCADE;

-- Un plan utilizado por socios no se puede borrar; primero debe conservarse
-- como parte del historial y dejar de ofrecerse desde la aplicación.
ALTER TABLE usuarios
    DROP FOREIGN KEY fk_usuarios_id_membresia,
    ADD CONSTRAINT fk_usuarios_id_membresia_restrict
        FOREIGN KEY (id_membresia) REFERENCES membresias (id_membresia)
        ON DELETE RESTRICT ON UPDATE CASCADE;
