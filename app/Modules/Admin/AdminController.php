<?php
declare(strict_types=1);
namespace App\Modules\Admin;

use App\Core\Http\JsonResponse;
use Illuminate\Http\JsonResponse as Response;
use App\Core\Http\Request;

final class AdminController
{
    public function resumenNegocio(): Response
    {
        return JsonResponse::ok((new AdminService())->businessOverview());
    }

    public function facturacion(): Response
    {
        return JsonResponse::ok((new AdminService())->billingOverview());
    }

    public function cambiarPlan(): Response
    {
        $plan = strtolower(Request::text('plan', 30));
        $cycle = strtolower(Request::text('ciclo', 20) ?: 'mensual');
        $result = (new AdminService())->changePlan($plan, $cycle);
        return JsonResponse::ok(array_merge($result, ['message' => 'Plan actualizado y comprobante generado con éxito.']));
    }

    public function actualizarPago(): Response
    {
        $result = (new AdminService())->updatePayment(request()->post());
        return JsonResponse::ok(array_merge($result, ['message' => 'Método de pago y datos de facturación actualizados.']));
    }

    public function configuracion(): Response
    {
        return JsonResponse::ok((new AdminService())->getConfiguration());
    }

    public function guardarConfiguracion(): Response
    {
        $result = (new AdminService())->saveConfiguration(request()->post());
        return JsonResponse::ok(array_merge($result, ['message' => 'Preferencias y configuración IA guardadas correctamente.']));
    }

    public function actualizarCuenta(): Response
    {
        $result = (new AdminService())->updateAccount(
            Request::text('nombre', 120),
            strtolower(Request::text('correo', 190))
        );
        return JsonResponse::ok(array_merge($result, ['message' => 'Datos de tu cuenta de administrador actualizados.']));
    }

    public function cambiarPassword(): Response
    {
        (new AdminService())->updatePassword(
            (string)Request::input('password_actual'),
            (string)Request::input('password_nueva')
        );
        return JsonResponse::ok(['message' => 'Contraseña actualizada correctamente.']);
    }
}
