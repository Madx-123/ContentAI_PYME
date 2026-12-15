<?php
declare(strict_types=1);
namespace App\Core\Http;

use Illuminate\Http\JsonResponse as Response;

final class JsonResponse
{
    public static function send(array $data, int $status = 200): Response
    {
        return response()->json($data, $status, [
            'Cache-Control' => 'no-store',
            'X-Content-Type-Options' => 'nosniff',
        ], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    }

    public static function ok(array $data = [], int $status = 200): Response
    {
        return self::send(['status' => 'success', ...$data], $status);
    }

    public static function fail(string $message, int $status = 400): never
    {
        throw new HttpException($message, $status);
    }
}
