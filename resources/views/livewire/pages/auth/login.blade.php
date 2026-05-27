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

<div class="min-h-screen bg-slate-950 flex items-center justify-center px-6 py-10 overflow-hidden relative">

    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,#2563eb33,transparent_35%),radial-gradient(circle_at_bottom_right,#14b8a633,transparent_35%)]"></div>

    <div class="absolute inset-0 opacity-20 bg-[linear-gradient(to_right,#ffffff12_1px,transparent_1px),linear-gradient(to_bottom,#ffffff12_1px,transparent_1px)] bg-[size:48px_48px]"></div>

    <div class="relative w-full max-w-6xl grid lg:grid-cols-2 bg-white/10 backdrop-blur-xl border border-white/10 rounded-3xl shadow-2xl overflow-hidden">

        <div class="hidden lg:flex flex-col justify-between p-10 bg-gradient-to-br from-blue-600/30 to-cyan-500/10">
            <div>
                <div class="inline-flex items-center gap-3 mb-10">
                    <div class="h-12 w-12 rounded-2xl bg-cyan-400 flex items-center justify-center shadow-lg shadow-cyan-500/30">
                        <span class="text-slate-950 font-black text-xl">D</span>
                    </div>
                    <div>
                        <h1 class="text-white text-xl font-bold">Dispatch System</h1>
                        <p class="text-cyan-100 text-sm">Distribución inteligente de móviles</p>
                    </div>
                </div>

                <h2 class="text-4xl font-black text-white leading-tight">
                    Control operacional en tiempo real
                </h2>

                <p class="mt-5 text-slate-300 text-lg">
                    Gestiona móviles, rutas, órdenes y asignaciones desde una plataforma moderna,
                    segura y optimizada para operación en terreno.
                </p>
            </div>

            <div class="grid grid-cols-3 gap-4 mt-10">
                <div class="rounded-2xl bg-white/10 border border-white/10 p-4">
                    <p class="text-3xl font-black text-white">24/7</p>
                    <p class="text-sm text-slate-300">Monitoreo</p>
                </div>

                <div class="rounded-2xl bg-white/10 border border-white/10 p-4">
                    <p class="text-3xl font-black text-white">GPS</p>
                    <p class="text-sm text-slate-300">Móviles</p>
                </div>

                <div class="rounded-2xl bg-white/10 border border-white/10 p-4">
                    <p class="text-3xl font-black text-white">AI</p>
                    <p class="text-sm text-slate-300">Asignación</p>
                </div>
            </div>
        </div>

        <div class="p-8 sm:p-12 bg-white">
            <div class="mb-8">
                <h2 class="text-3xl font-black text-slate-900">
                    Iniciar sesión
                </h2>
                <p class="text-slate-500 mt-2">
                    Ingresa tus credenciales para acceder al sistema.
                </p>
            </div>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form wire:submit="login" class="space-y-5">

                <div>
                    <x-input-label for="username" value="Usuario" class="text-slate-700 font-semibold" />

                    <x-text-input
                        wire:model="form.username"
                        id="username"
                        class="block mt-2 w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 focus:border-blue-500 focus:ring-blue-500"
                        type="text"
                        name="username"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="Ingresa tu usuario"
                    />

                    <x-input-error :messages="$errors->get('form.username')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password" value="Contraseña" class="text-slate-700 font-semibold" />

                    <x-text-input
                        wire:model="form.password"
                        id="password"
                        class="block mt-2 w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 focus:border-blue-500 focus:ring-blue-500"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Ingresa tu contraseña"
                    />

                    <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
                </div>

                <div class="flex items-center justify-between">
                    <label for="remember" class="inline-flex items-center">
                        <input
                            wire:model="form.remember"
                            id="remember"
                            type="checkbox"
                            class="rounded border-slate-300 text-blue-600 shadow-sm focus:ring-blue-500"
                            name="remember"
                        >

                        <span class="ms-2 text-sm text-slate-600">
                            Recordarme
                        </span>
                    </label>
                </div>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 transition shadow-lg shadow-blue-600/30"
                >
                    Ingresar al sistema
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-slate-100">
                <p class="text-center text-xs text-slate-400">
                    Plataforma de distribución y despacho de móviles
                </p>
            </div>
        </div>
    </div>
</div>
