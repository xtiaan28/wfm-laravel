<?php

namespace App\Services\Concerns;

use App\Exceptions\ArcgisTokenExpiredException;
use Illuminate\Support\Facades\Auth;

trait DetectsInvalidArcgisToken
{
    protected function guardInvalidArcgisToken(?array $json): void
    {
        $code = (int) data_get($json, 'error.code', 0);

        if (! in_array($code, [498, 499], true)) {
            return;
        }

        Auth::guard('web')->logout();

        session()->forget([
            'arcgis_token',
            'arcgis_expires',
            'arcgis_username',
            'arcgis_permissions',
        ]);

        throw new ArcgisTokenExpiredException();
    }
}
