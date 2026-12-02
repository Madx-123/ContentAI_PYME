<?php
declare(strict_types=1);
/** Único punto de entrada a la API. Sin lógica de negocio ni SQL. */
ini_set('display_errors', '0');
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) return;
    $path = __DIR__ . '/src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($path)) require_once $path;
});

\App\Core\Config\Env::load();

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start([
        'use_strict_mode' => true, 'cookie_httponly' => true,
        'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'cookie_samesite' => 'Lax',
    ]);
}

set_exception_handler(static function (\Throwable $error): void {
    if ($error instanceof \App\Core\Http\HttpException) {
        \App\Core\Http\JsonResponse::send(['status'=>'error','message'=>$error->getMessage()],$error->statusCode());
        return;
    }
    error_log((string)$error);
    \App\Core\Http\JsonResponse::send(['status'=>'error','message'=>'Error interno del servidor. Revisa el registro de PHP/Apache y las migraciones.'],500);
});

// Protege modificaciones desde otros orígenes; no habilitamos CORS.
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    $site = $_SERVER['HTTP_SEC_FETCH_SITE'] ?? '';
    if ($site === 'cross-site') \App\Core\Http\JsonResponse::fail('Origen no autorizado.',403);
    $requestedWith = $_SERVER['HTTP_X_REQUESTED_WITH'] ?? '';
    if ($requestedWith !== 'XMLHttpRequest') \App\Core\Http\JsonResponse::fail('Se requiere una solicitud de la aplicación.',403);
}

require __DIR__ . '/routes/api.php';
