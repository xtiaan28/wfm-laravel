<?php

namespace App\Livewire\Admin;

use App\Exceptions\ArcgisTokenExpiredException;
use App\Services\ArcgisAccessService;
use Livewire\Component;

class UsuariosIndex extends Component
{
    public string $search = '';
    public array $features = [];

    public bool $modalOpen = false;
    public bool $editing = false;

    public ?int $objectId = null;

    public string $usuario = '';
    public string $empresa = 'chilquinta';
    public string $modulo = '';
    public string $widget = '';

    public bool $select_ = true;
    public bool $insert_ = false;
    public bool $update_ = false;
    public bool $delete_ = false;

    public ?string $successMessage = null;

    public array $modulos = [];
    public array $widgets = [];

    public array $empresas = [
        'chilquinta' => 'Chilquinta',
        'litoral' => 'Litoral',
        'casablanca' => 'Casablanca',
        'luzlinares' => 'Luz Linares',
        'luzparral' => 'Luz Parral',
    ];

    public function mount(ArcgisAccessService $service): void
    {
        abort_unless(arcgisCan('ADMIN', 'USUARIOS', 'select_'), 403);

        $this->loadData($service);

        $this->modulos = collect($this->features)
            ->pluck('modulo')
            ->filter()
            ->unique()
            ->sort()
            ->values()
            ->toArray();
    }

    public function updatedSearch(ArcgisAccessService $service): void
    {
        $this->loadData($service);
    }
    public function updatedModulo(): void
    {
        $this->widget = '';

        $this->widgets = collect($this->features)
            ->filter(fn($row) => ($row['modulo'] ?? '') === $this->modulo)
            ->pluck('widget')
            ->filter()
            ->unique()
            ->sort()
            ->values()
            ->toArray();
    }

    public function loadData(ArcgisAccessService $service): void
    {
        $this->features = collect($service->all($this->search))
            ->map(fn($feature) => $feature['attributes'] ?? [])
            ->values()
            ->toArray();
    }

    public function create(): void
    {
        abort_unless(arcgisCan('ADMIN', 'USUARIOS', 'insert_'), 403);

        $this->resetForm();
        $this->modalOpen = true;
        $this->editing = false;
    }

    public function edit(array $row): void
    {
        abort_unless(arcgisCan('ADMIN', 'USUARIOS', 'update_'), 403);

        $this->editing = true;
        $this->modalOpen = true;

        $this->objectId = $row['OBJECTID'] ?? null;
        $this->usuario = $row['usuario'] ?? '';
        $this->empresa = $row['empresa'] ?? '';
        $this->modulo = $row['modulo'] ?? '';
        $this->widget = $row['widget'] ?? '';

        $this->select_ = strtoupper((string) ($row['select_'] ?? 'FALSE')) === 'TRUE';
        $this->insert_ = strtoupper((string) ($row['insert_'] ?? 'FALSE')) === 'TRUE';
        $this->update_ = strtoupper((string) ($row['update_'] ?? 'FALSE')) === 'TRUE';
        $this->delete_ = strtoupper((string) ($row['delete_'] ?? 'FALSE')) === 'TRUE';
    }

    public function save(ArcgisAccessService $service): void
    {
        $this->validate([
            'usuario' => ['required', 'string', 'max:100'],
            'empresa' => ['required', 'string', 'max:100'],
            'modulo' => ['required', 'string', 'max:100'],
            'widget' => ['required', 'string', 'max:100'],
        ]);

        $attributes = [
            'usuario' => strtolower(trim($this->usuario)),
            'empresa' => strtolower(trim($this->empresa)),
            'modulo' => strtoupper(trim($this->modulo)),
            'widget' => strtoupper(trim($this->widget)),
            'select_' => $this->select_ ? 'TRUE' : 'FALSE',
            'insert_' => $this->insert_ ? 'TRUE' : 'FALSE',
            'update_' => $this->update_ ? 'TRUE' : 'FALSE',
            'delete_' => $this->delete_ ? 'TRUE' : 'FALSE',
            'plataforma' => 'WEB',
            'aplicacion' => 'WFM',
        ];

        try {
            if ($this->editing) {
                abort_unless(arcgisCan('ADMIN', 'USUARIOS', 'update_'), 403);

                if (! $this->objectId) {
                    $this->addError('arcgis', 'No se encontró OBJECTID para actualizar.');
                    return;
                }

                $service->update($this->objectId, $attributes);
                $this->successMessage = 'Permiso actualizado correctamente.';
            } else {
                abort_unless(arcgisCan('ADMIN', 'USUARIOS', 'insert_'), 403);

                $service->create($attributes);
                $this->successMessage = 'Permiso creado correctamente.';
            }

            $this->modalOpen = false;
            $this->resetForm();
            $this->loadData($service);
        } catch (ArcgisTokenExpiredException $e) {
            throw $e;
        } catch (\Throwable $e) {
            report($e);

            $this->addError('arcgis', $e->getMessage());
        }
    }
    public function delete(int $objectId, ArcgisAccessService $service): void
    {
        abort_unless(arcgisCan('ADMIN', 'USUARIOS', 'delete_'), 403);

        $service->delete($objectId);
        $this->loadData($service);
    }
    public function update(int $objectId, array $attributes): void
    {
        $attributes['OBJECTID'] = $objectId;

        $response = Http::asForm()->post($this->editUrl('updateFeatures'), [
            'features' => json_encode([
                ['attributes' => $attributes],
            ]),
            'token' => session('arcgis_token'),
            'f' => 'json',
        ]);

        $json = $response->json();

        if (
            ! $response->ok()
            || isset($json['error'])
            || empty($json['updateResults'][0]['success'])
        ) {
            $message =
                $json['error']['message']
                ?? $json['updateResults'][0]['error']['description']
                ?? $json['updateResults'][0]['error']['message']
                ?? 'No fue posible actualizar el permiso en ArcGIS.';

            throw new \Exception($message);
        }
    }

    public function resetForm(): void
    {
        $this->objectId = null;
        $this->usuario = '';
        $this->empresa = 'chilquinta';
        $this->modulo = '';
        $this->widget = '';
        $this->select_ = true;
        $this->insert_ = false;
        $this->update_ = false;
        $this->delete_ = false;
    }

    public function render()
    {
        return view('livewire.admin.usuarios-index')
            ->layout('layouts.app');
    }
}
