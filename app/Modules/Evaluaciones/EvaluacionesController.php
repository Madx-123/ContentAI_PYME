<?php
declare(strict_types=1);
namespace App\Modules\Evaluaciones;
use App\Core\Http\JsonResponse;
use Illuminate\Http\JsonResponse as Response;
use App\Core\Http\Request;
use App\Core\Security\Authorization;
use App\Shared\CompanyScope;
use App\Modules\Contenido\PostRepository;
use App\Infrastructure\Database;

final class EvaluacionesController
{
    public function listar(): Response
    {
        $company = CompanyScope::require();
        $repo = new EvaluacionesRepository();
        return JsonResponse::ok(['items'=>$repo->all($company),'totals'=>$repo->metrics($company),'campaigns'=>$repo->byCampaign($company)]);
    }
    public function guardar(): Response
    {
        $company = CompanyScope::require();
        $id = Request::number('postId') ?? 0;
        $post = (new PostRepository())->find($company,$id);
        if (!$post) JsonResponse::fail('El contenido no pertenece a tu empresa.',403);
        $q = Database::connection()->prepare('SELECT MAX(numero) FROM versiones_post WHERE id_post = ?');
        $q->execute([$id]);
        $latest = (int)$q->fetchColumn();
        if (!$latest) JsonResponse::fail('El contenido no tiene versiones registradas.',422);
        $values = [];
        foreach (['impresiones','interacciones','clics','conversiones'] as $key) {
            $value = Request::number($key);
            if ($value === null || $value < 0 || $value > 1000000000) JsonResponse::fail('Métrica inválida: ' . $key,422);
            $values[$key] = $value;
        }
        $values['observaciones'] = Request::text('observaciones',5000);
        $recordId = (new EvaluacionesRepository())->create($company,Authorization::userId(),$id,$latest,$values);
        return JsonResponse::ok(['id'=>$recordId,'message'=>'Resultados registrados para la versión ' . $latest . '.']);
    }
}
