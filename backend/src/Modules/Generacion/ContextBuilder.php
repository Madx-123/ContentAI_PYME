<?php
declare(strict_types=1);
namespace App\Modules\Generacion;
use App\Modules\Empresa\EmpresaService;
use App\Modules\Marca\MarcaRepository;
use App\Modules\Catalogo\CatalogoRepository;
use App\Modules\Publicos\PublicosRepository;
use App\Modules\Campanias\CampaniasRepository;
use App\Core\Http\JsonResponse;

/** Obtiene contexto exclusivamente desde el id_empresa de sesión, nunca desde un ID enviado por cliente. */
final class ContextBuilder
{
    public function build(int $companyId, array $input): array
    {
        $company = (new EmpresaService())->get();
        $brand = (new MarcaRepository())->get($companyId);
        $references = [
            'catalogId'=>[CatalogoRepository::class,'item'],
            'audienceId'=>[PublicosRepository::class,'publico'],
            'campaignId'=>[CampaniasRepository::class,'campania']
        ];
        $context = ['empresa'=>$company,'marca'=>$brand];
        foreach ($references as $key=>[$repository,$field]) {
            $id = $input[$key] ?? '';
            if ($id === '' || $id === null) continue;
            if (!ctype_digit((string)$id) || (int)$id <= 0) JsonResponse::fail('Selección inválida: ' . $key, 422);
            $row = (new $repository())->byId($companyId, (int)$id);
            if (!$row) JsonResponse::fail('La selección de ' . $key . ' no pertenece a tu empresa.',403);
            $context[$field] = $row;
        }
        return $context;
    }
}
