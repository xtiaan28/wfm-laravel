<?php

namespace App\Exceptions;

use Illuminate\Http\RedirectResponse;
use RuntimeException;

class ArcgisTokenExpiredException extends RuntimeException
{
    public function __construct()
    {
        parent::__construct('La sesión de ArcGIS expiró. Inicia sesión nuevamente.');
    }

    public function render(): RedirectResponse
    {
        session()->flash('status', $this->getMessage());

        return new RedirectResponse(route('login'));
    }
}
