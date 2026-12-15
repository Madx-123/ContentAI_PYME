<?php
declare(strict_types=1);
namespace App\Modules\Empresa;
use App\Core\Http\JsonResponse;
use Illuminate\Http\JsonResponse as Response;
use App\Core\Http\Request;
use App\Core\Security\Upload;
use App\Shared\CompanyScope;

final class EmpresaController
{
    public function obtenerEmpresa(): Response { return JsonResponse::ok(['company' => (new EmpresaService())->get()]); }
    public function guardarEmpresa(): Response
    {
        $fields = ['nombre'=>180, 'sector'=>120, 'ciudad'=>180, 'productos'=>5000, 'clientes'=>5000, 'diferencia'=>5000, 'tono'=>120, 'canales'=>250];
        $input = [];
        foreach ($fields as $field => $max) $input[$field] = Request::text($field, $max);
        (new EmpresaService())->save($input);
        return JsonResponse::ok(['message' => 'Empresa guardada correctamente.']);
    }
    public function logo(): Response
    {
        CompanyScope::owner();
        $path = Upload::image('logo');
        (new EmpresaService())->logo($path);
        return JsonResponse::ok(['url' => $path]);
    }
}
