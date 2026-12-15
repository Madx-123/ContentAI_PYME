<?php
declare(strict_types=1);
namespace App\Modules\Publicos;
use App\Shared\TenantCrudService;
use App\Shared\TenantRepository;
final class PublicosService extends TenantCrudService
{
    protected function repository(): TenantRepository { return new PublicosRepository(); }
    protected function validFields(array $input): array
    {
        return [
            'nombre'=>$this->required($input,'nombre',180),
            'descripcion'=>$this->required($input,'descripcion',5000),
            'necesidades'=>$this->optional($input,'necesidades'),
            'canales'=>$this->optional($input,'canales',250)
        ];
    }
}
