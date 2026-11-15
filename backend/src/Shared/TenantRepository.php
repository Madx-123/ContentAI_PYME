<?php
declare(strict_types=1);
namespace App\Shared;
use App\Infrastructure\Database;

/** SQL configurable exclusivamente mediante constantes del código, nunca entrada HTTP. */
abstract class TenantRepository
{
    protected string $table;
    protected array $columns;

    public function all(int $companyId): array
    {
        $q = Database::connection()->prepare("SELECT * FROM {$this->table} WHERE id_empresa = ? AND activo = 1 ORDER BY id DESC");
        $q->execute([$companyId]);
        return $q->fetchAll();
    }

    public function byId(int $companyId, int $id): ?array
    {
        $q = Database::connection()->prepare("SELECT * FROM {$this->table} WHERE id_empresa = ? AND id = ? AND activo = 1 LIMIT 1");
        $q->execute([$companyId, $id]);
        return $q->fetch() ?: null;
    }

    public function save(int $companyId, array $data, ?int $id): int
    {
        $names = $this->columns;
        $values = array_map(fn ($name) => $data[$name] ?? null, $names);
        if ($id !== null) {
            if (!$this->byId($companyId, $id)) throw new \App\Core\Http\HttpException('Registro no encontrado en tu empresa.', 404);
            $pairs = implode(', ', array_map(fn ($name) => "{$name} = ?", $names));
            Database::connection()->prepare("UPDATE {$this->table} SET {$pairs} WHERE id_empresa = ? AND id = ? AND activo = 1")
                ->execute([...$values, $companyId, $id]);
            return $id;
        }
        $fields = implode(', ', ['id_empresa', ...$names]);
        $holders = implode(', ', array_fill(0, count($names) + 1, '?'));
        Database::connection()->prepare("INSERT INTO {$this->table} ({$fields}) VALUES ({$holders})")
            ->execute([$companyId, ...$values]);
        return (int)Database::connection()->lastInsertId();
    }

    public function archive(int $companyId, int $id): bool
    {
        $q = Database::connection()->prepare("UPDATE {$this->table} SET activo = 0 WHERE id_empresa = ? AND id = ? AND activo = 1");
        $q->execute([$companyId, $id]);
        return $q->rowCount() === 1;
    }
}
