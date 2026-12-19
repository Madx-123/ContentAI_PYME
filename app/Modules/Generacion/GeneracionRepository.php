<?php
declare(strict_types=1);
namespace App\Modules\Generacion;
use App\Infrastructure\Database;

final class GeneracionRepository
{
    /**
     * Registra cada solicitud a la IA. $meta admite: estado ('completada'|'error'),
     * tokens_entrada, tokens_salida, duracion_ms y error_mensaje.
     */
    public function save(int $companyId, int $userId, array $request, array $context, string $prompt, ProviderInterface $provider, string $result, array $meta = []): int
    {
        $q = Database::connection()->prepare('INSERT INTO generaciones (id_empresa,id_usuario,id_catalogo,id_publico,id_campania,formato,canal,objetivo,tema,proveedor,modelo,contexto_json,prompt,respuesta,estado,tokens_entrada,tokens_salida,duracion_ms,error_mensaje)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
        $q->execute([$companyId,$userId,$request['catalogId'] ?: null,$request['audienceId'] ?: null,$request['campaignId'] ?: null,
            $request['format'],$request['channel'],$request['objective'],$request['topic'],$provider->name(),$provider->model(),
            json_encode($context,JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),$prompt,$result,
            $meta['estado'] ?? 'completada', $meta['tokens_entrada'] ?? null, $meta['tokens_salida'] ?? null,
            $meta['duracion_ms'] ?? null, isset($meta['error_mensaje']) ? mb_substr((string) $meta['error_mensaje'], 0, 500) : null]);
        return (int)Database::connection()->lastInsertId();
    }
}
