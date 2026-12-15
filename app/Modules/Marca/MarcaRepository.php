<?php
declare(strict_types=1);
namespace App\Modules\Marca;
use App\Infrastructure\Database;

final class MarcaRepository
{
    public function get(int $companyId): ?array
    {
        $q = Database::connection()->prepare('SELECT * FROM identidades_marca WHERE id_empresa = ? LIMIT 1');
        $q->execute([$companyId]);
        return $q->fetch() ?: null;
    }

    public function save(int $companyId, array $input): void
    {
        $sql = 'INSERT INTO identidades_marca (id_empresa, tono, estilo, valores, palabras_clave, propuesta_valor, restricciones)
            VALUES (:id, :tono, :estilo, :valores, :palabras, :valor, :restricciones)
            ON DUPLICATE KEY UPDATE tono=VALUES(tono), estilo=VALUES(estilo), valores=VALUES(valores), palabras_clave=VALUES(palabras_clave), propuesta_valor=VALUES(propuesta_valor), restricciones=VALUES(restricciones)';
        Database::connection()->prepare($sql)->execute([
            'id'=>$companyId,'tono'=>$input['tono'],'estilo'=>$input['estilo'],'valores'=>$input['valores'],
            'palabras'=>$input['palabras_clave'],'valor'=>$input['propuesta_valor'],'restricciones'=>$input['restricciones']
        ]);
    }
}
