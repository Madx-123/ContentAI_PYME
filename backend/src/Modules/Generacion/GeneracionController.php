<?php
declare(strict_types=1);
namespace App\Modules\Generacion;
use App\Core\Http\JsonResponse;
use App\Core\Security\Authorization;

final class GeneracionController
{
    public function generar(): void
    {
        JsonResponse::ok((new GeneracionService())->generate($_POST));
    }

    public function configuracion(): void
    {
        Authorization::userId();
        JsonResponse::ok((new GeneracionService())->status());
    }
}
