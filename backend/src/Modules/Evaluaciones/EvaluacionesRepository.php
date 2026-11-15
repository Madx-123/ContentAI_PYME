<?php
declare(strict_types=1);
namespace App\Modules\Evaluaciones;
use App\Infrastructure\Database;

final class EvaluacionesRepository
{
    public function all(int $company): array
    {
        $q = Database::connection()->prepare('SELECT e.*, p.tema AS contenido, p.canal, c.nombre AS campania FROM evaluaciones e JOIN posts p ON p.id=e.id_post LEFT JOIN campanias c ON c.id=p.id_campania WHERE e.id_empresa=? ORDER BY e.id DESC');
        $q->execute([$company]);
        return $q->fetchAll();
    }
    public function create(int $company, int $userId, int $post, int $version, array $metrics): int
    {
        $q = Database::connection()->prepare('INSERT INTO evaluaciones (id_empresa,id_post,numero_version,id_usuario,impresiones,interacciones,clics,conversiones,observaciones) VALUES (?,?,?,?,?,?,?,?,?)');
        $q->execute([$company,$post,$version,$userId,$metrics['impresiones'],$metrics['interacciones'],$metrics['clics'],$metrics['conversiones'],$metrics['observaciones']]);
        return (int)Database::connection()->lastInsertId();
    }
    public function byCampaign(int $company): array
    {
        $sql = "SELECT COALESCE(c.nombre, 'Sin campaña') AS campania,
            COUNT(*) AS mediciones,
            COALESCE(SUM(e.impresiones),0) AS impresiones,
            COALESCE(SUM(e.interacciones),0) AS interacciones,
            COALESCE(SUM(e.clics),0) AS clics,
            COALESCE(SUM(e.conversiones),0) AS conversiones
            FROM evaluaciones e JOIN posts p ON p.id = e.id_post
            LEFT JOIN campanias c ON c.id = p.id_campania
            WHERE e.id_empresa = ? GROUP BY p.id_campania, c.nombre ORDER BY conversiones DESC, clics DESC";
        $q = Database::connection()->prepare($sql);
        $q->execute([$company]);
        return $q->fetchAll();
    }

    public function metrics(int $company): array
    {
        $q = Database::connection()->prepare('SELECT COUNT(*) AS registros, COALESCE(SUM(impresiones),0) AS impresiones, COALESCE(SUM(interacciones),0) AS interacciones, COALESCE(SUM(clics),0) AS clics, COALESCE(SUM(conversiones),0) AS conversiones FROM evaluaciones WHERE id_empresa=?');
        $q->execute([$company]);
        return $q->fetch() ?: [];
    }
}
