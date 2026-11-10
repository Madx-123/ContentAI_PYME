<?php
require_once __DIR__ . '/../config/database.php';

class AuthController {
    
    public function login() {
        $correo = strtolower(trim($_POST['correo'] ?? ''));
        $password = $_POST['password'] ?? '';

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || empty($password)) {
            $this->responderError('Ingresa un correo y una contraseña válidos.', 422);
        }

        $pdo = Database::conectar();
        $stmt = $pdo->prepare('SELECT id_usuario, nombre, correo, password_hash, rol, forzar_cambio_pass FROM usuarios WHERE correo = ? LIMIT 1');
        $stmt->execute([$correo]);
        $usuario = $stmt->fetch();

        if (!$usuario || !password_verify($password, $usuario['password_hash'])) {
            $this->responderError('Correo o contraseña incorrectos.', 401);
        }

        if ($usuario['forzar_cambio_pass'] == 1) {
            $_SESSION['id_setup_temporal'] = (int)$usuario['id_usuario'];
            echo json_encode(['status' => 'force_password_change', 'message' => 'Debes configurar tu perfil.']);
            return;
        }

        session_regenerate_id(true);
        $_SESSION['id_usuario'] = (int)$usuario['id_usuario'];
        $_SESSION['nombre'] = $usuario['nombre'];
        $_SESSION['correo'] = $usuario['correo'];
        $_SESSION['rol'] = $usuario['rol'];

        echo json_encode([
            'status' => 'success',
            'user' => [
                'id' => 'mysql-' . $usuario['id_usuario'],
                'name' => $usuario['nombre'],
                'email' => $usuario['correo']
            ]
        ]);
    }

    public function setupPerfil() {
        session_start();
        if (!isset($_SESSION['id_setup_temporal'])) {
            $this->responderError('Sesión de configuración inválida.', 403);
        }

        $nombre = trim($_POST['nombre'] ?? '');
        $nuevo_password = $_POST['password'] ?? '';

        if (strlen($nombre) < 2 || strlen($nuevo_password) < 6) {
            $this->responderError('Nombre o contraseña inválidos.', 422);
        }

        $id_usuario = $_SESSION['id_setup_temporal'];
        $password_hash = password_hash($nuevo_password, PASSWORD_DEFAULT);

        $pdo = Database::conectar();
        // Nota: NO actualizamos el correo, es intocable.
        $stmt = $pdo->prepare("UPDATE usuarios SET nombre = ?, password_hash = ?, forzar_cambio_pass = 0 WHERE id_usuario = ?");
        $stmt->execute([$nombre, $password_hash, $id_usuario]);

        // Lo logueamos oficialmente obteniendo sus datos frescos
        $stmt = $pdo->prepare('SELECT * FROM usuarios WHERE id_usuario = ?');
        $stmt->execute([$id_usuario]);
        $user = $stmt->fetch();

        session_regenerate_id(true);
        $_SESSION['id_usuario'] = $user['id_usuario'];
        $_SESSION['nombre'] = $user['nombre'];
        $_SESSION['rol'] = $user['rol'];
        unset($_SESSION['id_setup_temporal']);

        echo json_encode(['status' => 'success', 'message' => 'Perfil configurado con éxito.']);
    }

    public function registro(): void {
        $nombre = trim($_POST['nombre'] ?? '');
        $correo = strtolower(trim($_POST['correo'] ?? ''));
        $password = $_POST['password'] ?? '';

        // Validaciones básicas
        if (strlen($nombre) < 2) {
            $this->responderError('El nombre es demasiado corto.', 422);
        }
        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $this->responderError('Ingresa un correo válido.', 422);
        }
        if (strlen($password) < 6) {
            $this->responderError('La contraseña debe tener al menos 6 caracteres.', 422);
        }

        try {
            $pdo = Database::conectar();
            
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, correo, password_hash) VALUES (?, ?, ?)");
            $stmt->execute([$nombre, $correo, $password_hash]);

            $id_usuario = (int) $pdo->lastInsertId();
            session_regenerate_id(true);
            $_SESSION['id_usuario'] = $id_usuario;
            $_SESSION['nombre'] = $nombre;
            $_SESSION['correo'] = $correo;

            echo json_encode([
                'status' => 'success',
                'message' => 'Cuenta creada correctamente.',
                'user' => [
                    'id' => 'mysql-' . $id_usuario,
                    'name' => $nombre,
                    'email' => $correo
                ]
            ]);
            
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $this->responderError('Este correo ya está registrado.', 409);
            } else {
                $this->responderError('No se pudo registrar la cuenta. Verifica la base de datos.', 500);
            }
        }
    }

    public function checkSession() {
        session_start(); 
        
        if (isset($_SESSION['id_usuario'])) {
            echo json_encode([
                'status' => 'success',
                'user' => [
                    'id' => 'mysql-' . $_SESSION['id_usuario'],
                    'name' => $_SESSION['nombre'],
                    'email' => $_SESSION['correo'] ?? '',
                    'rol' => $_SESSION['rol'] ?? 'admin' 
                ]
            ]);
        } else {
            echo json_encode(['status' => 'none', 'user' => null]);
        }
    }

    public function logout(): void {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        echo json_encode(['status' => 'success', 'message' => 'Sesión cerrada correctamente.']);
    }
 
    private function responderError(string $mensaje, int $codigo): void {
        http_response_code($codigo);
        echo json_encode(['status' => 'error', 'message' => $mensaje]);
        exit;
    }

}