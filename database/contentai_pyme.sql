-- ============================================================
-- CONTENTAI-PYME | Instalación y datos de demostración
-- Universidad Nacional del Santa | Aplicaciones Distribuidas I
-- MySQL / MariaDB (XAMPP) | Codificación UTF-8
-- ============================================================
-- Ejecutar este archivo completo UNA VEZ desde phpMyAdmin (nivel
-- servidor, sin seleccionar una base antigua) o desde el cliente SQL.
-- Incluye las 13 tablas, índices, claves primarias y foráneas,
-- compatibilidad con el esquema previo de 10 tablas y datos de prueba.
-- No usa DROP, TRUNCATE ni elimina datos existentes.
-- No es una migración de la base antigua llamada contentai_pyme.
-- Se utiliza contentaipyme (sin guion bajo), como en Database.php.
-- Si existe una base con otra estructura, respaldar y revisar antes.
-- El puerto se configura en PHP/XAMPP, no en el archivo SQL.
-- Los datos de ejemplo son ficticios, solo para uso local académico.
-- No desplegar públicamente con las credenciales de demostración.

-- Fijar también el cotejamiento de la sesión: evita que MariaDB/MySQL
-- asignen utf8mb4_general_ci a las variables y provoquen el error 1267.
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

-- 0. Crear y seleccionar la base de datos.
-- InnoDB permite transacciones y claves foráneas. utf8mb4 admite emojis.

CREATE DATABASE IF NOT EXISTS contentaipyme
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE contentaipyme;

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

-- ============================================================
-- 14. DATOS DE DEMOSTRACIÓN (FICTICIOS)
-- ============================================================
-- Cuenta local: demo@contentai.test / DemoPyme2026!
-- Se inserta solo si el correo de demostración todavía no existe.
-- Si se vuelve a importar, no se duplica el conjunto ni se restaura
-- la contraseña de una cuenta demo ya existente.
-- Los identificadores se recuperan de las inserciones, sin asumir ID=1.
-- Las inserciones se agrupan en una transacción InnoDB.
START TRANSACTION;

-- Normalizar ambos operandos para admitir instalaciones previas con
-- utf8mb4_general_ci o utf8mb4_unicode_ci sin alterar sus tablas.
SET @correo_demo := _utf8mb4'demo@contentai.test' COLLATE utf8mb4_unicode_ci;
-- COUNT(*) = 0 evita además los avisos del analizador de phpMyAdmin
-- asociados a la expresión SET ... NOT EXISTS.
SET @crear_demo := (
    SELECT COUNT(*) = 0 FROM usuarios
    WHERE CONVERT(correo USING utf8mb4) COLLATE utf8mb4_unicode_ci
        = CONVERT(@correo_demo USING utf8mb4) COLLATE utf8mb4_unicode_ci
);

-- 14.1 Usuario propietario. Hash bcrypt compatible con password_verify() de PHP.
INSERT INTO usuarios (nombre, correo, password_hash, rol, rol_equipo, forzar_cambio_pass)
SELECT 'Administrador Demo', @correo_demo, '$2y$12$rtun0abesDLq6n/bKI4m1eXAg7BYq98X6ZgB85Qvgf9QiHVtXPtyq', 'admin', 'administrador', 0
WHERE @crear_demo = 1;
SET @id_usuario := (
    SELECT id_usuario FROM usuarios
    WHERE CONVERT(correo USING utf8mb4) COLLATE utf8mb4_unicode_ci
        = CONVERT(@correo_demo USING utf8mb4) COLLATE utf8mb4_unicode_ci
    LIMIT 1
);

-- 14.2 Perfil empresarial. descripcion usa las claves JSON que lee EmpresaService.
INSERT INTO empresas (id_usuario, nombre_comercial, actividad_economica, descripcion, ubicacion)
SELECT @id_usuario, 'Café La Cumbre Demo', 'Alimentos y bebidas',
    JSON_OBJECT('productos','Café artesanal, postres y servicio de coffee break',
                'clientes','Jóvenes y adultos amantes del café',
                'diferencia','Granos peruanos seleccionados y atención cercana',
                'tono','Cercano y amigable',
                'canales',JSON_ARRAY('Facebook','Instagram','WhatsApp')),
    'Chimbote'
