<?php
declare(strict_types=1);
namespace App\Modules\Campanias;
use App\Shared\TenantRepository;
final class CampaniasRepository extends TenantRepository
{
    protected string $table = 'campanias';
    protected array $columns = ['nombre', 'objetivo', 'descripcion', 'canal', 'fecha_inicio', 'fecha_fin', 'estado'];
}
