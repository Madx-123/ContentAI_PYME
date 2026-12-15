<?php
declare(strict_types=1);
namespace App\Modules\Campanias;
use App\Core\Http\JsonResponse;
use Illuminate\Http\JsonResponse as Response;
use App\Core\Http\Request;
final class CampaniasController
{
    public function listar(): Response { return JsonResponse::ok(['items' => (new CampaniasService())->list()]); }
    public function guardar(): Response { return JsonResponse::ok(['id' => (new CampaniasService())->save(request()->post()), 'message' => 'Campaña guardada.']); }
    public function archivar(): Response { (new CampaniasService())->archive(Request::number('id') ?? 0); return JsonResponse::ok(['message'=>'Campaña archivada.']); }
}
