<?php
declare(strict_types=1);
namespace App\Infrastructure;

final class Database
{
    private static ?\PDO $instance = null;

    public static function connection(): \PDO
    {
        if (self::$instance !== null) return self::$instance;
        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $port = getenv('DB_PORT') ?: '3306';
        $db = getenv('DB_NAME') ?: 'contentaipyme';
        $user = getenv('DB_USER') !== false ? getenv('DB_USER') : 'root';
        $pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
        try {
            return self::$instance = new \PDO(
                'mysql:host=' . $host . ';port=' . $port . ';dbname=' . $db . ';charset=utf8mb4',
                $user, $pass,
                [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                 \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                 \PDO::ATTR_EMULATE_PREPARES => false]
            );
        } catch (\PDOException $error) {
            error_log('MySQL: ' . $error->getMessage());
            throw new \RuntimeException('No se pudo conectar a MySQL; comprueba Apache, MySQL y las variables DB_*.');
        }
    }
}
