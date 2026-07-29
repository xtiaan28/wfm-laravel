<?php

namespace App\Services;

use App\Services\Concerns\DetectsInvalidArcgisToken;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class ArcgisInspectionsService
{
    use DetectsInvalidArcgisToken;

    protected string $queryUrl;

    public function __construct()
    {
        $configured = (string) config('services.arcgis.inspections_table_url');
        $ordersUrl = (string) config('services.arcgis.orders_layer_url');

        $this->queryUrl = $configured !== ''
            ? $configured
            : preg_replace('~/0/query$~', '/1/query', $ordersUrl);
    }

    public function forOrder(string $globalId): array
    {
        $safeGlobalId = str_replace("'", "''", trim($globalId));

        $response = Http::asForm()->post($this->queryUrl, [
            'where' => "parentglobalid = '{$safeGlobalId}'",
            'outFields' => '*',
            'returnGeometry' => 'false',
            'orderByFields' => 'created_date DESC, OBJECTID DESC',
            'token' => session('arcgis_token'),
            'f' => 'json',
        ]);

        $json = $response->json();
        $this->guardInvalidArcgisToken($json);

        if (! $response->ok() || isset($json['error'])) {
            throw ValidationException::withMessages([
                'arcgis' => $json['error']['message'] ?? 'Error consultando inspecciones.',
            ]);
        }

        return collect($json['features'] ?? [])
            ->map(function (array $feature): array {
                $attributes = $feature['attributes'] ?? [];
                $objectId = (int) ($attributes['OBJECTID'] ?? 0);

                return [
                    ...$attributes,
                    'attachments' => $objectId > 0 ? $this->attachmentInfos($objectId) : [],
                ];
            })
            ->values()
            ->toArray();
    }

    public function downloadAttachment(int $objectId, int $attachmentId): Response
    {
        $response = Http::get($this->tableUrl()."/{$objectId}/attachments/{$attachmentId}", [
            'token' => session('arcgis_token'),
        ]);

        $this->guardInvalidArcgisToken($response->json());

        return $response;
    }

    protected function attachmentInfos(int $objectId): array
    {
        $response = Http::get($this->tableUrl()."/{$objectId}/attachments", [
            'token' => session('arcgis_token'),
            'f' => 'json',
        ]);

        $this->guardInvalidArcgisToken($response->json());

        if (! $response->ok() || $response->json('error')) {
            return [];
        }

        return collect($response->json('attachmentInfos', []))
            ->map(fn (array $attachment): array => [
                ...$attachment,
                'url' => route('operacion.inspecciones.adjunto', [
                    'objectId' => $objectId,
                    'attachmentId' => $attachment['id'],
                ]),
            ])
            ->values()
            ->toArray();
    }

    protected function tableUrl(): string
    {
        return preg_replace('~/query$~', '', $this->queryUrl);
    }
}
