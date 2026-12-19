<?php
declare(strict_types=1);
namespace App\Modules\Contenido;
use App\Shared\CompanyScope;
use App\Core\Http\JsonResponse;
use App\Core\Security\Authorization;
use App\Infrastructure\Database;

final class PostService
{
    private PostRepository $repo;
    public function __construct() { $this->repo = new PostRepository(); }

    public function all(): array
    {
        return array_map(static fn($p) => [
            'id'=>(int)$p['id'],'channel'=>$p['canal'],'objective'=>$p['objetivo'],'topic'=>$p['tema'],
            'text'=>$p['texto'],'image'=>$p['imagen_url'] ?? '', 'imagePrompt'=>$p['prompt_imagen'] ?? '',
            'status'=>$p['estado'],'format'=>$p['formato'] ?? 'publicacion',
            'campaignId'=>isset($p['id_campania']) ? (int)$p['id_campania'] : null,
            'catalogId'=>isset($p['id_catalogo']) ? (int)$p['id_catalogo'] : null,
            'audienceId'=>isset($p['id_publico']) ? (int)$p['id_publico'] : null,
            'versions'=>(int)$p['versiones'],'updatedAt'=>$p['actualizado_en']
        ], $this->repo->list(CompanyScope::require()));
    }

    public function create(array $data): int
    {
        $company = CompanyScope::require();
        $channel = trim((string)($data['channel'] ?? ''));
        $text = trim((string)($data['text'] ?? ''));
        $state = trim((string)($data['status'] ?? 'draft'));
        if (!$channel || strlen($channel) > 50 || !$text || strlen($text) > 50000) JsonResponse::fail('Completa el canal y el contenido (máximo 50 000 caracteres).', 422);
        if (!in_array($state, ['draft','approved','discarded'], true)) JsonResponse::fail('Estado no válido.', 422);
        $format = trim((string)($data['format'] ?? 'publicacion')) ?: 'publicacion';
        if (strlen($format) > 80) JsonResponse::fail('Formato inválido.',422);
        $ids = [];
        foreach (['campaignId'=>'campanias','catalogId'=>'catalogo_items','audienceId'=>'publicos_objetivo','generationId'=>'generaciones'] as $field=>$table) {
            $raw = $data[$field] ?? '';
            $id = ctype_digit((string)$raw) && (int)$raw > 0 ? (int)$raw : null;
            if ($raw !== '' && $raw !== null && !$id) JsonResponse::fail('Referencia no válida: ' . $field,422);
            if ($id) {
                $q = Database::connection()->prepare("SELECT id FROM {$table} WHERE id = ? AND id_empresa = ? LIMIT 1");
                $q->execute([$id,$company]);
                if (!$q->fetchColumn()) JsonResponse::fail('El elemento seleccionado no pertenece a tu empresa.',403);
            }
            $ids[$field] = $id;
        }
        return $this->repo->create($company, Authorization::userId(), [
            'channel'=>$channel,'text'=>$text,'status'=>$state,'format'=>$format,
            'objective'=>substr(trim((string)($data['objective'] ?? '')),0,150),
            'topic'=>substr(trim((string)($data['topic'] ?? '')),0,500),
            'image'=>self::validImage(trim((string)($data['image'] ?? ''))),
            'imagePrompt'=>substr(trim((string)($data['imagePrompt'] ?? '')),0,5000),...$ids
        ]);
    }

    public function edit(int $id, string $text, ?string $image = null, ?string $imagePrompt = null): int
    {
        if (!$text || strlen($text) > 50000) JsonResponse::fail('Ingresa un contenido válido (máximo 50 000 caracteres).',422);
        if ($image !== null) $image = self::validImage(trim($image));
        return $this->repo->edit(CompanyScope::require(), Authorization::userId(), $id, $text, $image, $imagePrompt);
    }

    public function changeState(int $id, string $state): void
    {
        if (!in_array($state,['draft','approved','discarded'],true)) JsonResponse::fail('Estado de contenido no válido.',422);
        if (!$this->repo->state(CompanyScope::require(),$id,$state)) JsonResponse::fail('Contenido no encontrado.',404);
    }
    public function versions(int $id): array { return $this->repo->versions(CompanyScope::require(),$id); }

    /** Acepta solo imágenes subidas al servidor, URLs http(s) o data:image (mismo criterio que safeImage del cliente). */
    private static function validImage(string $image): string
    {
        if ($image === '') return '';
        if (strlen($image) > 1000000) JsonResponse::fail('La imagen es demasiado grande.', 422);
        $allowed = str_starts_with($image, './assets/uploads/')
            || preg_match('#^https?://#i', $image) === 1
            || preg_match('#^data:image/(png|jpe?g|webp|gif|svg\+xml)[;,]#i', $image) === 1;
        if (!$allowed) JsonResponse::fail('Formato de imagen no válido.', 422);
        return $image;
    }
}
