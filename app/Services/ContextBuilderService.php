<?php
declare(strict_types=1);
namespace App\Services;

use App\Core\Http\JsonResponse;
use App\Modules\Admin\AdminRepository;
use App\Modules\Campanias\CampaniasRepository;
use App\Modules\Catalogo\CatalogoRepository;
use App\Modules\Empresa\EmpresaService;
use App\Modules\Marca\MarcaRepository;
use App\Modules\Publicos\PublicosRepository;

/**
 * Capa de Servicio Desacoplada: Construye dinámicamente el contexto comercial de los 6 pilares
 * desde la base de datos de la PYME antes de invocar al motor o proveedor de IA.
 */
final class ContextBuilderService
{
    public function buildFullContext(int $companyId, array $input = []): array
    {
        $company = (new EmpresaService())->get() ?? [];
        $brand = (new MarcaRepository())->get($companyId);
        $catalogRepo = new CatalogoRepository();
        $audiencesRepo = new PublicosRepository();
        $campaignsRepo = new CampaniasRepository();

        $allCatalog = $catalogRepo->all($companyId);
        $products = array_values(array_filter($allCatalog, static fn($r) => ($r['tipo'] ?? '') === 'producto'));
        $services = array_values(array_filter($allCatalog, static fn($r) => ($r['tipo'] ?? '') === 'servicio'));
        $allAudiences = $audiencesRepo->all($companyId);
        $allCampaigns = $campaignsRepo->all($companyId);

        if (!$brand) {
            $brand = [
                'tono' => $company['tone'] ?? 'Profesional y cercano',
                'estilo' => 'Claro, persuasivo y orientado a beneficios reales',
                'valores' => 'Calidad, compromiso y cercanía con el cliente',
                'palabras_clave' => '',
                'propuesta_valor' => $company['differentiator'] ?? ($company['offer'] ?? ''),
                'restricciones' => '',
            ];
        }

        $context = [
            'empresa' => $company,
            'marca' => $brand,
            'resumen_catalogo' => [
                'productos' => array_slice(array_map(static fn($p) => [
                    'id' => (int)$p['id'],
                    'nombre' => $p['nombre'],
                    'beneficios' => $p['beneficios'] ?? '',
                    'caracteristicas' => $p['caracteristicas'] ?? '',
                    'precio_referencia' => $p['precio_referencia'] ?? '',
                ], $products), 0, 5),
                'servicios' => array_slice(array_map(static fn($s) => [
                    'id' => (int)$s['id'],
                    'nombre' => $s['nombre'],
                    'beneficios' => $s['beneficios'] ?? '',
                    'caracteristicas' => $s['caracteristicas'] ?? '',
                    'precio_referencia' => $s['precio_referencia'] ?? '',
                ], $services), 0, 5),
            ],
        ];

        // Resolver selección explícita validando pertenencia a la empresa (Multi-tenant seguro)
        $references = [
            'catalogId' => [$catalogRepo, 'item'],
            'audienceId' => [$audiencesRepo, 'publico'],
            'campaignId' => [$campaignsRepo, 'campania'],
        ];

        foreach ($references as $key => [$repository, $field]) {
            $id = $input[$key] ?? '';
            if ($id === '' || $id === null) continue;
            if (!ctype_digit((string)$id) || (int)$id <= 0) {
                JsonResponse::fail('Selección inválida: ' . $key, 422);
            }
            $row = $repository->byId($companyId, (int)$id);
            if (!$row) {
                JsonResponse::fail('La selección de ' . $key . ' no pertenece a tu empresa.', 403);
            }
            $context[$field] = $row;
        }

        // Si no eligió público explícito, tomar el segmento principal activo del negocio
        if (empty($context['publico']) && !empty($allAudiences)) {
            $context['publico'] = $allAudiences[0];
        }

        // Si no eligió campaña explícita, adjuntar referencia de campaña activa si existe
        if (empty($context['campania']) && !empty($allCampaigns)) {
            $active = array_values(array_filter($allCampaigns, static fn($c) => ($c['estado'] ?? '') === 'activa'));
            if (!empty($active)) {
                $context['campania_sugerida'] = $active[0];
            }
        }

        // Preferencias de generación del espacio de trabajo
        try {
            $settings = (new AdminRepository())->getSettings($companyId);
            $context['preferencias'] = [
                'incluir_emojis' => (int)($settings['incluir_emojis'] ?? 1) === 1,
                'incluir_hashtags' => (int)($settings['incluir_hashtags'] ?? 1) === 1,
                'incluir_cta' => (int)($settings['incluir_cta'] ?? 1) === 1,
            ];
        } catch (\Throwable) {
            $context['preferencias'] = [
                'incluir_emojis' => true,
                'incluir_hashtags' => true,
                'incluir_cta' => true,
            ];
        }

        return $context;
    }

