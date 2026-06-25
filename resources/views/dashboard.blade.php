<x-app-layout>
    <x-slot name="title">
        Dashboard WFM
    </x-slot>

    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Administración WFM
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Gestión de usuarios, permisos, funcionalidades y operación del sistema.
                </p>
            </div>

            <div class="rounded-xl bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-700">
                Usuario: {{ session('arcgis_username') }}
            </div>
        </div>
    </x-slot>

    {{-- Indicadores --}}
    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Usuarios con acceso</p>
            <p class="mt-2 text-3xl font-bold text-slate-800">128</p>
            <p class="mt-2 text-xs text-slate-400">Registrados en tabla ArcGIS</p>
        </div>

        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Módulos activos</p>
            <p class="mt-2 text-3xl font-bold text-blue-600">6</p>
            <p class="mt-2 text-xs text-slate-400">Configurados para WFM</p>
        </div>

        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Funcionalidades</p>
            <p class="mt-2 text-3xl font-bold text-emerald-600">18</p>
            <p class="mt-2 text-xs text-slate-400">Widgets administrables</p>
        </div>

        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Empresas</p>
            <p class="mt-2 text-3xl font-bold text-amber-500">5</p>
            <p class="mt-2 text-xs text-slate-400">Segmentación por empresa</p>
        </div>
    </div>

    {{-- Accesos rápidos --}}
    <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">

        @if(arcgisCan('ADMIN', 'USUARIOS', 'select_'))
            <a href="#"
               class="group rounded-2xl bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-xl text-blue-600">
                    👤
                </div>

                <h3 class="text-lg font-bold text-slate-800 group-hover:text-blue-600">
                    Usuarios
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    Consulta usuarios habilitados y sus accesos asociados.
                </p>
            </a>
        @endif

        @if(arcgisCan('ADMIN', 'PERMISOS', 'select_'))
            <a href="#"
               class="group rounded-2xl bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-xl text-emerald-600">
                    🔐
                </div>

                <h3 class="text-lg font-bold text-slate-800 group-hover:text-emerald-600">
                    Permisos
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    Administra permisos de lectura, creación, edición y eliminación.
                </p>
            </a>
        @endif

        @if(arcgisCan('ADMIN', 'MODULOS', 'select_'))
            <a href="#"
               class="group rounded-2xl bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50 text-xl text-purple-600">
                    🧩
                </div>

                <h3 class="text-lg font-bold text-slate-800 group-hover:text-purple-600">
                    Módulos
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    Define módulos principales disponibles en la aplicación.
                </p>
            </a>
        @endif

        @if(arcgisCan('ADMIN', 'FUNCIONALIDADES', 'select_'))
            <a href="#"
               class="group rounded-2xl bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-orange-50 text-xl text-orange-600">
                    ⚙️
                </div>

                <h3 class="text-lg font-bold text-slate-800 group-hover:text-orange-600">
                    Funcionalidades
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    Configura widgets, vistas, botones y acciones disponibles.
                </p>
            </a>
        @endif

        @if(arcgisCan('ADMIN', 'EMPRESAS', 'select_'))
            <a href="#"
               class="group rounded-2xl bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-cyan-50 text-xl text-cyan-600">
                    🏢
                </div>

                <h3 class="text-lg font-bold text-slate-800 group-hover:text-cyan-600">
                    Empresas
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    Revisa empresas disponibles para segmentar accesos.
                </p>
            </a>
        @endif

        @if(arcgisCan('REPORTES', 'DASHBOARD', 'select_'))
            <a href="#"
               class="group rounded-2xl bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-red-50 text-xl text-red-600">
                    📊
                </div>

                <h3 class="text-lg font-bold text-slate-800 group-hover:text-red-600">
                    Reportes
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    Indicadores operativos, accesos y actividad del sistema.
                </p>
            </a>
        @endif
    </div>

    {{-- Tabla resumen --}}
    <div class="mt-6 rounded-2xl bg-white p-6 shadow-sm">
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h3 class="text-lg font-bold text-slate-800">
                    Resumen de funcionalidades
                </h3>
                <p class="text-sm text-slate-500">
                    Vista inicial de módulos disponibles para administración.
                </p>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Módulo</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Widget</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Estado</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Acciones</th>
                </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 bg-white">
                <tr>
                    <td class="px-4 py-3 text-sm font-semibold text-slate-700">ADMIN</td>
                    <td class="px-4 py-3 text-sm text-slate-500">USUARIOS</td>
                    <td class="px-4 py-3">
                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                            Activo
                        </span>
                    </td>
                    <td class="px-4 py-3 text-sm text-slate-500">select_, insert_, update_, delete_</td>
                </tr>

                <tr>
                    <td class="px-4 py-3 text-sm font-semibold text-slate-700">ADMIN</td>
                    <td class="px-4 py-3 text-sm text-slate-500">PERMISOS</td>
                    <td class="px-4 py-3">
                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                            Activo
                        </span>
                    </td>
                    <td class="px-4 py-3 text-sm text-slate-500">select_, insert_, update_, delete_</td>
                </tr>

                <tr>
                    <td class="px-4 py-3 text-sm font-semibold text-slate-700">OPERACION</td>
                    <td class="px-4 py-3 text-sm text-slate-500">INSPECCIONES</td>
                    <td class="px-4 py-3">
                        <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                            Configurable
                        </span>
                    </td>
                    <td class="px-4 py-3 text-sm text-slate-500">select_, insert_, update_</td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
