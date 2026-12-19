<?php
declare(strict_types=1);
namespace App\Services;

use App\Modules\Admin\AdminRepository;
use App\Modules\Generacion\DemoProvider;
use App\Modules\Generacion\GeminiProvider;
use App\Modules\Generacion\OpenAIProvider;
use App\Modules\Generacion\ProviderInterface;

/**
 * Capa de Servicio Desacoplada de Generación IA:
 * Selecciona automáticamente entre OpenAI, Google Gemini o el Simulador Contextual Inteligente (DemoProvider)
 * según las claves de .env o la configuración guardada de la empresa, sin acoplar controladores ni vistas.
 */
final class AIContentGeneratorService
{
    public function resolveProvider(int $companyId): ProviderInterface
    {
        $settings = [];
        try {
            $settings = (new AdminRepository())->getSettings($companyId);
        } catch (\Throwable) {
            $settings = [];
        }

        $preferred = strtolower((string)($settings['proveedor_ia'] ?? config('contentai.ai_provider')));
        $openaiKey = config('contentai.openai_api_key') ?: (string)($settings['openai_api_key'] ?? '');
        $geminiKey = config('contentai.gemini_api_key') ?: (string)($settings['gemini_api_key'] ?? '');
        $openaiModel = config('contentai.openai_model') ?: (string)($settings['modelo_openai'] ?? 'gpt-4.1-mini');
        $geminiModel = config('contentai.gemini_model') ?: (string)($settings['modelo_gemini'] ?? 'gemini-2.5-flash');
        $temp = (float)($settings['temperatura'] ?? 0.7);

        if ($preferred === 'demo') {
            return new DemoProvider();
        }
        if ($preferred === 'openai' && $openaiKey !== '') {
            return new OpenAIProvider($openaiKey, $openaiModel, $temp);
        }
        if ($preferred === 'gemini' && $geminiKey !== '') {
            return new GeminiProvider($geminiKey, $geminiModel, $temp);
        }

        // Modo automático: prioriza OpenAI si hay clave, luego Gemini, y por defecto DemoProvider contextualizado
        if ($openaiKey !== '') {
            return new OpenAIProvider($openaiKey, $openaiModel, $temp);
        }
        if ($geminiKey !== '') {
            return new GeminiProvider($geminiKey, $geminiModel, $temp);
        }

        return new DemoProvider();
    }

    /** Genera texto comercial + sugerencia/prompt de imagen comercial coherente con el negocio. */
    public function generateContent(int $companyId, string $prompt, array $context, array $request, ?ProviderInterface $provider = null): array
    {
        $provider ??= $this->resolveProvider($companyId);
        $text = $provider->generate($prompt, $context, $request);
        $visual = $this->buildVisualSuggestion($context, $request);

        return [
            'text' => $text,
            'imagePrompt' => $visual['imagePrompt'],
            'visualHeadline' => $visual['visualHeadline'],
            'provider' => $provider,
        ];
    }

    /** Construye dinámicamente el titular gráfico y la sugerencia de dirección de arte para el mockup visual. */
    public function buildVisualSuggestion(array $context, array $request): array
    {
        $brand = $context['empresa']['name'] ?? 'Nuestra Marca';
        $sector = $context['empresa']['sector'] ?? 'Negocio PYME';
        $city = $context['empresa']['city'] ?? '';
        $tone = $context['marca']['tono'] ?? 'Profesional';
        $itemName = $context['item']['nombre'] ?? ($request['topic'] ?? $brand);
        $benefit = $context['item']['beneficios'] ?? ($context['marca']['propuesta_valor'] ?? ($context['empresa']['differentiator'] ?? 'Calidad garantizada'));
        $price = $context['item']['precio_referencia'] ?? '';
        $campaign = $context['campania']['nombre'] ?? '';

        $headline = trim((string)($context['item']['nombre'] ?? ''));
        if ($headline === '') {
            $headline = mb_substr(trim((string)($request['topic'] ?? $brand)), 0, 54);
        }
        if ($price !== '') {
            $headline .= ' · ' . $price;
        }

        $imagePrompt = sprintf(
            'Pieza comercial estilo %s para %s (%s)%s: destacar "%s" transmitiendo %s%s. Iluminación limpia editorial, composición moderna para %s.',
            mb_strtolower($tone),
            $brand,
            $sector,
            $city ? " en {$city}" : '',
            $itemName,
            mb_substr((string)$benefit, 0, 90),
            $campaign ? " (Campaña: {$campaign})" : '',
            $request['channel'] ?? 'redes sociales'
        );

        return [
            'visualHeadline' => mb_substr($headline, 0, 58),
            'imagePrompt' => $imagePrompt,
        ];
    }
}
