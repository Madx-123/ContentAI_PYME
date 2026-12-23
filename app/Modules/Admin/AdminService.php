<?php
declare(strict_types=1);
namespace App\Modules\Admin;

use App\Core\Http\JsonResponse;
use App\Core\Security\Authorization;
use App\Modules\Empresa\EmpresaService;
use App\Modules\Catalogo\CatalogoRepository;
use App\Modules\Publicos\PublicosRepository;
use App\Modules\Marca\MarcaRepository;
use App\Modules\Campanias\CampaniasRepository;
use App\Services\ContextBuilderService;
use App\Shared\CompanyScope;

final class AdminService
{
    private AdminRepository $repo;

    public function __construct()
    {
        $this->repo = new AdminRepository();
    }

    public static function plansCatalog(): array
    {
        return [
            'basico' => [
                'id' => 'basico',
                'nombre' => 'Básico',
                'tagline' => 'Ideal para emprendimientos que inician su presencia digital.',
                'precio_mensual' => 0.00,
                'precio_anual' => 0.00,
                'creditos' => 50,
                'miembros' => 3,
                'destacado' => false,
                'features' => [
                    'Hasta 50 generaciones contextualizadas / mes',
                    'Perfil digital de 6 pilares empresariales',
                    'Hasta 3 miembros en el equipo (1 Admin + 2)',
                    'Todos los formatos comerciales y vista previa',
                ],
            ],
            'pro' => [
                'id' => 'pro',
                'nombre' => 'Pro PYME',
                'tagline' => 'Potencia comercial completa para PYMEs en crecimiento activo.',
                'precio_mensual' => 79.00,
                'precio_anual' => 758.00,
                'creditos' => 500,
                'miembros' => 10,
                'destacado' => true,
                'features' => [
                    '500 generaciones IA contextualizadas / mes',
                    'Laboratorio A/B/C + Generador de arte comercial',
                    'Hasta 10 miembros con roles y control de versiones',
                    'Campañas comerciales ilimitadas y analítica',
                ],
            ],
            'empresarial' => [
                'id' => 'empresarial',
                'nombre' => 'Empresarial',
                'tagline' => 'Escala multi-campaña y conexión dedicada con API Keys propias.',
                'precio_mensual' => 199.00,
                'precio_anual' => 1910.00,
                'creditos' => 2500,
                'miembros' => 25,
                'destacado' => false,
                'features' => [
                    '2,500 generaciones IA de alta prioridad / mes',
                    'Hasta 25 miembros con auditoría de versiones',
                    'Integración directa con OpenAI y Google Gemini',
                    'Soporte prioritario y exportación ejecutiva',
                ],
            ],
        ];
    }

    /** Resumen integral de los 6 pilares de contexto del negocio para el panel Admin Negocio. */
    public function businessOverview(): array
    {
        $companyId = CompanyScope::owner();
        $company = (new EmpresaService())->get() ?? [];
        $catalog = (new CatalogoRepository())->all($companyId);
        $audiences = (new PublicosRepository())->all($companyId);
        $brand = (new MarcaRepository())->get($companyId);
        $campaigns = (new CampaniasRepository())->all($companyId);
        $usage = $this->repo->usageMetrics($companyId);

        $products = array_values(array_filter($catalog, static fn($i) => ($i['tipo'] ?? '') === 'producto'));
        $services = array_values(array_filter($catalog, static fn($i) => ($i['tipo'] ?? '') === 'servicio'));
        $activeCampaigns = array_values(array_filter($campaigns, static fn($c) => ($c['estado'] ?? '') === 'activa'));

        if (!$brand) {
            $brand = [
                'tono' => $company['tone'] ?? '',
                'estilo' => '',
                'valores' => '',
                'palabras_clave' => '',
                'propuesta_valor' => $company['differentiator'] ?? '',
                'restricciones' => '',
            ];
        }

        $pillars = [
            'empresa' => !empty($company['name']) && !empty($company['sector']) && !empty($company['channels']),
            'productos' => count($products) > 0,
            'servicios' => count($services) > 0,
            'publicos' => count($audiences) > 0,
            'marca' => !empty($brand['tono']) && (!empty($brand['valores']) || !empty($brand['propuesta_valor'])),
            'campanias' => count($campaigns) > 0,
        ];
        $completedCount = count(array_filter($pillars));
        $completeness = (int)round(($completedCount / 6) * 100);

        $contextPreview = (new ContextBuilderService())->buildFullContext($companyId, []);

        return [
            'company' => $company,
            'products' => $products,
            'services' => $services,
            'audiences' => $audiences,
            'brand' => $brand,
            'campaigns' => $campaigns,
            'pillars' => $pillars,
            'completeness' => $completeness,
            'completedPillars' => $completedCount,
            'counts' => [
                'products' => count($products),
                'services' => count($services),
                'audiences' => count($audiences),
                'campaigns' => count($campaigns),
                'activeCampaigns' => count($activeCampaigns),
                'generationsTotal' => $usage['generationsTotal'],
                'postsTotal' => $usage['postsTotal'],
                'postsApproved' => $usage['postsApproved'],
            ],
            'contextPreview' => $contextPreview,
        ];
    }

