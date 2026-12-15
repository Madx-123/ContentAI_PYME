<?php
declare(strict_types=1);
namespace App\Modules\Contenido;
use App\Infrastructure\Database;

final class PostRepository
{
    public function list(int $companyId): array
    {
        $q = Database::connection()->prepare('SELECT p.*, (SELECT COUNT(*) FROM versiones_post v WHERE v.id_post = p.id) AS versiones FROM posts p WHERE p.id_empresa = ? ORDER BY p.actualizado_en DESC');
        $q->execute([$companyId]);
        return $q->fetchAll();
    }

    public function find(int $companyId, int $id): ?array
    {
        $q = Database::connection()->prepare('SELECT * FROM posts WHERE id_empresa = ? AND id = ? LIMIT 1');
        $q->execute([$companyId,$id]);
        return $q->fetch() ?: null;
    }

    public function create(int $companyId, int $userId, array $data): int
    {
        $db = Database::connection();
        $db->beginTransaction();
        try {
            $q = $db->prepare('INSERT INTO posts (id_empresa, canal, objetivo, tema, texto, imagen_url, prompt_imagen, estado, formato, id_campania, id_catalogo, id_publico, id_generacion)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $q->execute([$companyId,$data['channel'],$data['objective'],$data['topic'],$data['text'],
                $data['image'] ?: null,$data['imagePrompt'] ?: null,$data['status'],$data['format'],
                $data['campaignId'],$data['catalogId'],$data['audienceId'],$data['generationId']]);
            $postId = (int)$db->lastInsertId();
            $this->appendVersion($postId, 1, $data['text'], $userId, $data['generationId'] ? 'ia' : 'manual');
            $db->commit();
            return $postId;
        } catch (\Throwable $error) { $db->rollBack(); throw $error; }
    }

    public function edit(int $companyId, int $userId, int $id, string $text, ?string $image = null, ?string $imagePrompt = null): int
    {
        $db = Database::connection();
        $db->beginTransaction();
        try {
            $q = $db->prepare('SELECT texto, imagen_url, prompt_imagen FROM posts WHERE id_empresa = ? AND id = ? FOR UPDATE');
            $q->execute([$companyId,$id]);
            $row = $q->fetch();
            if (!$row) throw new \App\Core\Http\HttpException('Contenido no encontrado.',404);

            $current = (string)$row['texto'];
            $newImg = $image !== null ? ($image ?: null) : $row['imagen_url'];
            $newPrompt = $imagePrompt !== null ? ($imagePrompt ?: null) : $row['prompt_imagen'];

            $latest = $db->prepare('SELECT COALESCE(MAX(numero), 0) FROM versiones_post WHERE id_post = ?');
            $latest->execute([$id]);
            $version = (int)$latest->fetchColumn();

            if ($current !== $text) {
                $db->prepare("UPDATE posts SET texto = ?, imagen_url = ?, prompt_imagen = ?, estado = 'draft', actualizado_en = NOW() WHERE id_empresa = ? AND id = ?")
                    ->execute([$text, $newImg, $newPrompt, $companyId, $id]);
                $version++;
                $this->appendVersion($id, $version, $text, $userId, 'edicion');
            } elseif ($image !== null || $imagePrompt !== null) {
                $db->prepare("UPDATE posts SET imagen_url = ?, prompt_imagen = ?, actualizado_en = NOW() WHERE id_empresa = ? AND id = ?")
                    ->execute([$newImg, $newPrompt, $companyId, $id]);
            }
            $db->commit();
            return $version;
        } catch (\Throwable $error) { $db->rollBack(); throw $error; }
    }

    public function state(int $companyId, int $id, string $state): bool
    {
        $q = Database::connection()->prepare('UPDATE posts SET estado = ?, actualizado_en = NOW() WHERE id_empresa = ? AND id = ?');
        $q->execute([$state,$companyId,$id]);
        return $this->find($companyId,$id) !== null;
    }

    public function versions(int $companyId, int $id): array
    {
        if (!$this->find($companyId,$id)) throw new \App\Core\Http\HttpException('Contenido no encontrado.', 404);
        $q = Database::connection()->prepare('SELECT v.id, v.numero, v.texto, v.origen, v.creado_en, u.nombre AS autor FROM versiones_post v LEFT JOIN usuarios u ON u.id_usuario = v.id_usuario WHERE v.id_post = ? ORDER BY v.numero DESC');
        $q->execute([$id]);
        return $q->fetchAll();
    }

    private function appendVersion(int $postId, int $number, string $text, int $userId, string $origin): void
    {
        Database::connection()->prepare('INSERT INTO versiones_post (id_post, numero, texto, origen, id_usuario) VALUES (?, ?, ?, ?, ?)')
            ->execute([$postId,$number,$text,$origin,$userId]);
    }
}
