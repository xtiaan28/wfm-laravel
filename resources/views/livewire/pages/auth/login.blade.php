<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        request()->session()->regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="relative min-h-screen overflow-hidden bg-[#07111f] text-slate-900">
    {{-- Trama cartográfica --}}
    <div class="pointer-events-none absolute inset-0 opacity-30"
        style="background-image: linear-gradient(rgba(148,163,184,.08) 1px, transparent 1px), linear-gradient(90deg, rgba(148,163,184,.08) 1px, transparent 1px); background-size: 44px 44px;">
    </div>
    <div class="pointer-events-none absolute -left-40 top-1/3 h-96 w-96 rounded-full bg-blue-500/15 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-40 -top-32 h-[32rem] w-[32rem] rounded-full bg-cyan-400/10 blur-3xl"></div>

    <div class="relative mx-auto grid min-h-screen max-w-[1600px] lg:grid-cols-[1.15fr_.85fr]">
        {{-- Identidad operacional --}}
        <section class="relative hidden min-h-screen flex-col justify-between overflow-hidden px-12 py-10 lg:flex xl:px-20 xl:py-14">
            <div>
                <div class="inline-flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-500 text-white shadow-lg shadow-blue-500/25">
                        <x-heroicon-o-bolt class="h-6 w-6" />
                    </div>
                    <div>
                        <p class="text-lg font-extrabold tracking-tight text-white">WFM</p>
                        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-400">Gestión operacional</p>
                    </div>
                </div>

                <div class="mt-20 max-w-2xl">
                    <div class="inline-flex items-center gap-2 rounded-full border border-emerald-400/20 bg-emerald-400/10 px-3 py-1.5">
                        <span class="relative flex h-2 w-2">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-60"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
                        </span>
                        <span class="text-xs font-bold uppercase tracking-wider text-emerald-300">Operación conectada</span>
                    </div>

                    <h1 class="mt-7 text-5xl font-extrabold leading-[1.05] tracking-[-0.04em] text-white xl:text-6xl">
                        Del centro de control
                        <span class="block text-blue-400">al trabajo en terreno.</span>
                    </h1>

                    <p class="mt-6 max-w-xl text-lg leading-8 text-slate-300">
                        Asigna órdenes, coordina equipos y recibe resultados desde ArcGIS Field Maps en un único flujo operacional.
                    </p>
                </div>
            </div>

            {{-- Flujo visual propio de WFM --}}
            <div class="relative mt-14 max-w-3xl rounded-3xl border border-white/10 bg-white/[0.045] p-7 shadow-2xl shadow-black/20 backdrop-blur-sm">
                <svg class="pointer-events-none absolute inset-0 h-full w-full" viewBox="0 0 760 210" fill="none" aria-hidden="true">
                    <path d="M92 112 C190 22 260 190 376 104 S578 18 674 108"
                        stroke="rgba(96,165,250,.42)" stroke-width="2" stroke-dasharray="7 8"/>
                    <path d="M92 112 C190 22 260 190 376 104 S578 18 674 108"
                        stroke="rgba(255,255,255,.08)" stroke-width="8"/>
                </svg>

                <div class="relative grid grid-cols-3 gap-6">
                    <div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl border border-blue-400/30 bg-blue-400/15 text-blue-300">
                            <x-heroicon-o-clipboard-document-list class="h-6 w-6" />
                        </div>
                        <p class="mt-4 font-bold text-white">Asignar</p>
                        <p class="mt-1 text-sm text-slate-400">Prioriza y distribuye</p>
                    </div>

                    <div class="pt-8">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl border border-cyan-400/30 bg-cyan-400/15 text-cyan-300">
                            <x-heroicon-o-map-pin class="h-6 w-6" />
                        </div>
                        <p class="mt-4 font-bold text-white">Terreno</p>
                        <p class="mt-1 text-sm text-slate-400">Ejecuta con Field Maps</p>
                    </div>

                    <div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl border border-emerald-400/30 bg-emerald-400/15 text-emerald-300">
                            <x-heroicon-o-check-circle class="h-6 w-6" />
                        </div>
                        <p class="mt-4 font-bold text-white">Cerrar</p>
                        <p class="mt-1 text-sm text-slate-400">Consolida evidencias</p>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex items-center justify-between text-xs text-slate-500">
                <span>WFM · Plataforma de gestión de órdenes</span>
                <span class="inline-flex items-center gap-2">
                    <x-heroicon-o-shield-check class="h-4 w-4" />
                    Acceso protegido
                </span>
            </div>
        </section>

        {{-- Acceso --}}
        <section class="flex min-h-screen items-center justify-center px-5 py-8 sm:px-8 lg:bg-white/[0.025] lg:px-12">
            <div class="w-full max-w-md">
                <div class="mb-8 flex items-center gap-3 lg:hidden">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-500 text-white">
                        <x-heroicon-o-bolt class="h-6 w-6" />
                    </div>
                    <div>
                        <p class="text-lg font-extrabold text-white">WFM</p>
                        <p class="text-xs uppercase tracking-[0.18em] text-slate-400">Gestión operacional</p>
                    </div>
                </div>

                <div class="rounded-[2rem] border border-white/70 bg-white p-7 shadow-[0_32px_80px_-24px_rgba(0,0,0,.55)] sm:p-10">
                    <div class="mb-8">
                        <p class="text-sm font-bold text-blue-600">Bienvenido</p>
                        <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-950">Ingresa a tu operación</h2>
                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            Utiliza tus credenciales corporativas para continuar.
                        </p>
                    </div>

                    <x-auth-session-status class="mb-5 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700" :status="session('status')" />

                    <form wire:submit="login" class="space-y-5" x-data="{ showPassword: false }">
                        <div>
                            <label for="username" class="text-sm font-bold text-slate-700">Usuario</label>
                            <div class="relative mt-2">
                                <x-heroicon-o-user class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                                <input wire:model="form.username" id="username" type="text" name="username" required autofocus
                                    autocomplete="username" placeholder="nombre.usuario"
                                    class="block w-full rounded-xl border-slate-200 bg-slate-50 py-3.5 pl-12 pr-4 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-blue-500">
                            </div>
                            <x-input-error :messages="$errors->get('form.username')" class="mt-2" />
                        </div>

                        <div>
                            <div class="flex items-center justify-between">
                                <label for="password" class="text-sm font-bold text-slate-700">Contraseña</label>
                            </div>
                            <div class="relative mt-2">
                                <x-heroicon-o-lock-closed class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                                <input wire:model="form.password" id="password" name="password" required
                                    :type="showPassword ? 'text' : 'password'" autocomplete="current-password"
                                    placeholder="Ingresa tu contraseña"
                                    class="block w-full rounded-xl border-slate-200 bg-slate-50 py-3.5 pl-12 pr-12 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-blue-500">
                                <button type="button" @click="showPassword = !showPassword"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-200 hover:text-slate-700"
                                    :aria-label="showPassword ? 'Ocultar contraseña' : 'Mostrar contraseña'">
                                    <x-heroicon-o-eye x-show="!showPassword" class="h-5 w-5" />
                                    <x-heroicon-o-eye-slash x-show="showPassword" class="h-5 w-5" />
                                </button>
                            </div>
                            <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
                        </div>

                        <div class="flex items-center">
                            <label for="remember" class="inline-flex cursor-pointer items-center gap-2.5">
                                <input wire:model="form.remember" id="remember" type="checkbox" name="remember"
                                    class="rounded border-slate-300 text-blue-600 shadow-sm focus:ring-blue-500">
                                <span class="text-sm font-medium text-slate-600">Mantener sesión iniciada</span>
                            </label>
                        </div>

                        <button type="submit" wire:loading.attr="disabled" wire:target="login"
                            class="group flex w-full items-center justify-center gap-2 rounded-xl bg-slate-950 px-4 py-3.5 text-sm font-bold text-white shadow-lg shadow-slate-950/20 transition hover:bg-blue-600 hover:shadow-blue-600/25 disabled:cursor-wait disabled:opacity-70">
                            <span wire:loading.remove wire:target="login">Entrar a WFM</span>
                            <span wire:loading wire:target="login" class="items-center gap-2">
                                <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                                    <circle class="opacity-25" cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3"></circle>
                                    <path class="opacity-90" fill="currentColor" d="M21 12a9 9 0 0 0-9-9v3a6 6 0 0 1 6 6h3Z"></path>
                                </svg>
                                Validando acceso…
                            </span>
                            <x-heroicon-o-arrow-right wire:loading.remove wire:target="login"
                                class="h-4 w-4 transition-transform group-hover:translate-x-1" />
                        </button>
                    </form>

                    <div class="mt-7 flex items-center justify-center gap-2 border-t border-slate-100 pt-6 text-xs text-slate-400">
                        <x-heroicon-o-globe-alt class="h-4 w-4" />
                        Integrado con ArcGIS y Field Maps
                    </div>
                </div>

                <p class="mt-6 text-center text-xs text-slate-500 lg:hidden">
                    Acceso exclusivo para usuarios autorizados
                </p>
            </div>
        </section>
    </div>
</div>
