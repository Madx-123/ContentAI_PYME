<?php
declare(strict_types=1);
namespace App\Modules\Empresa;
use App\Shared\CompanyScope;
use App\Core\Http\JsonResponse;
use App\Core\Security\Authorization;

final class EmpresaService
{
    private EmpresaRepository $repo;
    public function __construct() { $this->repo = new EmpresaRepository(); }

    public function get(): ?array
    {
        $id = CompanyScope::find();
        if (!$id) return null;
        $row = $this->repo->byId($id);
        if (!$row) return null;
        $extra = json_decode($row['descripcion'] ?? '{}', true);
        if (!is_array($extra)) $extra = [];
        $channels = $extra['canales'] ?? '';
        return [
            'id' => (int)$row['id'], 'name' => $row['nombre_comercial'], 'sector' => $row['actividad_economica'],
            'city' => $row['ubicacion'] ?? '', 'offer' => $extra['productos'] ?? '',
            'audience' => $extra['clientes'] ?? '', 'differentiator' => $extra['diferencia'] ?? '',
            'tone' => $extra['tono'] ?? '', 'channels' => is_array($channels) ? $channels : array_filter(explode(',', (string)$channels)),
            'logo' => $row['logo_url'] ?? null
        ];
    }

    public function save(array $input): void
    {
        $ownerId = Authorization::admin();
        foreach (['nombre','sector','productos','clientes','tono','canales'] as $key) {
            if (($input[$key] ?? '') === '') JsonResponse::fail('Completa los campos obligatorios y selecciona al menos un canal.', 422);
        }
        $existing = $this->get();
        $raw = $existing ? $this->repo->byId((int)$existing['id']) : null;
        $previous = json_decode($raw['descripcion'] ?? '{}', true) ?: [];
        $extra = array_merge($previous, [
            'productos' => $input['productos'], 'clientes' => $input['clientes'],
            'diferencia' => $input['diferencia'] ?? '', 'tono' => $input['tono'], 'canales' => $input['canales']
        ]);
        $this->repo->save($ownerId, [
            'nombre' => $input['nombre'], 'sector' => $input['sector'],
            'ciudad' => $input['ciudad'] ?? '',
            'descripcion' => json_encode($extra, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)
        ]);
    }

    public function logo(string $path): void { $this->repo->setLogo(CompanyScope::owner(), $path); }
}
