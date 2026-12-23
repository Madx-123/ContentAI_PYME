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

    public function buscarMedia(): Response
    {
        $input = request()->post();
        $query = (string)($input['query'] ?? '');
        $count = (int)($input['count'] ?? 6);
        return JsonResponse::ok((new MediaService())->searchPhotos($query, $count));
    }

    public function generarImagen(): Response
    {
        $input = request()->post();
        $prompt = (string)($input['prompt'] ?? '');
        $size = (string)($input['size'] ?? '1024x1024');
        return JsonResponse::ok((new MediaService())->generateImage($prompt, $size));
    }
}
