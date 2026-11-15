<?php
declare(strict_types=1);
namespace App\Modules\Equipo;
use App\Core\Http\JsonResponse;
use App\Core\Http\Request;

final class EquipoController
{
    public function listar(): void { JsonResponse::ok(['equipo' => (new EquipoService())->list()]); }
    public function crear(): void
    {
        $password = (new EquipoService())->create(Request::text('nombre', 120), strtolower(Request::text('correo', 190)));
        JsonResponse::ok(['message' => 'Empleado creado. Entrega la contraseña temporal por un canal privado.', 'temporaryPassword' => $password], 201);
    }
    public function eliminar(): void
    {
        (new EquipoService())->revoke(Request::number('id') ?? 0);
        JsonResponse::ok(['message' => 'Acceso del empleado revocado.']);
    }
}
