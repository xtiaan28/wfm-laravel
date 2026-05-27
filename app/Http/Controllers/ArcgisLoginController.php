<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ArcgisLoginController extends Controller
{
    public function showLogin()
    {
        return view('auth.arcgis-login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        $response = Http::asForm()->post(config('services.arcgis.token_url'), [
            'username' => $request->username,
            'password' => $request->password,
            'client'   => 'referer',
            'referer'  => config('services.arcgis.referer'),
            'expiration' => 60,
            'f' => 'json',
        ]);

        if (!$response->ok()) {
            return back()->withErrors([
                'login' => 'No fue posible conectar con ArcGIS.',
            ]);
        }

        $data = $response->json();

        if (isset($data['error'])) {
            return back()->withErrors([
                'login' => $data['error']['message'] ?? 'Credenciales inválidas.',
            ]);
        }

        if (!isset($data['token'])) {
            return back()->withErrors([
                'login' => 'ArcGIS no devolvió un token válido.',
            ]);
        }

        session([
            'arcgis_authenticated' => true,
            'arcgis_username' => $request->username,
            'arcgis_token' => $data['token'],
            'arcgis_expires' => $data['expires'] ?? null,
        ]);

        return redirect('/dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->forget([
            'arcgis_authenticated',
            'arcgis_username',
            'arcgis_token',
            'arcgis_expires',
        ]);

        return redirect()->route('login');
    }
}
