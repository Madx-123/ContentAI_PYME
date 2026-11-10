<?php
require_once __DIR__ . '/../config/database.php';

class EquipoController {
    public function listar() {
        session_start();
        $this->verificarAdmin();

        $pdo = Database::conectar();
        
        // Obtener el ID de la empresa del admin
        $stmt = $pdo->prepare('SELECT id FROM empresas WHERE id_usuario = ?');
        $stmt->execute([$_SESSION['id_usuario']]);
        $empresa = $stmt->fetch();

        if (!$empresa) {
            echo json_encode(['status' => 'success', 'equipo' => []]);
            return;
        }

        // Listar empleados (foto, correo, nombre)
        $stmt = $pdo->prepare('SELECT id_usuario, nombre, correo, avatar_url FROM usuarios WHERE id_empresa = ? AND rol = "empleado"');
        $stmt->execute([$empresa['id']]);
        
        echo json_encode(['status' => 'success', 'equipo' => $stmt->fetchAll()]);
    }

    public function crear() {
        session_start();
        $this->verificarAdmin();

        $nombre = trim($_POST['nombre'] ?? '');
        $correo = strtolower(trim($_POST['correo'] ?? ''));
        $password_generico = 'password'; // Contraseña por defecto

        if (empty($nombre) || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $this->responderError('Datos inválidos. Verifica el nombre y correo.', 422);
        }

        try {
            $pdo = Database::conectar();
            
            // 1. Obtener la empresa del Admin
            $stmt = $pdo->prepare('SELECT id FROM empresas WHERE id_usuario = ?');
            $stmt->execute([$_SESSION['id_usuario']]);
            $empresa = $stmt->fetch();

            if (!$empresa) {
                $this->responderError('Debes configurar tu empresa primero.', 403);
            }

            // 2. Validar límite de 3 empleados
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM usuarios WHERE id_empresa = ? AND rol = "empleado"');
            $stmt->execute([$empresa['id']]);
            $totalEmpleados = $stmt->fetchColumn();

            if ($totalEmpleados >= 3) {
                $this->responderError('Límite alcanzado: Solo puedes tener 3 empleados.', 403);
            }

            // 3. Crear el empleado (con forzar_cambio_pass = 1)
            $password_hash = password_hash($password_generico, PASSWORD_DEFAULT);
            $sql = 'INSERT INTO usuarios (nombre, correo, password_hash, rol, id_empresa, forzar_cambio_pass) 
                    VALUES (?, ?, ?, "empleado", ?, 1)';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nombre, $correo, $password_hash, $empresa['id']]);

            echo json_encode(['status' => 'success', 'message' => 'Empleado creado. Clave temporal: password']);
            
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $this->responderError('Este correo ya está registrado en el sistema.', 409);
            }
            $this->responderError('Error interno al crear el empleado.', 500);
        }
    }

    public function eliminar() {
        session_start();
        $this->verificarAdmin();

        $idEmpleado = (int) ($_POST['id'] ?? 0);

        if (!$idEmpleado) {
            $this->responderError('ID de empleado no válido.', 400);
        }

        try {
            $pdo = Database::conectar();
            
            // Obtener el ID de la empresa del admin
            $stmt = $pdo->prepare('SELECT id FROM empresas WHERE id_usuario = ?');
            $stmt->execute([$_SESSION['id_usuario']]);
            $empresa = $stmt->fetch();

            if (!$empresa) {
                $this->responderError('No tienes una empresa configurada.', 403);
            }

            // Eliminar solo si el empleado pertenece a esta empresa
            $stmt = $pdo->prepare('DELETE FROM usuarios WHERE id_usuario = ? AND id_empresa = ? AND rol = "empleado"');
            $stmt->execute([$idEmpleado, $empresa['id']]);

            if ($stmt->rowCount() > 0) {
                echo json_encode(['status' => 'success', 'message' => 'Acceso del empleado revocado.']);
            } else {
                $this->responderError('No se encontró el empleado o no tienes permisos.', 404);
            }
        } catch (Exception $e) {
            $this->responderError('Error al intentar eliminar el empleado.', 500);
        }
    }

    private function verificarAdmin() {
        if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'admin') {
            $this->responderError('Acceso denegado. Solo administradores.', 403);
        }
    }

    private function responderError(string $mensaje, int $codigo): void {
        http_response_code($codigo);
        echo json_encode(['status' => 'error', 'message' => $mensaje]);
        exit;
    }
}