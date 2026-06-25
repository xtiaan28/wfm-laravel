<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'WFM') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />


    @vite(['resources/css/app.css', 'resources/js/app.js'])


</head>

<body class="font-sans antialiased">
    <div x-data="{
        sidebarOpen: localStorage.getItem('wfm_sidebar') !== 'collapsed'
    }" x-init="$watch('sidebarOpen', value => {
        localStorage.setItem('wfm_sidebar', value ? 'open' : 'collapsed')
    })" class="flex h-screen overflow-hidden bg-slate-100">
        {{-- Sidebar --}}
        <aside :class="sidebarOpen ? 'w-64' : 'w-20'"
            class="flex flex-col bg-slate-950 text-white transition-all duration-300">
            {{-- Logo --}}
            <div :class="sidebarOpen ? 'justify-between px-4' : 'justify-center px-2'"
                class="flex h-20 items-center border-b border-slate-800">
                <div class="flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-600">
                        <x-heroicon-o-bolt class="h-7 w-7 text-white" />
                    </div>

                    <div x-show="sidebarOpen" x-transition>
                        <div class="text-sm font-bold leading-4 text-white">WFM</div>
                        <div class="text-xs text-slate-400">ArcGIS Portal</div>
                    </div>
                </div>

                <button type="button" @click="sidebarOpen = !sidebarOpen" x-show="sidebarOpen" x-transition
                    class="rounded-lg p-2 text-slate-300 hover:bg-slate-800 hover:text-white">
                    <x-heroicon-o-bars-3 class="h-5 w-5" />
                </button>
            </div>

            {{-- Menú --}}
            @php
                $menuClass = 'flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition';
            @endphp
            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">

                <a href="{{ route('dashboard') }}" @class([
                    $menuClass,
                    'bg-blue-600 text-white shadow-lg shadow-blue-600/20' => request()->routeIs(
                        'dashboard'),
                    'text-slate-200 hover:bg-slate-800 hover:text-white' => !request()->routeIs(
                        'dashboard'),
                ])>

                    <x-heroicon-o-home class="h-5 w-5 flex-shrink-0" />

                    <span x-show="sidebarOpen">
                        Dashboard
                    </span>

                </a>

                @if (arcgisCan('ADMIN', 'DASHBOARD', 'select_'))
                    <div class="pt-4" x-show="sidebarOpen" x-transition>
                        <div class="px-3 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Administración
                        </div>
                    </div>
                @endif

                @if (arcgisCan('ADMIN', 'USUARIOS', 'select_'))
                    <a href="{{ route('admin.usuarios.index') }}" @class([
                        'flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition',
                        'bg-blue-600 text-white shadow-lg shadow-blue-600/20' => request()->routeIs(
                            'admin.usuarios.*'),
                        'text-slate-200 hover:bg-slate-800 hover:text-white' => !request()->routeIs(
                            'admin.usuarios.*'),
                    ])>

                        <x-heroicon-o-users class="h-5 w-5 flex-shrink-0" />

                        <span x-show="sidebarOpen" x-transition>
                            Usuarios
                        </span>
                    </a>
                @endif


                @if (arcgisCan('ADMIN', 'MODULOS', 'select_'))
                    <a href="#"
                        class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-200 hover:bg-slate-800 hover:text-white">
                        <x-heroicon-o-squares-2x2 class="h-5 w-5 flex-shrink-0" />
                        <span x-show="sidebarOpen" x-transition>Módulos</span>
                    </a>
                @endif

                @if (arcgisCan('OPERACION', 'ORDENES', 'select_'))
                    <a href="{{ route('operacion.ordenes') }}" @class([
                        'flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition',
                        'bg-blue-600 text-white shadow-lg shadow-blue-600/20' => request()->routeIs(
                            'operacion.ordenes'),
                        'text-slate-200 hover:bg-slate-800 hover:text-white' => !request()->routeIs(
                            'operacion.ordenes'),
                    ])>

                        <x-heroicon-o-clipboard-document-list class="h-5 w-5 flex-shrink-0" />

                        <span x-show="sidebarOpen" x-transition>
                            Órdenes
                        </span>
                    </a>
                @endif

                @if (arcgisCan('ADMIN', 'FUNCIONALIDADES', 'select_'))
                    <a href="#"
                        class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-200 hover:bg-slate-800 hover:text-white">
                        <x-heroicon-o-cog-6-tooth class="h-5 w-5 flex-shrink-0" />
                        <span x-show="sidebarOpen" x-transition>Funcionalidades</span>
                    </a>
                @endif

                @if (arcgisCan('ADMIN', 'EMPRESAS', 'select_'))
                    <a href="#"
                        class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-200 hover:bg-slate-800 hover:text-white">
                        <x-heroicon-o-building-office-2 class="h-5 w-5 flex-shrink-0" />
                        <span x-show="sidebarOpen" x-transition>Empresas</span>
                    </a>
                @endif

                @if (arcgisCan('OPERACION', 'DASHBOARD', 'select_'))
                    <div class="pt-4" x-show="sidebarOpen" x-transition>
                        <div class="px-3 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Operación
                        </div>
                    </div>
                @endif

                @if (arcgisCan('OPERACION', 'INSPECCIONES', 'select_'))
                    <a href="#"
                        class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-200 hover:bg-slate-800 hover:text-white">
                        <span class="text-lg">✅</span>
                        <span x-show="sidebarOpen" x-transition>Inspecciones</span>
                    </a>
                @endif

                @if (arcgisCan('OPERACION', 'MAPA', 'select_'))
                    <a href="#"
                        class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-200 hover:bg-slate-800 hover:text-white">
                        <span class="text-lg">🗺️</span>
                        <span x-show="sidebarOpen" x-transition>Mapa</span>
                    </a>
                @endif

                @if (arcgisCan('REPORTES', 'DASHBOARD', 'select_'))
                    <div class="pt-4" x-show="sidebarOpen" x-transition>
                        <div class="px-3 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Reportes
                        </div>
                    </div>

                    <a href="#"
                        class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-200 hover:bg-slate-800 hover:text-white">
                        <span class="text-lg">📊</span>
                        <span x-show="sidebarOpen" x-transition>Indicadores</span>
                    </a>
                @endif
            </nav>

            {{-- Usuario abajo --}}
            <div class="border-t border-slate-800 p-3">
                <div class="flex items-center gap-3 rounded-xl bg-slate-900 px-3 py-3">
                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-700 text-sm font-bold">
                        {{ strtoupper(substr(session('arcgis_username', 'U'), 0, 1)) }}
                    </div>

                    <div x-show="sidebarOpen" x-transition class="min-w-0">
                        <div class="truncate text-sm font-semibold">
                            {{ session('arcgis_username') }}
                        </div>
                        <div class="text-xs text-slate-400">
                            Sesión ArcGIS
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        {{-- Contenido --}}
        <div class="flex min-w-0 flex-1 flex-col">

            {{-- Topbar --}}
            <header class="h-20 border-b border-slate-200 bg-white">
                <div class="flex h-full items-center px-6">

                    {{-- Izquierda --}}
                    <div class="w-16">
                        <button type="button" x-show="!sidebarOpen" @click="sidebarOpen = true"
                            class="rounded-xl p-2 text-slate-600 hover:bg-slate-100">
                            <x-heroicon-o-bars-3 class="h-6 w-6" />
                        </button>
                    </div>

                    {{-- Centro --}}
                    <div class="flex-1">
                        <h1 class="text-2xl font-bold text-slate-900">
                            WFM
                        </h1>

                        <p class="text-sm text-slate-500">
                            Plataforma operacional integrada con ArcGIS Portal
                        </p>
                    </div>

                    {{-- Derecha --}}
                    <div class="flex items-center gap-4">
                        <span class="rounded-full bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-700">
                            Acceso validado
                        </span>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit" class="font-medium text-red-500 hover:text-red-600">
                                Salir
                            </button>
                        </form>
                    </div>

                </div>
            </header>

            {{-- Header opcional --}}
            @if (isset($header))
                <section class="border-b border-slate-200 bg-white px-6 py-4">
                    {{ $header }}
                </section>
            @endif

            {{-- Main --}}
            <main class="flex-1 overflow-y-auto p-6">
                {{ $slot }}
            </main>
        </div>
    </div>
    @livewireScripts
    @stack('scripts')
</body>

</html>
