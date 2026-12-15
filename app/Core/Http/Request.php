<?php
declare(strict_types=1);
namespace App\Core\Http;

final class Request
{
    public static function input(string $name, mixed $fallback = ''): mixed
    {
        return request()->post($name, $fallback) ?? $fallback;
    }

    public static function text(string $name, int $maxLength = 10000): string
    {
        $value = self::input($name);
        if (!is_string($value)) JsonResponse::fail('El campo ' . $name . ' no es válido.', 422);
        $value = trim($value);
        if (strlen($value) > $maxLength) JsonResponse::fail('El campo ' . $name . ' es demasiado largo.', 422);
        return $value;
    }

    public static function number(string $name): ?int
    {
        $raw = self::input($name, '');
        if ($raw === '' || $raw === null) return null;
        if (!ctype_digit((string) $raw)) JsonResponse::fail('Identificador no válido: ' . $name, 422);
        return (int) $raw;
    }

    public static function queryId(string $name = 'id'): int
    {
        $value = request()->query($name, '') ?? '';
        if (!ctype_digit((string) $value) || (int)$value < 1) JsonResponse::fail('Identificador no válido.', 422);
        return (int) $value;
    }
}
