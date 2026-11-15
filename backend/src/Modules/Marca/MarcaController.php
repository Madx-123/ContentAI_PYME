<?php
declare(strict_types=1);
namespace App\Modules\Marca;
use App\Core\Http\JsonResponse;
use App\Core\Http\Request;
use App\Shared\CompanyScope;
use App\Modules\Empresa\EmpresaService;

final class MarcaController
{
    public function ver(): void
    {
        $brand = (new MarcaRepository())->get(CompanyScope::require());
        if (!$brand) {
            $company = (new EmpresaService())->get();
            $brand = ['tono'=>$company['tone'] ?? '', 'estilo'=>'', 'valores'=>'',
                'palabras_clave'=>'', 'propuesta_valor'=>$company['differentiator'] ?? '', 'restricciones'=>''];
        }
        JsonResponse::ok(['marca'=>$brand]);
    }
    public function guardar(): void
    {
        $input = [];
        foreach (['tono'=>160,'estilo'=>500,'valores'=>2000,'palabras_clave'=>1000,'propuesta_valor'=>5000,'restricciones'=>5000] as $key=>$length) {
            $input[$key] = Request::text($key, $length);
        }
        if (!$input['tono']) JsonResponse::fail('Define el tono de tu marca.', 422);
        (new MarcaRepository())->save(CompanyScope::owner(), $input);
        JsonResponse::ok(['message'=>'Identidad de marca actualizada.']);
    }
}