    /** Construye el prompt estructurado listo para enviar a OpenAI, Gemini o al Simulador Local. */
    public function buildStructuredPrompt(array $context, array $request): string
    {
        $emp = $context['empresa'] ?? [];
        $brand = $context['marca'] ?? [];
        $item = $context['item'] ?? null;
        $aud = $context['publico'] ?? null;
        $camp = $context['campania'] ?? ($context['campania_sugerida'] ?? null);
        $prefs = $context['preferencias'] ?? [];

        $lines = [
            'Eres un estratega y copywriter comercial senior especializado en PYMEs latinoamericanas.',
            'Redacta contenido en español persuasivo, veraz y alineado estrictamente con los datos reales del negocio.',
            '',
            '=== 1. PERFIL DE LA EMPRESA ===',
            '- Marca comercial: ' . ($emp['name'] ?? 'Empresa PYME'),
            '- Actividad económica: ' . ($emp['sector'] ?? 'Comercio y servicios'),
            '- Ubicación: ' . ($emp['city'] ?? 'Atención local y digital'),
            '- Oferta general: ' . ($emp['offer'] ?? ''),
            '- Canales activos: ' . implode(', ', (array)($emp['channels'] ?? [])),
            '',
            '=== 2. IDENTIDAD DE MARCA ===',
            '- Tono de comunicación: ' . ($brand['tono'] ?? 'Profesional y cercano'),
            '- Estilo: ' . ($brand['estilo'] ?? 'Directo y claro'),
            '- Valores: ' . ($brand['valores'] ?? ''),
            '- Propuesta de valor: ' . ($brand['propuesta_valor'] ?? ($emp['differentiator'] ?? '')),
        ];

        if (!empty($brand['palabras_clave'])) {
            $lines[] = '- Palabras clave sugeridas: ' . $brand['palabras_clave'];
        }
        if (!empty($brand['restricciones'])) {
            $lines[] = '- Restricciones de marca (NO usar): ' . $brand['restricciones'];
        }

        if ($item) {
            $tipoLabel = ($item['tipo'] ?? 'producto') === 'servicio' ? 'SERVICIO SELECCIONADO' : 'PRODUCTO SELECCIONADO';
            $lines[] = '';
            $lines[] = "=== 3. {$tipoLabel} ===";
            $lines[] = '- Nombre: ' . ($item['nombre'] ?? '');
            if (!empty($item['descripcion'])) $lines[] = '- Descripción: ' . $item['descripcion'];
            if (!empty($item['caracteristicas'])) $lines[] = '- Características: ' . $item['caracteristicas'];
            if (!empty($item['beneficios'])) $lines[] = '- Beneficios / Ventajas: ' . $item['beneficios'];
            if (!empty($item['precio_referencia'])) $lines[] = '- Precio referencial: ' . $item['precio_referencia'];
        }

        if ($aud) {
            $lines[] = '';
            $lines[] = '=== 4. PÚBLICO OBJETIVO ===';
            $lines[] = '- Segmento: ' . ($aud['nombre'] ?? '');
            if (!empty($aud['descripcion'])) $lines[] = '- Perfil: ' . $aud['descripcion'];
            if (!empty($aud['necesidades'])) $lines[] = '- Necesidades / Dolores: ' . $aud['necesidades'];
        }

        if ($camp) {
            $lines[] = '';
            $lines[] = '=== 5. CAMPAÑA COMERCIAL ===';
            $lines[] = '- Campaña: ' . ($camp['nombre'] ?? '');
            $lines[] = '- Objetivo de campaña: ' . ($camp['objetivo'] ?? '');
            if (!empty($camp['descripcion'])) $lines[] = '- Detalle: ' . $camp['descripcion'];
        }

        $lines[] = '';
        $lines[] = '=== 6. SOLICITUD DE CONTENIDO ===';
        $lines[] = '- Tipo de contenido: ' . ($request['format'] ?? 'publicacion');
        $lines[] = '- Canal destino: ' . ($request['channel'] ?? 'General');
        $lines[] = '- Objetivo comercial: ' . ($request['objective'] ?? 'Promocionar');
        $lines[] = '- Mensaje / Tema principal: ' . ($request['topic'] ?? '');
        if (!empty($request['instructions'])) {
            $lines[] = '- Instrucciones adicionales del usuario: ' . $request['instructions'];
        }
        $lines[] = '- Variante creativa #: ' . ((int)($request['variant'] ?? 0) + 1);
        $lines[] = '- Preferencias: '
            . (!empty($prefs['incluir_emojis']) ? 'Incluir emojis moderados; ' : 'Sin emojis; ')
            . (!empty($prefs['incluir_hashtags']) ? 'Incluir hashtags relevantes; ' : 'Sin hashtags; ')
            . (!empty($prefs['incluir_cta']) ? 'Cerrar con llamada a la acción clara.' : '');

        $format = strtolower(trim((string)($request['format'] ?? 'publicacion')));
        if ($format === 'landing') {
            $lines[] = '';
            $lines[] = '=== FORMATO DE SALIDA OBLIGATORIO (JSON VÁLIDO) ===';
            $lines[] = 'Responde ÚNICAMENTE con un objeto JSON válido (sin texto adicional ni bloques markdown), con esta estructura exacta en español:';
            $lines[] = json_encode([
                'theme' => 'modern | editorial | corporate',
                'eyebrow' => 'Etiqueta breve sobre la marca o categoría',
                'headline' => 'Titular principal claro y persuasivo (máx 80 caracteres)',
                'subheadline' => 'Propuesta de valor en 1 o 2 frases',
                'cta' => 'Texto corto del botón principal',
                'ctaNote' => 'Frase breve de confianza debajo del botón',
                'problemTitle' => 'Título de problema y solución',
                'problem' => 'Explicación breve del problema que resuelve la empresa',
                'benefits' => [
                    ['title' => 'Beneficio 1', 'description' => 'Detalle concreto'],
                    ['title' => 'Beneficio 2', 'description' => 'Detalle concreto'],
                    ['title' => 'Beneficio 3', 'description' => 'Detalle concreto'],
                ],
                'steps' => [
                    ['step' => '1', 'title' => 'Paso 1', 'description' => 'Cómo empezar'],
                    ['step' => '2', 'title' => 'Paso 2', 'description' => 'Cómo trabajamos'],
                    ['step' => '3', 'title' => 'Paso 3', 'description' => 'Resultado obtenido'],
                ],
                'testimonials' => [
                    ['quote' => 'Testimonio realista de ejemplo (no inventes nombres reales de famosos)', 'author' => 'Cliente frecuente', 'role' => 'Rubro'],
                ],
                'faq' => [
                    ['question' => 'Pregunta frecuente 1', 'answer' => 'Respuesta clara'],
                    ['question' => 'Pregunta frecuente 2', 'answer' => 'Respuesta clara'],
                ],
                'closingTitle' => 'Titular de cierre de conversión',
                'closingText' => 'Invitación final a contactar',
                'imageKeywords' => '3 a 5 palabras clave en inglés o español para buscar foto comercial',
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        } elseif ($format === 'short') {
            $lines[] = '';
            $lines[] = '=== FORMATO DE SALIDA OBLIGATORIO (JSON VÁLIDO) ===';
            $lines[] = 'Responde ÚNICAMENTE con un objeto JSON válido (sin texto adicional ni bloques markdown) para un video vertical Reel/Short de 3 escenas:';
            $lines[] = json_encode([
                'hook' => 'Escena 1 (máx 90 caracteres): gancho que detenga el scroll',
                'benefit' => 'Escena 2 (máx 115 caracteres): beneficio principal claro',
                'cta' => 'Escena 3 (máx 90 caracteres): llamado a la acción directo',
                'style' => 'dark | editorial | Cobalt',
                'imageKeywords' => '3 a 5 palabras clave para buscar foto de fondo vertical',
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }

        return implode("\n", $lines);
    }

    /** Resume las etiquetas de contexto aplicadas para mostrarlas en la UI del Estudio IA. */
    public function summarizeAppliedContext(array $context): array
    {
        return [
            'empresa' => $context['empresa']['name'] ?? 'Mi Empresa',
            'sector' => $context['empresa']['sector'] ?? '',
            'tono' => $context['marca']['tono'] ?? ($context['empresa']['tone'] ?? 'Profesional'),
            'item' => isset($context['item']) ? [
                'tipo' => $context['item']['tipo'] ?? 'producto',
                'nombre' => $context['item']['nombre'] ?? '',
                'precio' => $context['item']['precio_referencia'] ?? '',
            ] : null,
            'publico' => $context['publico']['nombre'] ?? ($context['empresa']['audience'] ?? 'Público general'),
            'campania' => $context['campania']['nombre'] ?? ($context['campania_sugerida']['nombre'] ?? null),
        ];
    }
}
