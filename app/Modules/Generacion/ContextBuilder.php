<?php
declare(strict_types=1);
namespace App\Modules\Generacion;

use App\Services\ContextBuilderService;

/** Fachada compatible con el módulo de Generación que delega en ContextBuilderService. */
final class ContextBuilder
{
    public function build(int $companyId, array $input): array
    {
        return (new ContextBuilderService())->buildFullContext($companyId, $input);
    }
}
