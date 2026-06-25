<x-app-layout>
    <x-slot name="title">
        Administración de Usuarios
    </x-slot>

    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Administración de Usuarios
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Gestiona usuarios, empresas, módulos, funcionalidades y permisos desde una sola vista.
                </p>
            </div>

            @if(arcgisCan('ADMIN', 'USUARIOS', 'insert_'))
                <button class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                    <x-heroicon-o-plus class="h-5 w-5" />
                    Nuevo usuario
                </button>
            @endif
        </div>
    </x-slot>

    <div class="space-y-6">

        {{-- Filtros --}}
        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <div class="grid gap-4 md:grid-cols-4">
                <div>
                    <label class="text-sm font-semibold text-slate-700">Buscar usuario</label>
                    <input type="text"
                           placeholder="Ej: nelgueta"
                           class="mt-2 w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div>
                    <label class="text-sm font-semibold text-slate-700">Empresa</label>
                    <select class="mt-2 w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option>Todas</option>
                        <option>CHILQUINTA</option>
                        <option>LITORAL</option>
                        <option>CASABLANCA</option>
                        <option>LINARES</option>
                        <option>PARRAL</option>
                    </select>
                </div>

                <div>
                    <label class="text-sm font-semibold text-slate-700">Módulo</label>
                    <select class="mt-2 w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option>Todos</option>
                        <option>ADMIN</option>
                        <option>OPERACION</option>
                        <option>REPORTES</option>
                    </select>
                </div>

                <div class="flex items-end">
                    <button class="w-full rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                        Filtrar
                    </button>
                </div>
            </div>
        </div>

        {{-- Tabla --}}
        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <h3 class="text-lg font-bold text-slate-800">
                Usuarios y permisos
            </h3>

            <p class="mb-4 text-sm text-slate-500">
                Cada fila representa una asignación de acceso registrada en la tabla ArcGIS.
            </p>

            <div class="overflow-hidden rounded-xl border border-slate-200">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Usuario</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Empresa</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Módulo</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Funcionalidad</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold uppercase text-slate-500">Ver</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold uppercase text-slate-500">Crear</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold uppercase text-slate-500">Editar</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold uppercase text-slate-500">Eliminar</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-slate-500">Acciones</th>
                    </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 bg-white">
                    <tr>
                        <td class="px-4 py-3 text-sm font-semibold text-slate-700">nelgueta</td>
                        <td class="px-4 py-3 text-sm text-slate-500">CHILQUINTA</td>
                        <td class="px-4 py-3 text-sm font-semibold text-slate-700">ADMIN</td>
                        <td class="px-4 py-3 text-sm text-slate-500">USUARIOS</td>

                        @foreach([1,1,1,0] as $permiso)
                            <td class="px-4 py-3 text-center">
                                @if($permiso)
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
                                @if(arcgisCan('ADMIN', 'USUARIOS', 'update_'))
                                    <button class="rounded-lg p-2 text-blue-600 hover:bg-blue-50">
                                        <x-heroicon-o-pencil-square class="h-5 w-5" />
                                    </button>
                                @endif

                                @if(arcgisCan('ADMIN', 'USUARIOS', 'delete_'))
                                    <button class="rounded-lg p-2 text-red-600 hover:bg-red-50">
                                        <x-heroicon-o-trash class="h-5 w-5" />
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