WHERE @crear_demo = 1;
SET @id_empresa := (SELECT id FROM empresas WHERE id_usuario = @id_usuario LIMIT 1);

-- 14.3 Catálogo. Se añade un producto y un servicio para mostrar ambos tipos.
INSERT INTO catalogo_items (id_empresa,tipo,nombre,descripcion,caracteristicas,beneficios,precio_referencia,activo)
SELECT @id_empresa,'producto','Café artesanal','Café preparado con granos peruanos seleccionados',
       'Aroma intenso y sabor natural','Disfrutar una bebida de calidad','S/ 8.00',1
WHERE @crear_demo = 1;
SET @id_catalogo := LAST_INSERT_ID();
INSERT INTO catalogo_items (id_empresa,tipo,nombre,descripcion,caracteristicas,beneficios,precio_referencia,activo)
SELECT @id_empresa,'servicio','Coffee break','Servicio de café y postres para reuniones',
       'Atención coordinada según disponibilidad','Facilita la organización de reuniones','Consultar',1
WHERE @crear_demo = 1;

-- 14.4 Segmento de público y sus canales preferidos.
INSERT INTO publicos_objetivo (id_empresa,nombre,descripcion,necesidades,canales,activo)
SELECT @id_empresa,'Amantes del café','Jóvenes y adultos interesados en café artesanal y postres',
       'Encontrar productos de calidad y espacios agradables','Facebook, Instagram y WhatsApp',1
WHERE @crear_demo = 1;
SET @id_publico := LAST_INSERT_ID();

-- 14.5 Guía de comunicación. Restringe afirmaciones comerciales no sustentadas.
INSERT INTO identidades_marca (id_empresa,tono,estilo,valores,palabras_clave,propuesta_valor,restricciones)
SELECT @id_empresa,'Cercano y amigable','Natural, juvenil y acogedor',
       'Calidad, responsabilidad y buena atención','Café artesanal, frescura, sabor',
       'Granos peruanos seleccionados y un ambiente acogedor',
       'No inventar precios, descuentos ni promociones.'
WHERE @crear_demo = 1;

-- 14.6 Campaña de ejemplo, vigente durante treinta días desde la instalación.
INSERT INTO campanias (id_empresa,nombre,objetivo,descripcion,canal,fecha_inicio,fecha_fin,estado,activo)
SELECT @id_empresa,'Descubre nuestro café','Aumentar las ventas',
       'Campaña ficticia para demostrar el módulo','Instagram',CURDATE(),DATE_ADD(CURDATE(),INTERVAL 30 DAY),'activa',1
WHERE @crear_demo = 1;
SET @id_campania := LAST_INSERT_ID();

-- 14.7 Configuración: motor local demo, sin enviar datos a servicios externos.
-- Las claves API se dejan en NULL. No se incluyen credenciales reales.
INSERT INTO configuraciones_empresa (id_empresa,nombre_espacio,proveedor_ia,openai_api_key,gemini_api_key)
SELECT @id_empresa,'Café La Cumbre Demo','demo',NULL,NULL WHERE @crear_demo = 1;

