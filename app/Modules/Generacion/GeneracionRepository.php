<?php
declare(strict_types=1);
namespace App\Modules\Generacion;
use App\Infrastructure\Database;

final class GeneracionRepository
{
    public function save(int $companyId, int $userId, array $request, array $context, string $prompt, ProviderInterface $provider, string $result): int
    {
        $q = Database::connection()->prepare('INSERT INTO generaciones (id_empresa,id_usuario,id_catalogo,id_publico,id_campania,formato,canal,objetivo,tema,proveedor,modelo,contexto_json,prompt,respuesta)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
        $q->execute([$companyId,$userId,$request['catalogId'] ?: null,$request['audienceId'] ?: null,$request['campaignId'] ?: null,
            $request['format'],$request['channel'],$request['objective'],$request['topic'],$provider->name(),$provider->model(),
            json_encode($context,JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),$prompt,$result]);
        return (int)Database::connection()->lastInsertId();
    }
}
