<?php
declare(strict_types=1);
namespace App\Modules\Generacion;

use App\Core\Http\JsonResponse;
use App\Core\Security\Authorization;
use App\Services\AIContentGeneratorService;
use App\Services\ContextBuilderService;
use App\Shared\CompanyScope;

final class GeneracionService
{
    public function generate(array $input): array
    {
        $companyId = CompanyScope::require();
        $request = [];
        foreach (['topic' => 500, 'instructions' => 1000, 'objective' => 150, 'channel' => 60, 'format' => 80] as $name => $limit) {
            $request[$name] = trim((string)($input[$name] ?? ''));
            if (strlen($request[$name]) > $limit) {
                JsonResponse::fail('El campo ' . $name . ' excede el límite permitido.', 422);
            }
        }
        if (!$request['topic']) JsonResponse::fail('Describe qué contenido necesitas generar.', 422);
        if (!$request['channel']) $request['channel'] = 'Facebook';
        if (!$request['format']) $request['format'] = 'publicacion';
        if (!$request['objective']) $request['objective'] = 'Aumentar las ventas';
        $request['variant'] = (int)($input['variant'] ?? 0);

        foreach (['catalogId', 'audienceId', 'campaignId'] as $key) {
            $value = $input[$key] ?? null;
            $request[$key] = ($value === '' || $value === null) ? null : $value;
        }

        $contextService = new ContextBuilderService();
        $aiService = new AIContentGeneratorService();

        $context = $contextService->buildFullContext($companyId, $request);
        $prompt = $contextService->buildStructuredPrompt($context, $request);
        $repository = new GeneracionRepository();
        $provider = $aiService->resolveProvider($companyId);
        $started = hrtime(true);
        try {
            $generated = $aiService->generateContent($companyId, $prompt, $context, $request, $provider);
        } catch (\App\Core\Http\HttpException $error) {
            // El intento fallido queda registrado para diagnosticar la conexión con la IA.
            $repository->save($companyId, Authorization::userId(), $request, $context, $prompt, $provider, '', [
                'estado' => 'error',
                'duracion_ms' => (int) ((hrtime(true) - $started) / 1_000_000),
                'error_mensaje' => $error->getMessage(),
            ]);
            throw $error;
        }

        $text = $generated['text'];
        $usage = $provider->usage();

        $id = $repository->save(
            $companyId,
            Authorization::userId(),
            $request,
            $context,
            $prompt,
            $provider,
            $text,
            [
                'tokens_entrada' => $usage['input'] ?? null,
                'tokens_salida' => $usage['output'] ?? null,
                'duracion_ms' => (int) ((hrtime(true) - $started) / 1_000_000),
            ]
        );

        return [
            'text' => $text,
            'imagePrompt' => $generated['imagePrompt'],
            'visualHeadline' => $generated['visualHeadline'],
            'contextSummary' => $contextService->summarizeAppliedContext($context),
            'generationId' => $id,
            'mode' => $provider->name(),
            'model' => $provider->model(),
            'message' => $provider->name() === 'demo'
                ? 'Generado con el Motor Contextual PYME (datos reales de tu negocio). Añade OPENAI_API_KEY o GEMINI_API_KEY en .env cuando desees conectar IA externa.'
                : 'Contenido generado con IA (' . strtoupper($provider->name()) . ' · ' . $provider->model() . ').',
        ];
    }

    public function status(): array
    {
        $companyId = CompanyScope::find();
        if (!$companyId) {
            return ['provider' => 'demo', 'model' => 'motor-contextual-pyme-v2'];
        }
        $provider = (new AIContentGeneratorService())->resolveProvider($companyId);
        return [
            'provider' => $provider->name(),
            'model' => $provider->model(),
        ];
    }
}
