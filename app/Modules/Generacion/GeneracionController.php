<?php
declare(strict_types=1);
namespace App\Modules\Generacion;
use App\Core\Http\JsonResponse;
use Illuminate\Http\JsonResponse as Response;
use App\Core\Security\Authorization;

final class GeneracionController
{
    public function generar(): Response
    {
        return JsonResponse::ok((new GeneracionService())->generate(request()->post()));
    }

    public function configuracion(): Response
    {
        Authorization::userId();
        return JsonResponse::ok((new GeneracionService())->status());
    }
}
