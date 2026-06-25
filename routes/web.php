<?php

use App\Livewire\Admin\UsuariosIndex;
use App\Livewire\Operacion\OrdenesIndex;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

// Route::get('/admin/usuarios', function () {
//     abort_unless(arcgisCan('ADMIN', 'USUARIOS', 'select_'), 403);

//     return view('admin.usuarios.index');
// })->middleware(['auth'])->name('admin.usuarios.index');

Route::get('/admin/usuarios', UsuariosIndex::class)
    ->middleware(['auth'])
    ->name('admin.usuarios.index');

Route::get('/operacion/ordenes', OrdenesIndex::class)
    ->middleware('auth')
    ->name('operacion.ordenes');

require __DIR__ . '/auth.php';
