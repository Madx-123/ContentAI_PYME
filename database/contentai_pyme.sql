-- ContentAI-PYME | Esquema para el servidor del curso
-- Importar en la base previamente asignada. No crea bases ni borra datos.
-- Si ya contiene tablas, hacer respaldo y revisar compatibilidad antes de importar.
-- Sin cuenta ni datos demo: registrar una cuenta nueva con contraseña privada.
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `rkhklybi_contentai_pyme`;

-- =====================================================
-- 1. USUARIOS
-- Cuenta, credenciales con hash y roles. El correo es único.
-- =====================================================

CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(120) NOT NULL,
    correo VARCHAR(190) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    rol ENUM('admin','empleado') NOT NULL DEFAULT 'admin',
    rol_equipo VARCHAR(40) NOT NULL DEFAULT 'editor',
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
-- Una empresa por propietario. Borrar el propietario elimina su empresa.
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
-- Productos y servicios comparten la tabla; tipo distingue ambos.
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
-- Segmentos comerciales de cada empresa. Activo permite archivar.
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
-- Una identidad de marca por empresa (PK y FK compartida).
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
-- Campañas, objetivos y vigencia comercial.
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
-- Registra las solicitudes de generación y sus referencias opcionales.
-- Guarda el contexto, el prompt, el proveedor, el modelo y la respuesta.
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
-- Publicaciones editables y aprobaciones internas, no publicaciones en redes.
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
-- Conserva versiones; el par id_post y numero no puede repetirse.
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
-- Métricas manuales asociadas a publicaciones y números de versión.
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

-- =====================================================
-- COMPATIBILIDAD CON INSTALACIONES DE LA VERSIÓN ANTERIOR
-- CREATE TABLE IF NOT EXISTS no agrega columnas a tablas existentes.
-- Si usuarios ya existía sin rol_equipo, se añade una sola vez.
-- No se modifican las contraseñas ni los roles existentes.
-- =====================================================
SET @col_exists := (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'usuarios' AND COLUMN_NAME = 'rol_equipo'
);
SET @sql_col := IF(@col_exists = 0,
    'ALTER TABLE usuarios ADD COLUMN rol_equipo VARCHAR(40) NOT NULL DEFAULT ''editor'' AFTER rol',
    'SELECT 1');
PREPARE stmt_col FROM @sql_col;
EXECUTE stmt_col;
DEALLOCATE PREPARE stmt_col;

-- =====================================================
-- 11. SUSCRIPCIONES_EMPRESA
-- Plan y límites de la cuenta; no procesa pagos reales.
-- =====================================================
CREATE TABLE IF NOT EXISTS suscripciones_empresa (
    id_empresa INT UNSIGNED NOT NULL,
    plan ENUM('basico','pro','empresarial') NOT NULL DEFAULT 'pro',
    ciclo ENUM('mensual','anual') NOT NULL DEFAULT 'mensual',
    limite_creditos INT UNSIGNED NOT NULL DEFAULT 500,
    limite_miembros INT UNSIGNED NOT NULL DEFAULT 10,
    metodo_pago VARCHAR(80) NOT NULL DEFAULT 'Visa •••• 4242',
    titular_pago VARCHAR(150) NULL,
    correo_facturacion VARCHAR(190) NULL,
    estado ENUM('activa','pendiente','cancelada') NOT NULL DEFAULT 'activa',
    proxima_renovacion DATE NULL,
    actualizado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_empresa),
    CONSTRAINT fk_suscripcion_empresa FOREIGN KEY (id_empresa) REFERENCES empresas(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 12. FACTURAS_EMPRESA
-- Historial interno de comprobantes de demostración.
-- =====================================================
CREATE TABLE IF NOT EXISTS facturas_empresa (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_empresa INT UNSIGNED NOT NULL,
    numero_comprobante VARCHAR(40) NOT NULL,
    concepto VARCHAR(200) NOT NULL,
    plan VARCHAR(40) NOT NULL,
    ciclo VARCHAR(20) NOT NULL DEFAULT 'mensual',
    monto DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    moneda VARCHAR(10) NOT NULL DEFAULT 'PEN',
    estado ENUM('pagado','pendiente','anulado') NOT NULL DEFAULT 'pagado',
    metodo_pago VARCHAR(80) NOT NULL DEFAULT 'Visa •••• 4242',
    emitido_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    INDEX ix_facturas_empresa (id_empresa),
    CONSTRAINT fk_facturas_empresa FOREIGN KEY (id_empresa) REFERENCES empresas(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 13. CONFIGURACIONES_EMPRESA
-- Preferencias de generación y proveedores; claves API opcionales.
-- =====================================================
CREATE TABLE IF NOT EXISTS configuraciones_empresa (
    id_empresa INT UNSIGNED NOT NULL,
    nombre_espacio VARCHAR(180) NULL,
    idioma VARCHAR(20) NOT NULL DEFAULT 'es',
    zona_horaria VARCHAR(60) NOT NULL DEFAULT 'America/Lima',
    canal_defecto VARCHAR(50) NOT NULL DEFAULT 'Facebook',
    formato_defecto VARCHAR(80) NOT NULL DEFAULT 'publicacion',
    objetivo_defecto VARCHAR(150) NOT NULL DEFAULT 'Aumentar las ventas',
    incluir_emojis TINYINT(1) NOT NULL DEFAULT 1,
    incluir_hashtags TINYINT(1) NOT NULL DEFAULT 1,
    incluir_cta TINYINT(1) NOT NULL DEFAULT 1,
    autogenerar_imagen TINYINT(1) NOT NULL DEFAULT 1,
    notificaciones_equipo TINYINT(1) NOT NULL DEFAULT 1,
    alerta_consumo TINYINT(1) NOT NULL DEFAULT 1,
    forzar_cambio_clave TINYINT(1) NOT NULL DEFAULT 1,
    proveedor_ia VARCHAR(30) NOT NULL DEFAULT 'auto',
    modelo_openai VARCHAR(80) NOT NULL DEFAULT 'gpt-4.1-mini',
    modelo_gemini VARCHAR(80) NOT NULL DEFAULT 'gemini-2.5-flash',
    temperatura DECIMAL(3,2) NOT NULL DEFAULT 0.70,
    openai_api_key VARCHAR(255) NULL,
    gemini_api_key VARCHAR(255) NULL,
    actualizado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_empresa),
    CONSTRAINT fk_config_empresa FOREIGN KEY (id_empresa) REFERENCES empresas(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SHOW TABLES;
