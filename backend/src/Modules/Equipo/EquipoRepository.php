<?php
declare(strict_types=1);
namespace App\Modules\Equipo;
use App\Infrastructure\Database;

final class EquipoRepository
{
    public function all(int $companyId): array
    {
        $q = Database::connection()->prepare("SELECT id_usuario, nombre, correo, avatar_url FROM usuarios WHERE id_empresa = ? AND rol = 'empleado' ORDER BY creado_en DESC");
        $q->execute([$companyId]);
        return $q->fetchAll();
    }
    public function count(int $companyId): int
    {
        $q = Database::connection()->prepare("SELECT COUNT(*) FROM usuarios WHERE id_empresa = ? AND rol = 'empleado'");
        $q->execute([$companyId]);
        return (int)$q->fetchColumn();
    }
    public function create(int $companyId, string $name, string $email, string $secret): void
    {
        $sql = "INSERT INTO usuarios (nombre, correo, password_hash, rol, id_empresa, forzar_cambio_pass) VALUES (?, ?, ?, 'empleado', ?, 1)";
        Database::connection()->prepare($sql)->execute([$name, $email, password_hash($secret, PASSWORD_DEFAULT), $companyId]);
    }
    public function revoke(int $companyId, int $userId): bool
    {
        $q = Database::connection()->prepare("DELETE FROM usuarios WHERE id_usuario = ? AND id_empresa = ? AND rol = 'empleado'");
        $q->execute([$userId, $companyId]);
        return $q->rowCount() === 1;
    }
}
