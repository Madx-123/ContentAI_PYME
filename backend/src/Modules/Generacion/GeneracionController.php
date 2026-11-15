<?php
declare(strict_types=1);
namespace App\Modules\Generacion;
use App\Core\Http\JsonResponse;
final class GeneracionController
{
    public function generar(): void { JsonResponse::ok((new GeneracionService())->generate($_POST)); }
    public function configuracion(): void { \App\Core\Security\Authorization::userId(); JsonResponse::ok(['provider' => getenv('OPENAI_API_KEY') ? 'openai' : 'demo']); }
}
