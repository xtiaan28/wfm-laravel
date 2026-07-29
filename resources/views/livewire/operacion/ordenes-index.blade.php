<div class="space-y-6">

    @if ($successMessage)
        <div class="rounded-xl bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700">
            {{ $successMessage }}
        </div>
    @endif

    @error('arcgis')
        <div class="rounded-xl bg-red-50 px-4 py-3 text-sm font-semibold text-red-700">
            {{ $message }}
        </div>
    @enderror

    {{-- Header --}}
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">
                Órdenes de Trabajo
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Gestión operacional de órdenes de inspección de pérdidas.
            </p>
        </div>

        <div class="rounded-xl bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-700">
            {{ number_format($total, 0, ',', '.') }} órdenes encontradas
        </div>
    </div>

    {{-- Filtros --}}
    <div class="rounded-2xl bg-white p-4 shadow-sm">
        <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-6">
            <div class="xl:col-span-2">
                <label class="text-xs font-semibold uppercase text-slate-500">Buscar</label>
                <input type="text" wire:model.live.debounce.500ms="search"
                    placeholder="Orden, NIS, asignado o instrucción"
                    class="mt-1 w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
                <label class="text-xs font-semibold uppercase text-slate-500">Estado</label>
                <select wire:model.live="statusFilter"
                    class="mt-1 w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Todos</option>
                    @foreach (\App\Enums\OrderStatus::cases() as $status)
                        <option value="{{ $status->value }}">{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-xs font-semibold uppercase text-slate-500">Prioridad</label>
                <select wire:model.live="priorityFilter"
                    class="mt-1 w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Todas</option>
                    <option value="A">Alta</option>
                    <option value="M">Media</option>
                    <option value="B">Baja</option>
                    <option value="__NULL__">Sin prioridad</option>
                </select>
            </div>

            <div>
                <label class="text-xs font-semibold uppercase text-slate-500">Asignado</label>
                <select wire:model.live="assignedFilter"
                    class="mt-1 w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Todos</option>
                    <option value="__UNASSIGNED__">Sin asignar</option>
                    @foreach ($usuariosAsignables as $usuario)
                        <option value="{{ $usuario }}">{{ $usuario }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="button" wire:click="clearFilters"
                    class="inline-flex flex-1 items-center justify-center rounded-xl border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Limpiar
                </button>
                <button type="button" wire:click="loadData" title="Actualizar"
                    class="inline-flex items-center justify-center rounded-xl bg-slate-900 p-2.5 text-white hover:bg-slate-800">
                    <x-heroicon-o-arrow-path class="h-5 w-5" />
                </button>
            </div>
        </div>
    </div>

    {{-- Lista + Mapa --}}
    <div class="grid gap-6 xl:grid-cols-[minmax(680px,0.9fr)_1.1fr]">

        {{-- Lista compacta --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow-sm">
            <div class="max-h-[calc(100vh-250px)] overflow-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="sticky top-0 z-10 bg-slate-50">
                        <tr>
                            <th class="px-3 py-3 text-left text-xs font-semibold uppercase text-slate-500">Orden</th>
                            <th class="px-3 py-3 text-left text-xs font-semibold uppercase text-slate-500">NIS</th>
                            <th class="px-3 py-3 text-left text-xs font-semibold uppercase text-slate-500">Estado</th>
                            <th class="px-3 py-3 text-left text-xs font-semibold uppercase text-slate-500">Prioridad</th>
                            <th class="px-3 py-3 text-left text-xs font-semibold uppercase text-slate-500">Asignado</th>
                            <th class="px-3 py-3 text-right text-xs font-semibold uppercase text-slate-500">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse($ordenes as $orden)
                            @php
                                $status = (int) ($orden['status_id'] ?? -1);
                                $orderStatus = \App\Enums\OrderStatus::tryFrom($status);
                                $estadoTexto = $orderStatus?->label() ?? 'Estado ' . $status;
                                $estadoClass = $orderStatus?->badgeClass() ?? 'bg-slate-100 text-slate-700';

                                $prioridad = $orden['prioridad'] ?? '-';
                                $prioridadClass = match ($prioridad) {
                                    'A' => 'bg-red-50 text-red-700',
                                    'M' => 'bg-amber-50 text-amber-700',
                                    'B' => 'bg-emerald-50 text-emerald-700',
                                    default => 'bg-slate-100 text-slate-700',
                                };
                            @endphp

                            <tr class="cursor-pointer hover:bg-blue-50/60"
                                onclick="window.focusOrderOnMap({{ $orden['OBJECTID'] ?? 0 }})">
                                <td class="whitespace-nowrap px-3 py-2.5 font-bold text-slate-800">
                                    #{{ $orden['order_id'] ?? '-' }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-2.5 text-slate-600">
                                    {{ $orden['emp_nis'] ?? '-' }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-2.5">
                                    <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $estadoClass }}">
                                        {{ $estadoTexto }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-3 py-2.5">
                                    <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $prioridadClass }}">
                                        {{ $prioridad }}
                                    </span>
                                </td>
                                <td class="max-w-40 truncate px-3 py-2.5 font-medium text-slate-700"
                                    title="{{ $orden['asignado_a'] ?? '' }}">
                                    {{ $orden['asignado_a'] ?? '-' }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-2 text-right" onclick="event.stopPropagation()">
                                    <div class="inline-flex items-center gap-1">
                                        <button type="button" wire:click="openDetails({{ $orden['OBJECTID'] ?? 0 }})"
                                            title="Ver ficha e inspecciones"
                                            class="rounded-lg p-2 text-emerald-600 hover:bg-emerald-100">
                                            <x-heroicon-o-eye class="h-4 w-4" />
                                        </button>

                                        @if (arcgisCan('OPERACION', 'ORDENES', 'update_'))
                                            <button type="button"
                                                wire:click="abrirAsignacion(
                                                    {{ $orden['OBJECTID'] ?? 0 }},
                                                    {{ $orden['order_id'] ?? 0 }},
                                                    @js($orden['asignado_a'] ?? ''),
                                                    @js($orden['prioridad'] ?? '')
                                                )"
                                                title="{{ empty($orden['asignado_a']) ? 'Asignar' : 'Reasignar' }}"
                                                class="rounded-lg p-2 text-blue-600 hover:bg-blue-100">
                                                <x-heroicon-o-user-plus class="h-4 w-4" />
                                            </button>
                                        @endif

                                        <button type="button"
                                            onclick="window.focusOrderOnMap({{ $orden['OBJECTID'] ?? 0 }})"
                                            title="Ver en mapa"
                                            class="rounded-lg p-2 text-slate-600 hover:bg-slate-100">
                                            <x-heroicon-o-map-pin class="h-4 w-4" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center text-sm text-slate-500">
                                    No existen órdenes para mostrar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="flex items-center justify-between border-t border-slate-200 px-4 py-3">
                <p class="text-xs text-slate-500">
                    Página {{ $page }} de {{ $this->totalPages() }} · hasta {{ $pageSize }} órdenes por página
                </p>
                <div class="flex gap-2">
                    <button type="button" wire:click="previousPage" @disabled($page <= 1)
                        class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40">
                        Anterior
                    </button>
                    <button type="button" wire:click="nextPage" @disabled($page >= $this->totalPages())
                        class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40">
                        Siguiente
                    </button>
                </div>
            </div>
        </div>

        {{-- Mapa --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <div>
                    <h3 class="text-lg font-bold text-slate-800">
                        Mapa de órdenes
                    </h3>
                    <p class="text-sm text-slate-500">
                        Selecciona órdenes dibujando un rectángulo o polígono.
                    </p>
                </div>

                <div class="rounded-xl bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                    ArcGIS
                </div>
            </div>

            <div wire:ignore id="ordersMap" class="h-[calc(100vh-300px)] min-h-[520px] w-full"></div>
        </div>
    </div>

    {{-- Ficha de orden e inspecciones Field Maps --}}
    @if ($detailModalOpen)
        <div wire:click="closeDetails"
            class="fixed inset-0 z-[99999] bg-slate-950/70 backdrop-blur-sm"></div>

        <div class="fixed inset-0 z-[100000] flex justify-end">
            <section class="flex h-full w-full max-w-3xl flex-col bg-slate-50 shadow-2xl">
                <header class="flex items-start justify-between border-b border-slate-200 bg-white px-6 py-5">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Ficha de orden</p>
                        <h3 class="text-2xl font-bold text-slate-900">
                            #{{ $selectedOrder['order_id'] ?? '-' }}
                        </h3>
                        <p class="mt-1 text-sm text-slate-500">
                            NIS {{ $selectedOrder['emp_nis'] ?? '-' }}
                        </p>
                    </div>
                    <button type="button" wire:click="closeDetails"
                        class="rounded-xl p-2 text-slate-500 hover:bg-slate-100">
                        <x-heroicon-o-x-mark class="h-6 w-6" />
                    </button>
                </header>

                <div class="flex-1 space-y-5 overflow-y-auto p-6">
                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                        <div class="rounded-xl bg-white p-4 shadow-sm">
                            <p class="text-xs uppercase text-slate-400">Estado</p>
                            <p class="mt-1 font-semibold text-slate-800">
                                {{ \App\Enums\OrderStatus::tryFrom((int) ($selectedOrder['status_id'] ?? -1))?->label() ?? '-' }}
                            </p>
                        </div>
                        <div class="rounded-xl bg-white p-4 shadow-sm">
                            <p class="text-xs uppercase text-slate-400">Prioridad</p>
                            <p class="mt-1 font-semibold text-slate-800">{{ $selectedOrder['prioridad'] ?? 'Sin prioridad' }}</p>
                        </div>
                        <div class="rounded-xl bg-white p-4 shadow-sm">
                            <p class="text-xs uppercase text-slate-400">Asignado</p>
                            <p class="mt-1 truncate font-semibold text-slate-800">{{ $selectedOrder['asignado_a'] ?? 'Sin asignar' }}</p>
                        </div>
                        <div class="rounded-xl bg-white p-4 shadow-sm">
                            <p class="text-xs uppercase text-slate-400">Producto</p>
                            <p class="mt-1 font-semibold text-slate-800">{{ $selectedOrder['producto'] ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="rounded-xl bg-white p-4 shadow-sm">
                        <p class="text-xs font-semibold uppercase text-slate-400">Instrucciones</p>
                        <p class="mt-2 whitespace-pre-line text-sm text-slate-700">
                            {{ $selectedOrder['instrucciones'] ?? 'Sin instrucciones.' }}
                        </p>
                        @if (!empty($selectedOrder['observacion']))
                            <p class="mt-4 text-xs font-semibold uppercase text-slate-400">Observación de la orden</p>
                            <p class="mt-2 whitespace-pre-line text-sm text-slate-700">{{ $selectedOrder['observacion'] }}</p>
                        @endif
                    </div>

                    <div>
                        <div class="mb-3 flex items-center justify-between">
                            <div>
                                <h4 class="text-lg font-bold text-slate-900">Inspecciones de terreno</h4>
                                <p class="text-sm text-slate-500">Información sincronizada desde Field Maps.</p>
                            </div>
                            <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                                {{ count($inspections) }} registros
                            </span>
                        </div>

                        <div class="space-y-4">
                            @forelse ($inspections as $inspection)
                                <article class="rounded-2xl bg-white p-5 shadow-sm">
                                    <div class="flex flex-wrap items-start justify-between gap-3">
                                        <div>
                                            <p class="text-sm font-bold text-slate-800">
                                                Inspección #{{ $inspection['OBJECTID'] ?? '-' }}
                                            </p>
                                            <p class="mt-1 text-xs text-slate-500">
                                                {{ $inspection['created_user'] ?? 'Usuario no registrado' }}
                                                @if (!empty($inspection['created_date']))
                                                    · {{ \Carbon\Carbon::createFromTimestamp($inspection['created_date'] / 1000, 'UTC')->setTimezone('America/Santiago')->format('d/m/Y H:i') }}
                                                @endif
                                            </p>
                                        </div>
                                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                                            {{ $inspection['medidor_manipulado'] ?? 'Sin evaluación' }}
                                        </span>
                                    </div>

                                    <dl class="mt-4 grid gap-3 sm:grid-cols-2">
                                        <div>
                                            <dt class="text-xs uppercase text-slate-400">Lectura del medidor</dt>
                                            <dd class="mt-1 font-semibold text-slate-800">{{ $inspection['lectura_medidor'] ?? '-' }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-xs uppercase text-slate-400">Sello del medidor</dt>
                                            <dd class="mt-1 font-semibold text-slate-800">{{ $inspection['sello_medidor'] ?? '-' }}</dd>
                                        </div>
                                    </dl>

                                    @if (!empty($inspection['observacion_perdidas']))
                                        <div class="mt-4 rounded-xl bg-slate-50 p-3 text-sm text-slate-700">
                                            {{ $inspection['observacion_perdidas'] }}
                                        </div>
                                    @endif

                                    @if (!empty($inspection['attachments']))
                                        <div class="mt-4">
                                            <p class="mb-2 text-xs font-semibold uppercase text-slate-400">Adjuntos</p>
                                            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                                                @foreach ($inspection['attachments'] as $attachment)
                                                    <a href="{{ $attachment['url'] }}" target="_blank"
                                                        class="overflow-hidden rounded-xl border border-slate-200 bg-white hover:border-blue-300">
                                                        @if (str_starts_with($attachment['contentType'] ?? '', 'image/'))
                                                            <img src="{{ $attachment['url'] }}"
                                                                alt="{{ $attachment['name'] ?? 'Fotografía de inspección' }}"
                                                                class="h-28 w-full object-cover">
                                                        @else
                                                            <div class="flex h-28 items-center justify-center p-3 text-center text-xs font-semibold text-slate-600">
                                                                {{ $attachment['name'] ?? 'Ver adjunto' }}
                                                            </div>
                                                        @endif
                                                    </a>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </article>
                            @empty
                                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500">
                                    Esta orden todavía no tiene inspecciones registradas en Field Maps.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </section>
        </div>
    @endif

    {{-- Modal Asignación Individual --}}
    @if ($assignModalOpen)
        <div wire:click="$set('assignModalOpen', false)"
            style="position: fixed; top: -80px; left: 0; width: 100vw; height: calc(100vh + 80px); z-index: 99999; background: rgba(2, 6, 23, 0.72); backdrop-filter: blur(3px);">
        </div>

        <div
            style="position: fixed; top: -80px; left: 0; width: 100vw; height: calc(100vh + 80px); z-index: 100000; display: flex; align-items: center; justify-content: center; padding: 1rem;">
            <div class="w-full max-w-lg rounded-2xl bg-white shadow-2xl">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h3 class="text-lg font-bold text-slate-800">
                        Asignar orden #{{ $assignOrderId }}
                    </h3>
                    <p class="text-sm text-slate-500">
                        Selecciona el usuario responsable de la orden.
                    </p>
                </div>

                <div class="px-6 py-5">
                    <label class="text-sm font-semibold text-slate-700">
                        Usuario asignado
                    </label>

                    <select wire:model.defer="assignUsuario"
                        class="mt-2 w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Seleccione usuario</option>

                        @foreach ($usuariosAsignables as $usuario)
                            <option value="{{ $usuario }}">
                                {{ $usuario }}
                            </option>
                        @endforeach
                    </select>

                    @error('assignUsuario')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    <label class="mt-4 block text-sm font-semibold text-slate-700">Criticidad</label>
                    <div class="mt-2 grid grid-cols-3 gap-3">
                        <button type="button" wire:click="$set('assignPrioridad', 'A')"
                            @class([
                                'flex flex-col items-center gap-2 rounded-xl border-2 px-3 py-3 text-sm font-bold transition',
                                'border-red-500 bg-red-50 text-red-700 shadow-sm' => $assignPrioridad === 'A',
                                'border-slate-200 bg-white text-slate-500 hover:border-red-300 hover:bg-red-50' => $assignPrioridad !== 'A',
                            ])>
                            <x-heroicon-o-exclamation-triangle class="h-6 w-6" />
                            Alta
                        </button>
                        <button type="button" wire:click="$set('assignPrioridad', 'M')"
                            @class([
                                'flex flex-col items-center gap-2 rounded-xl border-2 px-3 py-3 text-sm font-bold transition',
                                'border-amber-500 bg-amber-50 text-amber-700 shadow-sm' => $assignPrioridad === 'M',
                                'border-slate-200 bg-white text-slate-500 hover:border-amber-300 hover:bg-amber-50' => $assignPrioridad !== 'M',
                            ])>
                            <x-heroicon-o-exclamation-circle class="h-6 w-6" />
                            Media
                        </button>
                        <button type="button" wire:click="$set('assignPrioridad', 'B')"
                            @class([
                                'flex flex-col items-center gap-2 rounded-xl border-2 px-3 py-3 text-sm font-bold transition',
                                'border-emerald-500 bg-emerald-50 text-emerald-700 shadow-sm' => $assignPrioridad === 'B',
                                'border-slate-200 bg-white text-slate-500 hover:border-emerald-300 hover:bg-emerald-50' => $assignPrioridad !== 'B',
                            ])>
                            <x-heroicon-o-check-circle class="h-6 w-6" />
                            Baja
                        </button>
                    </div>
                    @error('assignPrioridad')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-3 border-t border-slate-200 px-6 py-4">
                    <button type="button" wire:click="$set('assignModalOpen', false)"
                        class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100">
                        Cancelar
                    </button>

                    <button type="button" wire:click="asignarOrden" wire:loading.attr="disabled"
                        class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 disabled:opacity-50">
                        Asignar
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal Asignación Masiva --}}
    @if ($bulkAssignModalOpen)
        <div wire:click="$set('bulkAssignModalOpen', false)"
            style="position: fixed; top: -80px; left: 0; width: 100vw; height: calc(100vh + 80px); z-index: 99999; background: rgba(2, 6, 23, 0.72); backdrop-filter: blur(3px);">
        </div>

        <div
            style="position: fixed; top: -80px; left: 0; width: 100vw; height: calc(100vh + 80px); z-index: 100000; display: flex; align-items: center; justify-content: center; padding: 1rem;">
            <div class="w-full max-w-lg rounded-2xl bg-white shadow-2xl">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h3 class="text-lg font-bold text-slate-800">
                        Asignación gráfica
                    </h3>
                    <p class="text-sm text-slate-500">
                        Se seleccionaron {{ count($selectedObjectIds) }} órdenes desde el mapa.
                    </p>
                </div>

                <div class="px-6 py-5">
                    <label class="text-sm font-semibold text-slate-700">
                        Usuario asignado
                    </label>

                    <select wire:model.defer="bulkAssignUsuario"
                        class="mt-2 w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Seleccione usuario</option>

                        @foreach ($usuariosAsignables as $usuario)
                            <option value="{{ $usuario }}">
                                {{ $usuario }}
                            </option>
                        @endforeach
                    </select>

                    @error('bulkAssignUsuario')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    <label class="mt-4 block text-sm font-semibold text-slate-700">Criticidad para todas</label>
                    <div class="mt-2 grid grid-cols-3 gap-3">
                        <button type="button" wire:click="$set('bulkAssignPrioridad', 'A')"
                            @class([
                                'flex flex-col items-center gap-2 rounded-xl border-2 px-3 py-3 text-sm font-bold transition',
                                'border-red-500 bg-red-50 text-red-700 shadow-sm' => $bulkAssignPrioridad === 'A',
                                'border-slate-200 bg-white text-slate-500 hover:border-red-300 hover:bg-red-50' => $bulkAssignPrioridad !== 'A',
                            ])>
                            <x-heroicon-o-exclamation-triangle class="h-6 w-6" />
                            Alta
                        </button>
                        <button type="button" wire:click="$set('bulkAssignPrioridad', 'M')"
                            @class([
                                'flex flex-col items-center gap-2 rounded-xl border-2 px-3 py-3 text-sm font-bold transition',
                                'border-amber-500 bg-amber-50 text-amber-700 shadow-sm' => $bulkAssignPrioridad === 'M',
                                'border-slate-200 bg-white text-slate-500 hover:border-amber-300 hover:bg-amber-50' => $bulkAssignPrioridad !== 'M',
                            ])>
                            <x-heroicon-o-exclamation-circle class="h-6 w-6" />
                            Media
                        </button>
                        <button type="button" wire:click="$set('bulkAssignPrioridad', 'B')"
                            @class([
                                'flex flex-col items-center gap-2 rounded-xl border-2 px-3 py-3 text-sm font-bold transition',
                                'border-emerald-500 bg-emerald-50 text-emerald-700 shadow-sm' => $bulkAssignPrioridad === 'B',
                                'border-slate-200 bg-white text-slate-500 hover:border-emerald-300 hover:bg-emerald-50' => $bulkAssignPrioridad !== 'B',
                            ])>
                            <x-heroicon-o-check-circle class="h-6 w-6" />
                            Baja
                        </button>
                    </div>
                    @error('bulkAssignPrioridad')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-3 border-t border-slate-200 px-6 py-4">
                    <button type="button" wire:click="$set('bulkAssignModalOpen', false)"
                        class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100">
                        Cancelar
                    </button>

                    <button type="button" wire:click="asignarSeleccionadas" wire:loading.attr="disabled"
                        class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 disabled:opacity-50">
                        Asignar órdenes
                    </button>
                </div>
            </div>
        </div>
    @endif

    @push('scripts')
        <script>
            let ordersMapInitialized = false;
            let ordersView = null;
            let ordersGraphicsLayer = null;
            let selectionLayer = null;

            window.addEventListener('orders-updated', function(event) {
                const orders = event.detail?.orders ?? [];

                if (typeof window.renderOrderGraphics === 'function') {
                    window.renderOrderGraphics(orders);
                }
            });

            function loadArcgis(callback) {
                if (window.__arcgisLoaded && typeof window.require !== 'undefined') {
                    callback();
                    return;
                }

                if (window.__arcgisLoading) {
                    const interval = setInterval(() => {
                        if (window.__arcgisLoaded && typeof window.require !== 'undefined') {
                            clearInterval(interval);
                            callback();
                        }
                    }, 200);
                    return;
                }

                window.__arcgisLoading = true;

                const css = document.createElement('link');
                css.rel = 'stylesheet';
                css.href = 'https://js.arcgis.com/4.30/esri/themes/light/main.css';
                document.head.appendChild(css);

                const script = document.createElement('script');
                script.src = 'https://js.arcgis.com/4.30/';
                script.onload = function() {
                    window.__arcgisLoaded = true;
                    window.__arcgisLoading = false;
                    callback();
                };

                document.body.appendChild(script);
            }

            document.addEventListener('DOMContentLoaded', function() {
                initOrdersMap();
            });

            function initOrdersMap() {
                const mapContainer = document.getElementById('ordersMap');

                if (!mapContainer || ordersMapInitialized) {
                    return;
                }

                ordersMapInitialized = true;

                loadArcgis(function() {
                    const orders = @json($ordenes);

                    window.require([
                        'esri/Map',
                        'esri/views/MapView',
                        'esri/Graphic',
                        'esri/layers/GraphicsLayer',
                        'esri/widgets/Sketch',
                        'esri/geometry/geometryEngine',
                        'esri/geometry/support/webMercatorUtils'
                    ], function(
                        EsriMap,
                        MapView,
                        Graphic,
                        GraphicsLayer,
                        Sketch,
                        geometryEngine,
                        webMercatorUtils
                    ) {
                        ordersGraphicsLayer = new GraphicsLayer();
                        selectionLayer = new GraphicsLayer();

                        const map = new EsriMap({
                            basemap: 'streets-vector',
                            layers: [
                                ordersGraphicsLayer,
                                selectionLayer
                            ]
                        });

                        ordersView = new MapView({
                            container: 'ordersMap',
                            map: map,
                            center: [-71.55, -33.05],
                            zoom: 11
                        });

                        const sketch = new Sketch({
                            view: ordersView,
                            layer: selectionLayer,
                            creationMode: 'single',
                            availableCreateTools: ['rectangle', 'polygon']
                        });

                        ordersView.ui.add(sketch, 'top-right');

                        window.renderOrderGraphics = function(currentOrders) {
                            ordersGraphicsLayer.removeAll();

                            currentOrders.forEach(function(order) {
                                if (!order.geometry || order.geometry.x == null || order.geometry.y == null) {
                                    return;
                                }

                                const geographicPoint = {
                                    type: 'point',
                                    longitude: order.geometry.x,
                                    latitude: order.geometry.y,
                                    spatialReference: {
                                        wkid: 4326
                                    }
                                };

                                const point = webMercatorUtils.geographicToWebMercator(geographicPoint);

                                ordersGraphicsLayer.add(new Graphic({
                                    geometry: point,
                                    attributes: order,
                                    symbol: {
                                        type: 'simple-marker',
                                        color: '#2563eb',
                                        size: 11,
                                        outline: {
                                            color: '#ffffff',
                                            width: 1
                                        }
                                    },
                                    popupTemplate: {
                                        title: 'Orden #{order_id}',
                                        content: `
                                            <b>NIS:</b> {emp_nis}<br>
                                            <b>Asignado:</b> {asignado_a}<br>
                                            <b>Prioridad:</b> {prioridad}<br>
                                            <b>Estado:</b> {status_id}<br>
                                            <b>Instrucciones:</b><br>{instrucciones}
                                        `
                                    }
                                }));
                            });

                            if (ordersGraphicsLayer.graphics.length > 0) {
                                ordersView.goTo(ordersGraphicsLayer.graphics).catch(() => {});
                            }
                        };

                        window.renderOrderGraphics(orders);

                        sketch.on('create', function(event) {
                            if (event.state !== 'complete') {
                                return;
                            }

                            const selectedIds = [];

                            ordersGraphicsLayer.graphics.forEach(function(graphic) {
                                if (!graphic.geometry) {
                                    return;
                                }

                                const inside = geometryEngine.contains(
                                    event.graphic.geometry,
                                    graphic.geometry
                                );

                                if (inside) {
                                    selectedIds.push(graphic.attributes.OBJECTID);
                                }
                            });

                            if (selectedIds.length === 0) {
                                alert('No se encontraron órdenes dentro del área seleccionada.');
                                selectionLayer.removeAll();
                                return;
                            }

                            @this.call('setSelectedOrders', selectedIds);
                        });

                        if (ordersGraphicsLayer.graphics.length > 0) {
                            ordersView.goTo(ordersGraphicsLayer.graphics).catch(() => {});
                        }

                        window.focusOrderOnMap = function(objectId) {
                            const graphic = ordersGraphicsLayer.graphics.find(function(g) {
                                return Number(g.attributes.OBJECTID) === Number(objectId);
                            });

                            if (!graphic) {
                                return;
                            }

                            ordersView.goTo({
                                target: graphic.geometry,
                                zoom: 17
                            });

                            ordersView.openPopup({
                                features: [graphic],
                                location: graphic.geometry
                            });
                        };
                    });
                });
            }
        </script>
    @endpush
</div>
