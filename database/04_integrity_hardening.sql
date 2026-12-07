USE gimnasio_db;

-- Extiende la validación de registros sin borrar ni modificar filas existentes.
-- Reemplazar este trigger es seguro: solo contiene reglas previas al INSERT.
DROP TRIGGER IF EXISTS tr_registros_validar_vigencia_pago;

DELIMITER $$
CREATE DEFINER=`trigger_runner`@`localhost` TRIGGER tr_registros_validar_vigencia_pago
BEFORE INSERT ON registros
FOR EACH ROW FOLLOWS tr_registros_validar_asistencia
BEGIN
    DECLARE v_estado VARCHAR(20) DEFAULT NULL;
    DECLARE v_vencimiento DATE DEFAULT NULL;
    DECLARE v_precio DECIMAL(10,2) DEFAULT NULL;

    IF NEW.tipo_registro = 'Asistencia Clase' THEN
        SELECT estado_membresia, fecha_vencimiento
          INTO v_estado, v_vencimiento
          FROM usuarios
         WHERE id_usuario = NEW.id_usuario;

        IF v_estado <> 'Activa'
           OR v_vencimiento IS NULL
           OR v_vencimiento < CURRENT_DATE THEN
            SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'La membresia debe estar activa y vigente para registrar asistencia';
        END IF;
    END IF;

    IF NEW.tipo_registro = 'Pago Mensualidad' THEN
        SELECT m.precio
          INTO v_precio
          FROM usuarios u
          JOIN membresias m ON m.id_membresia = u.id_membresia
         WHERE u.id_usuario = NEW.id_usuario;

        IF v_precio IS NULL THEN
            SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'El socio debe tener una membresia asignada para registrar un pago';
        END IF;

        IF NEW.monto <> v_precio THEN
            SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'El monto debe coincidir con el precio actual de la membresia';
        END IF;
    END IF;
END$$
DELIMITER ;
