<?php
declare(strict_types=1);
namespace App\Modules\Generacion;

use App\Core\Http\JsonResponse;
use App\Modules\Admin\AdminRepository;
use App\Shared\CompanyScope;

/**
 * Servicio desacoplado de medios visuales:
 * - Búsqueda de fotos reales gratuitas (Pexels o Unsplash) usando .env o BYOK de la empresa.
 * - Generación de imágenes con IA (OpenAI Images API) usando .env o BYOK de la empresa.
 */
final class MediaService
{
    public function searchPhotos(string $query, int $count = 6): array
    {
        $companyId = CompanyScope::require();
        $query = trim($query);
        if ($query === '') {
            JsonResponse::fail('Escribe palabras clave para buscar fotos.', 422);
        }
        $query = mb_substr($query, 0, 120);
        $count = max(1, min(12, $count));

        $keys = $this->resolveKeys($companyId);

        if ($keys['pexels'] !== '') {
            return $this->searchPexels($keys['pexels'], $query, $count);
        }
        if ($keys['unsplash'] !== '') {
            return $this->searchUnsplash($keys['unsplash'], $query, $count);
        }

        return [
            'configured' => false,
            'provider' => null,
            'items' => [],
            'message' => 'No hay PEXELS_API_KEY ni UNSPLASH_API_KEY configurada en .env. Agrégala en el servidor o sube tu propia foto.',
        ];
    }

    public function generateImage(string $prompt, string $size = '1024x1024'): array
    {
        $companyId = CompanyScope::require();
        $prompt = trim($prompt);
        if ($prompt === '') {
            JsonResponse::fail('Describe la imagen que deseas generar.', 422);
        }
        $prompt = mb_substr($prompt, 0, 1000);
        $allowedSizes = ['1024x1024', '1536x1024', '1024x1536'];
        if (!in_array($size, $allowedSizes, true)) {
            $size = '1024x1024';
        }

        $keys = $this->resolveKeys($companyId);
        if ($keys['openai'] === '') {
            return [
                'configured' => false,
                'fallback' => 'svg',
                'url' => null,
                'message' => 'Para generar imágenes con IA, configura tu OPENAI_API_KEY en Configuración → API Keys. Mientras tanto puedes buscar fotos reales (Pexels/Unsplash), usar plantillas SVG o subir una foto.',
            ];
        }

        $model = (string)(config('contentai.openai_image_model') ?: 'gpt-image-1');
        $endpoint = (string)(config('contentai.openai_images_url') ?: 'https://api.openai.com/v1/images/generations');

        $payload = [
            'model' => $model,
            'prompt' => $prompt,
            'size' => $size,
            'n' => 1,
        ];
        if (str_starts_with($model, 'dall-e-')) {
            $payload['response_format'] = 'b64_json';
        }

        $response = $this->httpJson('POST', $endpoint, [
            'Authorization: Bearer ' . $keys['openai'],
            'Content-Type: application/json',
        ], $payload, 75);

        $first = $response['data'][0] ?? null;
        if (!is_array($first)) {
            JsonResponse::fail('OpenAI no devolvió ninguna imagen.', 502);
        }

        $binary = null;
        if (!empty($first['b64_json'])) {
            $decoded = base64_decode((string)$first['b64_json'], true);
            if ($decoded !== false) $binary = $decoded;
        } elseif (!empty($first['url']) && preg_match('#^https://#i', (string)$first['url'])) {
            $binary = $this->downloadHttps((string)$first['url']);
        }

        if (!$binary) {
            JsonResponse::fail('No se pudo procesar la imagen devuelta por OpenAI.', 502);
        }

        $dir = public_path('assets/uploads');
        if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) {
            JsonResponse::fail('No se pudo crear el directorio de imágenes.', 500);
        }

        $filename = sprintf('ai-%d-%s.png', $companyId, bin2hex(random_bytes(8)));
        $path = $dir . DIRECTORY_SEPARATOR . $filename;
        if (file_put_contents($path, $binary) === false) {
            JsonResponse::fail('No se pudo guardar la imagen generada.', 500);
        }

