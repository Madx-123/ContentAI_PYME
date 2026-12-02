<?php
declare(strict_types=1);
namespace App\Modules\Admin;

use App\Core\Http\JsonResponse;
use App\Core\Http\Request;

final class AdminController
{
    public function resumenNegocio(): void
    {
        JsonResponse::ok((new AdminService())->businessOverview());
    }

    public function facturacion(): void
    {
        JsonResponse::ok((new AdminService())->billingOverview());
    }

    public function cambiarPlan(): void
    {
        $plan = strtolower(Request::text('plan', 30));
        $cycle = strtolower(Request::text('ciclo', 20) ?: 'mensual');
        $result = (new AdminService())->changePlan($plan, $cycle);
        JsonResponse::ok(array_merge($result, ['message' => 'Plan actualizado y comprobante generado con éxito.']));
    }

    public function actualizarPago(): void
    {
        $result = (new AdminService())->updatePayment($_POST);
        JsonResponse::ok(array_merge($result, ['message' => 'Método de pago y datos de facturación actualizados.']));
    }

    public function configuracion(): void
    {
        JsonResponse::ok((new AdminService())->getConfiguration());
    }

    public function guardarConfiguracion(): void
    {
        $result = (new AdminService())->saveConfiguration($_POST);
        JsonResponse::ok(array_merge($result, ['message' => 'Preferencias y configuración IA guardadas correctamente.']));
    }

    public function actualizarCuenta(): void
    {
        $result = (new AdminService())->updateAccount(
            Request::text('nombre', 120),
            strtolower(Request::text('correo', 190))
        );
        JsonResponse::ok(array_merge($result, ['message' => 'Datos de tu cuenta de administrador actualizados.']));
    }

    public function cambiarPassword(): void
    {
        (new AdminService())->updatePassword(
            (string)Request::input('password_actual'),
            (string)Request::input('password_nueva')
        );
        JsonResponse::ok(['message' => 'Contraseña actualizada correctamente.']);
    }
}
