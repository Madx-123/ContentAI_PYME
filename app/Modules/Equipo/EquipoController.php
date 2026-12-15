<?php
declare(strict_types=1);
namespace App\Modules\Equipo;

use App\Core\Http\JsonResponse;
use Illuminate\Http\JsonResponse as Response;
use App\Core\Http\Request;

final class EquipoController
{
    public function listar(): Response
    {
        return JsonResponse::ok((new EquipoService())->summary());
    }

    public function crear(): Response
    {
        $role = Request::text('rol_equipo', 40) ?: 'editor';
        $password = (new EquipoService())->create(
            Request::text('nombre', 120),
            strtolower(Request::text('correo', 190)),
            $role
        );
        return JsonResponse::ok([
            'message' => 'Invitación generada correctamente. Comparte la clave temporal con el nuevo miembro.',
            'temporaryPassword' => $password,
        ], 201);
    }

    public function cambiarRol(): Response
    {
        (new EquipoService())->changeRole(
            Request::number('id') ?? 0,
            Request::text('rol_equipo', 40)
        );
        return JsonResponse::ok(['message' => 'Rol del miembro actualizado correctamente.']);
    }

    public function reenviar(): Response
    {
        $password = (new EquipoService())->resendInvite(Request::number('id') ?? 0);
        return JsonResponse::ok([
            'message' => 'Invitación renovada. Se generó una nueva clave temporal de primer ingreso.',
            'temporaryPassword' => $password,
        ]);
    }

    public function eliminar(): Response
    {
        (new EquipoService())->revoke(Request::number('id') ?? 0);
        return JsonResponse::ok(['message' => 'Acceso del miembro revocado del espacio de trabajo.']);
    }
}
