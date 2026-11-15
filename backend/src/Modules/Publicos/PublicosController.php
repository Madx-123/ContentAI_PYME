<?php
declare(strict_types=1);
namespace App\Modules\Publicos;
use App\Core\Http\JsonResponse;
use App\Core\Http\Request;
final class PublicosController
{
    public function listar(): void { JsonResponse::ok(['items' => (new PublicosService())->list()]); }
    public function guardar(): void { JsonResponse::ok(['id' => (new PublicosService())->save($_POST), 'message' => 'Público objetivo guardado.']); }
    public function archivar(): void { (new PublicosService())->archive(Request::number('id') ?? 0); JsonResponse::ok(['message' => 'Segmento archivado.']); }
}
