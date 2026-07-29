<?php

namespace App\Services;

use App\Services\Concerns\DetectsInvalidArcgisToken;
use Illuminate\Support\Facades\Http;

class ArcgisAccessService
{
    use DetectsInvalidArcgisToken;

    protected string $url;

    public array $usuariosAsignables = [];

    public bool $assignModalOpen = false;
    public ?int $assignObjectId = null;
    public ?int $assignOrderId = null;
    public string $assignUsuario = '';

    public function __construct()
    {
        $this->url = config('services.arcgis.access_layer_url');
    }



    public function all(?string $search = null): array
    {
        $where = "plataforma = 'WEB' AND aplicacion = 'WFM'";

        if ($search) {
            $safe = str_replace("'", "''", strtolower(trim($search)));
            $where .= " AND usuario LIKE '%{$safe}%'";
        }

        $response = Http::asForm()->post($this->url, [
            'where' => $where,
            'outFields' => '*',
            'returnGeometry' => 'false',
            'token' => session('arcgis_token'),
            'f' => 'json',
        ]);

        $json = $response->json();
        $this->guardInvalidArcgisToken($json);

        return $json['features'] ?? [];
    }

    public function create(array $data): array
    {
        $response = Http::asForm()->post($this->editUrl('addFeatures'), [
            'features' => json_encode([
                [
                    'attributes' => $data,
                ],
            ]),
            'token' => session('arcgis_token'),
            'f' => 'json',
        ]);

        $json = $response->json();
        $this->guardInvalidArcgisToken($json);

        return $json;
    }

    public function update(int $objectId, array $data): array
    {
        $data['OBJECTID'] = $objectId;

        $response = Http::asForm()->post($this->editUrl('updateFeatures'), [
            'features' => json_encode([
                [
                    'attributes' => $data,
                ],
            ]),
            'token' => session('arcgis_token'),
            'f' => 'json',
        ]);

        $json = $response->json();
        $this->guardInvalidArcgisToken($json);

        return $json;
    }

    public function delete(int $objectId): array
    {
        $response = Http::asForm()->post($this->editUrl('deleteFeatures'), [
            'objectIds' => $objectId,
            'token' => session('arcgis_token'),
            'f' => 'json',
        ]);

        $json = $response->json();
        $this->guardInvalidArcgisToken($json);

        return $json;
    }

    public function usuariosAsignables(): array
    {
        $response = Http::asForm()->post($this->url, [
            'where' => "plataforma = 'WEB' AND aplicacion = 'WFM'",
            'outFields' => 'usuario,empresa',
            'returnGeometry' => 'false',
            'returnDistinctValues' => 'true',
            'orderByFields' => 'usuario ASC',
            'token' => session('arcgis_token'),
            'f' => 'json',
        ]);

        $json = $response->json();
        $this->guardInvalidArcgisToken($json);

        if (! $response->ok() || isset($json['error'])) {
            return [];
        }

        return collect($json['features'] ?? [])
            ->map(fn($feature) => $feature['attributes'] ?? [])
            ->pluck('usuario')
            ->filter()
            ->unique()
            ->sort()
            ->values()
            ->toArray();
    }



    protected function editUrl(string $action): string
    {
        return str_replace('/query', '/' . $action, $this->url);
    }
}
