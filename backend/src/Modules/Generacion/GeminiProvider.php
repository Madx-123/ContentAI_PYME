<?php
declare(strict_types=1);
namespace App\Modules\Generacion;

use App\Core\Config\Env;
use App\Core\Http\HttpException;

/** Proveedor desacoplado para Google Gemini API (se activa al configurar GEMINI_API_KEY en .env o Configuración). */
final class GeminiProvider implements ProviderInterface
{
    private string $apiKey;
    private string $modelName;
    private float $temperature;

    public function __construct(?string $apiKey = null, ?string $modelName = null, float $temperature = 0.7)
    {
        $this->apiKey = $apiKey !== null && $apiKey !== '' ? $apiKey : Env::get('GEMINI_API_KEY');
        $this->modelName = $modelName !== null && $modelName !== '' ? $modelName : (Env::get('GEMINI_MODEL') ?: 'gemini-2.5-flash');
        $this->temperature = $temperature;
    }

    public function name(): string { return 'gemini'; }
    public function model(): string { return $this->modelName; }

    public function generate(string $prompt, array $context, array $request): string
    {
        if (!function_exists('curl_init')) {
            throw new HttpException('Habilita la extensión cURL de PHP para conectar con Google Gemini.', 503);
        }
        if (!$this->apiKey) {
            throw new HttpException('Falta configurar GEMINI_API_KEY en el servidor o .env.', 503);
        }

        $endpoint = sprintf(
            'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent?key=%s',
            rawurlencode($this->modelName),
            rawurlencode($this->apiKey)
        );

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

        $curl = curl_init($endpoint);
        curl_setopt_array($curl, [
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 55,
        ]);

        $response = curl_exec($curl);
        $code = (int)curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $error = curl_error($curl);
        curl_close($curl);

        if ($response === false || $code < 200 || $code >= 300) {
            error_log('Gemini HTTP ' . $code . ': ' . substr((string)$response, 0, 800) . ' ' . $error);
            throw new HttpException('No se pudo completar la generación con Google Gemini. Verifica tu API Key y modelo.', 502);
        }

        $json = json_decode((string)$response, true);
        $text = $json['candidates'][0]['content']['parts'][0]['text'] ?? null;
        if (!is_string($text) || !trim($text)) {
            throw new HttpException('Gemini no devolvió texto comercial utilizable.', 502);
        }

        return trim($text);
    }
}
