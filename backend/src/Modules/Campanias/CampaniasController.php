<?php
declare(strict_types=1);
namespace App\Modules\Campanias;
use App\Core\Http\JsonResponse;
use App\Core\Http\Request;
final class CampaniasController
{
    public function listar(): void { JsonResponse::ok(['items' => (new CampaniasService())->list()]); }
    public function guardar(): void { JsonResponse::ok(['id' => (new CampaniasService())->save($_POST), 'message' => 'Campaña guardada.']); }
    public function archivar(): void { (new CampaniasService())->archive(Request::number('id') ?? 0); JsonResponse::ok(['message'=>'Campaña archivada.']); }
}
