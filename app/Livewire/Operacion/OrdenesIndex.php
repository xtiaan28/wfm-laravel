<?php

namespace App\Livewire\Operacion;

use App\Enums\OrderStatus;
use App\Services\ArcgisOrdenesService;
use App\Services\ArcgisAccessService;
use Livewire\Component;

class OrdenesIndex extends Component
{
    public string $search = '';

    public array $ordenes = [];

    public ?string $successMessage = null;

    public bool $assignModalOpen = false;
    public ?int $assignObjectId = null;
    public ?int $assignOrderId = null;
    public string $assignUsuario = '';

    public array $usuariosAsignables = [];

    public array $selectedObjectIds = [];
    public bool $bulkAssignModalOpen = false;
    public string $bulkAssignUsuario = '';

    public function mount(ArcgisOrdenesService $service, ArcgisAccessService $accessService): void
    {
        abort_unless(
            arcgisCan('OPERACION', 'ORDENES', 'select_'),
            403
        );
        $this->usuariosAsignables = $accessService->usuariosAsignables();

        $this->loadData($service);
    }

    public function updatedSearch(ArcgisOrdenesService $service): void
    {
        $this->loadData($service);
    }

    public function loadData(ArcgisOrdenesService $service): void
    {
        $this->ordenes = collect($service->all($this->search))
            ->map(function ($feature) {
                return [
                    ...($feature['attributes'] ?? []),
                    'geometry' => $feature['geometry'] ?? null,
                ];
            })
            ->values()
            ->toArray();
    }

    public function ejecutar(int $objectId, ArcgisOrdenesService $service): void
    {
        abort_unless(
            arcgisCan('OPERACION', 'ORDENES', 'update_'),
            403
        );

        $service->updateStatus(
            $objectId,
            OrderStatus::EXECUTING->value
        );

        $this->successMessage = 'Orden tomada correctamente.';

        $this->loadData($service);
    }

    public function abrirAsignacion(int $objectId, int $orderId, ?string $currentUsuario = null): void
    {
        abort_unless(arcgisCan('OPERACION', 'ORDENES', 'update_'), 403);

        $this->assignObjectId = $objectId;
        $this->assignOrderId = $orderId;
        $this->assignUsuario = strtolower(trim($currentUsuario ?? ''));

        $this->assignModalOpen = true;
    }

    public function asignarOrden(ArcgisOrdenesService $service): void
    {
        abort_unless(arcgisCan('OPERACION', 'ORDENES', 'update_'), 403);

        $this->validate([
            'assignUsuario' => ['required', 'string', 'max:50'],
        ]);

        if (! $this->assignObjectId) {
            $this->addError('arcgis', 'No se encontró la orden seleccionada.');
            return;
        }

        $service->asignar($this->assignObjectId, $this->assignUsuario);

        $this->assignModalOpen = false;
        $this->successMessage = 'Orden asignada correctamente.';

        $this->loadData($service);
    }

    public function setSelectedOrders(array $objectIds): void
    {
        $this->selectedObjectIds = collect($objectIds)
            ->map(fn($id) => (int) $id)
            ->filter()
            ->unique()
            ->values()
            ->toArray();

        if (count($this->selectedObjectIds) > 0) {
            $this->bulkAssignModalOpen = true;
        }
    }

    public function asignarSeleccionadas(ArcgisOrdenesService $service): void
    {
        abort_unless(arcgisCan('OPERACION', 'ORDENES', 'update_'), 403);

        $this->validate([
            'bulkAssignUsuario' => ['required', 'string', 'max:50'],
        ]);

        if (count($this->selectedObjectIds) === 0) {
            $this->addError('arcgis', 'No hay órdenes seleccionadas.');
            return;
        }

        $service->asignarMasivo($this->selectedObjectIds, $this->bulkAssignUsuario);

        $this->bulkAssignModalOpen = false;
        $this->bulkAssignUsuario = '';
        $this->successMessage = count($this->selectedObjectIds) . ' órdenes asignadas correctamente.';
        $this->selectedObjectIds = [];

        $this->loadData($service);
    }

    public function render()
    {
        return view('livewire.operacion.ordenes-index')
            ->layout('layouts.app');
    }
}