    public function billingOverview(): array
    {
        $companyId = CompanyScope::owner();
        $company = (new EmpresaService())->get() ?? ['name' => 'Mi Empresa PYME'];
        $sub = $this->repo->getSubscription($companyId);
        $usage = $this->repo->usageMetrics($companyId);
        $invoices = $this->repo->listInvoices($companyId);
        $plans = self::plansCatalog();

        $planKey = $sub['plan'] ?? 'pro';
        $planMeta = $plans[$planKey] ?? $plans['pro'];
        $limitCredits = max(1, (int)($sub['limite_creditos'] ?? $planMeta['creditos']));
        $usedCredits = (int)$usage['generationsThisMonth'];
        $percent = min(100, (int)round(($usedCredits / $limitCredits) * 100));

        return [
            'company' => [
                'name' => $company['name'] ?? 'Mi Empresa',
                'sector' => $company['sector'] ?? 'PYME',
                'city' => $company['city'] ?? 'Perú',
            ],
            'subscription' => [
                'plan' => $planKey,
                'planName' => $planMeta['nombre'],
                'tagline' => $planMeta['tagline'],
                'cycle' => $sub['ciclo'] ?? 'mensual',
                'price' => ($sub['ciclo'] ?? 'mensual') === 'anual' ? $planMeta['precio_anual'] : $planMeta['precio_mensual'],
                'currency' => 'PEN',
                'status' => $sub['estado'] ?? 'activa',
                'nextRenewal' => $sub['proxima_renovacion'] ?? date('Y-m-d', strtotime('+30 days')),
                'paymentMethod' => $sub['metodo_pago'] ?? 'Visa •••• 4242',
                'cardHolder' => $sub['titular_pago'] ?? session('nombre', 'Administrador'),
                'billingEmail' => $sub['correo_facturacion'] ?? session('correo', ''),
                'creditsUsed' => $usedCredits,
                'creditsLimit' => $limitCredits,
                'creditsRemaining' => max(0, $limitCredits - $usedCredits),
                'creditsPercent' => $percent,
                'seatsUsed' => $usage['teamMembers'],
                'seatsLimit' => (int)($sub['limite_miembros'] ?? $planMeta['miembros']),
                'generationsTotal' => $usage['generationsTotal'],
                'postsApproved' => $usage['postsApproved'],
            ],
            'plans' => array_values($plans),
            'invoices' => array_map(static fn($inv) => [
                'id' => (int)$inv['id'],
                'number' => $inv['numero_comprobante'],
                'concept' => $inv['concepto'],
                'plan' => $inv['plan'],
                'cycle' => $inv['ciclo'],
                'amount' => (float)$inv['monto'],
                'currency' => $inv['moneda'] ?? 'PEN',
                'status' => $inv['estado'],
                'paymentMethod' => $inv['metodo_pago'],
                'issuedAt' => $inv['emitido_en'],
            ], $invoices),
        ];
    }

    public function changePlan(string $plan, string $cycle): array
    {
        $companyId = CompanyScope::owner();
        $plans = self::plansCatalog();
        if (!isset($plans[$plan])) JsonResponse::fail('Selecciona un plan válido.', 422);
        if (!in_array($cycle, ['mensual', 'anual'], true)) $cycle = 'mensual';

        $meta = $plans[$plan];
        $amount = $cycle === 'anual' ? (float)$meta['precio_anual'] : (float)$meta['precio_mensual'];
        $cycleLabel = $cycle === 'anual' ? 'Anual (-20%)' : 'Mensual';
        $concept = "Suscripción ContentAI Plan {$meta['nombre']} · {$cycleLabel}";

        $this->repo->updatePlan($companyId, $plan, $cycle, (int)$meta['creditos'], (int)$meta['miembros'], $amount, $concept);
        return $this->billingOverview();
    }

