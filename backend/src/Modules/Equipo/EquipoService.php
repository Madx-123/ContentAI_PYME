<?php
declare(strict_types=1);
namespace App\Modules\Equipo;

use App\Core\Http\JsonResponse;
use App\Shared\CompanyScope;

final class EquipoService
{
    private EquipoRepository $repo;

    public const ALLOWED_ROLES = ['administrador', 'editor', 'colaborador', 'analista'];

    public function __construct()
    {
        $this->repo = new EquipoRepository();
    }

    public function list(): array
    {
        $company = CompanyScope::owner();
        return array_map(static fn($m) => [
            'id_usuario' => (int)$m['id_usuario'],
            'nombre' => $m['nombre'],
            'correo' => $m['correo'],
            'rol' => $m['rol'] ?? 'empleado',
            'rol_equipo' => $m['rol_equipo'] ?: 'editor',
            'estado' => ((int)($m['forzar_cambio_pass'] ?? 0) === 1) ? 'pendiente' : 'activo',
            'avatar_url' => $m['avatar_url'] ?? null,
            'creado_en' => $m['creado_en'] ?? null,
        ], $this->repo->all($company));
    }

    public function summary(): array
    {
        $company = CompanyScope::owner();
        $owner = $this->repo->owner($company);
        $members = $this->list();
        $seatLimit = $this->repo->seatLimit($company);
        $seatsUsed = count($members) + ($owner ? 1 : 0);

        return [
            'propietario' => $owner ? [
                'id_usuario' => (int)$owner['id_usuario'],
                'nombre' => $owner['nombre'],
                'correo' => $owner['correo'],
                'rol' => 'admin',
                'rol_equipo' => 'propietario',
                'estado' => 'activo',
                'avatar_url' => $owner['avatar_url'] ?? null,
                'creado_en' => $owner['creado_en'] ?? null,
            ] : null,
            'equipo' => $members,
            'cupos' => [
                'usados' => $seatsUsed,
                'limite' => $seatLimit,
                'disponibles' => max(0, $seatLimit - $seatsUsed),
            ],
        ];
    }

    public function create(string $name, string $email, string $teamRole = 'editor'): string
    {
        $company = CompanyScope::owner();
        if (strlen($name) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            JsonResponse::fail('Verifica el nombre y correo electrónico del miembro.', 422);
        }
        $teamRole = strtolower(trim($teamRole ?: 'editor'));
        if (!in_array($teamRole, self::ALLOWED_ROLES, true)) {
            $teamRole = 'editor';
        }

        $seatLimit = $this->repo->seatLimit($company);
        $maxEmployees = max(1, $seatLimit - 1);
        if ($this->repo->count($company) >= $maxEmployees) {
            JsonResponse::fail("Límite de asientos alcanzado ({$seatLimit} en tu plan actual). Amplía tu plan en Facturación.", 403);
        }

        $secret = substr(strtr(base64_encode(random_bytes(12)), '+/', '-_'), 0, 14);
        try {
            $this->repo->create($company, $name, $email, $secret, $teamRole);
        } catch (\PDOException $e) {
            if ($e->getCode() === '23000') {
                JsonResponse::fail('Este correo electrónico ya está registrado en la plataforma.', 409);
            }
            throw $e;
        }
        return $secret;
    }

    public function changeRole(int $id, string $teamRole): void
    {
        $company = CompanyScope::owner();
        $teamRole = strtolower(trim($teamRole));
        if ($id < 1 || !in_array($teamRole, self::ALLOWED_ROLES, true)) {
            JsonResponse::fail('Selecciona un rol válido para el miembro.', 422);
        }
        if (!$this->repo->updateRole($company, $id, $teamRole)) {
            JsonResponse::fail('No se encontró el miembro en tu organización.', 404);
        }
    }

    public function resendInvite(int $id): string
    {
        $company = CompanyScope::owner();
        if ($id < 1) JsonResponse::fail('Identificador de miembro inválido.', 422);
        $secret = substr(strtr(base64_encode(random_bytes(12)), '+/', '-_'), 0, 14);
        if (!$this->repo->resetInvite($company, $id, $secret)) {
            JsonResponse::fail('No se encontró el miembro o no pertenece a tu empresa.', 404);
        }
        return $secret;
    }

    public function revoke(int $id): void
    {
        if (!$this->repo->revoke(CompanyScope::owner(), $id)) {
            JsonResponse::fail('No se encontró el miembro o no tienes permisos.', 404);
        }
    }
}