        return [
            'configured' => true,
            'provider' => 'openai',
            'model' => $model,
            'url' => './assets/uploads/' . $filename,
            'message' => 'Imagen generada con IA (' . $model . ').',
        ];
    }

    private function resolveKeys(int $companyId): array
    {
        $settings = [];
        try {
            $settings = (new AdminRepository())->getSettings($companyId);
        } catch (\Throwable) {
            $settings = [];
        }

        return [
            'openai' => trim((string)(config('contentai.openai_api_key') ?: ($settings['openai_api_key'] ?? ''))),
            'pexels' => trim((string)config('contentai.pexels_api_key')),
            'unsplash' => trim((string)config('contentai.unsplash_api_key')),
        ];
    }

    private function searchPexels(string $apiKey, string $query, int $count): array
    {
        $url = 'https://api.pexels.com/v1/search?query=' . rawurlencode($query) . '&per_page=' . $count . '&locale=es-ES';
        $data = $this->httpJson('GET', $url, ['Authorization: ' . $apiKey]);
        $items = [];
        foreach (($data['photos'] ?? []) as $photo) {
            $src = $photo['src'] ?? [];
            $full = (string)($src['large'] ?? ($src['medium'] ?? ''));
            $thumb = (string)($src['medium'] ?? ($src['small'] ?? $full));
            if (!preg_match('#^https://#i', $full)) continue;
            $items[] = [
                'url' => $full,
                'thumb' => preg_match('#^https://#i', $thumb) ? $thumb : $full,
                'alt' => mb_substr((string)($photo['alt'] ?? $query), 0, 140),
                'author' => (string)($photo['photographer'] ?? 'Pexels'),
                'source' => 'pexels',
            ];
        }
        return [
            'configured' => true,
            'provider' => 'pexels',
            'items' => $items,
            'message' => count($items) ? 'Fotos encontradas en Pexels.' : 'No se encontraron fotos para esa búsqueda.',
        ];
    }

    private function searchUnsplash(string $apiKey, string $query, int $count): array
    {
        $url = 'https://api.unsplash.com/search/photos?query=' . rawurlencode($query) . '&per_page=' . $count;
        $data = $this->httpJson('GET', $url, ['Authorization: Client-ID ' . $apiKey]);
        $items = [];
        foreach (($data['results'] ?? []) as $photo) {
            $urls = $photo['urls'] ?? [];
            $full = (string)($urls['regular'] ?? ($urls['small'] ?? ''));
            $thumb = (string)($urls['small'] ?? ($urls['thumb'] ?? $full));
            if (!preg_match('#^https://#i', $full)) continue;
            $items[] = [
                'url' => $full,
                'thumb' => preg_match('#^https://#i', $thumb) ? $thumb : $full,
                'alt' => mb_substr((string)($photo['alt_description'] ?? $query), 0, 140),
                'author' => (string)($photo['user']['name'] ?? 'Unsplash'),
                'source' => 'unsplash',
            ];
        }
        return [
            'configured' => true,
            'provider' => 'unsplash',
            'items' => $items,
            'message' => count($items) ? 'Fotos encontradas en Unsplash.' : 'No se encontraron fotos para esa búsqueda.',
        ];
    }

    private function httpJson(string $method, string $url, array $headers, ?array $body = null, int $timeout = 20): array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => array_merge(['Accept: application/json'], $headers),
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => $timeout,
        ]);
        if ($body !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body, JSON_UNESCAPED_UNICODE));
        }

        $raw = curl_exec($ch);
        $errno = curl_errno($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($errno !== 0 || $raw === false) {
            JsonResponse::fail('No se pudo conectar con el servicio de imágenes (red o tiempo de espera).', 502);
        }

        $decoded = json_decode($raw, true);
        if ($code < 200 || $code >= 300 || !is_array($decoded)) {
            $detail = is_array($decoded) ? (string)($decoded['error']['message'] ?? ($decoded['error'] ?? '')) : '';
            if ($code === 401 || $code === 403) {
                JsonResponse::fail('La clave API de imágenes no es válida o no tiene permisos.', 401);
            }
            if ($code === 429) {
                JsonResponse::fail('Se alcanzó el límite temporal de solicitudes del servicio de imágenes.', 429);
            }
            JsonResponse::fail('El servicio de imágenes respondió con error HTTP ' . $code . ($detail ? ': ' . mb_substr($detail, 0, 140) : ''), 502);
        }

        return $decoded;
    }

    private function downloadHttps(string $url): ?string
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 30,
        ]);
        $raw = curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return ($raw !== false && $code >= 200 && $code < 300) ? $raw : null;
    }
}
