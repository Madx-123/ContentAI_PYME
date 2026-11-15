<?php
declare(strict_types=1);
namespace App\Modules\Catalogo;
use App\Shared\TenantCrudService;
use App\Shared\TenantRepository;
use App\Core\Http\JsonResponse;
final class CatalogoService extends TenantCrudService
{
    protected function repository(): TenantRepository { return new CatalogoRepository(); }
    protected function validFields(array $input): array
    {
        $type = $this->required($input, 'tipo', 10);
        if (!in_array($type, ['producto','servicio'], true)) JsonResponse::fail('Selecciona producto o servicio.', 422);
        return [
            'tipo' => $type, 'nombre' => $this->required($input, 'nombre', 180),
            'descripcion' => $this->optional($input, 'descripcion'),
            'caracteristicas' => $this->optional($input, 'caracteristicas'),
            'beneficios' => $this->optional($input, 'beneficios'),
            'precio_referencia' => $this->optional($input, 'precio_referencia', 100)
        ];
    }
}
