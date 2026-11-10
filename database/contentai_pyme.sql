-- phpMyAdmin SQL Dump
-- versión adaptada para ContentAI-PYME con Roles, Contexto Extendido y Cuenta Única
--
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

CREATE DATABASE IF NOT EXISTS contentai_pyme;
USE contentai_pyme;

-- --------------------------------------------------------
-- 1. TABLA: usuarios (CON ROLES Y SEGURIDAD, UNA SOLA CUENTA)
-- --------------------------------------------------------
CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `avatar_url` longtext DEFAULT NULL COMMENT 'URL o Base64 de la foto de perfil',
  `rol` enum('admin','empleado','demo') DEFAULT 'admin' COMMENT 'Define los permisos',
  `id_empresa` int(11) DEFAULT NULL COMMENT 'NULL para admin, ID de la empresa para empleados',
  `forzar_cambio_pass` tinyint(1) DEFAULT 0 COMMENT '1 = Empleado debe cambiar clave genérica',
  `estado` tinyint(1) DEFAULT 1,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp(),
  `actualizado_en` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_usuario`),
  UNIQUE KEY `correo` (`correo`),
  KEY `fk_usuario_empresa_idx` (`id_empresa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `correo`, `password_hash`, `avatar_url`, `rol`, `id_empresa`, `forzar_cambio_pass`, `estado`, `creado_en`, `actualizado_en`) VALUES
(1, 'Demo Admin', 'demo@contentai.pe', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, 'admin', NULL, 0, 1, '2026-11-03 00:45:36', '2026-11-03 00:45:36');


-- --------------------------------------------------------
-- 2. TABLA: empresas (MANTIENE SU ESTRUCTURA ORIGINAL)
-- --------------------------------------------------------
CREATE TABLE `empresas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_usuario` int(11) NOT NULL COMMENT 'Hace referencia al ADMIN creador',
  `nombre_comercial` varchar(150) NOT NULL,
  `actividad_economica` varchar(120) NOT NULL,
  `descripcion` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL COMMENT 'Guarda público, diferencia, tono y canales' CHECK (json_valid(`descripcion`)),
  `ubicacion` varchar(150) DEFAULT '',
  `logo_url` longtext DEFAULT NULL,
  `colores_marca` varchar(100) DEFAULT '#6750d8',
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp(),
  `actualizado_en` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_usuario` (`id_usuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `empresas` (`id`, `id_usuario`, `nombre_comercial`, `actividad_economica`, `descripcion`, `ubicacion`, `logo_url`, `colores_marca`, `creado_en`, `actualizado_en`) VALUES
(1, 1, 'Café La Cumbre', 'Alimentos y bebidas', '{\"productos\": \"Café de especialidad, postres artesanales y brunch.\", \"clientes\": \"Jóvenes profesionales, estudiantes y amantes del buen café.\", \"diferencia\": \"Granos recién tostados de origen peruano y ambiente acogedor.\", \"tono\": \"Cercano y amigable\", \"canales\": \"Facebook,Instagram,WhatsApp\"}', 'Lima, Perú', NULL, '#6750d8', '2026-11-03 00:45:37', '2026-11-03 00:45:37');


