<?php
declare(strict_types=1);
namespace App\Shared;
use App\Core\Http\JsonResponse;

abstract class TenantCrudService
{
    abstract protected function repository(): TenantRepository;
    abstract protected function validFields(array $input): array;

    public function list(): array { return $this->repository()->all(CompanyScope::require()); }
    public function save(array $input): int
    {
        $companyId = CompanyScope::owner();
        $id = isset($input['id']) && $input['id'] !== '' ? filter_var($input['id'], FILTER_VALIDATE_INT) : null;
        if ($id === false || ($id !== null && $id < 1)) JsonResponse::fail('Identificador no válido.', 422);
        return $this->repository()->save($companyId, $this->validFields($input), $id);
    }
    public function archive(int $id): void
    {
        if ($id < 1 || !$this->repository()->archive(CompanyScope::owner(), $id)) JsonResponse::fail('Registro no encontrado.', 404);
    }

    protected function required(array $data, string $key, int $length = 250): string
    {
        $value = trim((string)($data[$key] ?? ''));
        if (!$value || strlen($value) > $length) JsonResponse::fail('Completa correctamente el campo ' . $key . '.', 422);
        return $value;
    }
    protected function optional(array $data, string $key, int $length = 5000): string
    {
        $value = trim((string)($data[$key] ?? ''));
        if (strlen($value) > $length) JsonResponse::fail('El campo ' . $key . ' es demasiado largo.', 422);
        return $value;
    }
}
