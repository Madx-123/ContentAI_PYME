<?php
declare(strict_types=1);
namespace App\Modules\Admin;
use App\Infrastructure\Database;

/** Garantiza de forma idempotente que las tablas y columnas extendidas de Admin existan en MySQL. */
final class AdminSchema
{
    private static bool $ensured = false;

    public static function ensure(): void
    {
        if (self::$ensured) return;
        self::$ensured = true;

        $db = Database::connection();

        // 1. Asegurar columna rol_equipo en usuarios sin alterar datos previos
        $colCheck = $db->query("SHOW COLUMNS FROM usuarios LIKE 'rol_equipo'");
        if (!$colCheck || !$colCheck->fetch()) {
            $db->exec("ALTER TABLE usuarios ADD COLUMN rol_equipo VARCHAR(40) NOT NULL DEFAULT 'editor' AFTER rol");
            $db->exec("UPDATE usuarios SET rol_equipo = 'administrador' WHERE rol = 'admin'");
        }

        // 2. Tabla de suscripción empresarial
        $db->exec("CREATE TABLE IF NOT EXISTS suscripciones_empresa (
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // 3. Tabla de comprobantes / historial de facturación
        $db->exec("CREATE TABLE IF NOT EXISTS facturas_empresa (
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // 4. Tabla de configuración general y preferencias IA
        $db->exec("CREATE TABLE IF NOT EXISTS configuraciones_empresa (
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }
}
