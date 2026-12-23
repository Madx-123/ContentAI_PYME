<?php
declare(strict_types=1);

// Transporte simulado: no usa red, claves reales ni base de datos.
namespace App\Modules\Generacion {
    function curl_init(string $url): object { return new \stdClass(); }
    function curl_setopt_array(object $handle, array $options): bool {
        $GLOBALS['gemini_options'][] = $options;
        return true;
    }
    function curl_exec(object $handle): string|false {
        $GLOBALS['gemini_current'] = array_shift($GLOBALS['gemini_responses']);
        if ($GLOBALS['gemini_current'] === null) throw new \RuntimeException('Solicitud extra inesperada');
        return $GLOBALS['gemini_current']['body'];
    }
    function curl_getinfo(object $handle, int $option): int|float {
        return $option === CURLINFO_HTTP_CODE ? $GLOBALS['gemini_current']['code'] : 0.01;
    }
    function curl_errno(object $handle): int { return $GLOBALS['gemini_current']['errno'] ?? 0; }
    function curl_close(object $handle): void {}
    function usleep(int $microseconds): void { $GLOBALS['gemini_waits']++; }
}

namespace {
    require dirname(__DIR__) . '/vendor/autoload.php';
    $app = require dirname(__DIR__) . '/bootstrap/app.php';
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    config(['contentai.timeout' => 55, 'contentai.gemini_url' => 'https://example.invalid/models']);

    function expect(bool $condition, string $message): void {
        if (!$condition) throw new RuntimeException($message);
    }
    function prepare(array $responses): App\Modules\Generacion\GeminiProvider {
        $GLOBALS['gemini_responses'] = $responses;
        $GLOBALS['gemini_options'] = [];
        $GLOBALS['gemini_waits'] = 0;
        return new App\Modules\Generacion\GeminiProvider('fake-test-key', 'test-model');
    }
    $ok = ['code' => 200, 'body' => json_encode([
        'candidates' => [['content' => ['parts' => [['text' => 'Contenido listo']]]]],
        'usageMetadata' => ['promptTokenCount' => 10, 'candidatesTokenCount' => 5],
    ])];
    $busy = ['code' => 503, 'body' => '{"error":{"status":"UNAVAILABLE"}}'];
    $provider = prepare([$ok]);
    expect($provider->generate('Prueba', [], []) === 'Contenido listo', 'Respuesta directa incorrecta');
    expect(count($GLOBALS['gemini_options']) === 1, 'No debe repetir un éxito');

    $provider = prepare([$busy, $ok]);
    expect($provider->generate('Prueba', [], []) === 'Contenido listo', 'No recuperó el error 503');
    expect(count($GLOBALS['gemini_options']) === 2 && $GLOBALS['gemini_waits'] === 1, 'Debe reintentar una vez');
    expect($provider->usage() === ['input' => 10, 'output' => 5], 'Debe conservar consumo de respuesta válida');
    $options = $GLOBALS['gemini_options'];
    expect($options[1][CURLOPT_TIMEOUT_MS] <= $options[0][CURLOPT_TIMEOUT_MS], 'El reintento no puede reiniciar el presupuesto');

    foreach ([401, 403, 404, 429, 503] as $code) {
        $error = ['code' => $code, 'body' => '{"error":{}}'];
        $provider = prepare($code === 503 ? [$error, $error] : [$error]);
        try {
            $provider->generate('Prueba', [], []);
            throw new RuntimeException('Se esperaba excepción');
        } catch (App\Core\Http\HttpException $e) {
            expect(count($GLOBALS['gemini_options']) === ($code === 503 ? 2 : 1), 'Reintentos incorrectos para HTTP ' . $code);
            if ($code === 503) expect(str_contains($e->getMessage(), 'saturado'), 'Falta mensaje de saturación');
        }
    }
    $provider = prepare([['code' => 0, 'body' => false, 'errno' => CURLE_OPERATION_TIMEDOUT]]);
    try {
        $provider->generate('Prueba', [], []);
        throw new RuntimeException('Se esperaba timeout');
    } catch (App\Core\Http\HttpException $e) {
        expect(str_contains($e->getMessage(), 'tiempo máximo'), 'Debe distinguir timeout');
        expect(count($GLOBALS['gemini_options']) === 1, 'No debe repetir un timeout');
    }
    echo "OK: éxito, recuperación 503, presupuesto total, errores permanentes y timeout.\n";
}
