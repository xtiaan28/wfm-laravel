<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Services\Concerns\DetectsInvalidArcgisToken;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class ArcgisOrdenesService
{
    use DetectsInvalidArcgisToken;

    protected string $queryUrl;

    public function __construct()
    {
        $this->queryUrl = config('services.arcgis.orders_layer_url');
    }

    public function paginate(
        ?string $search = null,
        array $filters = [],
        int $page = 1,
        int $pageSize = 250,
        ?int $knownTotal = null
    ): array {
        $where = $this->buildWhere($search, $filters);
        $page = max(1, $page);
        $pageSize = max(1, min($pageSize, 500));

        $response = Http::asForm()->post($this->queryUrl, [
            'where' => $where,
            'outFields' => '*',
            'returnGeometry' => 'true',
            'orderByFields' => 'created_date DESC, OBJECTID DESC',
            'outSR' => '4326',
            'resultOffset' => ($page - 1) * $pageSize,
            'resultRecordCount' => $pageSize,
            'token' => session('arcgis_token'),
            'f' => 'json',
        ]);

        $json = $response->json();
        $this->guardInvalidArcgisToken($json);

        if (! $response->ok() || isset($json['error'])) {
            throw ValidationException::withMessages([
                'arcgis' => $json['error']['message'] ?? 'Error consultando órdenes.',
            ]);
        }

        $total = $knownTotal;

        if ($total === null) {
            $countResponse = Http::asForm()->post($this->queryUrl, [
                'where' => $where,
                'returnCountOnly' => 'true',
                'token' => session('arcgis_token'),
                'f' => 'json',
            ]);

            $countJson = $countResponse->json();
            $this->guardInvalidArcgisToken($countJson);

            if (! $countResponse->ok() || isset($countJson['error'])) {
                throw ValidationException::withMessages([
                    'arcgis' => $countJson['error']['message'] ?? 'Error contando órdenes.',
                ]);
            }

            $total = (int) ($countJson['count'] ?? 0);
        }

        return [
            'features' => $json['features'] ?? [],
            'total' => $total,
            'where' => $where,
        ];
    }

    public function all(?string $search = null): array
    {
        return $this->paginate($search)['features'];
    }

    protected function buildWhere(?string $search, array $filters): string
    {
        $conditions = ['1=1'];

        if (filled($search)) {
            $safe = str_replace("'", "''", trim($search));
            $searchConditions = [
                "asignado_a LIKE '%{$safe}%'",
                "instrucciones LIKE '%{$safe}%'",
                "emp_nis LIKE '%{$safe}%'",
            ];

            if (ctype_digit($safe)) {
                $searchConditions[] = 'order_id = ' . (int) $safe;
            }

            $conditions[] = '(' . implode(' OR ', $searchConditions) . ')';
        }

        if (($filters['status'] ?? '') !== '' && is_numeric($filters['status'])) {
            $conditions[] = 'status_id = ' . (int) $filters['status'];
        }

        if (($filters['priority'] ?? '') === '__NULL__') {
            $conditions[] = "prioridad IS NULL";
        } elseif (filled($filters['priority'] ?? null)) {
            $priority = str_replace("'", "''", trim($filters['priority']));
            $conditions[] = "prioridad = '{$priority}'";
        }

        if (($filters['assigned'] ?? '') === '__UNASSIGNED__') {
            $conditions[] = "(asignado_a IS NULL OR asignado_a = '')";
        } elseif (filled($filters['assigned'] ?? null)) {
            $assigned = str_replace("'", "''", trim($filters['assigned']));
            $conditions[] = "asignado_a = '{$assigned}'";
        }

        return implode(' AND ', $conditions);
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
        $this->guardInvalidArcgisToken($json);

        if (! $response->ok() || isset($json['error']) || empty($json['updateResults'][0]['success'])) {
            throw ValidationException::withMessages([
                'arcgis' => $json['error']['message']
                    ?? $json['updateResults'][0]['error']['description']
                    ?? 'No fue posible actualizar la orden.',
            ]);
        }
    }

    public function asignar(int $objectId, string $usuario, string $prioridad): void
    {
        $attributes = [
            'OBJECTID' => $objectId,
            'asignado_a' => strtolower(trim($usuario)),
            'status_id' => OrderStatus::ASSIGNED->value,
            'prioridad' => strtoupper(trim($prioridad)),
        ];

        $response = Http::asForm()->post($this->editUrl('updateFeatures'), [
            'features' => json_encode([
                ['attributes' => $attributes],
            ]),
            'token' => session('arcgis_token'),
            'f' => 'json',
        ]);

        $json = $response->json();
        $this->guardInvalidArcgisToken($json);

        if (! $response->ok() || isset($json['error']) || empty($json['updateResults'][0]['success'])) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'arcgis' => $json['error']['message']
                    ?? $json['updateResults'][0]['error']['description']
                    ?? 'No fue posible asignar la orden.',
            ]);
        }
    }

    public function asignarMasivo(array $objectIds, string $usuario, string $prioridad): void
    {
        $features = collect($objectIds)
            ->map(fn($objectId) => [
                'attributes' => [
                    'OBJECTID' => (int) $objectId,
                    'asignado_a' => strtolower(trim($usuario)),
                    'status_id' => OrderStatus::ASSIGNED->value,
                    'prioridad' => strtoupper(trim($prioridad)),
                ],
            ])
            ->values()
            ->toArray();

        $response = Http::asForm()->post($this->editUrl('updateFeatures'), [
            'features' => json_encode($features),
            'token' => session('arcgis_token'),
            // 'rollbackOnFailure' => 'true', <--- ELIMINAR ESTA LÍNEA
            'f' => 'json',
        ]);

        $json = $response->json();
        \Illuminate\Support\Facades\Log::info('ArcGIS asignarMasivo Response:', [
            'payload_enviado' => $features,
            'respuesta_arcgis' => $json,
            'status_code' => $response->status()
        ]);
        $this->guardInvalidArcgisToken($json);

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
