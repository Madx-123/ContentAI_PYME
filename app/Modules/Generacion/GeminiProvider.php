<?php
declare(strict_types=1);
namespace App\Modules\Generacion;

use App\Core\Http\HttpException;

/** Proveedor desacoplado para Google Gemini; la conexión se configura en config/contentai.php (.env). */
final class GeminiProvider implements ProviderInterface
{
    private string $apiKey;
    private string $modelName;
    private float $temperature;
    private array $usage = ['input' => null, 'output' => null];

    public function __construct(?string $apiKey = null, ?string $modelName = null, float $temperature = 0.7)
    {
        $this->apiKey = $apiKey !== null && $apiKey !== '' ? $apiKey : (string) config('contentai.gemini_api_key');
        $this->modelName = $modelName !== null && $modelName !== '' ? $modelName : (config('contentai.gemini_model') ?: 'gemini-2.5-flash');
        $this->temperature = $temperature;
    }

    public function name(): string { return 'gemini'; }
    public function model(): string { return $this->modelName; }
    public function usage(): array { return $this->usage; }

    public function generate(string $prompt, array $context, array $request): string
    {
        if (!function_exists('curl_init')) {
            throw new HttpException('Habilita la extensión cURL de PHP para conectar con Google Gemini.', 503);
        }
        if (!$this->apiKey) {
            throw new HttpException('Falta configurar GEMINI_API_KEY en el archivo .env.', 503);
        }

        // La clave viaja en cabecera para que no quede en URLs ni registros.
        $endpoint = rtrim((string) config('contentai.gemini_url', 'https://generativelanguage.googleapis.com/v1beta/models'), '/')
            . '/' . rawurlencode($this->modelName) . ':generateContent';

        $payload = json_encode([
            'systemInstruction' => [
                'parts' => [[
                    'text' => 'Eres un estratega de redacción comercial para PYMEs. Usa únicamente los datos reales proporcionados del negocio. No inventes descuentos ni garantías no indicadas. Devuelve solo el texto comercial final listo para publicar.'
                ]]
            ],
            'contents' => [[
                'role' => 'user',
                'parts' => [['text' => $prompt]]
            ]],
            'generationConfig' => [
                'temperature' => $this->temperature,
                'maxOutputTokens' => 1400,
            ],
        ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

        // Un único reintento para errores temporales del servidor, dentro del
        // presupuesto total. No repetir timeouts: podrían haber generado contenido.
        $deadline = microtime(true) + max(1, (int) config('contentai.timeout', 55));
        for ($attempt = 1; $attempt <= 2; $attempt++) {
            $remainingMs = max(1, (int) (($deadline - microtime(true)) * 1000));
            $curl = curl_init($endpoint);
            curl_setopt_array($curl, [
                CURLOPT_POST => true,
                CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'x-goog-api-key: ' . $this->apiKey],
                CURLOPT_POSTFIELDS => $payload,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT_MS => min(10000, $remainingMs),
                CURLOPT_TIMEOUT_MS => $remainingMs,
            ]);

            $response = curl_exec($curl);
            $code = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
            $errno = curl_errno($curl);
            $duration = (float) curl_getinfo($curl, CURLINFO_TOTAL_TIME);
            curl_close($curl);
            if ($response !== false && $code >= 200 && $code < 300) break;
            // No registrar cabeceras, claves, prompt ni cuerpo de respuesta.
            error_log(sprintf('Gemini HTTP %d; curl=%d; intento=%d; duracion=%.3fs', $code, $errno, $attempt, $duration));
            if ($attempt === 1 && $response !== false && in_array($code, [500, 502, 503, 504], true)
                && $deadline - microtime(true) > 2) {
                usleep(1000000);
                continue;
            }
            break;
        }

        if ($response === false || $code < 200 || $code >= 300) {
            if ($errno === CURLE_OPERATION_TIMEDOUT) {
                throw new HttpException('Gemini superó el tiempo máximo de espera. Inténtalo nuevamente en unos momentos.', 504);
            }
            $message = match ($code) {
                0 => 'No se pudo conectar con Gemini. Revisa la conexión a Internet y la configuración HTTPS de PHP.',
                404 => 'El modelo de Gemini no está disponible para esta cuenta. Cambia el modelo en Configuración o en GEMINI_MODEL del archivo .env.',
                401, 403 => 'Gemini rechazó el acceso. Revisa la clave API y los permisos del proyecto.',
                429 => 'Gemini ha alcanzado un límite de solicitudes o cuota. Revisa la cuota del proyecto e inténtalo más tarde.',
                500, 502, 503, 504 => 'Gemini está temporalmente saturado o no disponible. Inténtalo nuevamente en unos momentos.',
                default => 'No se pudo completar la generación con Google Gemini. Verifica tu API Key y modelo.',
            };
            throw new HttpException($message, 502);
        }

        $json = json_decode((string)$response, true);
        $this->usage = [
            'input' => isset($json['usageMetadata']['promptTokenCount']) ? (int) $json['usageMetadata']['promptTokenCount'] : null,
            'output' => isset($json['usageMetadata']['candidatesTokenCount']) ? (int) $json['usageMetadata']['candidatesTokenCount'] : null,
        ];
        $text = $json['candidates'][0]['content']['parts'][0]['text'] ?? null;
        if (!is_string($text) || !trim($text)) {
            throw new HttpException('Gemini no devolvió texto comercial utilizable.', 502);
        }

        return trim($text);
    }
}
