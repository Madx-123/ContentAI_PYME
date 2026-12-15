<?php
declare(strict_types=1);
namespace App\Core\Security;
use App\Core\Http\JsonResponse;

final class Authorization
{
    public static function userId(): int
    {
        if (!session()->has('id_usuario')) JsonResponse::fail('Sesión expirada. Inicia sesión nuevamente.', 401);
        return (int) session('id_usuario');
    }

    public static function role(): string
    {
        self::userId();
        return (string) session('rol', '');
    }

    public static function admin(): int
    {
        $id = self::userId();
        if (self::role() !== 'admin') JsonResponse::fail('Operación exclusiva del administrador.', 403);
        return $id;
    }
}
