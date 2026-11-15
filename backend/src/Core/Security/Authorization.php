<?php
declare(strict_types=1);
namespace App\Core\Security;
use App\Core\Http\JsonResponse;

final class Authorization
{
    public static function userId(): int
    {
        if (empty($_SESSION['id_usuario'])) JsonResponse::fail('Sesión expirada. Inicia sesión nuevamente.', 401);
        return (int) $_SESSION['id_usuario'];
    }

    public static function role(): string
    {
        self::userId();
        return (string) ($_SESSION['rol'] ?? 'admin');
    }

    public static function admin(): int
    {
        $id = self::userId();
        if (self::role() !== 'admin') JsonResponse::fail('Operación exclusiva del administrador.', 403);
        return $id;
    }
}
