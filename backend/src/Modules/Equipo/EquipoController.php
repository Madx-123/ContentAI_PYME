<?php
declare(strict_types=1);
namespace App\Modules\Equipo;

use App\Core\Http\JsonResponse;
use App\Core\Http\Request;

final class EquipoController
{
    public function listar(): void
    {
        JsonResponse::ok((new EquipoService())->summary());
    }

    public function crear(): void
    {
        $role = Request::text('rol_equipo', 40) ?: 'editor';
        $password = (new EquipoService())->create(
            Request::text('nombre', 120),
            strtolower(Request::text('correo', 190)),
            $role
        );
        JsonResponse::ok([
            'message' => 'Invitación generada correctamente. Comparte la clave temporal con el nuevo miembro.',
            'temporaryPassword' => $password,
        ], 201);
    }

    public function cambiarRol(): void
    {
        (new EquipoService())->changeRole(
            Request::number('id') ?? 0,
            Request::text('rol_equipo', 40)
        );
        JsonResponse::ok(['message' => 'Rol del miembro actualizado correctamente.']);
    }

    public function reenviar(): void
    {
        $password = (new EquipoService())->resendInvite(Request::number('id') ?? 0);
        JsonResponse::ok([
            'message' => 'Invitación renovada. Se generó una nueva clave temporal de primer ingreso.',
            'temporaryPassword' => $password,
        ]);
    }

    public function eliminar(): void
    {
        (new EquipoService())->revoke(Request::number('id') ?? 0);
        JsonResponse::ok(['message' => 'Acceso del miembro revocado del espacio de trabajo.']);
    }
}
