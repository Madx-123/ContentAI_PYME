<?php
declare(strict_types=1);
namespace App\Modules\Catalogo;
use App\Shared\TenantRepository;
final class CatalogoRepository extends TenantRepository
{
    protected string $table = 'catalogo_items';
    protected array $columns = ['tipo', 'nombre', 'descripcion', 'caracteristicas', 'beneficios', 'precio_referencia'];
}