-- 14.8 Ejemplo de trazabilidad. Este texto se precarga por SQL;
-- NO es una generación real ni una llamada a un modelo externo.
SET @tema := 'Presentación de café artesanal (ejemplo precargado)';
SET @texto := 'Disfruta el aroma intenso y sabor natural de nuestro café artesanal, elaborado con granos peruanos seleccionados. Visítanos en Chimbote y conoce Café La Cumbre Demo. #CafeArtesanal';
INSERT INTO generaciones (id_empresa,id_usuario,id_catalogo,id_publico,id_campania,formato,canal,objetivo,tema,proveedor,modelo,contexto_json,prompt,respuesta)
SELECT @id_empresa,@id_usuario,@id_catalogo,@id_publico,@id_campania,'publicacion','Instagram','Aumentar las ventas',@tema,'demo','ejemplo-precargado-sql',
       JSON_OBJECT('empresa',JSON_OBJECT('id',@id_empresa,'name','Café La Cumbre Demo'),
                   'marca',JSON_OBJECT('tono','Cercano y amigable'),
                   'item',JSON_OBJECT('id',@id_catalogo,'nombre','Café artesanal'),
                   'publico',JSON_OBJECT('id',@id_publico,'nombre','Amantes del café'),
                   'campania',JSON_OBJECT('id',@id_campania,'nombre','Descubre nuestro café'),
                   'origen','Ejemplo ficticio precargado por SQL'),
       'Ejemplo precargado: redactar una publicación de Instagram usando los datos del café y sin inventar promociones.',@texto
WHERE @crear_demo = 1;
SET @id_generacion := LAST_INSERT_ID();

-- 14.9 Publicación de ejemplo, aprobada internamente, no publicada en redes.
-- La imagen queda NULL: el profesor puede generar su propio arte desde Estudio IA.
INSERT INTO posts (id_empresa,canal,objetivo,tema,texto,imagen_url,prompt_imagen,estado,formato,id_campania,id_catalogo,id_publico,id_generacion)
SELECT @id_empresa,'Instagram','Aumentar las ventas',@tema,@texto,NULL,NULL,'approved','publicacion',
       @id_campania,@id_catalogo,@id_publico,@id_generacion
WHERE @crear_demo = 1;
SET @id_post := LAST_INSERT_ID();

-- 14.10 Primera versión del contenido; origen manual porque fue precargado.
INSERT INTO versiones_post (id_post,numero,texto,origen,id_usuario)
SELECT @id_post,1,@texto,'manual',@id_usuario WHERE @crear_demo = 1;

-- 14.11 Medición SIMULADA para mostrar los indicadores; no son resultados reales.
INSERT INTO evaluaciones (id_empresa,id_post,numero_version,id_usuario,impresiones,interacciones,clics,conversiones,observaciones)
SELECT @id_empresa,@id_post,1,@id_usuario,1500,120,75,15,
       'DATOS SIMULADOS DE DEMOSTRACIÓN. No proceden de redes sociales ni prueban mejoras comerciales.'
WHERE @crear_demo = 1;

-- 14.12 Suscripción y comprobante internos de ejemplo; no hubo cobro real.
INSERT INTO suscripciones_empresa (id_empresa,plan,ciclo,limite_creditos,limite_miembros,metodo_pago,titular_pago,correo_facturacion,estado,proxima_renovacion)
SELECT @id_empresa,'pro','mensual',500,10,'Demostración sin cobro','Administrador Demo',@correo_demo,'activa',DATE_ADD(CURDATE(),INTERVAL 30 DAY)
WHERE @crear_demo = 1;
INSERT INTO facturas_empresa (id_empresa,numero_comprobante,concepto,plan,ciclo,monto,moneda,estado,metodo_pago)
SELECT @id_empresa,CONCAT('DEMO-',@id_empresa,'-001'),'Comprobante ficticio de activación','pro','mensual',0.00,'PEN','pagado','Demostración sin cobro'
WHERE @crear_demo = 1;

COMMIT;

-- ============================================================
-- 15. CONSULTAS DE VERIFICACIÓN (no modifican datos)
-- ============================================================
SHOW TABLES;
SELECT COUNT(*) AS total_tablas FROM information_schema.tables
WHERE table_schema = DATABASE() AND table_type = 'BASE TABLE';
SELECT u.id_usuario,u.nombre,u.correo,u.rol,e.nombre_comercial
FROM usuarios u JOIN empresas e ON e.id_usuario = u.id_usuario
WHERE CONVERT(u.correo USING utf8mb4) COLLATE utf8mb4_unicode_ci
    = CONVERT(@correo_demo USING utf8mb4) COLLATE utf8mb4_unicode_ci;
-- FIN. Si la cuenta ya existía, se mantienen sus datos anteriores.
