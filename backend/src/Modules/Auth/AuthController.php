<?php
declare(strict_types=1);
namespace App\Modules\Auth;
use App\Core\Http\JsonResponse;
use App\Core\Http\Request;
use App\Core\Security\Upload;
use App\Core\Security\Authorization;

final class AuthController
{
    public function login(): void { JsonResponse::send((new AuthService())->login(strtolower(Request::text('correo', 190)), (string)Request::input('password'))); }
    public function registro(): void { JsonResponse::send((new AuthService())->register(Request::text('nombre', 120), strtolower(Request::text('correo', 190)), (string)Request::input('password'))); }
    public function setupPerfil(): void { JsonResponse::send((new AuthService())->setup(Request::text('nombre', 120), (string)Request::input('password'))); }
    public function checkSession(): void { JsonResponse::send((new AuthService())->check()); }
    public function logout(): void { (new AuthService())->logout(); JsonResponse::ok(['message' => 'Sesión cerrada correctamente.']); }
    public function avatar(): void { Authorization::userId(); $path = Upload::image('avatar'); (new AuthService())->saveAvatar($path); JsonResponse::ok(['url' => $path]); }
}
