<?php

if (! function_exists('arcgisCan')) {

    function arcgisCan(string $modulo, string $widget, string $accion): bool
    {
        return collect(session('arcgis_permissions', []))
            ->contains(function ($permiso) use ($modulo, $widget, $accion) {

                return strtoupper($permiso['modulo'] ?? '') === strtoupper($modulo)
                    && strtoupper($permiso['widget'] ?? '') === strtoupper($widget)
                    && strtoupper((string) ($permiso[$accion] ?? 'FALSE')) === 'TRUE';
            });
    }
}
