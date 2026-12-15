<?php
declare(strict_types=1);
namespace App\Modules\Auth;
use App\Core\Http\JsonResponse;
use Illuminate\Http\JsonResponse as Response;
use App\Core\Http\Request;
use App\Core\Security\Upload;
use App\Core\Security\Authorization;

final class AuthController
{
    public function login(): Response { return JsonResponse::send((new AuthService())->login(strtolower(Request::text('correo', 190)), (string)Request::input('password'))); }
    public function registro(): Response { return JsonResponse::send((new AuthService())->register(Request::text('nombre', 120), strtolower(Request::text('correo', 190)), (string)Request::input('password'))); }
    public function setupPerfil(): Response { return JsonResponse::send((new AuthService())->setup(Request::text('nombre', 120), (string)Request::input('password'))); }
    public function checkSession(): Response { return JsonResponse::send((new AuthService())->check()); }
    public function logout(): Response { (new AuthService())->logout(); return JsonResponse::ok(['message' => 'Sesión cerrada correctamente.']); }
    public function avatar(): Response { Authorization::userId(); $path = Upload::image('avatar'); (new AuthService())->saveAvatar($path); return JsonResponse::ok(['url' => $path]); }
}
