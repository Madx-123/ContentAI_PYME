<?php
declare(strict_types=1);
namespace App\Core\Http;

final class JsonResponse
{
    public static function send(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    }

    public static function ok(array $data = [], int $status = 200): void
    {
        self::send(['status' => 'success', ...$data], $status);
    }

    public static function fail(string $message, int $status = 400): never
    {
        throw new HttpException($message, $status);
    }
}
