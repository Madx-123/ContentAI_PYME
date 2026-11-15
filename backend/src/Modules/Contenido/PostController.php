<?php
declare(strict_types=1);
namespace App\Modules\Contenido;
use App\Core\Http\JsonResponse;
use App\Core\Http\Request;
use App\Core\Security\Upload;
use App\Shared\CompanyScope;

final class PostController
{
    public function obtenerPosts(): void { JsonResponse::ok(['posts' => (new PostService())->all()]); }
    public function guardarPost(): void { JsonResponse::ok(['postId'=>(new PostService())->create($_POST), 'message'=>'Contenido guardado correctamente.'], 201); }
    public function editar(): void
    {
        $version = (new PostService())->edit(Request::number('id') ?? 0, Request::text('text',50000));
        JsonResponse::ok(['version'=>$version,'message'=>'Contenido actualizado sin sobrescribir las versiones anteriores.']);
    }
    public function estado(): void
    {
        (new PostService())->changeState(Request::number('id') ?? 0, Request::text('status',30));
        JsonResponse::ok(['message'=>'Estado actualizado.']);
    }
    public function subirImagen(): void
    {
        CompanyScope::require();
        $path = Upload::image('image');
        JsonResponse::ok(['url' => $path]);
    }
    public function versiones(): void { JsonResponse::ok(['versions' => (new PostService())->versions(Request::queryId())]); }
}
