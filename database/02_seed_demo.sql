USE gimnasio_db;
START TRANSACTION;

INSERT INTO roles
    (nombre_rol, permiso_gestionar_roles, permiso_ver_finanzas,
     permiso_gestionar_aparatos, permiso_gestionar_clases, permiso_registrar_asistencia)
VALUES
    ('Administrador', 1, 1, 1, 1, 1),
    ('Coach Yoga', 0, 0, 0, 1, 0),
    ('Coach Pilates', 0, 0, 0, 1, 0),
    ('Coach Zumba', 0, 0, 0, 1, 0),
    ('Recepción', 0, 0, 1, 0, 1);

INSERT INTO membresias (nombre_plan, duracion_dias, precio, incluye_clases)
VALUES
    ('Acceso General Mensual', 30, 500.00, 0),
    ('Plan Clases (Yoga/Pilates/Zumba)', 30, 750.00, 1),
    ('Trimestral Completo', 90, 1950.00, 1);

-- La contraseña inicial queda sin valor válido; el administrador debe asignarla
-- con php utilities/set_personal_password.php admin@example.local.
INSERT INTO personal
    (nombre, apellido, email, password_hash, telefono, especialidad, activo, id_rol)
VALUES
    ('Administrador', 'Essencial', 'admin@example.local', '', NULL, NULL, 1,
     (SELECT id_rol FROM roles WHERE nombre_rol='Administrador')),
    ('Carlos', 'Entrenador', 'coach.yoga@example.local', '', NULL, 'Yoga', 1,
     (SELECT id_rol FROM roles WHERE nombre_rol='Coach Yoga')),
    ('Mariana', 'Entrenadora', 'coach.pilates@example.local', '', NULL, 'Pilates', 1,
     (SELECT id_rol FROM roles WHERE nombre_rol='Coach Pilates')),
    ('Sofía', 'Entrenadora', 'coach.zumba@example.local', '', NULL, 'Zumba', 1,
     (SELECT id_rol FROM roles WHERE nombre_rol='Coach Zumba')),
    ('Alex', 'Recepción', 'recepcion@example.local', '', NULL, NULL, 1,
     (SELECT id_rol FROM roles WHERE nombre_rol='Recepción'));

INSERT INTO aparatos (nombre, marca, zona, estado)
VALUES
    ('Caminadora 1', 'DemoFit', 'Cardio', 'Funcional'),
    ('Bicicleta fija 1', 'DemoFit', 'Cardio', 'Funcional'),
    ('Rack de sentadilla', 'DemoFit', 'Peso libre', 'Funcional'),
    ('Banco ajustable', 'DemoFit', 'Peso libre', 'Funcional'),
    ('Fitball Pilates', 'DemoFit', 'Salón Pilates', 'Funcional');

INSERT INTO clases (nombre_clase, horario, dias_semana, cupo_maximo, id_coach)
VALUES
    ('Yoga', '07:00:00', 'Lunes, Miércoles, Viernes', 20,
     (SELECT id_personal FROM personal WHERE email='coach.yoga@example.local')),
    ('Pilates', '09:00:00', 'Martes, Jueves', 18,
     (SELECT id_personal FROM personal WHERE email='coach.pilates@example.local')),
    ('Zumba', '18:00:00', 'Lunes, Miércoles, Viernes', 24,
     (SELECT id_personal FROM personal WHERE email='coach.zumba@example.local'));

COMMIT;

SELECT 'roles' AS tabla, COUNT(*) AS registros FROM roles
UNION ALL SELECT 'membresias', COUNT(*) FROM membresias
UNION ALL SELECT 'personal', COUNT(*) FROM personal
UNION ALL SELECT 'aparatos', COUNT(*) FROM aparatos
UNION ALL SELECT 'clases', COUNT(*) FROM clases;
