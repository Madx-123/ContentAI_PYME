
-- =====================================================
-- CONTENTAI-PYME
-- Base de datos: ContentaiPyme
-- =====================================================

CREATE DATABASE IF NOT EXISTS ContentaiPyme
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE ContentaiPyme;

-- =====================================================
-- 1. USUARIOS
-- =====================================================

CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(120) NOT NULL,
    correo VARCHAR(190) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    rol ENUM('admin','empleado') NOT NULL DEFAULT 'admin',
    id_empresa INT UNSIGNED NULL,
    forzar_cambio_pass TINYINT(1) NOT NULL DEFAULT 0,
    avatar_url VARCHAR(500) NULL,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id_usuario),
    UNIQUE KEY uq_usuarios_correo (correo),
    INDEX ix_usuario_empresa (id_empresa)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 2. EMPRESAS
-- =====================================================

CREATE TABLE IF NOT EXISTS empresas (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_usuario INT UNSIGNED NOT NULL,
    nombre_comercial VARCHAR(180) NOT NULL,
    actividad_economica VARCHAR(120) NOT NULL,
    descripcion TEXT NULL,
    ubicacion VARCHAR(180) NULL,
    logo_url VARCHAR(500) NULL,

    PRIMARY KEY (id),
    UNIQUE KEY uq_empresas_usuario (id_usuario),

    CONSTRAINT fk_empresas_usuario
        FOREIGN KEY (id_usuario)
        REFERENCES usuarios(id_usuario)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 3. CATALOGO DE PRODUCTOS Y SERVICIOS
-- =====================================================

CREATE TABLE IF NOT EXISTS catalogo_items (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_empresa INT UNSIGNED NOT NULL,
    tipo ENUM('producto','servicio') NOT NULL,
    nombre VARCHAR(180) NOT NULL,
    descripcion TEXT NULL,
    caracteristicas TEXT NULL,
    beneficios TEXT NULL,
    precio_referencia VARCHAR(100) NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,

    PRIMARY KEY (id),
    INDEX ix_catalogo_empresa (id_empresa),

    CONSTRAINT fk_catalogo_empresa
        FOREIGN KEY (id_empresa)
        REFERENCES empresas(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 4. PUBLICOS OBJETIVO
-- =====================================================

CREATE TABLE IF NOT EXISTS publicos_objetivo (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_empresa INT UNSIGNED NOT NULL,
    nombre VARCHAR(180) NOT NULL,
    descripcion TEXT NOT NULL,
    necesidades TEXT NULL,
    canales VARCHAR(250) NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,

    PRIMARY KEY (id),
    INDEX ix_publicos_empresa (id_empresa),

    CONSTRAINT fk_publicos_empresa
        FOREIGN KEY (id_empresa)
        REFERENCES empresas(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 5. IDENTIDAD DE MARCA
-- =====================================================

CREATE TABLE IF NOT EXISTS identidades_marca (
    id_empresa INT UNSIGNED NOT NULL,
    tono VARCHAR(160) NOT NULL,
    estilo VARCHAR(500) NULL,
    valores TEXT NULL,
    palabras_clave TEXT NULL,
    propuesta_valor TEXT NULL,
    restricciones TEXT NULL,

    PRIMARY KEY (id_empresa),

    CONSTRAINT fk_marca_empresa
        FOREIGN KEY (id_empresa)
        REFERENCES empresas(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 6. CAMPANAS COMERCIALES
-- =====================================================

CREATE TABLE IF NOT EXISTS campanias (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_empresa INT UNSIGNED NOT NULL,
    nombre VARCHAR(180) NOT NULL,
    objetivo VARCHAR(250) NOT NULL,
    descripcion TEXT NULL,
    canal VARCHAR(60) NULL,
    fecha_inicio DATE NULL,
    fecha_fin DATE NULL,
    estado ENUM('borrador','activa','finalizada')
        NOT NULL DEFAULT 'borrador',
    activo TINYINT(1) NOT NULL DEFAULT 1,

    PRIMARY KEY (id),
    INDEX ix_campanias_empresa (id_empresa),

    CONSTRAINT fk_campanias_empresa
        FOREIGN KEY (id_empresa)
        REFERENCES empresas(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 7. GENERACIONES DE CONTENIDO
-- Preparado para la futura conexion con IA
-- =====================================================

CREATE TABLE IF NOT EXISTS generaciones (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_empresa INT UNSIGNED NOT NULL,
    id_usuario INT UNSIGNED NULL,
    id_catalogo INT UNSIGNED NULL,
    id_publico INT UNSIGNED NULL,
    id_campania INT UNSIGNED NULL,
    formato VARCHAR(80) NOT NULL,
    canal VARCHAR(60) NOT NULL,
    objetivo VARCHAR(150) NULL,
    tema VARCHAR(500) NOT NULL,
    proveedor VARCHAR(40) NOT NULL,
    modelo VARCHAR(100) NOT NULL,
    contexto_json LONGTEXT NULL,
    prompt LONGTEXT NOT NULL,
    respuesta LONGTEXT NOT NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    INDEX ix_generaciones_empresa (id_empresa),

    CONSTRAINT fk_generaciones_empresa
        FOREIGN KEY (id_empresa)
        REFERENCES empresas(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_generaciones_usuario
        FOREIGN KEY (id_usuario)
        REFERENCES usuarios(id_usuario)
        ON DELETE SET NULL,

    CONSTRAINT fk_generaciones_catalogo
        FOREIGN KEY (id_catalogo)
        REFERENCES catalogo_items(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_generaciones_publico
        FOREIGN KEY (id_publico)
        REFERENCES publicos_objetivo(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_generaciones_campania
        FOREIGN KEY (id_campania)
        REFERENCES campanias(id)
        ON DELETE SET NULL

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 8. CONTENIDOS COMERCIALES
-- =====================================================

CREATE TABLE IF NOT EXISTS posts (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_empresa INT UNSIGNED NOT NULL,
    canal VARCHAR(50) NOT NULL,
    objetivo VARCHAR(150) NOT NULL DEFAULT '',
    tema VARCHAR(500) NOT NULL DEFAULT '',
    texto TEXT NOT NULL,
    imagen_url MEDIUMTEXT NULL,
    prompt_imagen TEXT NULL,
    estado ENUM('draft','approved','discarded')
        NOT NULL DEFAULT 'draft',
    formato VARCHAR(80) NOT NULL DEFAULT 'publicacion',
    id_campania INT UNSIGNED NULL,
    id_catalogo INT UNSIGNED NULL,
    id_publico INT UNSIGNED NULL,
    id_generacion INT UNSIGNED NULL,
    actualizado_en TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    INDEX ix_posts_empresa_fecha
        (id_empresa, actualizado_en),

    CONSTRAINT fk_posts_empresa
        FOREIGN KEY (id_empresa)
        REFERENCES empresas(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_posts_campania
        FOREIGN KEY (id_campania)
        REFERENCES campanias(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_posts_catalogo
        FOREIGN KEY (id_catalogo)
        REFERENCES catalogo_items(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_posts_publico
        FOREIGN KEY (id_publico)
        REFERENCES publicos_objetivo(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_posts_generacion
        FOREIGN KEY (id_generacion)
        REFERENCES generaciones(id)
        ON DELETE SET NULL

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 9. HISTORIAL DE VERSIONES
-- =====================================================

CREATE TABLE IF NOT EXISTS versiones_post (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_post INT UNSIGNED NOT NULL,
    numero INT UNSIGNED NOT NULL,
    texto LONGTEXT NOT NULL,
    origen VARCHAR(30) NOT NULL DEFAULT 'manual',
    id_usuario INT UNSIGNED NULL,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    UNIQUE KEY uq_version (id_post, numero),

    CONSTRAINT fk_version_post
        FOREIGN KEY (id_post)
        REFERENCES posts(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_version_usuario
        FOREIGN KEY (id_usuario)
        REFERENCES usuarios(id_usuario)
        ON DELETE SET NULL

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 10. EVALUACIONES COMERCIALES
-- =====================================================

CREATE TABLE IF NOT EXISTS evaluaciones (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_empresa INT UNSIGNED NOT NULL,
    id_post INT UNSIGNED NOT NULL,
    numero_version INT UNSIGNED NOT NULL,
    id_usuario INT UNSIGNED NULL,
    impresiones INT UNSIGNED NOT NULL DEFAULT 0,
    interacciones INT UNSIGNED NOT NULL DEFAULT 0,
    clics INT UNSIGNED NOT NULL DEFAULT 0,
    conversiones INT UNSIGNED NOT NULL DEFAULT 0,
    observaciones TEXT NULL,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    INDEX ix_evaluaciones_empresa (id_empresa),

    CONSTRAINT fk_evaluaciones_empresa
        FOREIGN KEY (id_empresa)
        REFERENCES empresas(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_evaluaciones_post
        FOREIGN KEY (id_post)
        REFERENCES posts(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_evaluaciones_usuario
        FOREIGN KEY (id_usuario)
        REFERENCES usuarios(id_usuario)
        ON DELETE SET NULL

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;
