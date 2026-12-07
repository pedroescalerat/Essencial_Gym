USE gimnasio_db;


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `aparatos` (
  `id_aparato` int unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `marca` varchar(50) DEFAULT NULL,
  `zona` varchar(50) DEFAULT NULL,
  `estado` enum('Funcional','En Mantenimiento','Fuera de Servicio') NOT NULL DEFAULT 'Funcional',
  `fecha_ultimo_mantenimiento` date DEFAULT NULL,
  `id_admin_responsable` int unsigned DEFAULT NULL,
  PRIMARY KEY (`id_aparato`),
  KEY `fk_aparatos_id_admin_responsable` (`id_admin_responsable`),
  KEY `idx_aparatos_estado` (`estado`),
  CONSTRAINT `fk_aparatos_id_admin_responsable` FOREIGN KEY (`id_admin_responsable`) REFERENCES `personal` (`id_personal`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`trigger_runner`@`localhost`*/ /*!50003 TRIGGER `tr_aparatos_estado_mantenimiento` BEFORE UPDATE ON `aparatos` FOR EACH ROW BEGIN
    IF OLD.estado <> NEW.estado
       AND NEW.estado IN ('En Mantenimiento', 'Fuera de Servicio')
       AND (NEW.fecha_ultimo_mantenimiento IS NULL
            OR NEW.fecha_ultimo_mantenimiento = OLD.fecha_ultimo_mantenimiento) THEN
        SET NEW.fecha_ultimo_mantenimiento = CURDATE();
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `clases` (
  `id_clase` int unsigned NOT NULL AUTO_INCREMENT,
  `nombre_clase` enum('Yoga','Pilates','Zumba') NOT NULL,
  `horario` time NOT NULL,
  `dias_semana` varchar(50) NOT NULL,
  `cupo_maximo` int unsigned NOT NULL DEFAULT '20',
  `id_coach` int unsigned NOT NULL,
  PRIMARY KEY (`id_clase`),
  KEY `fk_clases_id_coach` (`id_coach`),
  KEY `idx_clases_nombre` (`nombre_clase`),
  CONSTRAINT `fk_clases_id_coach` FOREIGN KEY (`id_coach`) REFERENCES `personal` (`id_personal`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `chk_clases_cupo_max` CHECK ((`cupo_maximo` > 0))
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `membresias` (
  `id_membresia` int unsigned NOT NULL AUTO_INCREMENT,
  `nombre_plan` varchar(80) NOT NULL,
  `duracion_dias` int unsigned NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `incluye_clases` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_membresia`),
  UNIQUE KEY `uq_membresias_plan` (`nombre_plan`),
  CONSTRAINT `chk_membresias_duracion` CHECK ((`duracion_dias` > 0)),
  CONSTRAINT `chk_membresias_precio` CHECK ((`precio` > 0))
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal` (
  `id_personal` int unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `especialidad` varchar(100) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `id_rol` int unsigned NOT NULL,
  PRIMARY KEY (`id_personal`),
  UNIQUE KEY `uq_personal_email` (`email`),
  KEY `fk_personal_id_rol` (`id_rol`),
  CONSTRAINT `fk_personal_id_rol` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id_rol`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `registros` (
  `id_registro` int unsigned NOT NULL AUTO_INCREMENT,
  `tipo_registro` enum('Entrada Gym','Asistencia Clase','Pago Mensualidad') NOT NULL,
  `fecha_hora` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `monto` decimal(10,2) NOT NULL DEFAULT '0.00',
  `id_usuario` int unsigned NOT NULL,
  `id_clase` int unsigned DEFAULT NULL,
  `id_personal_registro` int unsigned DEFAULT NULL,
  PRIMARY KEY (`id_registro`),
  KEY `fk_registros_id_usuario` (`id_usuario`),
  KEY `fk_registros_id_clase` (`id_clase`),
  KEY `fk_registros_id_personal_registro` (`id_personal_registro`),
  KEY `idx_registros_fecha_tipo` (`fecha_hora`,`tipo_registro`),
  CONSTRAINT `fk_registros_id_clase` FOREIGN KEY (`id_clase`) REFERENCES `clases` (`id_clase`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_registros_id_personal_registro` FOREIGN KEY (`id_personal_registro`) REFERENCES `personal` (`id_personal`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_registros_id_usuario_restrict` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `chk_registros_monto` CHECK ((`monto` >= 0))
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `tr_registros_validar_asistencia` BEFORE INSERT ON `registros` FOR EACH ROW BEGIN
    DECLARE v_estado_membresia VARCHAR(20);
    DECLARE v_incluye_clases   TINYINT;
    DECLARE v_nombre_clase     VARCHAR(30);

    IF NEW.tipo_registro = 'Asistencia Clase' THEN
        IF NEW.id_clase IS NULL THEN
            SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'Debe indicar id_clase (Yoga, Pilates o Zumba) para registrar asistencia';
        END IF;

        SELECT u.estado_membresia, COALESCE(m.incluye_clases, 0)
          INTO v_estado_membresia, v_incluye_clases
          FROM usuarios u
          LEFT JOIN membresias m ON u.id_membresia = m.id_membresia
         WHERE u.id_usuario = NEW.id_usuario;

        IF v_estado_membresia IS NULL OR v_estado_membresia <> 'Activa' THEN
            SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'El cliente no cuenta con membresía activa para asistir a clase';
        END IF;

        IF v_incluye_clases <> 1 THEN
            SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'El plan actual del cliente no incluye clases de Yoga, Pilates o Zumba';
        END IF;

        SELECT nombre_clase INTO v_nombre_clase
          FROM clases
         WHERE id_clase = NEW.id_clase;

        IF v_nombre_clase IS NULL THEN
            SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'La clase indicada no existe';
        END IF;
    END IF;
END */;;
DELIMITER ;
DELIMITER ;;
CREATE DEFINER=`trigger_runner`@`localhost` TRIGGER `tr_registros_validar_vigencia_pago`
BEFORE INSERT ON `registros`
FOR EACH ROW FOLLOWS `tr_registros_validar_asistencia`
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
END;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`trigger_runner`@`localhost`*/ /*!50003 TRIGGER `tr_registros_pago_activar_membresia` AFTER INSERT ON `registros` FOR EACH ROW BEGIN
    DECLARE v_duracion_dias INT DEFAULT 30;

    IF NEW.tipo_registro = 'Pago Mensualidad' AND NEW.monto > 0 THEN
        SELECT COALESCE(m.duracion_dias, 30)
          INTO v_duracion_dias
          FROM usuarios u
          LEFT JOIN membresias m ON u.id_membresia = m.id_membresia
         WHERE u.id_usuario = NEW.id_usuario;

        UPDATE usuarios
           SET estado_membresia = 'Activa',
               fecha_vencimiento = DATE_ADD(
                   GREATEST(COALESCE(fecha_vencimiento, DATE(NEW.fecha_hora)), DATE(NEW.fecha_hora)),
                   INTERVAL v_duracion_dias DAY
               )
         WHERE id_usuario = NEW.id_usuario;
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id_rol` int unsigned NOT NULL AUTO_INCREMENT,
  `nombre_rol` varchar(50) NOT NULL,
  `permiso_gestionar_roles` tinyint(1) NOT NULL DEFAULT '0',
  `permiso_ver_finanzas` tinyint(1) NOT NULL DEFAULT '0',
  `permiso_gestionar_aparatos` tinyint(1) NOT NULL DEFAULT '0',
  `permiso_gestionar_clases` tinyint(1) NOT NULL DEFAULT '0',
  `permiso_registrar_asistencia` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_rol`),
  UNIQUE KEY `uq_roles_nombre` (`nombre_rol`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuarios` (
  `id_usuario` int unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password_hash` varchar(255) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `fecha_registro` date NOT NULL DEFAULT (curdate()),
  `id_membresia` int unsigned DEFAULT NULL,
  `fecha_vencimiento` date DEFAULT NULL,
  `estado_membresia` enum('Activa','Vencida','Suspendida') NOT NULL DEFAULT 'Activa',
  PRIMARY KEY (`id_usuario`),
  UNIQUE KEY `uq_usuarios_email` (`email`),
  KEY `fk_usuarios_id_membresia` (`id_membresia`),
  KEY `idx_usuarios_estado` (`estado_membresia`),
  CONSTRAINT `fk_usuarios_id_membresia_restrict` FOREIGN KEY (`id_membresia`) REFERENCES `membresias` (`id_membresia`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `chk_usuarios_email` CHECK (((`email` is null) or (`email` like _utf8mb4'%@%.%')))
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_reporte_aparatos_estado`(
    IN p_estado VARCHAR(30)
)
BEGIN
    SELECT a.id_aparato,
           a.nombre,
           a.marca,
           a.zona,
           a.estado,
           a.fecha_ultimo_mantenimiento,
           CONCAT(p.nombre, ' ', p.apellido) AS admin_responsable
      FROM aparatos a
      LEFT JOIN personal p ON a.id_admin_responsable = p.id_personal
     WHERE p_estado IS NULL OR p_estado = '' OR a.estado = p_estado
     ORDER BY a.estado, a.id_aparato;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_reporte_asistencias_clase`(
    IN p_desde DATE,
    IN p_hasta DATE
)
BEGIN
    SELECT c.id_clase,
           c.nombre_clase,
           c.horario,
           c.dias_semana,
           CONCAT(p.nombre, ' ', p.apellido) AS coach_asignado,
           COUNT(r.id_registro) AS total_asistencias
      FROM clases c
      INNER JOIN personal p ON c.id_coach = p.id_personal
      LEFT JOIN registros r ON r.id_clase = c.id_clase
           AND r.tipo_registro = 'Asistencia Clase'
           AND DATE(r.fecha_hora) BETWEEN p_desde AND p_hasta
     GROUP BY c.id_clase, c.nombre_clase, c.horario, c.dias_semana, coach_asignado
     ORDER BY total_asistencias DESC, c.horario;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_reporte_carga_coaches`()
BEGIN
    SELECT p.id_personal,
           CONCAT(p.nombre, ' ', p.apellido) AS coach,
           p.especialidad,
           COUNT(DISTINCT c.id_clase) AS clases_asignadas,
           COUNT(reg.id_registro) AS asistencias_registradas
      FROM personal p
      INNER JOIN roles r ON p.id_rol = r.id_rol
      LEFT JOIN clases c ON c.id_coach = p.id_personal
      LEFT JOIN registros reg ON reg.id_clase = c.id_clase AND reg.tipo_registro = 'Asistencia Clase'
     WHERE r.nombre_rol = 'Coach' AND p.activo = 1
     GROUP BY p.id_personal, coach, p.especialidad
     ORDER BY p.id_personal;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_reporte_ganancias_periodo`(
    IN p_desde DATE,
    IN p_hasta DATE
)
BEGIN
    SELECT DATE(fecha_hora) AS fecha,
           COUNT(*) AS num_pagos,
           COALESCE(SUM(monto), 0.00) AS ingreso_total,
           COALESCE(AVG(monto), 0.00) AS pago_promedio
      FROM registros
     WHERE tipo_registro = 'Pago Mensualidad'
       AND DATE(fecha_hora) BETWEEN p_desde AND p_hasta
     GROUP BY DATE(fecha_hora)
     ORDER BY fecha DESC;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_reporte_ingresos_por_membresia`(
    IN p_desde DATE,
    IN p_hasta DATE
)
BEGIN
    DECLARE v_id_mem        INT UNSIGNED;
    DECLARE v_plan          VARCHAR(80);
    DECLARE v_total_plan    DECIMAL(12,2);
    DECLARE v_total_general DECIMAL(12,2);
    DECLARE v_porcentaje    DECIMAL(8,2);
    DECLARE v_fin           BOOLEAN DEFAULT FALSE;

    DECLARE cur_planes CURSOR FOR
        SELECT id_membresia, nombre_plan FROM membresias ORDER BY id_membresia;
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET v_fin = TRUE;

    SELECT COALESCE(SUM(r.monto), 0.00)
      INTO v_total_general
      FROM registros r
     WHERE r.tipo_registro = 'Pago Mensualidad'
       AND DATE(r.fecha_hora) BETWEEN p_desde AND p_hasta;

    DROP TEMPORARY TABLE IF EXISTS tmp_ingresos_plan;
    CREATE TEMPORARY TABLE tmp_ingresos_plan (
        nombre_plan      VARCHAR(80),
        ingresos_plan    DECIMAL(12,2),
        porcentaje_total DECIMAL(8,2)
    );

    OPEN cur_planes;
    ciclo_planes: LOOP
        FETCH cur_planes INTO v_id_mem, v_plan;
        IF v_fin THEN LEAVE ciclo_planes; END IF;

        SELECT COALESCE(SUM(r.monto), 0.00)
          INTO v_total_plan
          FROM registros r
          INNER JOIN usuarios u ON r.id_usuario = u.id_usuario
         WHERE r.tipo_registro = 'Pago Mensualidad'
           AND u.id_membresia = v_id_mem
           AND DATE(r.fecha_hora) BETWEEN p_desde AND p_hasta;

        IF v_total_general > 0 THEN
            SET v_porcentaje = ROUND((v_total_plan / v_total_general) * 100, 2);
        ELSE
            SET v_porcentaje = 0.00;
        END IF;

        INSERT INTO tmp_ingresos_plan VALUES (v_plan, v_total_plan, v_porcentaje);
    END LOOP;
    CLOSE cur_planes;

    SELECT * FROM tmp_ingresos_plan ORDER BY ingresos_plan DESC;
    DROP TEMPORARY TABLE tmp_ingresos_plan;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_reporte_resumen_gimnasio`(
    IN p_desde DATE,
    IN p_hasta DATE,
    OUT p_socios_activos INT,
    OUT p_ingresos_totales DECIMAL(12,2),
    OUT p_asistencias_totales INT
)
BEGIN
    SELECT COUNT(*)
      INTO p_socios_activos
      FROM usuarios
     WHERE estado_membresia = 'Activa';

    SELECT COALESCE(SUM(monto), 0.00)
      INTO p_ingresos_totales
      FROM registros
     WHERE tipo_registro = 'Pago Mensualidad'
       AND DATE(fecha_hora) BETWEEN p_desde AND p_hasta;

    SELECT COUNT(*)
      INTO p_asistencias_totales
      FROM registros
     WHERE tipo_registro = 'Asistencia Clase'
       AND DATE(fecha_hora) BETWEEN p_desde AND p_hasta;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_reporte_socios_sin_registros`()
BEGIN
    SELECT u.id_usuario,
           CONCAT(u.nombre, ' ', u.apellido) AS cliente,
           u.email,
           u.estado_membresia,
           u.fecha_vencimiento
      FROM usuarios u
      LEFT JOIN registros r ON u.id_usuario = r.id_usuario
     WHERE r.id_registro IS NULL
     ORDER BY u.id_usuario;
END ;;
DELIMITER ;

CREATE TABLE IF NOT EXISTS `recuperacion_contrasenas` (
  `id_recuperacion` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_usuario` int unsigned NOT NULL,
  `token_hash` char(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `fecha_creacion` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `fecha_expiracion` datetime NOT NULL,
  `usado_en` datetime DEFAULT NULL,
  PRIMARY KEY (`id_recuperacion`),
  UNIQUE KEY `uq_recuperacion_token_hash` (`token_hash`),
  KEY `idx_recuperacion_usuario_estado` (`id_usuario`,`usado_en`,`fecha_expiracion`),
  CONSTRAINT `fk_recuperacion_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
