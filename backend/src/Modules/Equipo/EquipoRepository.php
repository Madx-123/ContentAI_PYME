<?php
declare(strict_types=1);
namespace App\Modules\Equipo;

use App\Infrastructure\Database;
use App\Modules\Admin\AdminSchema;

final class EquipoRepository
{
    public function __construct()
    {
        AdminSchema::ensure();
    }

    public function owner(int $companyId): ?array
    {
        $sql = "SELECT u.id_usuario, u.nombre, u.correo, u.rol, 'propietario' AS rol_equipo,
                0 AS forzar_cambio_pass, u.avatar_url, u.creado_en
                FROM empresas e
                INNER JOIN usuarios u ON u.id_usuario = e.id_usuario
                WHERE e.id = ? LIMIT 1";
        $q = Database::connection()->prepare($sql);
        $q->execute([$companyId]);
        return $q->fetch() ?: null;
    }

    public function all(int $companyId): array
    {
        $sql = "SELECT id_usuario, nombre, correo, rol, rol_equipo, forzar_cambio_pass, avatar_url, creado_en
                FROM usuarios
                WHERE id_empresa = ? AND rol = 'empleado'
                ORDER BY creado_en DESC";
        $q = Database::connection()->prepare($sql);
        $q->execute([$companyId]);
        return $q->fetchAll();
    }

    public function count(int $companyId): int
    {
        $q = Database::connection()->prepare("SELECT COUNT(*) FROM usuarios WHERE id_empresa = ? AND rol = 'empleado'");
        $q->execute([$companyId]);
        return (int)$q->fetchColumn();
    }

    public function seatLimit(int $companyId): int
    {
        $q = Database::connection()->prepare('SELECT limite_miembros FROM suscripciones_empresa WHERE id_empresa = ? LIMIT 1');
        $q->execute([$companyId]);
        $limit = $q->fetchColumn();
        // Si aún no hay suscripción inicializada, permitimos hasta 10 asientos por defecto (o mínimo 4: 1 admin + 3 miembros)
        return $limit !== false && (int)$limit >= 3 ? (int)$limit : 10;
    }

    public function forcePasswordPolicy(int $companyId): int
    {
        $q = Database::connection()->prepare('SELECT forzar_cambio_clave FROM configuraciones_empresa WHERE id_empresa = ? LIMIT 1');
        $q->execute([$companyId]);
        $val = $q->fetchColumn();
        return $val === false ? 1 : ((int)$val === 1 ? 1 : 0);
    }

    public function create(int $companyId, string $name, string $email, string $secret, string $teamRole = 'editor'): void
    {
        $force = $this->forcePasswordPolicy($companyId);
        $sql = "INSERT INTO usuarios (nombre, correo, password_hash, rol, rol_equipo, id_empresa, forzar_cambio_pass)
                VALUES (?, ?, ?, 'empleado', ?, ?, ?)";
        Database::connection()->prepare($sql)->execute([
            $name,
            $email,
            password_hash($secret, PASSWORD_DEFAULT),
            $teamRole,
            $companyId,
            $force,
        ]);
    }

    public function updateRole(int $companyId, int $userId, string $teamRole): bool
    {
        $q = Database::connection()->prepare("UPDATE usuarios SET rol_equipo = ? WHERE id_usuario = ? AND id_empresa = ? AND rol = 'empleado'");
        $q->execute([$teamRole, $userId, $companyId]);
        if ($q->rowCount() === 1) return true;

        $check = Database::connection()->prepare("SELECT 1 FROM usuarios WHERE id_usuario = ? AND id_empresa = ? AND rol = 'empleado'");
        $check->execute([$userId, $companyId]);
        return (bool)$check->fetchColumn();
    }

    public function resetInvite(int $companyId, int $userId, string $secret): bool
    {
        $q = Database::connection()->prepare("UPDATE usuarios SET password_hash = ?, forzar_cambio_pass = 1 WHERE id_usuario = ? AND id_empresa = ? AND rol = 'empleado'");
        $q->execute([password_hash($secret, PASSWORD_DEFAULT), $userId, $companyId]);
        return $q->rowCount() === 1;
    }

    public function revoke(int $companyId, int $userId): bool
    {
        $q = Database::connection()->prepare("DELETE FROM usuarios WHERE id_usuario = ? AND id_empresa = ? AND rol = 'empleado'");
        $q->execute([$userId, $companyId]);
        return $q->rowCount() === 1;
    }
}
