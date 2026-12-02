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
    public function guardarPost(): void
    {
        $postId = (new PostService())->create($_POST);
        JsonResponse::ok(['postId' => $postId, 'version' => 1, 'message' => 'Contenido y versión inicial guardados correctamente.'], 201);
    }
    public function editar(): void
    {
        $image = isset($_POST['image']) ? Request::text('image', 1000000) : null;
        $imagePrompt = isset($_POST['imagePrompt']) ? Request::text('imagePrompt', 5000) : null;
        $version = (new PostService())->edit(
            Request::number('id') ?? 0,
            Request::text('text', 50000),
            $image,
            $imagePrompt
        );
        JsonResponse::ok(['version' => $version, 'message' => "Versión v{$version} almacenada sin sobrescribir el historial."]);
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
