<?php

use App\Core\Http\HttpException;
use App\Core\Http\JsonResponse;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__ . '/../routes/web.php', health: '/up')
    ->withMiddleware(function (Middleware $middleware): void {
        $isApi = fn (Request $request) => $request->is('api/*');
        $middleware->trimStrings(except: [$isApi]);
        $middleware->convertEmptyStringsToNull(except: [$isApi]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->dontReport(HttpException::class);
        $exceptions->render(function (Throwable $error, Request $request) {
            if (!$request->is('api/*')) {
                return null;
            }
            if ($error instanceof HttpException) {
                return JsonResponse::send(['status' => 'error', 'message' => $error->getMessage()], $error->statusCode());
            }
            if ($error instanceof HttpExceptionInterface && $error->getStatusCode() < 500) {
                $status = $error->getStatusCode();
                $message = match ($status) {
                    404 => 'Ruta no encontrada.',
                    405 => 'Método no permitido.',
                    419 => 'Sesión expirada. Vuelve a intentar la operación.',
                    429 => 'Demasiados intentos. Espera un minuto y vuelve a intentarlo.',
                    default => 'La solicitud no pudo procesarse.',
                };
                return JsonResponse::send(['status' => 'error', 'message' => $message], $status)
                    ->withHeaders($error->getHeaders());
            }
            return JsonResponse::send(['status' => 'error', 'message' => 'Error interno del servidor. Revisa el registro de Laravel.'], 500);
        });
    })
    ->create();
