<?php

namespace App\Livewire\Operacion;

use App\Enums\OrderStatus;
use App\Services\ArcgisOrdenesService;
use App\Services\ArcgisInspectionsService;
use App\Services\ArcgisAccessService;
use Livewire\Component;


class OrdenesIndex extends Component
{
    public string $search = '';

    public string $statusFilter = '';
    public string $priorityFilter = '';
    public string $assignedFilter = '';

    public int $page = 1;
    public int $pageSize = 50;
    public int $total = 0;

    public array $ordenes = [];

    public string $mapWhere = '1=1';

    public ?string $successMessage = null;

    public bool $assignModalOpen = false;
    public ?int $assignObjectId = null;
    public ?int $assignOrderId = null;
    public string $assignUsuario = '';
    public string $assignPrioridad = '';

    public array $usuariosAsignables = [];

    public bool $detailModalOpen = false;
    public array $selectedOrder = [];
    public array $inspections = [];

    public array $selectedObjectIds = [];
    public bool $bulkAssignModalOpen = false;
    public string $bulkAssignUsuario = '';
    public string $bulkAssignPrioridad = '';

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
        $this->page = 1;
        $this->loadData($service);
    }

    public function updatedStatusFilter(ArcgisOrdenesService $service): void
    {
        $this->resetPageAndLoad($service);
    }

    public function updatedPriorityFilter(ArcgisOrdenesService $service): void
    {
        $this->resetPageAndLoad($service);
    }

    public function updatedAssignedFilter(ArcgisOrdenesService $service): void
    {
        $this->resetPageAndLoad($service);
    }

    public function clearFilters(ArcgisOrdenesService $service): void
    {
        $this->search = '';
        $this->statusFilter = '';
        $this->priorityFilter = '';
        $this->assignedFilter = '';
        $this->resetPageAndLoad($service);
    }

    public function previousPage(ArcgisOrdenesService $service): void
    {
        if ($this->page > 1) {
            $this->page--;
            $this->loadData($service, false);
        }
    }

    public function nextPage(ArcgisOrdenesService $service): void
    {
        if ($this->page < $this->totalPages()) {
            $this->page++;
            $this->loadData($service, false);
        }
    }

    public function totalPages(): int
    {
        return max(1, (int) ceil($this->total / $this->pageSize));
    }

    protected function resetPageAndLoad(ArcgisOrdenesService $service): void
    {
        $this->page = 1;
        $this->loadData($service);
    }

    public function loadData(ArcgisOrdenesService $service, bool $refreshTotal = true): void
    {
        $result = $service->paginate(
            $this->search,
            [
                'status' => $this->statusFilter,
                'priority' => $this->priorityFilter,
                'assigned' => $this->assignedFilter,
            ],
            $this->page,
            $this->pageSize,
            $refreshTotal ? null : $this->total
        );

        $this->total = $result['total'];

        if ($this->page > $this->totalPages()) {
            $this->page = $this->totalPages();
            $result = $service->paginate(
                $this->search,
                [
                    'status' => $this->statusFilter,
                    'priority' => $this->priorityFilter,
                    'assigned' => $this->assignedFilter,
                ],
                $this->page,
                $this->pageSize
            );
        }

        $this->ordenes = collect($result['features'])
            ->map(function ($feature) {
                return [
                    ...($feature['attributes'] ?? []),
                    'geometry' => $feature['geometry'] ?? null,
                ];
            })
            ->values()
            ->toArray();

        if ($refreshTotal) {
            $this->mapWhere = $result['where'];
            $this->dispatch('map-query-updated', where: $this->mapWhere);
        }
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

    public function openDetails(int $objectId, ArcgisInspectionsService $service): void
    {
        abort_unless(arcgisCan('OPERACION', 'ORDENES', 'select_'), 403);

        $order = collect($this->ordenes)
            ->firstWhere('OBJECTID', $objectId);

        if (! $order) {
            $this->addError('arcgis', 'No se encontró la orden seleccionada.');
            return;
        }

        $this->selectedOrder = $order;
        $this->inspections = $service->forOrder((string) ($order['GlobalID'] ?? ''));
        $this->detailModalOpen = true;
    }

    public function closeDetails(): void
    {
        $this->detailModalOpen = false;
        $this->selectedOrder = [];
        $this->inspections = [];
    }

    public function abrirAsignacion(int $objectId, int $orderId, ?string $currentUsuario = null, ?string $currentPrioridad = null): void
    {
        abort_unless(arcgisCan('OPERACION', 'ORDENES', 'update_'), 403);

        $order = collect($this->ordenes)->firstWhere('OBJECTID', $objectId);

        if (! $order) {
            $this->addError('arcgis', 'No se encontró la orden seleccionada.');
            return;
        }

        if ((int) ($order['status_id'] ?? -1) === OrderStatus::CLOSED->value) {
            $this->addError('arcgis', 'La orden está cerrada y no puede ser reasignada.');
            $this->assignModalOpen = false;
            return;
        }

        $this->assignObjectId = $objectId;
        $this->assignOrderId = $orderId;
        $this->assignUsuario = strtolower(trim($currentUsuario ?? ''));
        $this->assignPrioridad = strtoupper(trim($currentPrioridad ?? ''));

        $this->assignModalOpen = true;
    }

    public function asignarOrden(ArcgisOrdenesService $service): void
    {
        abort_unless(arcgisCan('OPERACION', 'ORDENES', 'update_'), 403);

        $this->validate([
            'assignUsuario' => ['required', 'string', 'max:50'],
            'assignPrioridad' => ['required', 'in:A,M,B'],
        ]);

        if (! $this->assignObjectId) {
            $this->addError('arcgis', 'No se encontró la orden seleccionada.');
            return;
        }

        $service->asignar($this->assignObjectId, $this->assignUsuario, $this->assignPrioridad);

        $this->assignModalOpen = false;
        $this->assignPrioridad = '';
        $this->successMessage = 'Orden asignada correctamente.';

        $this->loadData($service);
    }

    public function setSelectedOrders(array $objectIds): void
    {
        \Illuminate\Support\Facades\Log::info('1. Botón presionado. Recibiendo IDs:', ['ids' => $objectIds]);
        $assignableObjectIds = collect($this->ordenes)
            ->reject(fn(array $order) => (int) ($order['status_id'] ?? -1) === OrderStatus::CLOSED->value)
            ->pluck('OBJECTID')
            ->map(fn($id) => (int) $id);

        $this->selectedObjectIds = collect($objectIds)
            ->map(fn($id) => (int) $id)
            ->filter()
            ->unique()
            ->intersect($assignableObjectIds)
            ->values()
            ->toArray();

        if (count($this->selectedObjectIds) === 0) {
            $this->bulkAssignModalOpen = false;
            $this->addError('arcgis', 'La selección no contiene órdenes disponibles para asignar.');
            return;
        }

        $this->bulkAssignPrioridad = '';
        $this->bulkAssignModalOpen = true;
    }

    public function asignarSeleccionadas(ArcgisOrdenesService $service): void
    {
        \Illuminate\Support\Facades\Log::info('2. Modal enviado. Datos:', [
            'ids_a_asignar' => $this->selectedObjectIds,
            'usuario' => $this->bulkAssignUsuario,
            'prioridad' => $this->bulkAssignPrioridad
        ]);
        abort_unless(arcgisCan('OPERACION', 'ORDENES', 'update_'), 403);

        $this->validate([
            'bulkAssignUsuario' => ['required', 'string', 'max:50'],
            'bulkAssignPrioridad' => ['required', 'in:A,M,B'],
        ]);

        // 3. Verificamos que hayan quedado IDs seleccionados desde el mapa
        if (count($this->selectedObjectIds) === 0) {
            $this->addError('arcgis', 'No hay órdenes seleccionadas.');
            return;
        }

        // 4. Ejecutamos la asignación (este servicio ya lo arreglamos antes)
        $service->asignarMasivo($this->selectedObjectIds, $this->bulkAssignUsuario, $this->bulkAssignPrioridad);

        $this->bulkAssignModalOpen = false;
        $this->bulkAssignUsuario = '';
        $this->bulkAssignPrioridad = '';
        $this->successMessage = count($this->selectedObjectIds) . ' órdenes asignadas correctamente.';

        $this->selectedObjectIds = [];
        $this->dispatch('bulk-assignment-completed');

        $this->loadData($service);
    }

    public function render()
    {
        return view('livewire.operacion.ordenes-index')
        ->layout('layouts.app');
    }
}