-- --------------------------------------------------------
-- 3. TABLA NUEVA: catalogo_contexto (PRODUCTOS Y SERVICIOS)
-- --------------------------------------------------------
CREATE TABLE `catalogo_contexto` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_empresa` int(11) NOT NULL,
  `tipo` enum('producto','servicio') NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `descripcion_breve` text NOT NULL,
  `beneficios_caracteristicas` text DEFAULT NULL,
  `publico_especifico` text DEFAULT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_catalogo_empresa` (`id_empresa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- --------------------------------------------------------
-- 4. TABLA NUEVA: campanias (CAMPAÑAS COMERCIALES)
-- --------------------------------------------------------
CREATE TABLE `campanias` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_empresa` int(11) NOT NULL,
  `nombre_campania` varchar(150) NOT NULL,
  `objetivo_comercial` varchar(255) NOT NULL,
  `detalles_promocion` text NOT NULL,
  `fecha_inicio` date DEFAULT NULL,
  `fecha_fin` date DEFAULT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_campania_empresa` (`id_empresa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- --------------------------------------------------------
-- 5. TABLA: posts (MANTIENE SU ESTRUCTURA)
-- --------------------------------------------------------
CREATE TABLE `posts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_empresa` int(11) NOT NULL,
  `canal` varchar(50) NOT NULL COMMENT 'Facebook, Instagram, TikTok, WhatsApp, Email',
  `objetivo` varchar(120) NOT NULL,
  `tema` varchar(255) NOT NULL,
  `texto` text NOT NULL COMMENT 'Copy generado o editado',
  `imagen_url` longtext DEFAULT NULL,
  `prompt_imagen` text DEFAULT NULL,
  `estado` enum('draft','approved','published') DEFAULT 'draft',
  `fecha_programada` datetime DEFAULT NULL,
  `creado_en` datetime DEFAULT current_timestamp(),
  `actualizado_en` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_empresa_estado` (`id_empresa`,`estado`),
  KEY `idx_canal` (`canal`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `posts` (`id`, `id_empresa`, `canal`, `objetivo`, `tema`, `texto`, `imagen_url`, `prompt_imagen`, `estado`, `fecha_programada`, `creado_en`, `actualizado_en`) VALUES
(1, 1, 'Instagram', 'Aumentar las ventas', 'Lanzamiento de nuestro nuevo Latte de Vainilla', 'Una propuesta para descubrir 💡\n\n**Lanzamiento de nuestro nuevo Latte de Vainilla**\n\nQueremos compartir contigo algo especial. En Café La Cumbre trabajamos para compartir experiencias con nuestra comunidad.\n\nEscríbenos para conocer disponibilidad y detalles.\n\n#cafelacumbre #Emprendimiento #PYMES', './assets/images/cafe-editorial.jpg', NULL, 'approved', NULL, '2026-11-02 19:45:37', '2026-11-02 19:45:37'),
(2, 1, 'Facebook', 'Fidelizar clientes', 'Agradecimiento a nuestros clientes del fin de semana', 'Gracias por estar aquí ❤️\n\n**Agradecimiento a nuestros clientes del fin de semana**\n\nQueremos compartir contigo algo especial. En Café La Cumbre nos encanta mantenerte al tanto de lo que hacemos.\n\nCuéntanos qué te gustaría ver próximamente.\n\n#cafelacumbre #Emprendimiento #PYMES', './assets/images/community.svg', NULL, 'draft', NULL, '2026-11-02 19:45:37', '2026-11-02 19:45:37');


-- --------------------------------------------------------
-- 6. TABLA: historial_generaciones
-- --------------------------------------------------------
CREATE TABLE `historial_generaciones` (
  `id_generacion` int(11) NOT NULL AUTO_INCREMENT,
  `id_empresa` int(11) NOT NULL,
  `canal` varchar(50) NOT NULL,
  `objetivo` varchar(120) NOT NULL,
  `prompt_tema` text NOT NULL,
  `variante_num` int(11) DEFAULT 0,
  `resultado_texto` text NOT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_generacion`),
  KEY `fk_historial_empresa` (`id_empresa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- --------------------------------------------------------
-- 7. TABLA: medios_ia
-- --------------------------------------------------------
CREATE TABLE `medios_ia` (
  `id_medio` int(11) NOT NULL AUTO_INCREMENT,
  `id_empresa` int(11) NOT NULL,
  `id_post` int(11) DEFAULT NULL,
  `tipo` enum('imagen_ia','subida_usuario','logo') DEFAULT 'imagen_ia',
  `prompt_usado` text DEFAULT NULL,
  `url_archivo` longtext NOT NULL,
  `formato` varchar(20) DEFAULT 'jpg',
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_medio`),
  KEY `fk_medio_empresa` (`id_empresa`),
  KEY `fk_medio_post` (`id_post`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- --------------------------------------------------------
-- RESTRICCIONES (FOREIGN KEYS)
-- --------------------------------------------------------

-- Los empleados se borran en cascada si se borra la empresa
ALTER TABLE `usuarios`
  ADD CONSTRAINT `fk_usuario_empresa_ref` FOREIGN KEY (`id_empresa`) REFERENCES `empresas` (`id`) ON DELETE CASCADE;

-- La empresa hace referencia al ADMIN que la creó
ALTER TABLE `empresas`
  ADD CONSTRAINT `fk_empresa_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE;

ALTER TABLE `catalogo_contexto`
  ADD CONSTRAINT `fk_catalogo_empresa` FOREIGN KEY (`id_empresa`) REFERENCES `empresas` (`id`) ON DELETE CASCADE;

ALTER TABLE `campanias`
  ADD CONSTRAINT `fk_campania_empresa` FOREIGN KEY (`id_empresa`) REFERENCES `empresas` (`id`) ON DELETE CASCADE;

ALTER TABLE `historial_generaciones`
  ADD CONSTRAINT `fk_historial_empresa` FOREIGN KEY (`id_empresa`) REFERENCES `empresas` (`id`) ON DELETE CASCADE;

ALTER TABLE `medios_ia`
  ADD CONSTRAINT `fk_medio_empresa` FOREIGN KEY (`id_empresa`) REFERENCES `empresas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_medio_post` FOREIGN KEY (`id_post`) REFERENCES `posts` (`id`) ON DELETE SET NULL;

ALTER TABLE `posts`
  ADD CONSTRAINT `fk_post_empresa` FOREIGN KEY (`id_empresa`) REFERENCES `empresas` (`id`) ON DELETE CASCADE;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;