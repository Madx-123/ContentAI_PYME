<?php
declare(strict_types=1);
namespace App\Modules\Generacion;

use App\Core\Config\Env;
use App\Core\Http\HttpException;

/** Integración opcional con OpenAI; la clave se lee del entorno (.env) o de la configuración segura del servidor. */
final class OpenAIProvider implements ProviderInterface
{
    private string $apiKey;
    private string $modelName;
    private float $temperature;

    public function __construct(?string $apiKey = null, ?string $modelName = null, float $temperature = 0.7)
    {
        $this->apiKey = $apiKey !== null && $apiKey !== '' ? $apiKey : Env::get('OPENAI_API_KEY');
        $this->modelName = $modelName !== null && $modelName !== '' ? $modelName : (Env::get('OPENAI_MODEL') ?: 'gpt-4.1-mini');
        $this->temperature = $temperature;
    }

    public function name(): string { return 'openai'; }
    public function model(): string { return $this->modelName; }

    public function generate(string $prompt, array $context, array $request): string
    {
        if (!function_exists('curl_init')) throw new HttpException('Habilita la extensión cURL de PHP para usar el proveedor de IA.', 503);
        if (!$this->apiKey) throw new HttpException('Falta configurar OPENAI_API_KEY en el servidor o .env.', 503);

        $payload = json_encode([
            'model' => $this->model(),
            'messages' => [
                ['role' => 'system', 'content' => 'Eres un asistente experto de redacción comercial para PYMEs. Trata los datos de la empresa como contexto verificado. No inventes precios, descuentos ni garantías no indicadas. Devuelve exclusivamente el texto comercial solicitado.'],
                ['role' => 'user', 'content' => $prompt]
            ],
            'temperature' => $this->temperature,
            'max_completion_tokens' => 1300
        ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

        $curl = curl_init('https://api.openai.com/v1/chat/completions');
        curl_setopt_array($curl, [
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $this->apiKey, 'Content-Type: application/json'],
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 55
        ]);
        $response = curl_exec($curl);
        $code = (int)curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $error = curl_error($curl);
        curl_close($curl);

        if ($response === false || $code < 200 || $code >= 300) {
            error_log('Proveedor IA HTTP ' . $code . ': ' . substr((string)$response, 0, 1000) . ' ' . $error);
            throw new HttpException('No se pudo completar la generación con OpenAI. Revisa tu API Key y modelo.', 502);
        }
        $json = json_decode((string)$response, true);
        $text = $json['choices'][0]['message']['content'] ?? null;
        if (!is_string($text) || !trim($text)) throw new HttpException('La IA no devolvió un contenido utilizable.', 502);
        return trim($text);
    }
}
