<?php
declare(strict_types=1);
namespace App\Core\Config;

/** Cargador ligero de variables .env para preparar la conexión desacoplada a OpenAI / Gemini y MySQL. */
final class Env
{
    private static bool $loaded = false;

    public static function load(?string $filePath = null): void
    {
        if (self::$loaded) return;
        self::$loaded = true;

        $path = $filePath ?? dirname(__DIR__, 4) . '/.env';
        if (!is_file($path) || !is_readable($path)) return;

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (!is_array($lines)) return;

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#') || !str_contains($trimmed, '=')) {
                continue;
            }
            [$name, $value] = explode('=', $trimmed, 2);
            $name = trim($name);
            $value = trim($value);
            if ($name === '' || !preg_match('/^[A-Z0-9_]+$/i', $name)) continue;

            if ((str_starts_with($value, '"') && str_ends_with($value, '"')) ||
                (str_starts_with($value, "'") && str_ends_with($value, "'"))) {
                $value = substr($value, 1, -1);
            }

            if (getenv($name) === false) {
                putenv("{$name}={$value}");
                $_ENV[$name] = $value;
            }
        }
    }

    public static function get(string $key, string $default = ''): string
    {
        self::load();
        $val = getenv($key);
        if ($val !== false && $val !== '') return (string)$val;
        if (isset($_ENV[$key]) && $_ENV[$key] !== '') return (string)$_ENV[$key];
        return $default;
    }
}
