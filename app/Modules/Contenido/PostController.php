<?php
declare(strict_types=1);
namespace App\Modules\Contenido;
use App\Core\Http\JsonResponse;
use Illuminate\Http\JsonResponse as Response;
use App\Core\Http\Request;
use App\Core\Security\Upload;
use App\Shared\CompanyScope;

final class PostController
{
    public function obtenerPosts(): Response { return JsonResponse::ok(['posts' => (new PostService())->all()]); }
    public function guardarPost(): Response
    {
        $postId = (new PostService())->create(request()->post());
        return JsonResponse::ok(['postId' => $postId, 'version' => 1, 'message' => 'Contenido y versión inicial guardados correctamente.'], 201);
    }
    public function editar(): Response
    {
        $image = request()->has('image') ? Request::text('image', 1000000) : null;
        $imagePrompt = request()->has('imagePrompt') ? Request::text('imagePrompt', 5000) : null;
        $version = (new PostService())->edit(
            Request::number('id') ?? 0,
            Request::text('text', 50000),
            $image,
            $imagePrompt
        );
        return JsonResponse::ok(['version' => $version, 'message' => "Versión v{$version} almacenada sin sobrescribir el historial."]);
    }
    public function estado(): Response
    {
        (new PostService())->changeState(Request::number('id') ?? 0, Request::text('status',30));
        return JsonResponse::ok(['message'=>'Estado actualizado.']);
    }
    public function subirImagen(): Response
    {
        CompanyScope::require();
        $path = Upload::image('image');
        return JsonResponse::ok(['url' => $path]);
    }
    public function versiones(): Response { return JsonResponse::ok(['versions' => (new PostService())->versions(Request::queryId())]); }
}
