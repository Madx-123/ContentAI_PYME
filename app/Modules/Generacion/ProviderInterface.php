<?php
declare(strict_types=1);
namespace App\Modules\Generacion;
interface ProviderInterface
{
    public function generate(string $prompt, array $context, array $request): string;
    public function name(): string;
    public function model(): string;

    /** Tokens consumidos en la última generación: ['input' => ?int, 'output' => ?int]. */
    public function usage(): array;
}
