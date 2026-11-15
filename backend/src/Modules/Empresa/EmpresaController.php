<?php
declare(strict_types=1);
namespace App\Modules\Empresa;
use App\Core\Http\JsonResponse;
use App\Core\Http\Request;
use App\Core\Security\Upload;
use App\Shared\CompanyScope;

final class EmpresaController
{
    public function obtenerEmpresa(): void { JsonResponse::ok(['company' => (new EmpresaService())->get()]); }
    public function guardarEmpresa(): void
    {
        $fields = ['nombre'=>180, 'sector'=>120, 'ciudad'=>180, 'productos'=>5000, 'clientes'=>5000, 'diferencia'=>5000, 'tono'=>120, 'canales'=>250];
        $input = [];
        foreach ($fields as $field => $max) $input[$field] = Request::text($field, $max);
        (new EmpresaService())->save($input);
        JsonResponse::ok(['message' => 'Empresa guardada correctamente.']);
    }
    public function logo(): void
    {
        CompanyScope::owner();
        $path = Upload::image('logo');
        (new EmpresaService())->logo($path);
        JsonResponse::ok(['url' => $path]);
    }
}
