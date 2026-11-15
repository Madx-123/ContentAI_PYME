<?php
declare(strict_types=1);
namespace App\Modules\Campanias;
use App\Shared\TenantCrudService;
use App\Shared\TenantRepository;
use App\Core\Http\JsonResponse;
final class CampaniasService extends TenantCrudService
{
    protected function repository(): TenantRepository { return new CampaniasRepository(); }
    protected function validFields(array $input): array
    {
        $status = $this->optional($input, 'estado', 30) ?: 'borrador';
        if (!in_array($status, ['borrador','activa','finalizada'], true)) JsonResponse::fail('Estado de campaña inválido.', 422);
        $start = $this->date($this->optional($input, 'fecha_inicio', 10));
        $end = $this->date($this->optional($input, 'fecha_fin', 10));
        if ($start && $end && $start > $end) JsonResponse::fail('La fecha final no puede preceder al inicio.', 422);
        return ['nombre'=>$this->required($input,'nombre',180), 'objetivo'=>$this->required($input,'objetivo',250),
            'descripcion'=>$this->optional($input,'descripcion'), 'canal'=>$this->optional($input,'canal',60),
            'fecha_inicio'=>$start, 'fecha_fin'=>$end, 'estado'=>$status];
    }
    private function date(string $value): ?string
    {
        if (!$value) return null;
        $dt = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        if (!$dt || $dt->format('Y-m-d') !== $value) JsonResponse::fail('Fecha no válida.', 422);
        return $value;
    }
}
