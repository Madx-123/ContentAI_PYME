<?php
declare(strict_types=1);
namespace App\Modules\Empresa;
use App\Infrastructure\Database;

final class EmpresaRepository
{
    public function byId(int $id): ?array
    {
        $q = Database::connection()->prepare('SELECT * FROM empresas WHERE id = ? LIMIT 1');
        $q->execute([$id]);
        return $q->fetch() ?: null;
    }

    public function save(int $ownerId, array $data): void
    {
        $sql = 'INSERT INTO empresas (id_usuario, nombre_comercial, actividad_economica, descripcion, ubicacion) VALUES (?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE nombre_comercial=VALUES(nombre_comercial), actividad_economica=VALUES(actividad_economica), descripcion=VALUES(descripcion), ubicacion=VALUES(ubicacion)';
        Database::connection()->prepare($sql)->execute([$ownerId, $data['nombre'], $data['sector'], $data['descripcion'], $data['ciudad']]);
    }

    public function setLogo(int $companyId, string $path): void
    {
        Database::connection()->prepare('UPDATE empresas SET logo_url = ? WHERE id = ?')->execute([$path, $companyId]);
    }
}
