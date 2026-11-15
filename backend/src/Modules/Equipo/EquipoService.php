<?php
declare(strict_types=1);
namespace App\Modules\Equipo;
use App\Shared\CompanyScope;
use App\Core\Http\JsonResponse;

final class EquipoService
{
    private EquipoRepository $repo;
    public function __construct() { $this->repo = new EquipoRepository(); }
    public function list(): array { return $this->repo->all(CompanyScope::owner()); }
    public function create(string $name, string $email): string
    {
        $company = CompanyScope::owner();
        if (strlen($name) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL)) JsonResponse::fail('Verifica el nombre y correo del empleado.', 422);
        if ($this->repo->count($company) >= 3) JsonResponse::fail('Límite alcanzado: solo puedes tener 3 empleados.', 403);
        $secret = substr(strtr(base64_encode(random_bytes(12)), '+/', '-_'), 0, 16);
        try { $this->repo->create($company, $name, $email, $secret); }
        catch (\PDOException $e) { if ($e->getCode() === '23000') JsonResponse::fail('Este correo ya está registrado.', 409); throw $e; }
        return $secret;
    }
    public function revoke(int $id): void
    {
        if (!$this->repo->revoke(CompanyScope::owner(), $id)) JsonResponse::fail('No se encontró el empleado o no tienes permisos.', 404);
    }
}
