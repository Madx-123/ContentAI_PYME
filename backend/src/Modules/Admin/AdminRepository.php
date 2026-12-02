<?php
declare(strict_types=1);
namespace App\Modules\Admin;
use App\Infrastructure\Database;

final class AdminRepository
{
    public function __construct()
    {
        AdminSchema::ensure();
    }

    public function getSubscription(int $companyId): array
    {
        $db = Database::connection();
        $q = $db->prepare('SELECT * FROM suscripciones_empresa WHERE id_empresa = ? LIMIT 1');
        $q->execute([$companyId]);
        $row = $q->fetch();
        if ($row) return $row;

        $nextRenewal = (new \DateTimeImmutable('+30 days'))->format('Y-m-d');
        $ownerStmt = $db->prepare('SELECT u.nombre, u.correo FROM empresas e INNER JOIN usuarios u ON u.id_usuario = e.id_usuario WHERE e.id = ? LIMIT 1');
        $ownerStmt->execute([$companyId]);
        $owner = $ownerStmt->fetch() ?: ['nombre' => 'Administrador', 'correo' => 'admin@empresa.pe'];

        $ins = $db->prepare("INSERT INTO suscripciones_empresa
            (id_empresa, plan, ciclo, limite_creditos, limite_miembros, metodo_pago, titular_pago, correo_facturacion, estado, proxima_renovacion)
            VALUES (?, 'pro', 'mensual', 500, 10, 'Visa •••• 4242', ?, ?, 'activa', ?)");
        $ins->execute([$companyId, $owner['nombre'], $owner['correo'], $nextRenewal]);

        // Sembrar comprobantes iniciales demostrativos si la empresa aún no tiene historial
        $invCount = $db->prepare('SELECT COUNT(*) FROM facturas_empresa WHERE id_empresa = ?');
        $invCount->execute([$companyId]);
        if ((int)$invCount->fetchColumn() === 0) {
            $seed = $db->prepare("INSERT INTO facturas_empresa
                (id_empresa, numero_comprobante, concepto, plan, ciclo, monto, moneda, estado, metodo_pago, emitido_en)
                VALUES (?, ?, ?, ?, 'mensual', ?, 'PEN', 'pagado', 'Visa •••• 4242', ?)");
            $prevMonth = (new \DateTimeImmutable('-30 days'))->format('Y-m-d H:i:s');
            $now = (new \DateTimeImmutable())->format('Y-m-d H:i:s');
            $seed->execute([$companyId, sprintf('INV-%s-%04dA', date('Y'), $companyId), 'Suscripción ContentAI Plan Básico (Activación)', 'basico', 0.00, $prevMonth]);
            $seed->execute([$companyId, sprintf('INV-%s-%04dB', date('Y'), $companyId), 'Suscripción ContentAI Plan Pro PYME · Mensual', 'pro', 79.00, $now]);
        }

        $q->execute([$companyId]);
        return $q->fetch() ?: [];
    }

    public function updatePlan(int $companyId, string $plan, string $cycle, int $credits, int $members, float $amount, string $concept): void
    {
        $db = Database::connection();
        $sub = $this->getSubscription($companyId);
        $renewal = $cycle === 'anual'
            ? (new \DateTimeImmutable('+365 days'))->format('Y-m-d')
            : (new \DateTimeImmutable('+30 days'))->format('Y-m-d');

        $db->beginTransaction();
        try {
            $q = $db->prepare("UPDATE suscripciones_empresa
                SET plan = ?, ciclo = ?, limite_creditos = ?, limite_miembros = ?, estado = 'activa', proxima_renovacion = ?
                WHERE id_empresa = ?");
            $q->execute([$plan, $cycle, $credits, $members, $renewal, $companyId]);

            $seqStmt = $db->prepare('SELECT COUNT(*) + 1 FROM facturas_empresa WHERE id_empresa = ?');
            $seqStmt->execute([$companyId]);
            $seq = (int)$seqStmt->fetchColumn();
            $code = sprintf('INV-%s-%02d%03d', date('Y'), $companyId, $seq);

            $inv = $db->prepare("INSERT INTO facturas_empresa
                (id_empresa, numero_comprobante, concepto, plan, ciclo, monto, moneda, estado, metodo_pago)
                VALUES (?, ?, ?, ?, ?, ?, 'PEN', 'pagado', ?)");
            $inv->execute([$companyId, $code, $concept, $plan, $cycle, $amount, $sub['metodo_pago'] ?? 'Visa •••• 4242']);

            $db->commit();
        } catch (\Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    public function updatePaymentMethod(int $companyId, string $brandLast4, string $holder, string $billingEmail): void
    {
        $this->getSubscription($companyId);
        $q = Database::connection()->prepare('UPDATE suscripciones_empresa SET metodo_pago = ?, titular_pago = ?, correo_facturacion = ? WHERE id_empresa = ?');
        $q->execute([$brandLast4, $holder, $billingEmail, $companyId]);
    }

    public function listInvoices(int $companyId): array
    {
        $this->getSubscription($companyId);
        $q = Database::connection()->prepare('SELECT * FROM facturas_empresa WHERE id_empresa = ? ORDER BY emitido_en DESC, id DESC LIMIT 25');
        $q->execute([$companyId]);
        return $q->fetchAll();
    }

    public function usageMetrics(int $companyId): array
    {
        $db = Database::connection();

        $genMonth = $db->prepare('SELECT COUNT(*) FROM generaciones WHERE id_empresa = ? AND YEAR(creado_en) = YEAR(CURDATE()) AND MONTH(creado_en) = MONTH(CURDATE())');
        $genMonth->execute([$companyId]);

        $genTotal = $db->prepare('SELECT COUNT(*) FROM generaciones WHERE id_empresa = ?');
        $genTotal->execute([$companyId]);

        $postsTotal = $db->prepare('SELECT COUNT(*) FROM posts WHERE id_empresa = ?');
        $postsTotal->execute([$companyId]);

        $postsApproved = $db->prepare("SELECT COUNT(*) FROM posts WHERE id_empresa = ? AND estado = 'approved'");
        $postsApproved->execute([$companyId]);

        $teamMembers = $db->prepare("SELECT COUNT(*) FROM usuarios WHERE id_empresa = ? AND rol = 'empleado'");
        $teamMembers->execute([$companyId]);

        return [
            'generationsThisMonth' => (int)$genMonth->fetchColumn(),
            'generationsTotal' => (int)$genTotal->fetchColumn(),
            'postsTotal' => (int)$postsTotal->fetchColumn(),
            'postsApproved' => (int)$postsApproved->fetchColumn(),
            'teamMembers' => (int)$teamMembers->fetchColumn() + 1, // +1 incluye al Admin propietario
        ];
    }

    public function getSettings(int $companyId): array
    {
        $db = Database::connection();
        $q = $db->prepare('SELECT * FROM configuraciones_empresa WHERE id_empresa = ? LIMIT 1');
        $q->execute([$companyId]);
        $row = $q->fetch();
        if ($row) return $row;

        $empStmt = $db->prepare('SELECT nombre_comercial FROM empresas WHERE id = ? LIMIT 1');
        $empStmt->execute([$companyId]);
        $empName = (string)($empStmt->fetchColumn() ?: 'Mi Espacio PYME');

        $ins = $db->prepare("INSERT INTO configuraciones_empresa (id_empresa, nombre_espacio) VALUES (?, ?)");
        $ins->execute([$companyId, $empName]);

        $q->execute([$companyId]);
        return $q->fetch() ?: [];
    }

    public function saveSettings(int $companyId, array $data): void
    {
        $current = $this->getSettings($companyId);
        $openaiKey = array_key_exists('openai_api_key', $data) ? $data['openai_api_key'] : ($current['openai_api_key'] ?? null);
        $geminiKey = array_key_exists('gemini_api_key', $data) ? $data['gemini_api_key'] : ($current['gemini_api_key'] ?? null);

        $sql = "UPDATE configuraciones_empresa SET
            nombre_espacio = ?, idioma = ?, zona_horaria = ?,
            canal_defecto = ?, formato_defecto = ?, objetivo_defecto = ?,
            incluir_emojis = ?, incluir_hashtags = ?, incluir_cta = ?, autogenerar_imagen = ?,
            notificaciones_equipo = ?, alerta_consumo = ?, forzar_cambio_clave = ?,
            proveedor_ia = ?, modelo_openai = ?, modelo_gemini = ?, temperatura = ?,
            openai_api_key = ?, gemini_api_key = ?
            WHERE id_empresa = ?";

        Database::connection()->prepare($sql)->execute([
            $data['nombre_espacio'],
            $data['idioma'],
            $data['zona_horaria'],
            $data['canal_defecto'],
            $data['formato_defecto'],
            $data['objetivo_defecto'],
            $data['incluir_emojis'],
            $data['incluir_hashtags'],
            $data['incluir_cta'],
            $data['autogenerar_imagen'],
            $data['notificaciones_equipo'],
            $data['alerta_consumo'],
            $data['forzar_cambio_clave'],
            $data['proveedor_ia'],
            $data['modelo_openai'],
            $data['modelo_gemini'],
            $data['temperatura'],
            $openaiKey,
            $geminiKey,
            $companyId
        ]);
    }

    public function updateUserAccount(int $userId, string $name, string $email): void
    {
        $q = Database::connection()->prepare('UPDATE usuarios SET nombre = ?, correo = ? WHERE id_usuario = ?');
        $q->execute([$name, $email, $userId]);
        $_SESSION['nombre'] = $name;
        $_SESSION['correo'] = $email;
    }

    public function changePassword(int $userId, string $currentPassword, string $newPassword): bool
    {
        $db = Database::connection();
        $q = $db->prepare('SELECT password_hash FROM usuarios WHERE id_usuario = ? LIMIT 1');
        $q->execute([$userId]);
        $hash = $q->fetchColumn();
        if (!$hash || !password_verify($currentPassword, (string)$hash)) {
            return false;
        }
        $upd = $db->prepare('UPDATE usuarios SET password_hash = ?, forzar_cambio_pass = 0 WHERE id_usuario = ?');
        $upd->execute([password_hash($newPassword, PASSWORD_DEFAULT), $userId]);
        return true;
    }
}
