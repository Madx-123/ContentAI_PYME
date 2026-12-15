<?php
declare(strict_types=1);
namespace App\Modules\Publicos;
use App\Shared\TenantRepository;
final class PublicosRepository extends TenantRepository
{
    protected string $table = 'publicos_objetivo';
    protected array $columns = ['nombre', 'descripcion', 'necesidades', 'canales'];
}
