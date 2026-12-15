<?php
declare(strict_types=1);
namespace App\Shared;
use App\Core\Security\Authorization;
use App\Infrastructure\Database;
use App\Core\Http\JsonResponse;

final class CompanyScope
{
    public static function find(): ?int
    {
        $id = Authorization::userId();
        $pdo = Database::connection();
        if (Authorization::role() === 'empleado') {
            $stmt = $pdo->prepare('SELECT id_empresa FROM usuarios WHERE id_usuario = ? LIMIT 1');
        } else {
            $stmt = $pdo->prepare('SELECT id AS id_empresa FROM empresas WHERE id_usuario = ? LIMIT 1');
        }
        $stmt->execute([$id]);
        $company = $stmt->fetchColumn();
        return $company === false || $company === null ? null : (int) $company;
    }

    public static function require(): int
    {
        $id = self::find();
        if ($id === null) JsonResponse::fail('Primero debes configurar tu empresa.', 403);
        return $id;
    }

    public static function owner(): int
    {
        Authorization::admin();
        return self::require();
    }
}
