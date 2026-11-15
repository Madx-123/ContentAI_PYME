<?php
declare(strict_types=1);
namespace App\Modules\Catalogo;
use App\Core\Http\JsonResponse;
use App\Core\Http\Request;
final class CatalogoController
{
    public function listar(): void { JsonResponse::ok(['items' => (new CatalogoService())->list()]); }
    public function guardar(): void { JsonResponse::ok(['id' => (new CatalogoService())->save($_POST), 'message' => 'Catálogo actualizado.']); }
    public function archivar(): void { (new CatalogoService())->archive(Request::number('id') ?? 0); JsonResponse::ok(['message'=>'Elemento archivado.']); }
}
