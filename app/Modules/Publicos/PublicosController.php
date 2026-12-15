<?php
declare(strict_types=1);
namespace App\Modules\Publicos;
use App\Core\Http\JsonResponse;
use Illuminate\Http\JsonResponse as Response;
use App\Core\Http\Request;
final class PublicosController
{
    public function listar(): Response { return JsonResponse::ok(['items' => (new PublicosService())->list()]); }
    public function guardar(): Response { return JsonResponse::ok(['id' => (new PublicosService())->save(request()->post()), 'message' => 'Público objetivo guardado.']); }
    public function archivar(): Response { (new PublicosService())->archive(Request::number('id') ?? 0); return JsonResponse::ok(['message' => 'Segmento archivado.']); }
}
