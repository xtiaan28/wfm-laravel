<div class="space-y-6" x-data>

    @if ($successMessage ?? false)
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
                Administración de Usuarios
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Gestiona usuarios, empresas, módulos, funcionalidades y permisos desde ArcGIS.
            </p>
        </div>

        @if (arcgisCan('ADMIN', 'USUARIOS', 'insert_'))
            <button type="button" wire:click="create"
                class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">
                <x-heroicon-o-plus class="h-5 w-5" />
                Nuevo permiso
            </button>
        @endif
    </div>

    {{-- Filtros --}}
    <div class="rounded-2xl bg-white p-5 shadow-sm">
        <div class="grid gap-4 md:grid-cols-4">
            <div class="md:col-span-2">
                <label class="text-sm font-semibold text-slate-700">
                    Buscar usuario
                </label>

                <input type="text" wire:model.live.debounce.500ms="search" placeholder="Ej: siteadmin"
                    class="mt-2 w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-700">
                    Registros
                </label>

                <div
                    class="mt-2 rounded-xl border border-slate-200 bg-slate-50 px-4 py-2 text-sm font-semibold text-slate-700">
                    {{ count($features) }} encontrados
                </div>
            </div>

            <div class="flex items-end">
                <button type="button" wire:click="loadData"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                    <x-heroicon-o-arrow-path class="h-5 w-5" />
                    Actualizar
                </button>
            </div>
        </div>
    </div>

    {{-- Tabla --}}
    <div class="rounded-2xl bg-white p-6 shadow-sm">
        <div class="mb-4">
            <h3 class="text-lg font-bold text-slate-800">
                Usuarios y permisos
            </h3>
            <p class="text-sm text-slate-500">
                Cada fila representa una asignación registrada en la tabla de permisos ArcGIS.
            </p>
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Usuario</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Empresa</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Módulo</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Widget</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold uppercase text-slate-500">Ver</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold uppercase text-slate-500">Crear</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold uppercase text-slate-500">Editar</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold uppercase text-slate-500">Eliminar
                            </th>
                            <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-slate-500">Acciones
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse($features as $row)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3 text-sm font-semibold text-slate-700">
                                    {{ $row['usuario'] ?? '-' }}
                                </td>

                                <td class="px-4 py-3 text-sm text-slate-500">
                                    {{ $row['empresa'] ?? '-' }}
                                </td>

                                <td class="px-4 py-3 text-sm font-semibold text-slate-700">
                                    {{ $row['modulo'] ?? '-' }}
                                </td>

                                <td class="px-4 py-3 text-sm text-slate-500">
                                    {{ $row['widget'] ?? '-' }}
                                </td>

                                @foreach (['select_', 'insert_', 'update_', 'delete_'] as $permiso)
                                    <td class="px-4 py-3 text-center">
                                        @php
                                            $enabled = strtoupper((string) ($row[$permiso] ?? 'FALSE')) === 'TRUE';
                                        @endphp

                                        @if ($enabled)
                                            <span class="inline-flex rounded-full bg-emerald-50 p-1 text-emerald-700">
                                                <x-heroicon-o-check class="h-5 w-5" />
                                            </span>
                                        @else
                                            <span class="inline-flex rounded-full bg-red-50 p-1 text-red-700">
                                                <x-heroicon-o-x-mark class="h-5 w-5" />
                                            </span>
                                        @endif
                                    </td>
                                @endforeach

                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex gap-2">
                                        @if (arcgisCan('ADMIN', 'USUARIOS', 'update_'))
                                            <button type="button" wire:click="edit(@js($row))"
                                                class="rounded-lg p-2 text-blue-600 hover:bg-blue-50" title="Editar">
                                                <x-heroicon-o-pencil-square class="h-5 w-5" />
                                            </button>
                                        @endif

                                        @if (arcgisCan('ADMIN', 'USUARIOS', 'delete_'))
                                            <button type="button" wire:click="delete({{ $row['OBJECTID'] ?? 0 }})"
                                                wire:confirm="¿Seguro que deseas eliminar este permiso?"
                                                class="rounded-lg p-2 text-red-600 hover:bg-red-50" title="Eliminar">
                                                <x-heroicon-o-trash class="h-5 w-5" />
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-4 py-10 text-center text-sm text-slate-500">
                                    No se encontraron registros de permisos.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Modal --}}

    {{-- Modal --}}
    @if ($modalOpen)
        {{-- Fondo oscuro --}}
        <div wire:click="$set('modalOpen', false)"
            style="
            position: fixed;
            top: -80px;
            left: 0;
            width: 100vw;
            height: calc(100vh + 80px);
            z-index: 99999;
            background: rgba(2, 6, 23, 0.72);
            backdrop-filter: blur(3px);
        ">
        </div>

        {{-- Contenedor modal --}}
        <div
            style="
            position: fixed;
            top: -80px;
            left: 0;
            width: 100vw;
            height: calc(100vh + 80px);
            z-index: 100000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        ">

            {{-- Modal --}}
            <div class="w-full max-w-2xl rounded-2xl bg-white shadow-2xl">

                <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800">
                            {{ $editing ? 'Editar permiso' : 'Nuevo permiso' }}
                        </h3>
                        <p class="text-sm text-slate-500">
                            Define el acceso del usuario para un módulo y widget específico.
                        </p>
                    </div>

                    <button type="button" wire:click="$set('modalOpen', false)"
                        class="rounded-lg p-2 text-slate-500 hover:bg-slate-100">
                        <x-heroicon-o-x-mark class="h-5 w-5" />
                    </button>
                </div>

                <div class="space-y-5 px-6 py-5">
                    <div class="grid gap-4 md:grid-cols-2">

                        <div>
                            <label class="text-sm font-semibold text-slate-700">Usuario</label>
                            <input type="text" wire:model.defer="usuario"
                                class="mt-2 w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                placeholder="siteadmin">

                            @error('usuario')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-slate-700">
                                Empresa
                            </label>

                            <select wire:model.defer="empresa"
                                class="mt-2 w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @foreach ($empresas as $codigo => $nombre)
                                    <option value="{{ $codigo }}">
                                        {{ $nombre }}
                                    </option>
                                @endforeach
                            </select>

                            @error('empresa')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-slate-700">Módulo</label>
                            <select wire:model.live="modulo" class="mt-2 w-full rounded-xl border-slate-300">
                                <option value="">Seleccione módulo</option>

                                @foreach ($modulos as $mod)
                                    <option value="{{ $mod }}">
                                        {{ $mod }}
                                    </option>
                                @endforeach
                            </select>

                            @error('modulo')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-slate-700">Widget</label>
                            <select wire:model.defer="widget" class="mt-2 w-full rounded-xl border-slate-300">
                                <option value="">Seleccione widget</option>

                                @foreach ($widgets as $widgetOption)
                                    <option value="{{ $widgetOption }}">
                                        {{ $widgetOption }}
                                    </option>
                                @endforeach
                            </select>

                            @error('widget')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <div class="rounded-2xl border border-slate-200 p-4">
                        <h4 class="text-sm font-bold text-slate-800">
                            Acciones permitidas
                        </h4>

                        <div class="mt-4 grid gap-3 md:grid-cols-2">

                            <label
                                class="flex items-center gap-3 rounded-xl border border-slate-200 p-3 text-sm font-semibold text-slate-700">
                                <input type="checkbox" wire:model.defer="select_"
                                    class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                Ver
                            </label>

                            <label
                                class="flex items-center gap-3 rounded-xl border border-slate-200 p-3 text-sm font-semibold text-slate-700">
                                <input type="checkbox" wire:model.defer="insert_"
                                    class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                Crear
                            </label>

                            <label
                                class="flex items-center gap-3 rounded-xl border border-slate-200 p-3 text-sm font-semibold text-slate-700">
                                <input type="checkbox" wire:model.defer="update_"
                                    class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                Editar
                            </label>

                            <label
                                class="flex items-center gap-3 rounded-xl border border-slate-200 p-3 text-sm font-semibold text-slate-700">
                                <input type="checkbox" wire:model.defer="delete_"
                                    class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                Eliminar
                            </label>

                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-slate-200 px-6 py-4">
                    <button type="button" wire:click="$set('modalOpen', false)"
                        class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100">
                        Cancelar
                    </button>

                    <button type="button" wire:click.prevent="save" wire:loading.attr="disabled" wire:target="save"
                        class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 disabled:opacity-50">
                        <x-heroicon-o-check class="h-5 w-5" />

                        <span wire:loading.remove wire:target="save">Guardar</span>
                        <span wire:loading wire:target="save">Guardando...</span>
                    </button>
                </div>

            </div>

        </div>
    @endif

</div>
