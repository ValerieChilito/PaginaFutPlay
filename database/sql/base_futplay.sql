CREATE DATABASE IF NOT EXISTS `base_futplay` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `base_futplay`;

SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';
SET time_zone = '+00:00';
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `api_token`, `intento_login`, `estadistica_jugador`, `sancion`, `respuesta_entrenador`, `postulacion_arbitro`, `convocatoria_arbitro`, `perfil_profesional`, `comprobante`, `pago`, `clasificacion`, `partido`, `inscripcion`, `entrenamiento`, `equipojugador`, `equipocolor`, `jugadorposicion`, `disponibilidadarbitro`, `horarioadministrador`, `telefono`, `equipo`, `torneo`, `personas`, `posicion`, `metodopago`, `color`, `categoria`, `localidad`, `job_batches`, `jobs`, `failed_jobs`, `cache_locks`, `cache`, `migrations`;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000001_create_cache_table', 1),
(2, '0001_01_01_000002_create_jobs_table', 1);

CREATE TABLE `localidad` (
  `id_localidad` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(40) NOT NULL,
  PRIMARY KEY (`id_localidad`),
  UNIQUE KEY `uq_localidad_nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `localidad` (`id_localidad`, `nombre`) VALUES
(1, 'Usaquén'),
(2, 'Chapinero'),
(3, 'Santa Fe'),
(4, 'San Cristóbal'),
(5, 'Usme'),
(6, 'Tunjuelito'),
(7, 'Bosa'),
(8, 'Kennedy'),
(9, 'Fontibón'),
(10, 'Engativá'),
(11, 'Suba'),
(12, 'Barrios Unidos'),
(13, 'Teusaquillo'),
(14, 'Los Mártires'),
(15, 'Antonio Nariño'),
(16, 'Puente Aranda'),
(17, 'La Candelaria'),
(18, 'Rafael Uribe Uribe'),
(19, 'Ciudad Bolívar'),
(20, 'Sumapaz');

CREATE TABLE `categoria` (
  `id_categoria` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_categoria` varchar(30) NOT NULL,
  PRIMARY KEY (`id_categoria`),
  UNIQUE KEY `uq_categoria_nombre` (`nombre_categoria`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `categoria` (`id_categoria`, `nombre_categoria`) VALUES
(1, 'Infantil (8 - 12 años)'),
(2, 'Juvenil Sub-15'),
(3, 'Juvenil Sub-17'),
(4, 'Juvenil Sub-20'),
(5, 'Libre Masculino'),
(6, 'Libre Femenino'),
(7, 'Máster +35');

CREATE TABLE `color` (
  `id_color` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(20) NOT NULL,
  PRIMARY KEY (`id_color`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `metodopago` (
  `id_metodo` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_metodo` varchar(20) NOT NULL,
  PRIMARY KEY (`id_metodo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `posicion` (
  `id_posicion` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_posicion` varchar(20) NOT NULL,
  PRIMARY KEY (`id_posicion`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `personas` (
  `id_persona` int(11) NOT NULL AUTO_INCREMENT,
  `tipo_documento` varchar(20) NOT NULL,
  `num_documento` varchar(20) NOT NULL,
  `primer_nombre` varchar(25) NOT NULL,
  `segundo_nombre` varchar(25) DEFAULT NULL,
  `primer_apellido` varchar(25) NOT NULL,
  `segundo_apellido` varchar(25) DEFAULT NULL,
  `correo` varchar(100) NOT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `rol` varchar(30) NOT NULL DEFAULT 'jugador',
  `estado` varchar(20) NOT NULL DEFAULT 'Activo',
  PRIMARY KEY (`id_persona`),
  UNIQUE KEY `uq_personas_documento` (`num_documento`),
  UNIQUE KEY `uq_personas_correo` (`correo`),
  CONSTRAINT `chk_personas_rol` CHECK (`rol` IN ('jugador','organizador','arbitro','entrenador','administrador')),
  CONSTRAINT `chk_personas_estado` CHECK (`estado` IN ('Activo','Suspendido'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `personas` (`id_persona`, `tipo_documento`, `num_documento`, `primer_nombre`, `segundo_nombre`, `primer_apellido`, `segundo_apellido`, `correo`, `fecha_nacimiento`, `password`, `rol`, `estado`) VALUES
(1, 'CC', '125466752', 'elza', 'pato', 'contreras', 'Cruces', 'sh4rkt1t1@gmail.com', NULL, '$2y$12$NX7wvN3.aWv8bCG0F53nm.uvcW.kGslMozgy4LPOolRajY2u.a5Qy', 'organizador', 'Activo');

CREATE TABLE `telefono` (
  `id_telefono` int(11) NOT NULL AUTO_INCREMENT,
  `id_persona` int(11) NOT NULL,
  `tipo_telefono` varchar(20) NOT NULL,
  `num_telefono` varchar(25) NOT NULL,
  PRIMARY KEY (`id_telefono`),
  KEY `id_persona` (`id_persona`),
  CONSTRAINT `telefono_ibfk_1` FOREIGN KEY (`id_persona`) REFERENCES `personas` (`id_persona`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `telefono` (`id_telefono`, `id_persona`, `tipo_telefono`, `num_telefono`) VALUES
(1, 1, 'Celular', '3219422220');

CREATE TABLE `intento_login` (
  `correo` varchar(100) NOT NULL,
  `intentos` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `bloqueado_hasta` datetime DEFAULT NULL,
  PRIMARY KEY (`correo`),
  CONSTRAINT `chk_intentos_login` CHECK (`intentos` <= 3)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `api_token` (
  `id_token` int(11) NOT NULL AUTO_INCREMENT,
  `id_persona` int(11) NOT NULL,
  `token_hash` char(64) NOT NULL,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp(),
  `expira_en` datetime NOT NULL,
  PRIMARY KEY (`id_token`),
  UNIQUE KEY `uq_api_token_hash` (`token_hash`),
  KEY `id_persona` (`id_persona`),
  CONSTRAINT `api_token_ibfk_1` FOREIGN KEY (`id_persona`) REFERENCES `personas` (`id_persona`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `perfil_profesional` (
  `id_persona` int(11) NOT NULL,
  `rol` varchar(20) NOT NULL,
  `categoria` varchar(30) DEFAULT NULL,
  `experiencia` tinyint(3) UNSIGNED DEFAULT NULL,
  `sueldo` decimal(12,2) DEFAULT NULL,
  `disponibilidad` varchar(20) NOT NULL DEFAULT 'Disponible',
  PRIMARY KEY (`id_persona`),
  CONSTRAINT `perfil_profesional_ibfk_1` FOREIGN KEY (`id_persona`) REFERENCES `personas` (`id_persona`) ON DELETE CASCADE,
  CONSTRAINT `chk_perfil_rol` CHECK (`rol` IN ('arbitro','entrenador')),
  CONSTRAINT `chk_perfil_disponibilidad` CHECK (`disponibilidad` IN ('Disponible','No disponible','Incapacitado')),
  CONSTRAINT `chk_perfil_sueldo` CHECK (`sueldo` IS NULL OR (`rol` = 'arbitro' AND `sueldo` BETWEEN 1800000 AND 4200000) OR (`rol` = 'entrenador' AND `sueldo` BETWEEN 1200000 AND 4200000))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `torneo` (
  `id_torneo` int(11) NOT NULL AUTO_INCREMENT,
  `id_localidad` int(11) NOT NULL,
  `id_categoria` int(11) NOT NULL,
  `id_organizador` int(11) NOT NULL,
  `nombre` varchar(20) NOT NULL,
  `cancha` varchar(60) NOT NULL,
  `premio` decimal(12,2) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date DEFAULT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Activo',
  `cupos_maximos` int(11) NOT NULL,
  PRIMARY KEY (`id_torneo`),
  KEY `id_localidad` (`id_localidad`),
  KEY `id_categoria` (`id_categoria`),
  KEY `id_organizador` (`id_organizador`),
  CONSTRAINT `torneo_ibfk_1` FOREIGN KEY (`id_localidad`) REFERENCES `localidad` (`id_localidad`),
  CONSTRAINT `torneo_ibfk_2` FOREIGN KEY (`id_categoria`) REFERENCES `categoria` (`id_categoria`),
  CONSTRAINT `torneo_ibfk_3` FOREIGN KEY (`id_organizador`) REFERENCES `personas` (`id_persona`),
  CONSTRAINT `chk_torneo_premio` CHECK (`premio` >= 2000000 AND `premio` <= 10000000),
  CONSTRAINT `chk_torneo_fecha_inicio` CHECK (`fecha_inicio` >= '2026-01-01' AND `fecha_inicio` <= '2027-12-31'),
  CONSTRAINT `chk_torneo_fecha_fin` CHECK (`fecha_fin` IS NULL OR (`fecha_fin` >= `fecha_inicio` AND `fecha_fin` <= '2027-12-31')),
  CONSTRAINT `chk_torneo_cupos` CHECK (`cupos_maximos` BETWEEN 2 AND 16 AND `cupos_maximos` % 2 = 0),
  CONSTRAINT `chk_torneo_estado` CHECK (`estado` IN ('Activo','Cerrado','Cancelado'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `equipo` (
  `id_equipo` int(11) NOT NULL AUTO_INCREMENT,
  `id_localidad` int(11) NOT NULL,
  `id_categoria` int(11) DEFAULT NULL,
  `id_creador` int(11) DEFAULT NULL,
  `nombre` varchar(20) NOT NULL,
  `cancha` varchar(60) DEFAULT NULL,
  `dias_entreno` varchar(60) DEFAULT NULL,
  `hora_entreno` time DEFAULT NULL,
  PRIMARY KEY (`id_equipo`),
  KEY `id_localidad` (`id_localidad`),
  KEY `id_categoria` (`id_categoria`),
  KEY `id_creador` (`id_creador`),
  CONSTRAINT `equipo_ibfk_1` FOREIGN KEY (`id_localidad`) REFERENCES `localidad` (`id_localidad`),
  CONSTRAINT `equipo_ibfk_2` FOREIGN KEY (`id_categoria`) REFERENCES `categoria` (`id_categoria`),
  CONSTRAINT `equipo_ibfk_3` FOREIGN KEY (`id_creador`) REFERENCES `personas` (`id_persona`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `equipocolor` (
  `id_equipo` int(11) NOT NULL,
  `id_color` int(11) NOT NULL,
  `tipo_uniforme` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id_equipo`,`id_color`),
  KEY `id_color` (`id_color`),
  CONSTRAINT `equipocolor_ibfk_1` FOREIGN KEY (`id_equipo`) REFERENCES `equipo` (`id_equipo`) ON DELETE CASCADE,
  CONSTRAINT `equipocolor_ibfk_2` FOREIGN KEY (`id_color`) REFERENCES `color` (`id_color`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `equipojugador` (
  `id_equipo` int(11) NOT NULL,
  `id_jugador` int(11) NOT NULL,
  `numero_camiseta` varchar(20) DEFAULT NULL,
  `fecha_ingreso` date DEFAULT NULL,
  PRIMARY KEY (`id_equipo`,`id_jugador`),
  KEY `id_jugador` (`id_jugador`),
  CONSTRAINT `equipojugador_ibfk_1` FOREIGN KEY (`id_jugador`) REFERENCES `personas` (`id_persona`) ON DELETE CASCADE,
  CONSTRAINT `equipojugador_ibfk_2` FOREIGN KEY (`id_equipo`) REFERENCES `equipo` (`id_equipo`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `jugadorposicion` (
  `id_jugador` int(11) NOT NULL,
  `id_posicion` int(11) NOT NULL,
  PRIMARY KEY (`id_jugador`,`id_posicion`),
  KEY `id_posicion` (`id_posicion`),
  CONSTRAINT `jugadorposicion_ibfk_1` FOREIGN KEY (`id_jugador`) REFERENCES `personas` (`id_persona`) ON DELETE CASCADE,
  CONSTRAINT `jugadorposicion_ibfk_2` FOREIGN KEY (`id_posicion`) REFERENCES `posicion` (`id_posicion`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `disponibilidadarbitro` (
  `id_disponibilidad` int(11) NOT NULL AUTO_INCREMENT,
  `id_arbitro` int(11) NOT NULL,
  `dia_semana` tinyint(10) NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  PRIMARY KEY (`id_disponibilidad`),
  KEY `id_arbitro` (`id_arbitro`),
  CONSTRAINT `disponibilidadarbitro_ibfk_1` FOREIGN KEY (`id_arbitro`) REFERENCES `personas` (`id_persona`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `horarioadministrador` (
  `id_horario` int(11) NOT NULL AUTO_INCREMENT,
  `id_administrador` int(11) NOT NULL,
  `dia_semana` tinyint(10) NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  PRIMARY KEY (`id_horario`),
  KEY `id_administrador` (`id_administrador`),
  CONSTRAINT `horarioadministrador_ibfk_1` FOREIGN KEY (`id_administrador`) REFERENCES `personas` (`id_persona`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `entrenamiento` (
  `id_entrenamiento` int(11) NOT NULL AUTO_INCREMENT,
  `id_equipo` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `dia_semana` tinyint(10) NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  `actividades` varchar(255) NOT NULL,
  `sesiones` tinyint(4) NOT NULL,
  `evaluaciones` tinyint(4) DEFAULT NULL,
  `lugar` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id_entrenamiento`),
  KEY `id_equipo` (`id_equipo`),
  CONSTRAINT `entrenamiento_ibfk_1` FOREIGN KEY (`id_equipo`) REFERENCES `equipo` (`id_equipo`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `inscripcion` (
  `id_inscripcion` int(11) NOT NULL AUTO_INCREMENT,
  `id_equipo` int(11) NOT NULL,
  `id_torneo` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Pendiente',
  PRIMARY KEY (`id_inscripcion`),
  UNIQUE KEY `uq_inscripcion_equipo_torneo` (`id_equipo`,`id_torneo`),
  KEY `id_torneo` (`id_torneo`),
  CONSTRAINT `inscripcion_ibfk_1` FOREIGN KEY (`id_equipo`) REFERENCES `equipo` (`id_equipo`),
  CONSTRAINT `inscripcion_ibfk_2` FOREIGN KEY (`id_torneo`) REFERENCES `torneo` (`id_torneo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `partido` (
  `id_partido` int(11) NOT NULL AUTO_INCREMENT,
  `id_torneo` int(11) NOT NULL,
  `id_equipo_local` int(11) NOT NULL,
  `id_equipo_visitante` int(11) NOT NULL,
  `id_arbitro` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `hora` time NOT NULL,
  `marcador_local` int(11) NOT NULL DEFAULT 0,
  `marcador_visitante` int(11) NOT NULL DEFAULT 0,
  `estado` varchar(20) NOT NULL DEFAULT 'Programado',
  PRIMARY KEY (`id_partido`),
  KEY `id_torneo` (`id_torneo`),
  KEY `id_equipo_local` (`id_equipo_local`),
  KEY `id_equipo_visitante` (`id_equipo_visitante`),
  KEY `id_arbitro` (`id_arbitro`),
  CONSTRAINT `partido_ibfk_1` FOREIGN KEY (`id_torneo`) REFERENCES `torneo` (`id_torneo`),
  CONSTRAINT `partido_ibfk_2` FOREIGN KEY (`id_equipo_local`) REFERENCES `equipo` (`id_equipo`),
  CONSTRAINT `partido_ibfk_3` FOREIGN KEY (`id_equipo_visitante`) REFERENCES `equipo` (`id_equipo`),
  CONSTRAINT `partido_ibfk_4` FOREIGN KEY (`id_arbitro`) REFERENCES `personas` (`id_persona`),
  CONSTRAINT `chk_partido_marcador` CHECK (`marcador_local` >= 0 AND `marcador_visitante` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `clasificacion` (
  `id_clasificacion` int(11) NOT NULL AUTO_INCREMENT,
  `id_torneo` int(11) NOT NULL,
  `id_equipo` int(11) NOT NULL,
  `puntos` int(11) NOT NULL,
  `partidos_jugados` int(11) NOT NULL,
  `partidos_ganados` int(11) NOT NULL,
  `partidos_empatados` int(11) NOT NULL,
  `partidos_perdidos` int(11) NOT NULL,
  `goles_favor` int(11) NOT NULL,
  `goles_contra` int(11) NOT NULL,
  `goles_diferencia` int(11) NOT NULL,
  PRIMARY KEY (`id_clasificacion`),
  KEY `id_torneo` (`id_torneo`),
  KEY `id_equipo` (`id_equipo`),
  CONSTRAINT `clasificacion_ibfk_1` FOREIGN KEY (`id_torneo`) REFERENCES `torneo` (`id_torneo`),
  CONSTRAINT `clasificacion_ibfk_2` FOREIGN KEY (`id_equipo`) REFERENCES `equipo` (`id_equipo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `pago` (
  `id_pago` int(11) NOT NULL AUTO_INCREMENT,
  `id_inscripcion` int(11) NOT NULL,
  `id_metodo` int(11) NOT NULL,
  `fecha_pago` date NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id_pago`),
  KEY `id_inscripcion` (`id_inscripcion`),
  KEY `id_metodo` (`id_metodo`),
  CONSTRAINT `pago_ibfk_1` FOREIGN KEY (`id_inscripcion`) REFERENCES `inscripcion` (`id_inscripcion`),
  CONSTRAINT `pago_ibfk_2` FOREIGN KEY (`id_metodo`) REFERENCES `metodopago` (`id_metodo`),
  CONSTRAINT `chk_pago_valor` CHECK (`valor` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `comprobante` (
  `id_comprobante` int(11) NOT NULL AUTO_INCREMENT,
  `id_pago` int(11) NOT NULL,
  `fecha_emision` date NOT NULL,
  PRIMARY KEY (`id_comprobante`),
  KEY `id_pago` (`id_pago`),
  CONSTRAINT `comprobante_ibfk_1` FOREIGN KEY (`id_pago`) REFERENCES `pago` (`id_pago`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `convocatoria_arbitro` (
  `id_convocatoria` int(11) NOT NULL AUTO_INCREMENT,
  `id_torneo` int(11) NOT NULL,
  `fecha_partido` date NOT NULL,
  `pago` decimal(12,2) NOT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Abierta',
  `creada_en` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_convocatoria`),
  KEY `id_torneo` (`id_torneo`),
  CONSTRAINT `convocatoria_arbitro_ibfk_1` FOREIGN KEY (`id_torneo`) REFERENCES `torneo` (`id_torneo`) ON DELETE CASCADE,
  CONSTRAINT `chk_convocatoria_pago` CHECK (`pago` BETWEEN 1800000 AND 4200000),
  CONSTRAINT `chk_convocatoria_fecha` CHECK (`fecha_partido` >= '2026-01-01' AND `fecha_partido` <= '2027-12-31'),
  CONSTRAINT `chk_convocatoria_estado` CHECK (`estado` IN ('Abierta','Cerrada'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `postulacion_arbitro` (
  `id_postulacion` int(11) NOT NULL AUTO_INCREMENT,
  `id_convocatoria` int(11) NOT NULL,
  `id_arbitro` int(11) NOT NULL,
  `nota` varchar(255) DEFAULT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Pendiente',
  `creada_en` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_postulacion`),
  UNIQUE KEY `uq_postulacion` (`id_convocatoria`,`id_arbitro`),
  KEY `id_arbitro` (`id_arbitro`),
  CONSTRAINT `postulacion_arbitro_ibfk_1` FOREIGN KEY (`id_convocatoria`) REFERENCES `convocatoria_arbitro` (`id_convocatoria`) ON DELETE CASCADE,
  CONSTRAINT `postulacion_arbitro_ibfk_2` FOREIGN KEY (`id_arbitro`) REFERENCES `personas` (`id_persona`) ON DELETE CASCADE,
  CONSTRAINT `chk_postulacion_estado` CHECK (`estado` IN ('Pendiente','Aceptada','Rechazada'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `respuesta_entrenador` (
  `id_respuesta` int(11) NOT NULL AUTO_INCREMENT,
  `id_torneo` int(11) NOT NULL,
  `id_entrenador` int(11) NOT NULL,
  `estado` varchar(20) NOT NULL,
  `pago` decimal(12,2) DEFAULT NULL,
  `respondida_en` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_respuesta`),
  UNIQUE KEY `uq_respuesta` (`id_torneo`,`id_entrenador`),
  KEY `id_entrenador` (`id_entrenador`),
  CONSTRAINT `respuesta_entrenador_ibfk_1` FOREIGN KEY (`id_torneo`) REFERENCES `torneo` (`id_torneo`) ON DELETE CASCADE,
  CONSTRAINT `respuesta_entrenador_ibfk_2` FOREIGN KEY (`id_entrenador`) REFERENCES `personas` (`id_persona`) ON DELETE CASCADE,
  CONSTRAINT `chk_respuesta_estado` CHECK (`estado` IN ('Aceptada','Rechazada')),
  CONSTRAINT `chk_respuesta_pago` CHECK ((`estado` = 'Rechazada' AND `pago` IS NULL) OR (`estado` = 'Aceptada' AND `pago` BETWEEN 1200000 AND 4200000))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `sancion` (
  `id_sancion` int(11) NOT NULL AUTO_INCREMENT,
  `id_jugador` int(11) NOT NULL,
  `id_torneo` int(11) DEFAULT NULL,
  `tipo` varchar(30) NOT NULL,
  `motivo` varchar(100) NOT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Vigente',
  `fecha` date NOT NULL,
  PRIMARY KEY (`id_sancion`),
  KEY `id_jugador` (`id_jugador`),
  KEY `id_torneo` (`id_torneo`),
  CONSTRAINT `sancion_ibfk_1` FOREIGN KEY (`id_jugador`) REFERENCES `personas` (`id_persona`) ON DELETE CASCADE,
  CONSTRAINT `sancion_ibfk_2` FOREIGN KEY (`id_torneo`) REFERENCES `torneo` (`id_torneo`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `estadistica_jugador` (
  `id_jugador` int(11) NOT NULL,
  `partidos` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `goles` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `asistencias` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `minutos` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `amarillas` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `rojas` int(10) UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_jugador`),
  CONSTRAINT `estadistica_jugador_ibfk_1` FOREIGN KEY (`id_jugador`) REFERENCES `personas` (`id_persona`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
