<?php
declare(strict_types=1);
namespace App\Modules\Auth;
use App\Core\Http\JsonResponse;
use App\Core\Security\Authorization;

final class AuthService
{
    private ?UserRepository $users = null;
    private function users(): UserRepository { return $this->users ??= new UserRepository(); }

    private function sessionUser(array $user): array
    {
        session_regenerate_id(true);
        unset($_SESSION['id_setup_temporal']);
        $_SESSION['id_usuario'] = (int) $user['id_usuario'];
        $_SESSION['nombre'] = $user['nombre'];
        $_SESSION['correo'] = $user['correo'];
        $_SESSION['rol'] = $user['rol'] ?: 'admin';
        return $this->exposeUser($user);
    }

    private function exposeUser(array $user): array
    {
        return [
            'id' => 'mysql-' . $user['id_usuario'],
            'name' => $user['nombre'],
            'email' => $user['correo'],
            'rol' => $user['rol'] ?: 'admin',
            'avatar' => $user['avatar_url'] ?? null
        ];
    }

    public function login(string $email, string $password): array
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') JsonResponse::fail('Ingresa un correo y una contraseña válidos.', 422);
        $user = $this->users()->byEmail($email);
        if (!$user || !password_verify($password, $user['password_hash'])) JsonResponse::fail('Correo o contraseña incorrectos.', 401);
        if ((int) $user['forzar_cambio_pass'] === 1) {
            session_regenerate_id(true);
            $_SESSION = ['id_setup_temporal' => (int)$user['id_usuario']];
            return ['status' => 'force_password_change', 'message' => 'Debes configurar tu perfil.'];
        }
        return ['status' => 'success', 'user' => $this->sessionUser($user)];
    }

    public function register(string $name, string $email, string $password): array
    {
        if (strlen($name) < 2 || strlen($name) > 120) JsonResponse::fail('El nombre debe tener entre 2 y 120 caracteres.', 422);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) JsonResponse::fail('Ingresa un correo válido.', 422);
        if (strlen($password) < 6) JsonResponse::fail('La contraseña debe tener al menos 6 caracteres.', 422);
        try {
            $id = $this->users()->register($name, $email, $password);
        } catch (\PDOException $error) {
            if ($error->getCode() === '23000') JsonResponse::fail('Este correo ya está registrado.', 409);
            throw $error;
        }
        $user = $this->users()->byId($id);
        return ['status' => 'success', 'message' => 'Cuenta creada correctamente.', 'user' => $this->sessionUser($user)];
    }

    public function setup(string $name, string $password): array
    {
        $id = (int) ($_SESSION['id_setup_temporal'] ?? 0);
        if (!$id) JsonResponse::fail('Sesión de configuración inválida.', 403);
        if (strlen($name) < 2 || strlen($password) < 6) JsonResponse::fail('Nombre o contraseña inválidos.', 422);
        $this->users()->finishSetup($id, $name, $password);
        return ['status' => 'success', 'message' => 'Perfil configurado con éxito.', 'user' => $this->sessionUser($this->users()->byId($id))];
    }

    public function check(): array
    {
        if (empty($_SESSION['id_usuario'])) return ['status' => 'none', 'user' => null];
        $user = $this->users()->byId(Authorization::userId());
        if (!$user) { $_SESSION = []; return ['status' => 'none', 'user' => null]; }
        return ['status' => 'success', 'user' => $this->exposeUser($user)];
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $cookie = session_get_cookie_params();
            setcookie(session_name(), '', ['expires' => time() - 3600, 'path' => $cookie['path'], 'domain' => $cookie['domain'], 'secure' => $cookie['secure'], 'httponly' => $cookie['httponly'], 'samesite' => 'Lax']);
        }
        session_destroy();
    }

    public function saveAvatar(string $path): void { $this->users()->setAvatar(Authorization::userId(), $path); }
}
