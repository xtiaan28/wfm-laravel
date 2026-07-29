<?php

namespace App\Services;

use App\Enums\OrderStatus;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class ArcgisOrdenesService
{
    protected string $queryUrl;

    public function __construct()
    {
        $this->queryUrl = config('services.arcgis.orders_layer_url');
    }

    public function all(?string $search = null): array
    {
        $where = "1=1";

        if ($search) {
            $safe = str_replace("'", "''", trim($search));

            $where .= " AND (asignado_a LIKE '%{$safe}%'
        OR instrucciones LIKE '%{$safe}%'
        OR emp_nis LIKE '%{$safe}%'";

            if (is_numeric($safe)) {
                $where .= " OR order_id = {$safe}";
            }

            $where .= ")";
        }

        $response = Http::asForm()->post($this->queryUrl, [
            'where' => $where,
            'outFields' => '*',
            'returnGeometry' => 'true',
            'orderByFields' => 'created_date DESC',
            'outSR' => '4326',
            'resultRecordCount' => 1000,
            'token' => session('arcgis_token'),
            'f' => 'json',
        ]);

        $json = $response->json();

        if (! $response->ok() || isset($json['error'])) {
            throw ValidationException::withMessages([
                'arcgis' => $json['error']['message'] ?? 'Error consultando órdenes.',
            ]);
        }

        return $json['features'] ?? [];
    }

    public function updateStatus(int $objectId, int $statusId, ?string $observacion = null): void
    {
        $attributes = [
            'OBJECTID' => $objectId,
            'status_id' => $statusId,
        ];

        if ($observacion !== null) {
            $attributes['observacion'] = $observacion;
        }

        $response = Http::asForm()->post($this->editUrl('updateFeatures'), [
            'features' => json_encode([
                ['attributes' => $attributes],
            ]),
            'token' => session('arcgis_token'),
            'f' => 'json',
        ]);

        $json = $response->json();

        if (! $response->ok() || isset($json['error']) || empty($json['updateResults'][0]['success'])) {
            throw ValidationException::withMessages([
                'arcgis' => $json['error']['message']
                    ?? $json['updateResults'][0]['error']['description']
                    ?? 'No fue posible actualizar la orden.',
            ]);
        }
    }

    public function asignar(int $objectId, string $usuario): void
    {
        $attributes = [
            'OBJECTID' => $objectId,
            'asignado_a' => strtolower(trim($usuario)),
            'status_id' => OrderStatus::ASSIGNED->value,
        ];

        $response = Http::asForm()->post($this->editUrl('updateFeatures'), [
            'features' => json_encode([
                ['attributes' => $attributes],
            ]),
            'token' => session('arcgis_token'),
            'f' => 'json',
        ]);

        $json = $response->json();

        if (! $response->ok() || isset($json['error']) || empty($json['updateResults'][0]['success'])) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'arcgis' => $json['error']['message']
                    ?? $json['updateResults'][0]['error']['description']
                    ?? 'No fue posible asignar la orden.',
            ]);
        }
    }

    public function asignarMasivo(array $objectIds, string $usuario): void
    {
        $features = collect($objectIds)
            ->map(fn($objectId) => [
                'attributes' => [
                    'OBJECTID' => (int) $objectId,
                    'asignado_a' => strtolower(trim($usuario)),
                    'status_id' => OrderStatus::ASSIGNED->value,
                ],
            ])
            ->values()
            ->toArray();

        $response = Http::asForm()->post($this->editUrl('updateFeatures'), [
            'features' => json_encode($features),
            'token' => session('arcgis_token'),
            'rollbackOnFailure' => 'true',
            'f' => 'json',
        ]);

        $json = $response->json();

        if (! $response->ok() || isset($json['error'])) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'arcgis' => $json['error']['message'] ?? 'No fue posible asignar las órdenes.',
            ]);
        }

        $fallidas = collect($json['updateResults'] ?? [])
            ->filter(fn($r) => empty($r['success']))
            ->count();

        if ($fallidas > 0) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'arcgis' => "No fue posible asignar {$fallidas} órdenes.",
            ]);
        }
    }

    protected function editUrl(string $action): string
    {
        return str_replace('/query', '/' . $action, $this->queryUrl);
    }
}