    public function updatePayment(array $input): array
    {
        $companyId = CompanyScope::owner();
        $brand = trim((string)($input['marca_tarjeta'] ?? 'Visa'));
        if (!in_array($brand, ['Visa', 'Mastercard', 'Amex', 'Transferencia Corporativa'], true)) {
            $brand = 'Visa';
        }
        $last4 = preg_replace('/\D+/', '', (string)($input['ultimos4'] ?? '4242'));
        $last4 = strlen($last4) >= 4 ? substr($last4, -4) : '4242';
        $holder = trim((string)($input['titular'] ?? ''));
        $email = strtolower(trim((string)($input['correo_facturacion'] ?? '')));

        if (strlen($holder) < 2 || strlen($holder) > 150) {
            JsonResponse::fail('Ingresa el nombre del titular de facturación.', 422);
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            JsonResponse::fail('Ingresa un correo de facturación válido.', 422);
        }

        $label = $brand === 'Transferencia Corporativa' ? 'Transferencia Corporativa' : "{$brand} •••• {$last4}";
        $this->repo->updatePaymentMethod($companyId, $label, $holder, $email);
        return $this->billingOverview();
    }

    public function getConfiguration(): array
    {
        $userId = Authorization::admin();
        $companyId = CompanyScope::owner();
        $settings = $this->repo->getSettings($companyId);

        $envOpenAi = config('contentai.openai_api_key') !== '';
        $envGemini = config('contentai.gemini_api_key') !== '';
        $envPexels = config('contentai.pexels_api_key') !== '';
        $envUnsplash = config('contentai.unsplash_api_key') !== '';
        $dbOpenAi = !empty($settings['openai_api_key']);
        $dbGemini = !empty($settings['gemini_api_key']);

        return [
            'account' => [
                'id' => $userId,
                'name' => session('nombre', 'Administrador'),
                'email' => session('correo', ''),
                'role' => 'Administrador Propietario',
            ],
            'settings' => [
                'workspaceName' => $settings['nombre_espacio'] ?? '',
                'language' => $settings['idioma'] ?? 'es',
                'timezone' => $settings['zona_horaria'] ?? 'America/Lima',
                'defaultChannel' => $settings['canal_defecto'] ?? 'Facebook',
                'defaultFormat' => $settings['formato_defecto'] ?? 'publicacion',
                'defaultObjective' => $settings['objetivo_defecto'] ?? 'Aumentar las ventas',
                'includeEmojis' => (int)($settings['incluir_emojis'] ?? 1) === 1,
                'includeHashtags' => (int)($settings['incluir_hashtags'] ?? 1) === 1,
                'includeCta' => (int)($settings['incluir_cta'] ?? 1) === 1,
                'autoGenerateImage' => (int)($settings['autogenerar_imagen'] ?? 1) === 1,
                'teamNotifications' => (int)($settings['notificaciones_equipo'] ?? 1) === 1,
                'usageAlerts' => (int)($settings['alerta_consumo'] ?? 1) === 1,
                'forcePasswordChange' => (int)($settings['forzar_cambio_clave'] ?? 1) === 1,
                'aiProvider' => $settings['proveedor_ia'] ?? 'auto',
                'openaiModel' => $settings['modelo_openai'] ?? 'gpt-4.1-mini',
                'geminiModel' => config('contentai.gemini_model') ?: ($settings['modelo_gemini'] ?? 'gemini-2.5-flash'),
                'temperature' => (float)($settings['temperatura'] ?? 0.70),
                'hasOpenaiKey' => $envOpenAi || $dbOpenAi,
                'openaiKeySource' => $envOpenAi ? '.env' : ($dbOpenAi ? 'servidor' : 'ninguna'),
                'openaiKeyMask' => $envOpenAi ? 'Configurada en .env' : self::maskKey((string)($settings['openai_api_key'] ?? '')),
                'hasGeminiKey' => $envGemini || $dbGemini,
                'geminiKeySource' => $envGemini ? '.env' : ($dbGemini ? 'servidor' : 'ninguna'),
                'geminiKeyMask' => $envGemini ? 'Configurada en .env' : self::maskKey((string)($settings['gemini_api_key'] ?? '')),
                'hasPexelsKey' => $envPexels,
                'pexelsKeyMask' => $envPexels ? 'Configurada en .env' : '',
                'hasUnsplashKey' => $envUnsplash,
                'unsplashKeyMask' => $envUnsplash ? 'Configurada en .env' : '',
            ],
        ];
    }

