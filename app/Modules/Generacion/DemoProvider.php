<?php
declare(strict_types=1);
namespace App\Modules\Generacion;

/**
 * Motor Simulador Contextual Inteligente (Sin API externa todavía):
 * Construye respuestas comerciales realistas en español inyectando dinámicamente
 * los 6 pilares registrados en la base de datos de la PYME y adaptándose a los 10+ formatos del caso.
 */
final class DemoProvider implements ProviderInterface
{
    public function name(): string { return 'demo'; }
    public function model(): string { return 'motor-contextual-pyme-v2'; }
    public function usage(): array { return ['input' => null, 'output' => null]; }

    public function generate(string $prompt, array $context, array $request): string
    {
        $emp = $context['empresa'] ?? [];
        $brand = $context['marca'] ?? [];
        $item = $context['item'] ?? null;
        $aud = $context['publico'] ?? null;
        $camp = $context['campania'] ?? ($context['campania_sugerida'] ?? null);
        $prefs = $context['preferencias'] ?? ['incluir_emojis' => true, 'incluir_hashtags' => true, 'incluir_cta' => true];

        $name = trim((string)($emp['name'] ?? 'Nuestro Negocio'));
        $sector = trim((string)($emp['sector'] ?? 'Comercio y Servicios'));
        $city = trim((string)($emp['city'] ?? ''));
        $topic = trim((string)($request['topic'] ?? 'Propuesta comercial destacada'));
        $instructions = trim((string)($request['instructions'] ?? ''));
        $objective = trim((string)($request['objective'] ?? 'Aumentar las ventas'));
        $channel = trim((string)($request['channel'] ?? 'Facebook'));
        $format = trim((string)($request['format'] ?? 'publicacion'));
        $variant = abs((int)($request['variant'] ?? 0)) % 3;

        $offerName = trim((string)($item['nombre'] ?? ($emp['offer'] ?? 'nuestras soluciones especializadas')));
        $itemDesc = trim((string)($item['descripcion'] ?? ''));
        $features = trim((string)($item['caracteristicas'] ?? 'estándares superiores de calidad y atención oportuna'));
        $benefit = trim((string)($item['beneficios'] ?? ($brand['propuesta_valor'] ?? ($emp['differentiator'] ?? 'resultados confiables y atención personalizada'))));
        $price = trim((string)($item['precio_referencia'] ?? ''));

        $audienceName = trim((string)($aud['nombre'] ?? ($emp['audience'] ?? 'clientes que valoran calidad y confianza')));
        $audienceNeed = trim((string)($aud['necesidades'] ?? 'optimizar su tiempo e inversión con un aliado confiable'));

        $tone = trim((string)($brand['tono'] ?? ($emp['tone'] ?? 'Profesional y cercano')));
        $values = trim((string)($brand['valores'] ?? 'compromiso, transparencia y excelencia'));
        $valueProp = trim((string)($brand['propuesta_valor'] ?? ($emp['differentiator'] ?? $benefit)));

        $campaignLine = $camp
            ? "En el marco de nuestra campaña «{$camp['nombre']}» ({$camp['objetivo']}), "
            : '';

        $useEmoji = !empty($prefs['incluir_emojis']);
        $useTags = !empty($prefs['incluir_hashtags']);
        $useCta = !empty($prefs['incluir_cta']);

        $eSpark = $useEmoji ? '✨ ' : '';
        $eCheck = $useEmoji ? '✅ ' : '• ';
        $ePin = $useEmoji ? '📍 ' : '';
        $eRocket = $useEmoji ? '🚀 ' : '';

        $priceLine = $price !== '' ? "\n{$eCheck}Inversión / Precio referencial: **{$price}**." : '';
        $cityLine = $city !== '' ? " {$ePin}Atendemos en {$city}." : '';
        $extraNote = $instructions !== '' ? "\n\nNota destacada: {$instructions}" : '';

        $handle = preg_replace('/[^a-zA-Z0-9]/', '', ucwords(strtolower($name))) ?: 'MiNegocio';
        $sectorTag = preg_replace('/[^a-zA-Z0-9]/', '', ucwords(strtolower($sector))) ?: 'PYMES';
        $tags = $useTags ? "\n\n#{$handle} #{$sectorTag} #CalidadGarantizada #NegocioLocal" : '';

        $ctasByChannel = [
            'WhatsApp' => 'Responde este mensaje ahora mismo y un asesor de ' . $name . ' te atenderá al instante.',
            'Instagram' => 'Escríbenos al DM o toca el enlace de nuestra biografía para reservar tu atención hoy.',
            'TikTok' => 'Déjanos un comentario con la palabra INFO y te enviamos todos los detalles directo.',
            'Email' => 'Responde a este correo o agenda una breve llamada comercial con nuestro equipo.',
            'Facebook' => 'Envíanos un mensaje directo o comenta aquí debajo para brindarte asesoría personalizada.' . $cityLine,
        ];
        $ctaLine = $useCta ? "\n\n" . ($ctasByChannel[$channel] ?? $ctasByChannel['Facebook']) : '';

        switch ($format) {
            case 'descripcion_producto':
                $intros = [
                    "**{$offerName}** — Diseñado por **{$name}** para {$audienceName}",
                    "{$eSpark}**{$offerName}**: Calidad comprobada en {$sector}",
                    "Conoce **{$offerName}**, la elección inteligente de **{$name}**",
                ];
                return $intros[$variant] . "\n\n"
                    . ($itemDesc !== '' ? "{$itemDesc}\n\n" : "{$topic}.\n\n")
                    . "**Características principales:**\n"
                    . "{$eCheck}{$features}.\n"
                    . "{$eCheck}Respaldado por nuestros valores de {$values}.\n\n"
                    . "**Beneficios clave para ti:**\n"
                    . "{$eCheck}{$benefit}.\n"
                    . "{$eCheck}Pensado especialmente para resolver: {$audienceNeed}."
                    . $priceLine
                    . $extraNote
                    . $ctaLine;

            case 'descripcion_servicio':
                $intros = [
                    "{$eRocket}**Servicio Especializado: {$offerName}** | **{$name}**",
                    "**{$offerName}** — Solución integral para {$audienceName}",
                    "Optimiza tus resultados con **{$offerName}** de **{$name}**",
                ];
                return $intros[$variant] . "\n\n"
                    . "{$campaignLine}{$topic}.\n"
                    . ($itemDesc !== '' ? "{$itemDesc}\n\n" : "\n")
                    . "**¿Qué incluye nuestro servicio?**\n"
                    . "{$eCheck}Alcance técnico y operativo: {$features}.\n"
                    . "{$eCheck}Atención con sello {$tone} y acompañamiento continuo.\n\n"
                    . "**Ventajas diferenciales:**\n"
                    . "{$eCheck}{$benefit}.\n"
                    . "{$eCheck}{$valueProp}."
                    . $priceLine
                    . $extraNote
                    . $ctaLine;

            case 'anuncio':
                $hooks = [
                    "¿Buscas resultados reales en {$offerName}? {$eRocket}",
                    "Atención {$audienceName}: transforma tu experiencia hoy mismo {$eSpark}",
                    "No dejes pasar esta oportunidad con **{$name}**",
                ];
                return "**[TITULAR DE ANUNCIO]** {$hooks[$variant]}\n\n"
                    . "{$topic}.\n\n"
                    . "En **{$name}** ayudamos a {$audienceName} a superar *{$audienceNeed}* mediante **{$offerName}**:\n"
                    . "{$eCheck}{$benefit}\n"
                    . "{$eCheck}{$features}"
                    . $priceLine
                    . $extraNote . "\n\n"
                    . "**[LLAMADO A LA ACCIÓN]** Haz clic en «Enviar mensaje» y solicita tu propuesta personalizada hoy."
                    . $cityLine;

            case 'correo':
            case 'email':
                $subjects = [
                    "Asunto: {$topic} — Propuesta exclusiva de {$name}",
                    "Asunto: Impulsa tus resultados con {$offerName} | {$name}",
                    "Asunto: Una solución pensada para {$audienceName} ({$name})",
                ];
                return $subjects[$variant] . "\n"
                    . "Preheader: Descubre cómo {$benefit} con el respaldo de {$name}.\n\n"
                    . "Hola,\n\n"
                    . "Sabemos que para **{$audienceName}** es prioritario *{$audienceNeed}*. {$campaignLine}queremos compartirte nuestra propuesta central: **{$topic}**.\n\n"
                    . "Con **{$offerName}** obtienes:\n"
                    . "{$eCheck}{$benefit}.\n"
                    . "{$eCheck}{$features}."
                    . $priceLine
                    . $extraNote . "\n\n"
                    . "¿Te gustaría que conversemos 10 minutos esta semana para adaptarlo a tus requerimientos?\n\n"
                    . "Quedamos atentos a tu respuesta.\n\n"
                    . "Atentamente,\n"
                    . "**Equipo Comercial de {$name}**\n"
                    . "{$sector}" . ($city !== '' ? " · {$city}" : '');

            case 'articulo':
                return "# {$topic}: Guía práctica para {$audienceName}\n\n"
                    . "En el sector de **{$sector}**, tomar decisiones informadas marca la diferencia entre estancarse o crecer con solidez. En **{$name}** acompañamos a {$audienceName} y conocemos de cerca la importancia de *{$audienceNeed}*.\n\n"
                    . "## 1. El desafío actual\n"
                    . "Cada vez más clientes buscan soluciones que combinen respaldo real y eficiencia. Ahí es donde una propuesta clara como **{$offerName}** cobra protagonismo.\n\n"
                    . "## 2. Qué evaluar antes de elegir\n"
                    . "{$eCheck}Verifica las características clave: {$features}.\n"
                    . "{$eCheck}Prioriza beneficios medibles: {$benefit}.\n"
                    . "{$eCheck}Asegúrate de trabajar con un equipo guiado por {$values}.\n\n"
                    . "## 3. Nuestra recomendación desde {$name}\n"
                    . "{$valueProp}." . ($instructions !== '' ? " {$instructions}" : '')
                    . $ctaLine;

            case 'promocion':
                $promoHeads = [
                    "{$eSpark}**PROMOCIÓN DESTACADA EN {$name}**",
                    "{$eRocket}**CONDICIÓN ESPECIAL POR TIEMPO LIMITADO · {$name}**",
                    "**OPORTUNIDAD COMERCIAL: {$offerName}**",
                ];
                return $promoHeads[$variant] . "\n\n"
                    . "**{$topic}**\n\n"
                    . "{$campaignLine}ponemos a disposición de {$audienceName} nuestro **{$offerName}** con beneficios exclusivos:\n"
                    . "{$eCheck}{$benefit}\n"
                    . "{$eCheck}{$features}"
                    . $priceLine
                    . $extraNote
                    . $ctaLine
                    . $tags;

            case 'web':
                return "### [SECCIÓN HERO WEB · {$name}]\n"
                    . "# {$offerName} con el respaldo experto de {$name}\n"
                    . "{$topic}. Ayudamos a {$audienceName} mediante {$valueProp}.\n\n"
                    . "### [POR QUÉ ELEGIRNOS]\n"
                    . "{$eCheck}**Especialización en {$sector}:** {$features}.\n"
                    . "{$eCheck}**Beneficio directo:** {$benefit}.\n"
                    . "{$eCheck}**Nuestros valores:** {$values}."
                    . $priceLine
                    . $extraNote . "\n\n"
                    . "### [BLOQUE DE CONTACTO]\n"
                    . ($city !== '' ? "Visítanos o escríbenos en {$city}. " : '') . "Solicita atención personalizada hoy mismo.";

            case 'landing':
                $themes = ['modern', 'editorial', 'corporate'];
                $landingData = [
                    'theme' => $themes[$variant],
                    'eyebrow' => $name . ' · ' . $sector,
                    'headline' => mb_substr($topic, 0, 88),
                    'subheadline' => "Descubre cómo {$offerName} de {$name} ayuda a {$audienceName} a lograr {$benefit}.",
                    'cta' => 'Solicitar información ahora →',
                    'ctaNote' => $city !== '' ? "Atención personalizada en {$city} y canales digitales." : 'Respuesta rápida y asesoría sin compromiso.',
                    'problemTitle' => 'De una necesidad concreta a resultados reales',
                    'problem' => "Si buscas resolver {$audienceNeed}, necesitas una alternativa confiable en {$sector}. Nuestra propuesta integra {$features}" . ($instructions !== '' ? ". {$instructions}" : '.'),
                    'benefits' => [
                        ['title' => 'Beneficio principal', 'description' => ucfirst($benefit) . '.'],
                        ['title' => 'Propuesta diferencial', 'description' => ucfirst($valueProp) . '.'],
                        ['title' => 'Respaldo y cercanía', 'description' => 'Atención guiada por ' . $values . ($price !== '' ? " (Referencia: {$price})." : '.')],
                    ],
                    'steps' => [
                        ['step' => '1', 'title' => 'Cuéntanos qué necesitas', 'description' => "Escríbenos sobre {$offerName} y tus objetivos."],
                        ['step' => '2', 'title' => 'Recibe tu propuesta', 'description' => "Nuestro equipo de {$name} adapta la solución para ti."],
                        ['step' => '3', 'title' => 'Empieza con respaldo', 'description' => 'Acompañamiento cercano para asegurar tu satisfacción.'],
                    ],
                    'testimonials' => [
                        ['quote' => "La atención de {$name} y la calidad de {$offerName} nos ayudaron a ahorrar tiempo y mejorar resultados.", 'author' => 'Cliente verificado', 'role' => $audienceName],
                    ],
                    'faq' => [
                        ['question' => "¿Qué incluye {$offerName}?", 'answer' => "Incluye {$features}, con atención {$tone} de {$name}."],
                        ['question' => '¿Cómo puedo solicitarlo?', 'answer' => 'Puedes escribirnos por nuestros canales activos' . ($city !== '' ? " o visitarnos en {$city}." : '.')],
                    ],
                    'closingTitle' => "Da el siguiente paso con {$name}",
                    'closingText' => "Escríbenos hoy para conocer condiciones y recibir asesoría personalizada" . ($price !== '' ? " · Referencia: {$price}" : '') . '.',
                    'imageKeywords' => trim("{$sector} {$offerName}"),
                ];
                return json_encode($landingData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

            case 'short':
                $styles = ['dark', 'editorial', 'Cobalt'];
                $hooks = [
                    "¿Buscas {$offerName} en {$name}?",
                    "Atención {$audienceName}: mira esto",
                    "La mejor forma de lograr {$benefit}",
                ];
                $shortData = [
                    'hook' => mb_substr($hooks[$variant], 0, 95),
                    'benefit' => mb_substr("Con {$offerName}: {$benefit}", 0, 115),
                    'cta' => mb_substr("Escríbenos hoy y conoce más" . ($city !== '' ? " en {$city}" : ''), 0, 95),
                    'style' => $styles[$variant],
                    'imageKeywords' => trim("{$sector} {$offerName}"),
                ];
                return json_encode($shortData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

            case 'cta':
                return "**Opciones de Llamados a la Acción (CTAs) para {$name}:**\n\n"
                    . "1. **Botón directo (Conversión):** Solicitar {$offerName} ahora →\n"
                    . "2. **Redes sociales ({$channel}):** Escríbenos «QUIERO INFO» por mensaje directo y recibe asesoría personalizada hoy.\n"
                    . "3. **Enfoque en beneficio:** Empieza hoy a disfrutar de {$benefit} con {$name}.\n"
                    . "4. **Cierre de urgencia comercial:** Reserva tu atención prioritaria para «{$topic}» antes de agotar cupos.";

            case 'titulo':
                return "{$topic} | {$offerName} en {$name}";

            case 'ideas':
                return "Ideas estratégicas para **{$objective}** en **{$name}**:\n"
                    . "1. Demostración práctica de **{$offerName}** destacando {$features}.\n"
                    . "2. Caso real o testimonio orientado a **{$audienceName}** sobre cómo resolver {$audienceNeed}.\n"
                    . "3. Publicación comparativa resaltando nuestra propuesta de valor: {$valueProp}.";

            default:
                // Publicación para redes sociales (Facebook, Instagram, TikTok, WhatsApp)
                $openings = [
                    "{$eSpark}**{$topic}**\n\n" . ($campaign = ($camp ? "{$campaignLine}en" : 'En')) . " **{$name}** presentamos **{$offerName}**, creado especialmente para {$audienceName}.",
                    "¿Sabías cómo optimizar *{$audienceNeed}*? {$eRocket}\n\n**{$topic}**\n\nEn **{$name}** combinamos {$features} en **{$offerName}** para brindarte **{$benefit}**.",
                    "Calidad y cercanía en cada detalle con **{$name}**. {$eSpark}\n\n**{$topic}**\n\nDescubre **{$offerName}**: {$valueProp}.",
                ];
                return $openings[$variant]
                    . "\n\n{$eCheck}Destacado: {$benefit}."
                    . $priceLine
                    . $extraNote
                    . $ctaLine
                    . $tags;
        }
    }
}
