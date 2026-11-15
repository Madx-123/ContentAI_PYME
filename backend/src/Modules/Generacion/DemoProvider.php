<?php
declare(strict_types=1);
namespace App\Modules\Generacion;

/** Alternativa explícita y determinista para pruebas sin clave API; NO se presenta como IA real. */
final class DemoProvider implements ProviderInterface
{
    public function name(): string { return 'demo'; }
    public function model(): string { return 'plantillas-locales'; }
    public function generate(string $prompt, array $context, array $request): string
    {
        $name = $context['empresa']['name'] ?? 'nuestro negocio';
        $topic = $request['topic'];
        $objective = $request['objective'];
        $format = $request['format'];
        $offer = $context['item']['nombre'] ?? ($context['empresa']['offer'] ?? 'nuestros servicios');
        $benefit = $context['item']['beneficios'] ?? ($context['empresa']['differentiator'] ?? 'atención personalizada');
        $audience = $context['publico']['nombre'] ?? ($context['empresa']['audience'] ?? 'nuestros clientes');
        $tone = $context['marca']['tono'] ?? ($context['empresa']['tone'] ?? 'profesional');
        $options = [
            "{$topic}\n\nEn {$name} te presentamos {$offer}. Trabajamos para ofrecer {$benefit} a {$audience}.\n\nContáctanos y descubre cómo podemos ayudarte.",
            "¿Buscas {$offer}?\n\n{$name} tiene una propuesta para ti: {$benefit}. Pensamos en {$audience} y comunicamos con un estilo {$tone}.\n\n¡Solicita más información!",
            "Una buena elección comienza por conocer lo que necesitas.\n\n{$topic}. En {$name} nos enfocamos en {$offer}, con {$benefit}.\n\nEscríbenos para recibir asesoría."
        ];
        $variant = (int)($request['variant'] ?? 0);
        $body = $options[abs($variant) % count($options)];
        if (in_array($format,['correo','email'],true)) $body = "Asunto: {$topic}\n\nHola,\n\n" . $body . "\n\nAtentamente,\n{$name}";
        if ($format === 'titulo') $body = "{$topic} | {$name}";
        if ($format === 'cta') $body = "Descubre {$offer} con {$name}. ¡Contáctanos hoy!";
        if ($format === 'ideas') $body = "Ideas para {$objective}:\n1. Presentar {$offer} y sus beneficios.\n2. Compartir una experiencia de {$audience}.\n3. Crear una invitación a conocer {$name}.";
        return $body;
    }
}
