<?php
declare(strict_types=1);
namespace App\Modules\Catalogo;
use App\Core\Http\JsonResponse;
use Illuminate\Http\JsonResponse as Response;
use App\Core\Http\Request;
final class CatalogoController
{
    public function listar(): Response { return JsonResponse::ok(['items' => (new CatalogoService())->list()]); }
    public function guardar(): Response { return JsonResponse::ok(['id' => (new CatalogoService())->save(request()->post()), 'message' => 'Catálogo actualizado.']); }
    public function archivar(): Response { (new CatalogoService())->archive(Request::number('id') ?? 0); return JsonResponse::ok(['message'=>'Elemento archivado.']); }
}
