<?php

namespace App\Livewire\Actions;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class Logout
{
    public function __invoke()
    {
        Auth::guard('web')->logout();

        session()->forget([
            'arcgis_token',
            'arcgis_expires',
            'arcgis_username',
        ]);

        Session::invalidate();
        Session::regenerateToken();

        return redirect('/login');
    }
}
