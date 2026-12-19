<?php
declare(strict_types=1);
namespace App\Modules\Auth;
use App\Infrastructure\Database;

final class UserRepository
{
    private \PDO $pdo;
    public function __construct() { $this->pdo = Database::connection(); }

    public function byEmail(string $email): ?array
    {
        $q = $this->pdo->prepare('SELECT id_usuario, nombre, correo, password_hash, rol, id_empresa, avatar_url, forzar_cambio_pass FROM usuarios WHERE correo = ? LIMIT 1');
        $q->execute([$email]);
        return $q->fetch() ?: null;
    }

    public function byId(int $id): ?array
    {
        $q = $this->pdo->prepare('SELECT id_usuario, nombre, correo, rol, id_empresa, avatar_url, forzar_cambio_pass FROM usuarios WHERE id_usuario = ? LIMIT 1');
        $q->execute([$id]);
        return $q->fetch() ?: null;
    }

    public function register(string $name, string $email, string $password): int
    {
        $q = $this->pdo->prepare('INSERT INTO usuarios (nombre, correo, password_hash, rol) VALUES (?, ?, ?, ?)');
        $q->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), 'admin']);
        return (int) $this->pdo->lastInsertId();
    }

    public function finishSetup(int $id, string $name, string $password): void
    {
        $q = $this->pdo->prepare('UPDATE usuarios SET nombre = ?, password_hash = ?, forzar_cambio_pass = 0 WHERE id_usuario = ? AND forzar_cambio_pass = 1');
        $q->execute([$name, password_hash($password, PASSWORD_DEFAULT), $id]);
        if ($q->rowCount() < 1) throw new \App\Core\Http\HttpException('Este acceso ya fue configurado. Inicia sesión con tu nueva contraseña.', 409);
    }

    public function setAvatar(int $id, string $path): void
    {
        $q = $this->pdo->prepare('UPDATE usuarios SET avatar_url = ? WHERE id_usuario = ?');
        $q->execute([$path, $id]);
    }
}