    public function saveConfiguration(array $input): array
    {
        $companyId = CompanyScope::owner();
        $channels = ['Facebook', 'Instagram', 'TikTok', 'WhatsApp', 'Email'];
        $channel = in_array($input['canal_defecto'] ?? '', $channels, true) ? $input['canal_defecto'] : 'Facebook';
        $provider = in_array($input['proveedor_ia'] ?? '', ['auto', 'demo', 'openai', 'gemini'], true) ? $input['proveedor_ia'] : 'auto';
        $temp = (float)($input['temperatura'] ?? 0.7);
        $temp = max(0.1, min(1.0, $temp));

        $payload = [
            'nombre_espacio' => substr(trim((string)($input['nombre_espacio'] ?? 'Mi Espacio PYME')), 0, 180),
            'idioma' => in_array($input['idioma'] ?? '', ['es', 'en', 'pt'], true) ? $input['idioma'] : 'es',
            'zona_horaria' => substr(trim((string)($input['zona_horaria'] ?? 'America/Lima')), 0, 60),
            'canal_defecto' => $channel,
            'formato_defecto' => substr(trim((string)($input['formato_defecto'] ?? 'publicacion')), 0, 80),
            'objetivo_defecto' => substr(trim((string)($input['objetivo_defecto'] ?? 'Aumentar las ventas')), 0, 150),
            'incluir_emojis' => !empty($input['incluir_emojis']) && $input['incluir_emojis'] !== '0' ? 1 : 0,
            'incluir_hashtags' => !empty($input['incluir_hashtags']) && $input['incluir_hashtags'] !== '0' ? 1 : 0,
            'incluir_cta' => !empty($input['incluir_cta']) && $input['incluir_cta'] !== '0' ? 1 : 0,
            'autogenerar_imagen' => !empty($input['autogenerar_imagen']) && $input['autogenerar_imagen'] !== '0' ? 1 : 0,
            'notificaciones_equipo' => !empty($input['notificaciones_equipo']) && $input['notificaciones_equipo'] !== '0' ? 1 : 0,
            'alerta_consumo' => !empty($input['alerta_consumo']) && $input['alerta_consumo'] !== '0' ? 1 : 0,
            'forzar_cambio_clave' => !empty($input['forzar_cambio_clave']) && $input['forzar_cambio_clave'] !== '0' ? 1 : 0,
            'proveedor_ia' => $provider,
            'modelo_openai' => substr(trim((string)($input['modelo_openai'] ?? 'gpt-4.1-mini')), 0, 80) ?: 'gpt-4.1-mini',
            'modelo_gemini' => substr(trim((string)($input['modelo_gemini'] ?? 'gemini-2.5-flash')), 0, 80) ?: 'gemini-2.5-flash',
            'temperatura' => $temp,
        ];

        // Solo sobrescribir claves API si el usuario ingresa una nueva o solicita explícitamente limpiar
        if (!empty($input['clear_openai_key'])) {
            $payload['openai_api_key'] = null;
        } elseif (isset($input['openai_api_key']) && trim((string)$input['openai_api_key']) !== '') {
            $payload['openai_api_key'] = substr(trim((string)$input['openai_api_key']), 0, 250);
        }

        if (!empty($input['clear_gemini_key'])) {
            $payload['gemini_api_key'] = null;
        } elseif (isset($input['gemini_api_key']) && trim((string)$input['gemini_api_key']) !== '') {
            $payload['gemini_api_key'] = substr(trim((string)$input['gemini_api_key']), 0, 250);
        }

        $this->repo->saveSettings($companyId, $payload);
        return $this->getConfiguration();
    }

    public function updateAccount(string $name, string $email): array
    {
        $userId = Authorization::admin();
        if (strlen($name) < 2 || strlen($name) > 120) {
            JsonResponse::fail('El nombre debe tener entre 2 y 120 caracteres.', 422);
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            JsonResponse::fail('Ingresa un correo electrónico válido.', 422);
        }
        try {
            $this->repo->updateUserAccount($userId, $name, strtolower($email));
        } catch (\PDOException $e) {
            if ($e->getCode() === '23000') {
                JsonResponse::fail('Ese correo ya está en uso por otra cuenta.', 409);
            }
            throw $e;
        }
        return $this->getConfiguration();
    }

    public function updatePassword(string $currentPassword, string $newPassword): void
    {
        $userId = Authorization::admin();
        if ($currentPassword === '' || strlen($newPassword) < 6) {
            JsonResponse::fail('La nueva contraseña debe tener al menos 6 caracteres.', 422);
        }
        if (!$this->repo->changePassword($userId, $currentPassword, $newPassword)) {
            JsonResponse::fail('La contraseña actual ingresada no es correcta.', 403);
        }
    }

    private static function maskKey(string $key): string
    {
        if ($key === '') return '';
        if (strlen($key) <= 8) return '••••••••';
        return substr($key, 0, 4) . '••••••••' . substr($key, -4);
    }
}
