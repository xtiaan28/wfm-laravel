<?php

use App\Livewire\Admin\UsuariosIndex;
use App\Livewire\Operacion\OrdenesIndex;
use App\Services\ArcgisInspectionsService;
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

Route::get('/operacion/inspecciones/{objectId}/adjuntos/{attachmentId}', function (
    int $objectId,
    int $attachmentId,
    ArcgisInspectionsService $service
) {
    abort_unless(arcgisCan('OPERACION', 'ORDENES', 'select_'), 403);

    $attachment = $service->downloadAttachment($objectId, $attachmentId);

    abort_unless($attachment->successful(), $attachment->status());

    return response($attachment->body(), 200, [
        'Content-Type' => $attachment->header('Content-Type') ?: 'application/octet-stream',
        'Content-Disposition' => $attachment->header('Content-Disposition') ?: 'inline',
        'Cache-Control' => 'private, max-age=300',
    ]);
})->whereNumber(['objectId', 'attachmentId'])
    ->middleware('auth')
    ->name('operacion.inspecciones.adjunto');

require __DIR__ . '/auth.php';
